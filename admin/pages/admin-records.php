<?php
session_start();
$currentAdmin = $_SESSION["admin"] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhysioAssist | Patient Records</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f7f5ed;
            color: #172b3a;
        }

        /* SIDEBAR */
        .sidebar {
            width: 210px;
            height: 100vh;
            background: #061d33;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 13px;
            color: white;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 3px 25px;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 6px;
            background: white;
            color: #06233f;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 15px;
            font-weight: bold;
        }

        .logo-text h3 {
            font-size: 12px;
            letter-spacing: .4px;
        }

        .logo-text p {
            color: #f7c842;
            font-size: 9px;
            margin-top: 4px;
        }

        .new-appointment {
            width: 100%;
            padding: 12px 6px;
            border: none;
            border-radius: 6px;
            background: #f7c842;
            color: #06233f;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 25px;
        }

        .nav-links {
            list-style: none;
        }

        .nav-links li {
            margin-bottom: 9px;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 9px;
            color: #aebdca;
            text-decoration: none;
            font-size: 12px;
            border-radius: 5px;
            transition: .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: #18334f;
            color: #f7c842;
        }

        .nav-links a.active {
            border-left: 3px solid #f7c842;
        }

        .nav-icon {
            font-size: 16px;
            width: 18px;
            text-align: center;
        }

        /* MAIN */
        .main {
            margin-left: 210px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            min-height: 68px;
            background: white;
            border-bottom: 1px solid #e9e7df;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            gap: 15px;
        }

        .portal-name {
            font-size: 13px;
            font-weight: bold;
            color: #183044;
            min-width: 125px;
        }

        .top-search {
            width: 240px;
            background: #f5f3eb;
            border-radius: 5px;
            padding: 11px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .top-search input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 11px;
        }

        .top-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .top-links a {
            color: #263746;
            text-decoration: none;
            font-size: 11px;
        }

        .top-icon {
            font-size: 17px;
            cursor: pointer;
        }

        .quick-action {
            background: #061d33;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 13px;
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .admin-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e5d7c4;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #183044;
            font-size: 11px;
            font-weight: bold;
        }

        .admin-info h4 {
            font-size: 11px;
        }

        .admin-info p {
            font-size: 10px;
            color: #7d8790;
            margin-top: 3px;
        }

        /* CONTENT */
        .content {
            padding: 30px 28px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
        }

        .page-header h1 {
            font-size: 27px;
            color: #09243d;
            margin-bottom: 7px;
        }

        .page-header p {
            font-size: 13px;
            color: #77818a;
        }

        .add-record-btn {
            background: #061d33;
            color: white;
            border: none;
            padding: 12px 17px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border: 1px solid #eeeae0;
            border-radius: 8px;
            padding: 17px;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .icon-blue {
            background: #e1ebf3;
            color: #285b7d;
        }

        .icon-yellow {
            background: #fff1bd;
            color: #b58a10;
        }

        .icon-green {
            background: #dcefeb;
            color: #075e58;
        }

        .stat-card p {
            color: #8a9299;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .stat-card h2 {
            font-size: 22px;
            color: #183044;
        }

        /* FILTER BAR */
        .filter-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border: 1px solid #eeeae0;
            border-radius: 8px;
            padding: 13px;
            margin-bottom: 18px;
        }

        .filter-search {
            flex: 1;
            min-width: 150px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f7f5ed;
            border: 1px solid #eeeae0;
            border-radius: 5px;
            padding: 11px;
        }

        .filter-search input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 11px;
        }

        .filter-bar select {
            background: #f7f5ed;
            border: 1px solid #eeeae0;
            border-radius: 5px;
            padding: 11px;
            font-size: 11px;
            color: #354653;
            outline: none;
        }

        .export-btn {
            padding: 11px 13px;
            background: white;
            border: 1px solid #eeeae0;
            border-radius: 5px;
            font-size: 11px;
            cursor: pointer;
        }

        /* RECORD LAYOUT */
        .record-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 290px;
            gap: 16px;
            align-items: start;
        }

        .table-card,
        .detail-card {
            background: white;
            border: 1px solid #eeeae0;
            border-radius: 9px;
            overflow: hidden;
        }

        .table-heading {
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-heading h3 {
            font-size: 14px;
            color: #183044;
        }

        .entries {
            color: #879099;
            font-size: 9px;
            background: #f1f0eb;
            padding: 4px 7px;
            border-radius: 10px;
            margin-left: 5px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead {
            background: #faf9f5;
        }

        th {
            text-align: left;
            padding: 15px 12px;
            color: #65717b;
            font-size: 10px;
            font-weight: bold;
        }

        td {
            padding: 17px 12px;
            border-top: 1px solid #f0eee8;
            font-size: 11px;
            color: #354653;
            vertical-align: middle;
        }

        tbody tr {
            cursor: pointer;
            transition: .2s;
        }

        tbody tr:hover {
            background: #faf8f0;
        }

        tbody tr.selected {
            background: #fff8e3;
            border-left: 3px solid #f7c842;
        }

        .patient-name {
            font-weight: bold;
            color: #263746;
            margin-bottom: 4px;
            font-size: 12px;
        }

        .patient-id {
            font-size: 9px;
            color: #929ba2;
        }

        .service-tag {
            display: inline-block;
            background: #f0f0e9;
            color: #59636a;
            padding: 5px 8px;
            border-radius: 4px;
            font-size: 10px;
        }

        .record-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }

        .active-status {
            background: #d9eee8;
            color: #086356;
        }

        .followup-status {
            background: #fff0b5;
            color: #9b7400;
        }

        .closed-status {
            background: #eeeeea;
            color: #77776e;
        }

        .view-btn {
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #6b7780;
        }

        .empty-message {
            display: none;
            padding: 30px;
            text-align: center;
            font-size: 12px;
            color: #929ba2;
        }

        /* DETAIL PANEL */
        .detail-card {
            position: sticky;
            top: 15px;
        }

        .detail-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 17px;
            border-bottom: 1px solid #eeeae0;
        }

        .detail-heading h3 {
            font-size: 14px;
            color: #183044;
        }

        .detail-body {
            padding: 18px;
        }

        .patient-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 20px;
        }

        .profile-avatar {
            width: 46px;
            height: 46px;
            background: #dce8e5;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 14px;
            font-weight: bold;
            color: #285c58;
        }

        .patient-profile h4 {
            font-size: 13px;
            color: #263746;
            margin-bottom: 5px;
        }

        .patient-profile p {
            font-size: 10px;
            color: #929ba2;
        }

        .detail-section {
            margin-bottom: 17px;
        }

        .detail-section h4 {
            color: #183044;
            font-size: 12px;
            margin-bottom: 10px;
            padding-bottom: 7px;
            border-bottom: 1px solid #eeeae0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .detail-row label {
            font-size: 10px;
            color: #929ba2;
        }

        .detail-row p {
            font-size: 11px;
            color: #354653;
            font-weight: bold;
            text-align: right;
        }

        .notes-box {
            background: #f7f5ed;
            border-radius: 6px;
            padding: 12px;
            margin-top: 12px;
        }

        .notes-box label {
            display: block;
            font-size: 10px;
            color: #929ba2;
            margin-bottom: 7px;
        }

        .notes-box p {
            font-size: 11px;
            line-height: 1.5;
            color: #59636a;
        }

        .detail-actions {
            display: flex;
            gap: 8px;
            margin-top: 18px;
        }

        .detail-actions button {
            flex: 1;
            padding: 11px 6px;
            border: none;
            border-radius: 5px;
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .edit-btn {
            background: #061d33;
            color: white;
        }

        .print-btn {
            background: #e9eee9;
            color: #354653;
        }

        .no-selection {
            padding: 30px 12px;
            text-align: center;
            color: #929ba2;
            font-size: 11px;
            line-height: 1.5;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(4, 20, 35, .55);
            z-index: 200;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-content {
            width: 100%;
            max-width: 520px;
            background: white;
            border-radius: 10px;
            padding: 25px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            font-size: 19px;
            color: #183044;
        }

        .modal-close {
            border: none;
            background: transparent;
            font-size: 23px;
            cursor: pointer;
            color: #7d8790;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 7px;
            color: #354653;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #deded6;
            border-radius: 5px;
            outline: none;
            font-size: 12px;
            background: #fff;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 75px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .form-actions button {
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 11px;
            font-weight: bold;
        }

        .save-btn {
            background: #061d33;
            color: white;
        }

        .cancel-form-btn {
            background: #eeeeea;
            color: #354653;
        }

        @media (max-width: 1100px) {
            .topbar {
                padding: 0 18px;
            }

        @media(max-width: 650px) {
             /* Mobile responsive settings */
            }

            .top-search {
                width: 190px;
            }

            .content {
                padding: 25px 18px;
            }

            .record-layout {
                grid-template-columns: minmax(0, 1fr) 260px;
            }
        }

        @media (max-width: 850px) {
            .record-layout {
                grid-template-columns: 1fr;
            }

            .detail-card {
                position: static;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 65px;
                padding: 12px 7px;
            }

            .main {
                margin-left: 65px;
            }

            .logo {
                justify-content: center;
            }

            .logo-text,
            .nav-text {
                display: none;
            }

            .new-appointment {
                font-size: 0;
            }

            .new-appointment::after {
                content: "+";
                font-size: 18px;
            }

            .nav-links a {
                justify-content: center;
                padding: 11px 4px;
            }

            .topbar {
                padding: 0 12px;
                justify-content: flex-end;
            }

            .portal-name,
            .top-search,
            .admin-info {
                display: none;
            }

            .content {
                padding: 18px 12px;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filter-bar {
                flex-wrap: wrap;
            }

            .filter-search {
                flex-basis: 100%;
            }

            .filter-bar select {
                flex: 1;
            }
        }

        @media print {
            .sidebar,
            .topbar,
            .filter-bar,
            .add-record-btn,
            .detail-actions {
                display: none !important;
            }

            .main {
                margin: 0;
            }

            .content {
                padding: 10px;
            }

            body {
                background: white;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">PA</div>
            <div class="logo-text">
                <h3>PHYSIO ASSIST</h3>
                <p>ADMIN PANEL</p>
            </div>
        </div>

        <button class="new-appointment" onclick="openAddModal()">
            ⊕ New Appointment
        </button>

        <ul class="nav-links">
            <li>
                <a href="admin-dashboard.php">
                    <span class="nav-icon">▦</span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="admin-appointments.php">
                    <span class="nav-icon">▣</span>
                    <span class="nav-text">Appointments</span>
                </a>
            </li>
            <li>
                <a href="admin-records.php" class="active">
                    <span class="nav-icon">▤</span>
                    <span class="nav-text">Patient Records</span>
                </a>
            </li>
            <li>
                <a href="admin-schedule.php">
                    <span class="nav-icon">◷</span>
                    <span class="nav-text">Availability & Notices</span>
                </a>
            </li>
            <li>
                <a href="admin-profile.php">
                    <span class="nav-icon">⚙</span>
                    <span class="nav-text">Profile & Settings</span>
                </a>
            </li>
            <li>
                <a href="admin-login.php">
                    <span class="nav-icon">↪</span>
                    <span class="nav-text">Logout</span>
                </a>
            </li>
        </ul>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="portal-name">
                UTeM Physio Assist<br>Portal
            </div>

            <div class="top-search">
                <span>⌕</span>
                <input type="text" placeholder="Search by student name or ID...">
            </div>

            <span class="top-icon">▣</span>
            <span class="top-icon">♧</span>

            <button class="quick-action" onclick="openAddModal()">
                Quick<br>Action
            </button>

            <div class="admin-info">
                <div class="admin-avatar">AF</div>
                <div>
                    <h4>Admin Farhana</h4>
                    <p>Lead Officer</p>
                </div>
            </div>
        </header>

        <section class="content">
            <div class="page-header">
                <div>
                    <h1>Patient Records</h1>
                    <p>Manage and view student physiotherapy records.</p>
                </div>

                <button class="add-record-btn" onclick="openAddModal()">
                    + Add New Record
                </button>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon icon-blue">▤</div>
                    <div>
                        <p>Total Patient Records</p>
                        <h2 id="totalPatients">4</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green">✓</div>
                    <div>
                        <p>Active Cases</p>
                        <h2 id="activePatients">2</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-yellow">◷</div>
                    <div>
                        <p>Follow-up Required</p>
                        <h2 id="followupPatients">1</h2>
                    </div>
                </div>
            </div>

            <div class="filter-bar">
                <div class="filter-search">
                    <span>⌕</span>
                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Search patient name or student ID..."
                        oninput="filterPatients()"
                    >
                </div>

                <select id="serviceFilter" onchange="filterPatients()">
                    <option value="all">All Services</option>
                    <option value="Lower Back Rehab">Lower Back Rehab</option>
                    <option value="Cervical Traction">Cervical Traction</option>
                    <option value="Knee Rehab">Knee Rehab</option>
                    <option value="Shoulder Rehab">Shoulder Rehab</option>
                </select>

                <select id="statusFilter" onchange="filterPatients()">
                    <option value="all">All Statuses</option>
                    <option value="Active">Active</option>
                    <option value="Follow-up">Follow-up</option>
                    <option value="Closed">Closed</option>
                </select>

                <button class="export-btn" onclick="exportCSV()">
                    ⇩ Export CSV
                </button>
            </div>

            <div class="record-layout">
                <div class="table-card">
                    <div class="table-heading">
                        <h3>
                            Student Patient Records
                            <span class="entries" id="entryCount">4 entries</span>
                        </h3>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>STUDENT ID</th>
                                    <th>PATIENT NAME</th>
                                    <th>LAST SERVICE</th>
                                    <th>LAST VISIT</th>
                                    <th>STATUS</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>

                            <tbody id="patientBody">
                                <tr class="selected"
                                    data-id="B0212110412"
                                    data-name="Khairul Anuar"
                                    data-course="Computer Science"
                                    data-faculty="FKM"
                                    data-contact="012-8839201"
                                    data-service="Lower Back Rehab"
                                    data-visit="24 Oct 2024"
                                    data-status="Active"
                                    data-condition="Lower back discomfort"
                                    data-treatment="Physiotherapy assessment and rehabilitation session."
                                    data-notes="Student attended the scheduled physiotherapy session. Follow-up assessment may be required."
                                    onclick="selectPatient(this)">
                                    <td>B0212110412</td>
                                    <td>
                                        <div class="patient-name">Khairul Anuar</div>
                                        <div class="patient-id">FKM</div>
                                    </td>
                                    <td><span class="service-tag">Lower Back Rehab</span></td>
                                    <td>24 Oct 2024</td>
                                    <td><span class="record-status active-status">Active</span></td>
                                    <td><button class="view-btn" type="button">◉</button></td>
                                </tr>

                                <tr
                                    data-id="B0212110244"
                                    data-name="Nurul Syuhada"
                                    data-course="Mechanical Engineering"
                                    data-faculty="FTK"
                                    data-contact="017-2345678"
                                    data-service="Cervical Traction"
                                    data-visit="24 Oct 2024"
                                    data-status="Follow-up"
                                    data-condition="Neck discomfort"
                                    data-treatment="Cervical physiotherapy session."
                                    data-notes="Follow-up appointment recommended according to the sample record."
                                    onclick="selectPatient(this)">
                                    <td>B0212110244</td>
                                    <td>
                                        <div class="patient-name">Nurul Syuhada</div>
                                        <div class="patient-id">FTK</div>
                                    </td>
                                    <td><span class="service-tag">Cervical Traction</span></td>
                                    <td>24 Oct 2024</td>
                                    <td><span class="record-status followup-status">Follow-up</span></td>
                                    <td><button class="view-btn" type="button">◉</button></td>
                                </tr>

                                <tr
                                    data-id="B0312210118"
                                    data-name="Ahmad Munir"
                                    data-course="Electrical Engineering"
                                    data-faculty="FKE"
                                    data-contact="019-1234567"
                                    data-service="Knee Rehab"
                                    data-visit="23 Oct 2024"
                                    data-status="Active"
                                    data-condition="Knee discomfort"
                                    data-treatment="Knee rehabilitation session."
                                    data-notes="Patient record is active in this demonstration."
                                    onclick="selectPatient(this)">
                                    <td>B0312210118</td>
                                    <td>
                                        <div class="patient-name">Ahmad Munir</div>
                                        <div class="patient-id">FKE</div>
                                    </td>
                                    <td><span class="service-tag">Knee Rehab</span></td>
                                    <td>23 Oct 2024</td>
                                    <td><span class="record-status active-status">Active</span></td>
                                    <td><button class="view-btn" type="button">◉</button></td>
                                </tr>

                                <tr
                                    data-id="B0212210552"
                                    data-name="Tan Wei Cheng"
                                    data-course="Civil Engineering"
                                    data-faculty="FTK"
                                    data-contact="012-4567890"
                                    data-service="Shoulder Rehab"
                                    data-visit="20 Oct 2024"
                                    data-status="Closed"
                                    data-condition="Shoulder discomfort"
                                    data-treatment="Shoulder rehabilitation session."
                                    data-notes="Sample record marked as closed."
                                    onclick="selectPatient(this)">
                                    <td>B0212210552</td>
                                    <td>
                                        <div class="patient-name">Tan Wei Cheng</div>
                                        <div class="patient-id">FTK</div>
                                    </td>
                                    <td><span class="service-tag">Shoulder Rehab</span></td>
                                    <td>20 Oct 2024</td>
                                    <td><span class="record-status closed-status">Closed</span></td>
                                    <td><button class="view-btn" type="button">◉</button></td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="empty-message" id="emptyMessage">
                            No patient records found.
                        </div>
                    </div>
                </div>

                <aside class="detail-card">
                    <div class="detail-heading">
                        <h3>♧ Patient Details</h3>
                    </div>

                    <div class="detail-body" id="detailBody">
                        <div class="patient-profile">
                            <div class="profile-avatar" id="detailAvatar">KA</div>
                            <div>
                                <h4 id="detailName">Khairul Anuar</h4>
                                <p id="detailID">B0212110412</p>
                            </div>
                        </div>

                        <div class="detail-section">
                            <h4>Personal Information</h4>
                            <div class="detail-row">
                                <label>Faculty</label>
                                <p id="detailFaculty">FKM</p>
                            </div>
                            <div class="detail-row">
                                <label>Course</label>
                                <p id="detailCourse">Computer Science</p>
                            </div>
                            <div class="detail-row">
                                <label>Contact</label>
                                <p id="detailContact">012-8839201</p>
                            </div>
                        </div>

                        <div class="detail-section">
                            <h4>Medical Record</h4>
                            <div class="detail-row">
                                <label>Last Service</label>
                                <p id="detailService">Lower Back Rehab</p>
                            </div>
                            <div class="detail-row">
                                <label>Last Visit</label>
                                <p id="detailVisit">24 Oct 2024</p>
                            </div>
                            <div class="detail-row">
                                <label>Record Status</label>
                                <p id="detailStatus">Active</p>
                            </div>

                            <div class="notes-box">
                                <label>CONDITION / COMPLAINT</label>
                                <p id="detailCondition">Lower back discomfort</p>
                            </div>

                            <div class="notes-box">
                                <label>TREATMENT</label>
                                <p id="detailTreatment">
                                    Physiotherapy assessment and rehabilitation session.
                                </p>
                            </div>

                            <div class="notes-box">
                                <label>THERAPIST NOTES</label>
                                <p id="detailNotes">
                                    Student attended the scheduled physiotherapy session.
                                </p>
                            </div>
                        </div>

                        <div class="detail-actions">
                            <button class="edit-btn" type="button" onclick="editPatient()">Edit Record</button>
                            <button class="print-btn" type="button" onclick="window.print()">Print</button>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>

    <div class="modal" id="recordModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add Patient Record</h2>
                <button class="modal-close" type="button" onclick="closeModal()">×</button>
            </div>

            <form id="recordForm">
                <div class="form-group">
                    <label>Student ID</label>
                    <input type="text" id="formID" required>
                </div>

                <div class="form-group">
                    <label>Patient Name</label>
                    <input type="text" id="formName" required>
                </div>

                <div class="form-group">
                    <label>Faculty</label>
                    <input type="text" id="formFaculty" required>
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <input type="text" id="formCourse" required>
                </div>

                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" id="formContact" required>
                </div>

                <div class="form-group">
                    <label>Last Service</label>
                    <select id="formService" required>
                        <option value="">Select Service</option>
                        <option value="Lower Back Rehab">Lower Back Rehab</option>
                        <option value="Cervical Traction">Cervical Traction</option>
                        <option value="Knee Rehab">Knee Rehab</option>
                        <option value="Shoulder Rehab">Shoulder Rehab</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Last Visit</label>
                    <input type="date" id="formVisit" required>
                </div>

                <div class="form-group">
                    <label>Record Status</label>
                    <select id="formStatus" required>
                        <option value="Active">Active</option>
                        <option value="Follow-up">Follow-up</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Condition / Complaint</label>
                    <textarea id="formCondition" required></textarea>
                </div>

                <div class="form-group">
                    <label>Treatment</label>
                    <textarea id="formTreatment" required></textarea>
                </div>

                <div class="form-group">
                    <label>Therapist Notes</label>
                    <textarea id="formNotes"></textarea>
                </div>

                <div class="form-actions">
                    <button type="button" class="cancel-form-btn" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="save-btn">Save Record</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let selectedRow = document.querySelector("#patientBody tr.selected");
        let editingRow = null;

        function selectPatient(row) {
            if (!row || row.style.display === "none") {
                return;
            }

            document.querySelectorAll("#patientBody tr").forEach(item => {
                item.classList.remove("selected");
            });

            row.classList.add("selected");
            selectedRow = row;

            const data = row.dataset;
            const initials = data.name
                .split(" ")
                .map(word => word[0])
                .join("")
                .substring(0, 2)
                .toUpperCase();

            document.getElementById("detailAvatar").textContent = initials;
            document.getElementById("detailName").textContent = data.name;
            document.getElementById("detailID").textContent = data.id;
            document.getElementById("detailFaculty").textContent = data.faculty;
            document.getElementById("detailCourse").textContent = data.course;
            document.getElementById("detailContact").textContent = data.contact;
            document.getElementById("detailService").textContent = data.service;
            document.getElementById("detailVisit").textContent = data.visit;
            document.getElementById("detailStatus").textContent = data.status;
            document.getElementById("detailCondition").textContent = data.condition;
            document.getElementById("detailTreatment").textContent = data.treatment;
            document.getElementById("detailNotes").textContent = data.notes;
        }

        function filterPatients() {
            const search = document.getElementById("searchInput").value.toLowerCase();
            const service = document.getElementById("serviceFilter").value;
            const status = document.getElementById("statusFilter").value;
            const rows = document.querySelectorAll("#patientBody tr");

            let visibleCount = 0;

            rows.forEach(row => {
                const name = row.dataset.name.toLowerCase();
                const id = row.dataset.id.toLowerCase();
                const matchSearch = name.includes(search) || id.includes(search);
                const matchService = service === "all" || row.dataset.service === service;
                const matchStatus = status === "all" || row.dataset.status === status;

                if (matchSearch && matchService && matchStatus) {
                    row.style.display = "";
                    visibleCount++;
                } else {
                    row.style.display = "none";
                }
            });

            document.getElementById("entryCount").textContent = visibleCount + " entries";
            document.getElementById("emptyMessage").style.display = visibleCount === 0 ? "block" : "none";

            if (selectedRow && selectedRow.style.display === "none") {
                clearDetails();
            }
        }

        function updateStatistics() {
            const rows = document.querySelectorAll("#patientBody tr");
            let total = 0;
            let active = 0;
            let followup = 0;

            rows.forEach(row => {
                total++;
                if (row.dataset.status === "Active") active++;
                if (row.dataset.status === "Follow-up") followup++;
            });

            document.getElementById("totalPatients").textContent = total;
            document.getElementById("activePatients").textContent = active;
            document.getElementById("followupPatients").textContent = followup;
        }

        function clearDetails() {
            selectedRow = null;
            document.querySelectorAll("#patientBody tr").forEach(row => {
                row.classList.remove("selected");
            });
            document.getElementById("detailBody").innerHTML =
                '<div class="no-selection">Select a patient record from the table to view details.</div>';
        }

        function openAddModal() {
            editingRow = null;
            document.getElementById("recordForm").reset();
            document.getElementById("modalTitle").textContent = "Add Patient Record";
            document.getElementById("recordModal").style.display = "flex";
        }

        function editPatient() {
            if (!selectedRow) {
                alert("Please select a patient record first.");
                return;
            }

            editingRow = selectedRow;
            const data = selectedRow.dataset;

            document.getElementById("modalTitle").textContent = "Edit Patient Record";
            document.getElementById("formID").value = data.id;
            document.getElementById("formName").value = data.name;
            document.getElementById("formFaculty").value = data.faculty;
            document.getElementById("formCourse").value = data.course;
            document.getElementById("formContact").value = data.contact;
            document.getElementById("formService").value = data.service;
            document.getElementById("formVisit").value = convertDate(data.visit);
            document.getElementById("formStatus").value = data.status;
            document.getElementById("formCondition").value = data.condition;
            document.getElementById("formTreatment").value = data.treatment;
            document.getElementById("formNotes").value = data.notes;

            document.getElementById("recordModal").style.display = "flex";
        }

        function convertDate(dateText) {
            const months = {
                Jan: "01", Feb: "02", Mar: "03",
                Apr: "04", May: "05", Jun: "06",
                Jul: "07", Aug: "08", Sep: "09",
                Oct: "10", Nov: "11", Dec: "12"
            };

            const parts = dateText.split(" ");
            if (parts.length !== 3) return "";

            return parts[2] + "-" + months[parts[1]] + "-" + parts[0].padStart(2, "0");
        }

        function formatDate(dateValue) {
            if (!dateValue) return "";
            const date = new Date(dateValue + "T00:00:00");
            return date.toLocaleDateString("en-GB", {
                day: "2-digit",
                month: "short",
                year: "numeric"
            });
        }

        function closeModal() {
            document.getElementById("recordModal").style.display = "none";
        }

        document.getElementById("recordForm").addEventListener("submit", function(event) {
            event.preventDefault();

            const data = {
                id: document.getElementById("formID").value.trim(),
                name: document.getElementById("formName").value.trim(),
                faculty: document.getElementById("formFaculty").value.trim(),
                course: document.getElementById("formCourse").value.trim(),
                contact: document.getElementById("formContact").value.trim(),
                service: document.getElementById("formService").value,
                visit: formatDate(document.getElementById("formVisit").value),
                status: document.getElementById("formStatus").value,
                condition: document.getElementById("formCondition").value.trim(),
                treatment: document.getElementById("formTreatment").value.trim(),
                notes: document.getElementById("formNotes").value.trim()
            };

            if (editingRow) {
                updatePatientRow(editingRow, data);
            } else {
                const existing = Array.from(document.querySelectorAll("#patientBody tr"))
                    .some(row => row.dataset.id === data.id);

                if (existing) {
                    alert("This student ID already exists.");
                    return;
                }

                addPatientRow(data);
            }

            closeModal();
            updateStatistics();
            filterPatients();

            if (editingRow) {
                selectPatient(editingRow);
            }
        });

        function addPatientRow(data) {
            const row = document.createElement("tr");
            updateRowData(row, data);
            document.getElementById("patientBody").appendChild(row);
            selectPatient(row);
        }

        function updatePatientRow(row, data) {
            updateRowData(row, data);
            selectPatient(row);
        }

        function updateRowData(row, data) {
            row.dataset.id = data.id;
            row.dataset.name = data.name;
            row.dataset.faculty = data.faculty;
            row.dataset.course = data.course;
            row.dataset.contact = data.contact;
            row.dataset.service = data.service;
            row.dataset.visit = data.visit;
            row.dataset.status = data.status;
            row.dataset.condition = data.condition;
            row.dataset.treatment = data.treatment;
            row.dataset.notes = data.notes;

            const statusClass = {
                "Active": "active-status",
                "Follow-up": "followup-status",
                "Closed": "closed-status"
            }[data.status];

            row.innerHTML = `
                <td>${escapeHTML(data.id)}</td>
                <td>
                    <div class="patient-name">${escapeHTML(data.name)}</div>
                    <div class="patient-id">${escapeHTML(data.faculty)}</div>
                </td>
                <td><span class="service-tag">${escapeHTML(data.service)}</span></td>
                <td>${escapeHTML(data.visit)}</td>
                <td><span class="record-status ${statusClass}">${escapeHTML(data.status)}</span></td>
                <td><button class="view-btn" type="button">◉</button></td>
            `;

            row.onclick = function() {
                selectPatient(row);
            };
        }

        function escapeHTML(value) {
            return String(value).replace(/[&<>"']/g, function(character) {
                return {
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;"
                }[character];
            });
        }

        function exportCSV() {
            const rows = document.querySelectorAll("#patientBody tr");
            let csv = "Student ID,Patient Name,Faculty,Course,Contact,Service,Last Visit,Status,Condition,Treatment,Notes\n";

            rows.forEach(row => {
                if (row.style.display === "none") return;

                const d = row.dataset;
                const values = [
                    d.id, d.name, d.faculty, d.course, d.contact,
                    d.service, d.visit, d.status, d.condition, d.treatment, d.notes
                ];

                csv += values.map(value => '"' + String(value).replace(/"/g, '""') + '"').join(",") + "\n";
            });

            const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
            const link = document.createElement("a");
            const url = URL.createObjectURL(blob);

            link.href = url;
            link.download = "PhysioAssist_Patient_Records.csv";
            link.click();

            URL.revokeObjectURL(url);
        }

        updateStatistics();
        if (selectedRow) {
            selectPatient(selectedRow);
        }
    </script>

</body>
</html>