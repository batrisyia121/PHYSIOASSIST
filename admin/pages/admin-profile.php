<?php
session_start();
$currentAdmin = $_SESSION["admin"] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PhysioAssist | Admin Profile & Settings</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

:root {
    --navy: #102a46;
    --navy-dark: #071d34;
    --yellow: #ffd34f;
    --cream: #f4f2e8;
    --line: #e8e5da;
    --text: #263747;
    --muted: #7d8790;
}

body {
    background: var(--cream);
    color: var(--text);
    font-size: 13px;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 200px;
    height: 100vh;
    background: var(--navy);
    color: white;
    padding: 20px 12px;
    z-index: 5;
}

.brand {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 5px 25px;
}

.brand-mark {
    width: 35px;
    height: 35px;
    background: white;
    color: var(--navy);
    border-radius: 6px;
    display: grid;
    place-items: center;
    font-weight: bold;
}

.brand strong {
    display: block;
    font-size: 11px;
}

.brand small {
    display: block;
    color: var(--yellow);
    font-size: 8px;
    margin-top: 4px;
}

.new-btn {
    width: 100%;
    padding: 12px;
    background: var(--yellow);
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    margin-bottom: 25px;
}

.nav a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 10px;
    margin-bottom: 5px;
    color: #b9c5d0;
    text-decoration: none;
    border-radius: 6px;
    font-size: 11px;
}

.nav a:hover,
.nav a.active {
    background: var(--navy-dark);
    color: var(--yellow);
}

.nav a.active {
    border-left: 3px solid var(--yellow);
}

/* MAIN */
.main {
    margin-left: 200px;
    min-height: 100vh;
}

/* TOPBAR */
.topbar {
    height: 60px;
    background: white;
    border-bottom: 1px solid var(--line);
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 0 25px;
}

.portal-title {
    font-size: 11px;
    font-weight: bold;
    min-width: 120px;
}

.search-box {
    width: 280px;
    padding: 9px 12px;
    background: #f5f3eb;
    border: 1px solid var(--line);
    border-radius: 6px;
}

.search-box input {
    width: 90%;
    border: none;
    outline: none;
    background: transparent;
    font-size: 10px;
}

.top-link {
    font-size: 9px;
    color: #4c5965;
    text-decoration: none;
    padding: 8px 3px;
}

.top-link:hover {
    color: var(--navy);
}

.topbar-right {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 14px;
}

.icon-btn {
    border: none;
    background: transparent;
    font-size: 15px;
    cursor: pointer;
}

.quick-action {
    padding: 9px 12px;
    border: 1px solid var(--line);
    background: #f7f5ee;
    border-radius: 5px;
    cursor: pointer;
    font-size: 9px;
}

.profile-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: var(--navy);
    color: white;
    display: grid;
    place-items: center;
    font-weight: bold;
}

/* CONTENT */
.content {
    padding: 25px;
    max-width: 1500px;
    margin: auto;
}

.breadcrumb {
    font-size: 10px;
    color: #92999e;
    margin-bottom: 8px;
}

.page-heading {
    margin-bottom: 22px;
}

.page-heading h1 {
    font-size: 21px;
    margin-bottom: 6px;
}

.page-heading p {
    color: var(--muted);
    font-size: 11px;
}

/* PANEL */
.panel {
    background: white;
    border: 1px solid var(--line);
    border-radius: 9px;
    margin-bottom: 20px;
    padding: 22px;
    box-shadow: 0 2px 8px #00000005;
}

.panel-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 18px;
    margin-bottom: 20px;
    border-bottom: 1px solid #eeece5;
}

.panel-title-area {
    display: flex;
    align-items: center;
    gap: 12px;
}

.panel-icon {
    width: 38px;
    height: 38px;
    border-radius: 9px;
    background: #f5f3eb;
    display: grid;
    place-items: center;
    font-size: 18px;
}

.panel-title {
    font-size: 14px;
    font-weight: bold;
}

.panel-subtitle {
    color: var(--muted);
    font-size: 10px;
    margin-top: 4px;
}

