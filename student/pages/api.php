<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

const DATA_DIR = __DIR__ . '/storage';
const USERS_FILE = DATA_DIR . '/users.json';
const BOOKINGS_FILE = DATA_DIR . '/bookings.json';

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0750, true);
}

function respond($data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function input_data()
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $_POST;
}

function read_store($file)
{
    if (!file_exists($file)) {
        return [];
    }
    $v = json_decode(file_get_contents($file), true);
    return is_array($v) ? $v : [];
}

function write_store($file, $data)
{
    $tmp = $file . '.tmp';
    $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if (file_put_contents($tmp, $encoded, LOCK_EX) === false) {
        respond(['ok' => false, 'message' => 'Unable to save data.'], 500);
    }
    rename($tmp, $file);
}

function public_user($u)
{
    unset($u['password_hash']);
    return $u;
}

function require_user()
{
    if (empty($_SESSION['user']['id'])) {
        respond(['ok' => false, 'message' => 'Please log in again.'], 401);
    }
    return $_SESSION['user'];
}

$action = $_GET['action'] ?? '';
$data = input_data();

if ($action === 'register') {
    $name = trim($data['name'] ?? '');
    $matric = trim($data['matric'] ?? '');
    $faculty = trim($data['faculty'] ?? '');
    $email = strtolower(trim($data['email'] ?? ''));
    $password = $data['password'] ?? '';

    $validEmail = filter_var($email, FILTER_VALIDATE_EMAIL)
        && preg_match('/^[^\s@]+@(student\.)?utem\.edu\.my$/i', $email);

    if (!$name || !$matric || !$faculty || !$validEmail || strlen($password) < 8) {
        respond([
            'ok' => false,
            'message' => 'Please check your details. Use a valid UTeM email and a password of at least 8 characters.',
        ], 422);
    }

    $users = read_store(USERS_FILE);
    foreach ($users as $u) {
        if (strtolower($u['email']) === $email || strtolower($u['matric']) === strtolower($matric)) {
            respond([
                'ok' => false,
                'message' => 'This email or matric number is already registered.',
            ], 409);
        }
    }

    $u = [
        'id' => bin2hex(random_bytes(16)),
        'name' => $name,
        'matric' => $matric,
        'faculty' => $faculty,
        'email' => $email,
        'phone' => '',
        'program' => '',
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('c'),
    ];

    $users[] = $u;
    write_store(USERS_FILE, $users);
    respond(['ok' => true, 'message' => 'Account created. Please log in.']);
}

if ($action === 'login') {
    $credential = strtolower(trim($data['credential'] ?? ''));
    $password = $data['password'] ?? '';
    $users = read_store(USERS_FILE);
    $found = null;

    foreach ($users as $u) {
        if (strtolower($u['email']) === $credential || strtolower($u['matric']) === $credential) {
            $found = $u;
            break;
        }
    }

    if (!$found || !password_verify($password, $found['password_hash'])) {
        respond(['ok' => false, 'message' => 'Account not found or password incorrect.'], 401);
    }

    session_regenerate_id(true);
    $_SESSION['user'] = public_user($found);
    respond(['ok' => true, 'user' => $_SESSION['user']]);
}

if ($action === 'me') {
    if (empty($_SESSION['user'])) {
        respond(['ok' => false, 'user' => null], 401);
    }
    respond(['ok' => true, 'user' => $_SESSION['user']]);
}

if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $p['path'],
            $p['domain'],
            $p['secure'],
            $p['httponly']
        );
    }
    session_destroy();
    respond(['ok' => true]);
}

if ($action === 'profile') {
    $sessionUser = require_user();
    $users = read_store(USERS_FILE);
    $updated = null;

    foreach ($users as &$u) {
        if ($u['id'] === $sessionUser['id']) {
            foreach (['name', 'faculty', 'phone', 'program'] as $k) {
                if (array_key_exists($k, $data)) {
                    $u[$k] = trim((string) $data[$k]);
                }
            }
            $updated = public_user($u);
            break;
        }
    }
    unset($u);

    if (!$updated) {
        respond(['ok' => false, 'message' => 'Account not found.'], 404);
    }

    write_store(USERS_FILE, $users);
    $_SESSION['user'] = $updated;
    respond(['ok' => true, 'user' => $updated]);
}

if ($action === 'password') {
    $sessionUser = require_user();
    $old = $data['currentPassword'] ?? '';
    $new = $data['newPassword'] ?? '';
    $users = read_store(USERS_FILE);
    $changed = false;

    foreach ($users as &$u) {
        if ($u['id'] === $sessionUser['id']) {
            if (!password_verify($old, $u['password_hash'])) {
                respond(['ok' => false, 'message' => 'Current password is incorrect.'], 422);
            }
            if (strlen($new) < 8) {
                respond(['ok' => false, 'message' => 'New password must contain at least 8 characters.'], 422);
            }
            $u['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
            $changed = true;
            break;
        }
    }
    unset($u);

    if (!$changed) {
        respond(['ok' => false, 'message' => 'Account not found.'], 404);
    }

    write_store(USERS_FILE, $users);
    respond(['ok' => true, 'message' => 'Password updated.']);
}

if ($action === 'bookings') {
    $user = require_user();
    $all = read_store(BOOKINGS_FILE);
    $mine = array_values(
        array_filter($all, fn($b) => ($b['user_id'] ?? '') === $user['id'])
    );
    respond(['ok' => true, 'bookings' => $mine]);
}

respond(['ok' => false, 'message' => 'Unknown API action.'], 404);