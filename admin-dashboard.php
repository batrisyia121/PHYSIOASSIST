<?php
session_start();
$currentAdmin = $_SESSION["admin"] ?? "Admin";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhysioAssist | Admin Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #172033;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #06233f;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 30px;
        }

        .logo-box {
            width: 42px;
            height: 42px;
            background: #f7c842;
            color: #06233f;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .logo h2 {
            font-size: 16px;
            letter-spacing: 1px;
        }

        .logo p {
            font-size: 11px;
            color: #9fb1c3;
            margin-top: 3px;
        }

        .nav-title {
            font-size: 10px;
            color: #8095a9;
            letter-spacing: 1px;
            padding: 0 12px 10px;
            text-transform: uppercase;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-menu li {
            margin-bottom: 5px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 12px;
            border-radius: 7px;
            color: #c9d5e0;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .nav-menu a:hover {
            background: rgba(255,255,255,0.08);
            color: white;
        }

        .nav-menu a.active {
            background: #f7c842;
            color: #172033;
            font-weight: bold;
        }

        .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 15px;
        }

        .admin-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #dce7f0;
            color: #06233f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .admin-mini strong {
            font-size: 12px;
        }

        .admin-mini p {
            font-size: 10px;
            color: #91a4b7;
            margin-top: 3px;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px 35px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title h1 {
            font-size: 27px;
            margin-bottom: 6px;
        }

        .page-title p {
            color: #718096;
            font-size: 13px;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .notification {
            position: relative;
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .notification-dot {
            position: absolute;
            width: 8px;
            height: 8px;
            background: #e05252;
            border-radius: 50%;
            top: 8px;
            right: 8px;
        }

        .date {
            color: #718096;
            font-size: 12px;
        }

        /* STAT CARDS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            border: 1px solid #edf0f4;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            color: #718096;
            font-size: 12px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #edf3f8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .stat-card h2 {
            font-size: 27px;
            margin-top: 15px;
        }

        .stat-change {
            margin-top: 7px;
            font-size: 11px;
            color: #5b8a67;
        }

        /* CONTENT GRID */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            border: 1px solid #edf0f4;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 22px;
            border-bottom: 1px solid #edf0f4;
        }

        .card-header h2 {
            font-size: 16px;
        }

        .view-all {
            color: #315f87;
            font-size: 11px;
            text-decoration: none;
            font-weight: bold;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 13px 20px;
            font-size: 10px;
            color: #718096;
            text-transform: uppercase;
            background: #fafbfc;
        }

        td {
            padding: 15px 20px;
            font-size: 12px;
            border-top: 1px solid #f0f2f5;
        }

        .student {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e5edf4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
            color: #315f87;
        }

        .student-name {
            font-weight: bold;
            color: #26384b;
        }

        .student-id {
            color: #8a96a3;
            font-size: 10px;
            margin-top: 3px;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: bold;
        }

        .confirmed {
            background: #e5f4e9;
            color: #438054;
        }

        .pending {
            background: #fff4d2;
            color: #947421;
        }

        .quick-actions {
            padding: 20px;
        }

        .action {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px;
            border: 1px solid #edf0f4;
            border-radius: 8px;
            margin-bottom: 10px;
            text-decoration: none;
            color: #26384b;
            transition: 0.2s;
        }

        .action:hover {
            background: #f7f9fb;
            border-color: #dce3ea;
        }

        .action-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #edf3f8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action strong {
            font-size: 12px;
        }

        .action p {
            font-size: 10px;
            color: #8793a0;
            margin-top: 3px;
        }

        .announcement {
            padding: 18px 20px;
        }

        .announcement-item {
            padding-bottom: 15px;
            margin-bottom: 15px;
            border-bottom: 1px solid #edf0f4;
        }

        .announcement-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .announcement-item h3 {
            font-size: 12px;
            margin-bottom: 6px;
        }

        .announcement-item p {
            font-size: 10px;
            color: #718096;
            line-height: 1.5;
        }

        .announcement-date {
            font-size: 9px;
            color: #9aa5b1;
            margin-top: 7px;
        }

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

        @media(max-width: 650px) {
                 /* Mobile responsive settings */
             }

            .main {
                margin-left: 0;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .top-bar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div>
            <div class="logo">
                <div class="logo-box">PA</div>
                <div>
                    <h2>PHYSIO ASSIST</h2>
                    <p>Admin Panel</p>
                </div>
            </div>

            <div class="nav-title">Main Menu</div>
            <ul class="nav-menu">
                <li>
                    <a href="admin-dashboard.php" class="active">
                        <span class="nav-icon">🏠</span>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="admin-appointments.php">
                        <span class="nav-icon">📅</span>
                        Appointments
                    </a>
                </li>
                <li>
                    <a href="admin-records.php">
                        <span class="nav-icon">👤</span>
                        Student Records
                    </a>
                </li>
                <li>
                    <a href="admin-schedule.php">
                        <span class="nav-icon">🕐</span>
                        Schedule & Availability
                    </a>
                </li>
                <li>
                    <a href="admin-services.php">
                        <span class="nav-icon">🏥</span>
                        Services
                    </a>
                </li>
                <li>
                    <a href="admin-announcements.php">
                        <span class="nav-icon">📢</span>
                        Announcements
                    </a>
                </li>
            </ul>

            <div class="nav-title" style="margin-top:25px;">Account</div>
            <ul class="nav-menu">
                <li>
                    <a href="admin-profile.php">
                        <span class="nav-icon">⚙️</span>
                        Profile & Settings
                    </a>
                </li>
                <li>
                    <a href="admin-login.php">
                        <span class="nav-icon">🚪</span>
                        Logout
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-bottom">
            <div class="admin-mini">
                <div class="admin-avatar">AD</div>
                <div>
                    <strong><?php echo htmlspecialchars($currentAdmin); ?></strong>
                    <p>Clinic Staff</p>
                </div>
            </div>
        </div>
    </aside>

    <main class="main">
        <div class="top-bar">
            <div class="page-title">
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($currentAdmin); ?>. Here's what's happening today.</p>
            </div>

            <div class="top-right">
                <span class="date"><?php echo date("d F Y"); ?></span>
                <div class="notification">
                    🔔
                    <span class="notification-dot"></span>
                </div>
            </div>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Appointments</span>
                    <div class="stat-icon">📅</div>
                </div>
                <h2>128</h2>
                <div class="stat-change">↑ 8% from last month</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Pending Appointments</span>
                    <div class="stat-icon">⏳</div>
                </div>
                <h2>12</h2>
                <div class="stat-change">Requires attention</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Today's Appointments</span>
                    <div class="stat-icon">🗓️</div>
                </div>
                <h2>8</h2>
                <div class="stat-change">3 remaining today</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Students</span>
                    <div class="stat-icon">👥</div>
                </div>
                <h2>256</h2>
                <div class="stat-change">↑ 12 new students</div>
            </div>
        </div>

        <div class="content-grid">
            <div class="card">
                <div class="card-header">
                    <h2>Today's Appointments</h2>
                    <a href="admin-appointments.php" class="view-all">View All</a>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Time</th>
                                <th>Service</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="student">
                                        <div class="student-avatar">AM</div>
                                        <div>
                                            <div class="student-name">Aiman</div>
                                            <div class="student-id">Student ID: S001</div>
                                        </div>
                                    </div>
                                </td>
                                <td>9:00 AM</td>
                                <td>Physiotherapy</td>
                                <td><span class="status confirmed">Confirmed</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="student">
                                        <div class="student-avatar">NS</div>
                                        <div>
                                            <div class="student-name">Nur Syafiqah</div>
                                            <div class="student-id">Student ID: S002</div>
                                        </div>
                                    </div>
                                </td>
                                <td>10:00 AM</td>
                                <td>Rehabilitation</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="student">
                                        <div class="student-avatar">MH</div>
                                        <div>
                                            <div class="student-name">Muhammad Hafiz</div>
                                            <div class="student-id">Student ID: S003</div>
                                        </div>
                                    </div>
                                </td>
                                <td>11:00 AM</td>
                                <td>Sports Injury</td>
                                <td><span class="status confirmed">Confirmed</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="student">
                                        <div class="student-avatar">FN</div>
                                        <div>
                                            <div class="student-name">Farah Nadia</div>
                                            <div class="student-id">Student ID: S004</div>
                                        </div>
                                    </div>
                                </td>
                                <td>2:00 PM</td>
                                <td>Pain Management</td>
                                <td><span class="status confirmed">Confirmed</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Quick Actions</h2>
                </div>

                <div class="quick-actions">
                    <a href="admin-appointments.php" class="action">
                        <div class="action-icon">📅</div>
                        <div>
                            <strong>Manage Appointments</strong>
                            <p>Review booking requests</p>
                        </div>
                    </a>

                    <a href="admin-records.php" class="action">
                        <div class="action-icon">👤</div>
                        <div>
                            <strong>Student Records</strong>
                            <p>View student information</p>
                        </div>
                    </a>

                    <a href="admin-schedule.php" class="action">
                        <div class="action-icon">🕐</div>
                        <div>
                            <strong>Manage Schedule</strong>
                            <p>Add available time slots</p>
                        </div>
                    </a>

                    <a href="admin-announcements.php" class="action">
                        <div class="action-icon">📢</div>
                        <div>
                            <strong>New Announcement</strong>
                            <p>Publish clinic updates</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:20px;">
            <div class="card-header">
                <h2>Recent Announcements</h2>
                <a href="admin-announcements.php" class="view-all">Manage Announcements</a>
            </div>

            <div class="announcement">
                <div class="announcement-item">
                    <h3>Clinic Operating Hours Update</h3>
                    <p>Please take note of the updated physiotherapy clinic operating hours.</p>
                    <div class="announcement-date">01 December 2026</div>
                </div>

                <div class="announcement-item">
                    <h3>Appointment Reminder</h3>
                    <p>Students are reminded to attend their scheduled physiotherapy appointments on time.</p>
                    <div class="announcement-date">28 November 2026</div>
                </div>

                <div class="announcement-item">
                    <h3>Physiotherapy Service Information</h3>
                    <p>Updated information regarding available physiotherapy services is now available.</p>
                    <div class="announcement-date">25 November 2026</div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>