/* BUTTONS */
.edit-btn {
    padding: 9px 14px;
    border: 1px solid #cdd3d6;
    background: white;
    border-radius: 6px;
    font-size: 10px;
    cursor: pointer;
    font-weight: bold;
}

.edit-btn:hover {
    background: #f5f3eb;
}

.save-btn {
    background: var(--yellow);
    color: #263747;
    border: none;
    padding: 12px 18px;
    border-radius: 6px;
    font-weight: bold;
    font-size: 11px;
    cursor: pointer;
}

.save-btn:hover {
    background: #f2c43e;
}

.cancel-btn {
    background: #eeede7;
    border: none;
    padding: 11px 17px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 11px;
}

/* PROFILE FORM */
.profile-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 17px;
}

.form-group label {
    display: block;
    font-size: 10px;
    font-weight: bold;
    color: #465360;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #e5e2d8;
    border-radius: 6px;
    background: #f9f8f2;
    color: #4b5660;
    font-size: 11px;
    outline: none;
}

.form-group input:focus {
    border-color: #6d9d99;
    background: white;
}

.form-group input:disabled {
    color: #6d747a;
    cursor: not-allowed;
}

.full-width {
    grid-column: 1 / -1;
}

.password-field {
    position: relative;
}

.password-field input {
    padding-right: 45px;
    background: white;
}

.toggle-password {
    position: absolute;
    right: 13px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 15px;
    color: #7d8790;
}

.password-info {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f8f7ef;
    border: 1px solid #e9e5d7;
    border-radius: 7px;
    padding: 14px;
    margin-top: 5px;
    margin-bottom: 20px;
    color: #65717c;
    font-size: 10px;
    line-height: 1.6;
}

.info-icon {
    color: #438e8d;
    font-size: 17px;
}

.password-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

/* SETTINGS */
.settings-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.setting-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px;
    border: 1px solid var(--line);
    border-radius: 7px;
}

.setting-item strong {
    font-size: 11px;
}

.setting-item p {
    font-size: 9px;
    color: var(--muted);
    margin-top: 5px;
}

/* SWITCH */
.switch {
    position: relative;
    display: inline-block;
    width: 38px;
    height: 21px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background: #c7cbd0;
    border-radius: 20px;
    transition: .3s;
}

.slider:before {
    content: "";
    position: absolute;
    width: 15px;
    height: 15px;
    left: 3px;
    bottom: 3px;
    background: white;
    border-radius: 50%;
    transition: .3s;
}

.switch input:checked + .slider {
    background: #438e8d;
}

.switch input:checked + .slider:before {
    transform: translateX(17px);
}

@media(max-width: 1000px) {
    .top-link {
        display: none;
    }
}

@media(max-width: 650px) {
    /* Mobile responsive settings */
}

