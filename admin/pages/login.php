<?php
session_start();

if (!empty($_SESSION["admin"])) {
    header("Location: admin-dashboard.php");
    exit;
}

$error = "";
$validAdminId = "admin01";
$validPasswordHash = password_hash("Physio@123
", PASSWORD_DEFAULT);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $adminID = trim($_POST["adminID"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($adminID === "" || $password === "") {
        $error = "Please enter your Admin ID and Password.";
    } elseif ($adminID === $validAdminId && password_verify($password, $validPasswordHash)) {
        session_regenerate_id(true);
        $_SESSION["admin"] = $adminID;
        header("Location: admin-dashboard.php");
        exit;
    } else {
        $error = "Invalid Admin ID or Password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PhysioAssist | Admin Login</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body {
    background-color: #f4f7fb;
    min-height: 100vh;
}

.login-container {
    display: flex;
    min-height: 100vh;
}

/* LEFT SECTION */
.left-section {
    width: 52%;
    background: #06233f;
    color: white;
    padding: 45px 60px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.logo {
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo-box {
    width: 48px;
    height: 48px;
    background: #f7c842;
    color: #06233f;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 17px;
}

.logo h2 {
    font-size: 18px;
    letter-spacing: 1px;
}

.logo p {
    font-size: 12px;
    color: #c8d3df;
    margin-top: 3px;
}

.left-content {
    max-width: 520px;
}

.badge {
    display: inline-block;
    border: 1px solid #66829c;
    border-radius: 20px;
    padding: 8px 14px;
    font-size: 11px;
    color: #dce7f0;
}

.left-content h1 {
    font-size: 42px;
    line-height: 1.15;
    margin: 25px 0 20px;
}

.left-content > p {
    color: #c7d3df;
    font-size: 16px;
    line-height: 1.7;
}

.info-box {
    margin-top: 30px;
    padding: 20px;
    background: rgba(255,255,255,0.07);
    border-left: 4px solid #f7c842;
    border-radius: 8px;
}

.info-box strong {
    font-size: 13px;
    letter-spacing: 1px;
}

.info-box p {
    margin-top: 10px;
    color: #c7d3df;
    font-size: 13px;
    line-height: 1.6;
}

.footer {
    color: #91a4b7;
    font-size: 12px;
}

/* RIGHT SECTION */
.right-section {
    width: 48%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
}

.login-card {
    width: 100%;
    max-width: 450px;
    background: white;
    padding: 45px;
    border-radius: 15px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.08);
}

.login-header {
    text-align: center;
    margin-bottom: 30px;
}

.admin-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 15px;
    background: #fff4c7;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
}

.login-header h1 {
    font-size: 28px;
    color: #172033;
    margin-bottom: 10px;
}

.login-header p {
    color: #718096;
    font-size: 14px;
    line-height: 1.6;
}

.error-box {
    background: #fdecea;
    color: #9b1c1c;
    border-left: 4px solid #dc2626;
    padding: 12px 14px;
    border-radius: 6px;
    margin-bottom: 18px;
    font-size: 13px;
}

/* FORM */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: bold;
    color: #26384b;
}

.input-field {
    width: 100%;
    padding: 14px;
    border: 1px solid #d8dee7;
    border-radius: 7px;
    font-size: 14px;
    outline: none;
}

.input-field:focus {
    border-color: #315f87;
    box-shadow: 0 0 0 3px rgba(49,95,135,0.1);
}

.password-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.forgot-password {
    font-size: 12px;
    color: #315f87;
    text-decoration: none;
}

.forgot-password:hover {
    text-decoration: underline;
}

.remember {
    margin: 20px 0;
    font-size: 13px;
    color: #657184;
}

.remember input {
    margin-right: 6px;
}

/* LOGIN BUTTON */
.login-button {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 7px;
    background: #f7c842;
    color: #172033;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-button:hover {
    background: #e9b92d;
    transform: translateY(-1px);
}

/* SECURITY */
.security-box {
    display: flex;
    gap: 12px;
    margin-top: 25px;
    padding: 15px;
    background: #f5f8fb;
    border-radius: 8px;
}

.security-icon {
    font-size: 18px;
}

.security-box strong {
    font-size: 12px;
    color: #26384b;
}

.security-box p {
    margin-top: 5px;
    font-size: 11px;
    line-height: 1.5;
    color: #718096;
}

/* BACK LINK */
.back-link {
    text-align: center;
    margin-top: 25px;
}

.back-link a {
    color: #315f87;
    text-decoration: none;
    font-size: 13px;
}

.back-link a:hover {
    text-decoration: underline;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .login-container {
        flex-direction: column;
    }

@media(max-width: 650px) {
    /* Mobile responsive settings */
}

    .left-section,
    .right-section {
        width: 100%;
    }

    .left-section {
        min-height: 450px;
        padding: 35px;
    }

    .left-content h1 {
        font-size: 32px;
    }

    .right-section {
        padding: 30px 20px;
    }
}

@media (max-width: 500px) {
    .left-section {
        padding: 30px 25px;
    }

    .login-card {
        padding: 30px 25px;
    }

    .left-content h1 {
        font-size: 28px;
    }
}
</style>
</head>

<body>

<div class="login-container">

    <!-- LEFT SECTION -->
    <div class="left-section">
        <div class="logo">
            <div class="logo-box">PA</div>
            <div>
                <h2>PHYSIO ASSIST</h2>
                <p>Admin Panel</p>
            </div>
        </div>

        <div class="left-content">
            <span class="badge">UTeM PHYSIOTHERAPY UNIT</span>
            <h1>Physiotherapy<br>Clinic Administration</h1>
            <p>
                Manage appointments, student records,
                schedules and clinic announcements
                through one centralized system.
            </p>

            <div class="info-box">
                <strong>ADMINISTRATIVE ACCESS</strong>
                <p>
                    Authorized clinic staff only.
                    Please use your registered admin
                    credentials to access the system.
                </p>
            </div>
        </div>

        <div class="footer">
            © <?php echo date("Y"); ?> PhysioAssist · UTeM
        </div>
    </div>

    <!-- RIGHT SECTION -->
    <div class="right-section">
        <div class="login-card">
            <div class="login-header">
                <div class="admin-icon">🔐</div>
                <h1>Admin Login</h1>
                <p>Sign in to access the PhysioAssist administration panel.</p>
            </div>

            <?php if ($error !== ""): ?>
                <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="adminID">Admin ID</label>
                    <input
                        type="text"
                        id="adminID"
                        name="adminID"
                        class="input-field"
                        placeholder="Enter your admin ID"
                        value="<?php echo htmlspecialchars($_POST["adminID"] ?? ""); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <div class="password-row">
                        <label for="password">Password</label>
                        <a href="#" class="forgot-password" onclick="forgotPassword(event)">
                            Forgot Password?
                        </a>
                    </div>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="input-field"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <div class="remember">
                    <label>
                        <input type="checkbox" id="rememberMe" name="rememberMe">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="login-button">
                    Sign In to Admin Panel →
                </button>
            </form>

            <div class="security-box">
                <div class="security-icon">🔒</div>
                <div>
                    <strong>Restricted Access</strong>
                    <p>
                        This page is only accessible
                        to authorized physiotherapy
                        clinic staff.
                    </p>
                </div>
            </div>

            <div class="back-link">
                <a href="index.php">← Back to PhysioAssist</a>
            </div>
        </div>
    </div>

</div>

<script>
function forgotPassword(event) {
    event.preventDefault();
    alert("Please contact the clinic administrator to reset your password.");
}
</script>

</body>
</html>