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


if ($action === 'avatar_upload') {
    $sessionUser = require_user();
    if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        respond(['ok' => false, 'message' => 'Please choose an image to upload.'], 422);
    }
    $file = $_FILES['avatar'];
    if ($file['size'] > 2 * 1024 * 1024) respond(['ok' => false, 'message' => 'Image must be 2 MB or smaller.'], 422);
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) respond(['ok' => false, 'message' => 'Please upload a JPG, PNG or WEBP image.'], 422);
    $uploadDir = __DIR__ . '/uploads/profile_pictures';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) respond(['ok' => false, 'message' => 'Unable to create upload folder.'], 500);
    $filename = 'avatar_' . preg_replace('/[^a-f0-9]/i', '', $sessionUser['id']) . '_' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) respond(['ok' => false, 'message' => 'Unable to save the image.'], 500);
    $users = read_store(USERS_FILE); $updated = null;
    foreach ($users as &$u) {
        if (($u['id'] ?? '') === $sessionUser['id']) {
            if (!empty($u['avatar_path'])) { $old = __DIR__ . '/' . $u['avatar_path']; if (is_file($old)) @unlink($old); }
            $u['avatar_path'] = 'uploads/profile_pictures/' . $filename;
            $updated = public_user($u); break;
        }
    }
    unset($u);
    if (!$updated) { @unlink($uploadDir . '/' . $filename); respond(['ok'=>false,'message'=>'Account not found.'],404); }
    $updated['avatar_url'] = $updated['avatar_path'];
    write_store(USERS_FILE, $users);
    $_SESSION['user'] = $updated;
    respond(['ok'=>true,'user'=>$updated]);
}

if ($action === 'avatar_remove') {
    $sessionUser = require_user(); $users = read_store(USERS_FILE); $updated = null;
    foreach ($users as &$u) {
        if (($u['id'] ?? '') === $sessionUser['id']) {
            if (!empty($u['avatar_path'])) { $old = __DIR__ . '/' . $u['avatar_path']; if (is_file($old)) @unlink($old); }
            unset($u['avatar_path']); $updated = public_user($u); break;
        }
    }
    unset($u);
    if (!$updated) respond(['ok'=>false,'message'=>'Account not found.'],404);
    write_store(USERS_FILE, $users); $_SESSION['user'] = $updated;
    respond(['ok'=>true,'user'=>$updated]);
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