@media(max-width: 700px) {
    .sidebar {
        width: 65px;
        padding: 12px 5px;
    }

    .brand {
        justify-content: center;
    }

    .brand > div:last-child,
    .nav a span:last-child {
        display: none;
    }

    .new-btn {
        font-size: 0;
        padding: 10px;
    }

    .new-btn:after {
        content: "+";
        font-size: 18px;
    }

    .nav a {
        justify-content: center;
    }

    .main {
        margin-left: 65px;
    }

    .content {
        padding: 13px;
    }

    .topbar {
        padding: 0 10px;
    }

    .portal-title {
        display: none;
    }

    .search-box {
        width: 45%;
    }

    .topbar-right {
        gap: 7px;
    }

    .quick-action {
        display: none;
    }

    .profile-grid,
    .settings-grid {
        grid-template-columns: 1fr;
    }

    .full-width {
        grid-column: auto;
    }

    .panel {
        padding: 15px;
    }

    .panel-head {
        gap: 10px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <div class="brand-mark">PA</div>
        <div>
            <strong>PHYSIO ASSIST</strong>
            <small>ADMIN PANEL</small>
        </div>
    </div>

    <button class="new-btn" type="button" onclick="window.location.href='admin-appointments.php'">
        + New Appointment
    </button>

    <nav class="nav">
        <a href="admin-dashboard.php">
            <span>▦</span>
            <span>Dashboard</span>
        </a>

        <a href="admin-appointments.php">
            <span>▣</span>
            <span>Appointments</span>
        </a>

        <a href="admin-records.php">
            <span>▤</span>
            <span>Patient Records</span>
        </a>

        <a href="admin-schedule.php">
            <span>◷</span>
            <span>Availability & Notices</span>
        </a>

        <a href="admin-profile.php" class="active">
            <span>⚙</span>
            <span>Profile & Settings</span>
        </a>

        <a href="admin-login.php">
            <span>↪</span>
            <span>Logout</span>
        </a>
    </nav>
</aside>

<main class="main">
    <header class="topbar">
        <div class="portal-title">UTeM Physio Assist Portal</div>

        <div class="search-box">
            ⌕
            <input type="text" placeholder="Search settings, logs...">
        </div>

        <a href="admin-dashboard.php" class="top-link">Clinic Overview</a>
        <a href="admin-schedule.php" class="top-link">Daily Schedule</a>

        <div class="topbar-right">
            <button class="icon-btn" type="button" title="Notifications">♧</button>
            <button class="icon-btn" type="button" title="Calendar">▢</button>

            <button class="quick-action" type="button" onclick="window.location.href='admin-dashboard.php'">
                ⚡ Quick Action
            </button>

            <div class="profile-icon">A</div>
        </div>
    </header>

    <section class="content">
        <div class="breadcrumb">
            Home &nbsp; › &nbsp; Admin Portal &nbsp; › &nbsp; Profile & Settings
        </div>

        <div class="page-heading">
            <h1>Admin Profile & Settings</h1>
            <p>Manage account details, credentials, and institutional security settings.</p>
        </div>

        <section class="panel">
            <div class="panel-head">
                <div class="panel-title-area">
                    <div class="panel-icon">◎</div>
                    <div>
                        <div class="panel-title">Admin Profile</div>
                        <div class="panel-subtitle">Personal and clinic identification details</div>
                    </div>
                </div>

                <button type="button" class="edit-btn" id="editProfileBtn" onclick="enableProfileEdit()">
                    ✎ Edit Profile
                </button>
            </div>

            <form id="profileForm">
                <div class="profile-grid">
                    <div class="form-group">
                        <label>Admin Full Name</label>
                        <input type="text" id="adminName" value="En. Haziq bin Rahman" disabled required>
                    </div>

                    <div class="form-group">
                        <label>Staff / Admin ID</label>
                        <input type="text" value="ADM-2024-003" disabled>
                    </div>

                    <div class="form-group">
                        <label>Official Email Address</label>
                        <input type="email" id="adminEmail" value="haziq.admin@utem.edu.my" disabled required>
                    </div>

                    <div class="form-group">
                        <label>Contact Phone Number</label>
                        <input type="tel" id="adminPhone" value="+60 13-456 7890" disabled required>
                    </div>

                    <div class="form-group full-width">
                        <label>Institutional Position & Role</label>
                        <input type="text" id="adminRole" value="Clinic Administration Officer (Physiotherapy Department)" disabled required>
                    </div>
                </div>

                <div class="password-actions" id="profileActions" style="display:none;">
                    <button type="button" class="cancel-btn" onclick="cancelProfileEdit()">Cancel</button>
                    <button type="submit" class="save-btn">▣ Save Changes</button>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div class="panel-title-area">
                    <div class="panel-icon">◉</div>
                    <div>
                        <div class="panel-title">Change Password</div>
                        <div class="panel-subtitle">Update your account login credentials</div>
                    </div>
                </div>
            </div>

            <form id="passwordForm">
                <div class="form-group">
                    <label>Current Password</label>
                    <div class="password-field">
                        <input type="password" id="currentPassword" placeholder="Enter current clinic password" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('currentPassword', this)">◉</button>
                    </div>
                </div>

                <div class="profile-grid">
                    <div class="form-group">
                        <label>New Password</label>
                        <div class="password-field">
                            <input type="password" id="newPassword" placeholder="Create new password" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('newPassword', this)">◉</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <div class="password-field">
                            <input type="password" id="confirmPassword" placeholder="Re-enter your new password" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword', this)">◉</button>
                        </div>
                    </div>
                </div>

                <div class="password-info">
                    <span class="info-icon">ⓘ</span>
                    <span>
                        Use at least 8 characters with letters and numbers
                        for a strong password. Do not reuse credentials
                        from other academic portals.
                    </span>
                </div>

                <div class="password-actions">
                    <button type="submit" class="save-btn">▣ Save Password</button>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div class="panel-title-area">
                    <div class="panel-icon">⚙</div>
                    <div>
                        <div class="panel-title">Account Settings</div>
                        <div class="panel-subtitle">Manage your account preferences</div>
                    </div>
                </div>
            </div>

            <div class="settings-grid">
                <div class="setting-item">
                    <div>
                        <strong>Email Notifications</strong>
                        <p>Receive appointment and clinic updates</p>
                    </div>

                    <label class="switch">
                        <input type="checkbox" id="emailNotifications" checked>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="setting-item">
                    <div>
                        <strong>Appointment Alerts</strong>
                        <p>Receive notifications for new bookings</p>
                    </div>

                    <label class="switch">
                        <input type="checkbox" id="appointmentAlerts" checked>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
        </section>
    </section>
</main>

<script>
const profileFields = ["adminName", "adminEmail", "adminPhone", "adminRole"];

window.addEventListener("DOMContentLoaded", function() {
    profileFields.forEach(function(id) {
        const savedValue = localStorage.getItem(id);
        if (savedValue !== null) {
            document.getElementById(id).value = savedValue;
        }
    });

    const emailSetting = localStorage.getItem("emailNotifications");
    if (emailSetting !== null) {
        document.getElementById("emailNotifications").checked = emailSetting === "true";
    }

    const appointmentSetting = localStorage.getItem("appointmentAlerts");
    if (appointmentSetting !== null) {
        document.getElementById("appointmentAlerts").checked = appointmentSetting === "true";
    }
});

let originalProfile = {};

function enableProfileEdit() {
    profileFields.forEach(function(id) {
        const field = document.getElementById(id);
        originalProfile[id] = field.value;
        field.disabled = false;
    });

    document.getElementById("profileActions").style.display = "flex";
    document.getElementById("editProfileBtn").style.display = "none";
}

function cancelProfileEdit() {
    profileFields.forEach(function(id) {
        const field = document.getElementById(id);
        field.value = originalProfile[id];
        field.disabled = true;
    });

    document.getElementById("profileActions").style.display = "none";
    document.getElementById("editProfileBtn").style.display = "block";
}

document.getElementById("profileForm").addEventListener("submit", function(e) {
    e.preventDefault();

    profileFields.forEach(function(id) {
        const field = document.getElementById(id);
        localStorage.setItem(id, field.value);
        field.disabled = true;
    });

    document.getElementById("profileActions").style.display = "none";
    document.getElementById("editProfileBtn").style.display = "block";
    alert("Profile updated successfully!");
});

document.getElementById("emailNotifications").addEventListener("change", function() {
    localStorage.setItem("emailNotifications", this.checked);
});

document.getElementById("appointmentAlerts").addEventListener("change", function() {
    localStorage.setItem("appointmentAlerts", this.checked);
});

function togglePassword(id, button) {
    const input = document.getElementById(id);
    if (input.type === "password") {
        input.type = "text";
        button.textContent = "◎";
    } else {
        input.type = "password";
        button.textContent = "◉";
    }
}

document.getElementById("passwordForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const current = document.getElementById("currentPassword").value;
    const newPass = document.getElementById("newPassword").value;
    const confirm = document.getElementById("confirmPassword").value;

    if (newPass.length < 8) {
        alert("New password must contain at least 8 characters.");
        return;
    }

    if (!/[A-Za-z]/.test(newPass) || !/[0-9]/.test(newPass)) {
        alert("Password must contain letters and numbers.");
        return;
    }

    if (newPass === current) {
        alert("New password must be different from current password.");
        return;
    }

    if (newPass !== confirm) {
        alert("New password and confirmation password do not match.");
        return;
    }

    alert("Password form validated successfully!");
    this.reset();
});
</script>

</body>
</html>