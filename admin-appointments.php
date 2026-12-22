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

:root {
    --navy: #102a46;
    --yellow: #ffd34f;
    --cream: #f4f2e8;
    --line: #e8e5da;
    --teal: #438e8d;
}

body {
    background: var(--cream);
    color: #243344;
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
    border-radius: 6px;
    background: white;
    color: var(--navy);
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
    background: var(--yellow);
    border: none;
    padding: 12px;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    margin-bottom: 25px;
}

.nav a {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    color: #b9c5d0;
    padding: 12px 10px;
    border-radius: 6px;
    font-size: 11px;
    margin-bottom: 5px;
}

.nav a:hover,
.nav a.active {
    background: #061b31;
    color: var(--yellow);
}

.nav a.active {
    border-left: 3px solid var(--yellow);
}

/* MAIN CONTENT */
.main {
    margin-left: 200px;
    min-height: 100vh;
}

/* TOP BAR */
.topbar {
    height: 60px;
    background: white;
    border-bottom: 1px solid var(--line);
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 0 25px;
}

.search-box {
    width: 300px;
    background: #f5f3eb;
    border: 1px solid #e9e5d9;
    border-radius: 6px;
    padding: 9px 12px;
}

.search-box input {
    border: none;
    outline: none;
    background: transparent;
    width: 90%;
}

.switch {
    margin-left: auto;
    padding: 9px 12px;
    background: #f7f5ee;
    border: 1px solid var(--line);
    border-radius: 5px;
    cursor: pointer;
}

.doctor {
    display: flex;
    align-items: center;
    gap: 8px;
    border-left: 1px solid #eee;
    padding-left: 15px;
}

.doctor-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #dce8f1;
    display: grid;
    place-items: center;
    color: var(--navy);
    font-weight: bold;
}

.doctor strong {
    font-size: 10px;
}

.doctor small {
    display: block;
    color: gray;
    font-size: 9px;
    margin-top: 3px;
}

/* PAGE */
.content {
    padding: 25px;
    max-width: 1600px;
    margin: auto;
}

.patient-banner {
    background: white;
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 20px;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 15px;
    align-items: center;
    margin-bottom: 20px;
}

.patient-main {
    display: flex;
    align-items: center;
    gap: 12px;
}

.patient-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: var(--navy);
    color: var(--yellow);
    display: grid;
    place-items: center;
    font-weight: bold;
}

.patient-name {
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 5px;
}

.patient-name span {
    background: #e7edf1;
    padding: 4px 7px;
    border-radius: 4px;
    font-size: 9px;
}

.patient-meta {
    font-size: 10px;
    color: gray;
}

.info-label {
    font-size: 9px;
    color: gray;
    font-weight: bold;
    margin-bottom: 5px;
}

.info-value {
    font-size: 11px;
    font-weight: bold;
}

.status {
    color: #39857d;
}

.two-col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.panel {
    background: white;
    border: 1px solid var(--line);
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 20px;
}

.panel-head {
    min-height: 55px;
    padding: 12px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #f0eee7;
}

.panel-title {
    font-size: 13px;
    font-weight: bold;
}

.date-label {
    font-size: 9px;
    background: #f2f0e9;
    padding: 6px 9px;
    border-radius: 4px;
}

.assessment-body {
    padding: 18px;
}

.field-label {
    font-size: 9px;
    font-weight: bold;
    color: #69737b;
    margin-bottom: 8px;
}

.complaint {
    background: #f7f5eb;
    padding: 12px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: bold;
    margin-bottom: 15px;
}

.assess-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 15px;
}

.mini-field {
    background: #f7f5eb;
    padding: 12px;
    border-radius: 5px;
    text-align: center;
    font-size: 11px;
    font-weight: bold;
}

.mini-field.yellow {
    background: #fff3c5;
    color: #876b15;
}

.scale {
    display: flex;
    gap: 4px;
    margin: 10px 0 18px;
}

.scale span {
    height: 9px;
    flex: 1;
    background: #d3d4d1;
    border-radius: 2px;
}

.scale span:nth-child(-n+3) {
    background: #c9e0d9;
}

.scale span:nth-child(n+4):nth-child(-n+7) {
    background: #f4d76c;
}

.notes {
    background: #f7f5eb;
    padding: 12px;
    border-radius: 5px;
    font-size: 10px;
    line-height: 1.6;
}

.panel-foot {
    padding: 12px 18px;
    border-top: 1px solid #f0eee7;
    display: flex;
    justify-content: space-between;
    color: #92999e;
    font-size: 9px;
}

.pain-body {
    padding: 18px;
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 15px;
    align-items: center;
}

.body-map {
    min-height: 220px;
    background: #f7f5eb;
    border-radius: 8px;
    display: flex;
    justify-content: space-evenly;
    align-items: center;
    padding: 12px;
}

.body-figure {
    text-align: center;
    font-size: 10px;
    color: #59636a;
    flex: 1;
}

.body-figure svg {
    height: 165px;
    width: 100%;
    max-width: 110px;
    display: block;
    margin: 8px auto 0;
}

.body-figure svg * {
    stroke: #c9c9bf;
    stroke-width: 1.3;
    fill: none;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.hotspot {
    fill: #f4cc4e !important;
    stroke: #263a4b !important;
    stroke-width: 2 !important;
}

.pain-details {
    font-size: 10px;
    line-height: 1.6;
}

.pain-details .field-label {
    margin: 12px 0 5px;
}

.pain-details p {
    background: #f7f5eb;
    padding: 10px;
    border-radius: 5px;
}

.table-wrap {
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
    padding: 14px;
    font-size: 9px;
    color: #58636c;
}

td {
    padding: 15px 14px;
    border-top: 1px solid #efede6;
    font-size: 10px;
    color: #46525d;
    line-height: 1.5;
}

td strong {
    color: #283848;
    font-size: 11px;
}

.pill {
    display: inline-block;
    padding: 5px 8px;
    border-radius: 4px;
    font-size: 9px;
    font-weight: bold;
}

.blue {
    background: #e3edf1;
    color: #436b7c;
}

.green {
    background: #e1f1e9;
    color: #357b5c;
}

.sand {
    background: #f0eee3;
    color: #77704e;
}

.action-btn {
    border: 1px solid #e6e3da;
    background: white;
    border-radius: 4px;
    padding: 6px 8px;
    cursor: pointer;
    margin-right: 4px;
}

.add-record {
    background: var(--yellow);
    border: none;
    border-radius: 5px;
    padding: 9px 13px;
    font-size: 10px;
    font-weight: bold;
    cursor: pointer;
}

.add-med {
    background: var(--teal);
    color: white;
    border: none;
    border-radius: 5px;
    padding: 9px 13px;
    font-size: 10px;
    font-weight: bold;
    cursor: pointer;
}

.muted {
    color: #8b949b;
    font-size: 9px;
}

.med-name {
    font-weight: bold;
    color: #334352;
    font-size: 11px;
}

.med-sub {
    font-size: 9px;
    color: #8b949b;
    margin-top: 3px;
}

.med-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #53a49b;
    margin-right: 7px;
}

.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: #071d34a8;
    z-index: 10;
    align-items: center;
    justify-content: center;
    padding: 15px;
}

.modal-box {
    width: min(550px, 100%);
    background: white;
    border-radius: 8px;
    padding: 22px;
}

.modal-top {
    display: flex;
    justify-content: space-between;
    margin-bottom: 18px;
}

.modal-top h2 {
    font-size: 17px;
}

.close {
    border: none;
    background: none;
    font-size: 23px;
    cursor: pointer;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.form-group label {
    display: block;
    font-size: 10px;
    font-weight: bold;
    margin-bottom: 6px;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #e1ded5;
    border-radius: 5px;
    font-size: 11px;
}

.form-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 18px;
}

.form-buttons button {
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

.cancel {
    background: #efeee8;
}

.save {
    background: var(--navy);
    color: white;
}

@media(max-width: 1000px) {
    .patient-banner {
        grid-template-columns: 1fr 1fr;
    }

    .two-col {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 650px) {
    .sidebar {
        width: 65px;
        padding: 12px 5px;
    }

@media(max-width: 650px) {
    /* Mobile responsive settings */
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
        padding: 12px;
    }

    .topbar {
        padding: 0 10px;
    }

    .search-box {
        width: 40%;
    }

    .doctor div:last-child {
        display: none;
    }

    .patient-banner {
        grid-template-columns: 1fr 1fr;
    }

    .patient-main {
        grid-column: 1 / -1;
    }

    .pain-body {
        grid-template-columns: 1fr;
    }

    .form-grid {
        grid-template-columns: 1fr;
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

    <button class="new-btn" onclick="openModal('appointment')">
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

        <a class="active" href="admin-records.php">
            <span>▤</span>
            <span>Patient Records</span>
        </a>

        <a href="admin-schedule.php">
            <span>◷</span>
            <span>Availability & Notices</span>
        </a>

        <a href="admin-profile.php">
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
        <div class="search-box">
            ⌕
            <input type="text" id="globalSearch" placeholder="Search patient..." value="B032110045">
        </div>

        <button class="switch" type="button">
            ↔ Quick Switch: Ahmad Daniel ▾
        </button>

        <span>♧</span>
        <span>▢</span>

        <div class="doctor">
            <div class="doctor-avatar">D</div>
            <div>
                <strong>Dr. Nor Faridah</strong>
                <small>Senior Physiotherapist</small>
            </div>
        </div>
    </header>

    <section class="content">
        <section class="patient-banner">
            <div class="patient-main">
                <div class="patient-avatar">AD</div>
                <div>
                    <div class="patient-name">
                        Ahmad Daniel bin Razak
                        <span>FTMK</span>
                    </div>
                    <div class="patient-meta">
                        Matric: B032110045 • Year 3 (Software Eng)
                    </div>
                </div>
            </div>

            <div>
                <div class="info-label">FACULTY</div>
                <div class="info-value">Computing (FTMK)</div>
            </div>

            <div>
                <div class="info-label">PHONE</div>
                <div class="info-value">+60 17-643 9921</div>
            </div>

            <div>
                <div class="info-label">STATUS</div>
                <div class="info-value status">● Session 3 of 6</div>
            </div>
        </section>

        <div class="two-col">
            <section class="panel">
                <div class="panel-head">
                    <div class="panel-title">♧ Clinical Assessment</div>
                    <span class="date-label">24 Oct 2024</span>
                </div>

                <div class="assessment-body">
                    <div class="field-label">COMPLAINT</div>
                    <div class="complaint">Cervical & Upper Shoulder Stiffness</div>

                    <div class="assess-grid">
                        <div>
                            <div class="field-label">DURATION</div>
                            <div class="mini-field">3 weeks</div>
                        </div>

                        <div>
                            <div class="field-label">PAIN SCORE</div>
                            <div class="mini-field yellow">7 / 10 (Severe)</div>
                        </div>
                    </div>

                    <div class="field-label">PAIN SCALE BAR</div>
                    <div class="scale">
                        <span></span><span></span><span></span>
                        <span></span><span></span><span></span>
                        <span></span><span></span><span></span>
                        <span></span>
                    </div>

                    <div class="field-label">CLINICAL NOTES</div>
                    <div class="notes">
                        Posture strain from extended terminal lab hours.
                        Restricted cervical rotation to right side with
                        muscle spasm.
                    </div>
                </div>

                <div class="panel-foot">
                    <span>Dr. Nor Faridah (PT-882)</span>
                    <span>#UTEM-EVAL-441</span>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div class="panel-title">⚝ Pain Localization</div>
                    <span class="muted">🟡 Selected Zone</span>
                </div>

                <div class="pain-body">
                    <div class="body-map">
                        <div class="body-figure">
                            Front
                            <svg viewBox="0 0 90 150">
                                <circle cx="45" cy="12" r="8"/>
                                <path d="
                                M37 23 Q45 19 53 23
                                L61 40 L57 74 L55 111 L58 143
                                M35 23 L27 40 L31 74 L35 111 L32 143
                                M27 40 L14 78 L18 81 L33 53
                                M61 40 L76 78 L72 81 L57 53
                                M35 111 L29 143 L37 145 L43 113
                                M55 111 L61 143 L53 145 L47 113
                                M37 23 L45 31 L53 23
                                M31 74 L59 74"/>
                            </svg>
                        </div>

                        <div class="body-figure">
                            Back
                            <svg viewBox="0 0 90 150">
                                <circle cx="45" cy="12" r="8"/>
                                <path d="
                                M37 23 Q45 19 53 23
                                L61 40 L57 74 L55 111 L58 143
                                M35 23 L27 40 L31 74 L35 111 L32 143
                                M27 40 L14 78 L18 81 L33 53
                                M61 40 L76 78 L72 81 L57 53
                                M35 111 L29 143 L37 145 L43 113
                                M55 111 L61 143 L53 145 L47 113
                                M45 25 L45 74
                                M31 74 L59 74"/>
                                <circle class="hotspot" cx="55" cy="40" r="5"/>
                            </svg>
                        </div>
                    </div>

                    <div class="pain-details">
                        <div class="field-label">TARGET REGION</div>
                        <strong>Right Shoulder & Upper Back</strong>

                        <div class="field-label">SYMPTOMS</div>
                        <p>
                            Sharp impingement pain on arm abduction;
                            tender levator scapulae trigger point.
                        </p>

                        <div class="field-label">ORIENTATION & LEVEL</div>
                        <strong>Posterior • Level 7 / 10</strong>
                    </div>
                </div>

                <div class="panel-foot">
                    <span>Model: Male B032110045</span>
                    <span>Re-map Hotspot</span>
                </div>
            </section>
        </div>

        <section class="panel">
            <div class="panel-head">
                <div class="panel-title">▧ Treatment History</div>
                <button class="add-record" type="button" onclick="openModal('treatment')">
                    + Add Record
                </button>
            </div>

            <div class="table-wrap">
                <table id="treatmentTable">
                    <thead>
                        <tr>
                            <th>DATE & SESSION</th>
                            <th>TREATMENT</th>
                            <th>OBSERVATIONS</th>
                            <th>NEXT SESSION</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <strong>24 Oct 2024</strong><br>
                                <span class="muted">Session 3</span>
                            </td>
                            <td><span class="pill blue">Dry Needling & TENS</span></td>
                            <td>Rotation improved from 45° to 70°. Slight erythema resolved.</td>
                            <td><strong>28 Oct 2024, 02:30 PM</strong></td>
                            <td>
                                <button class="action-btn" type="button" onclick="editRow(this)">✎</button>
                                <button class="action-btn" type="button" onclick="viewRow(this)">◎</button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <strong>17 Oct 2024</strong><br>
                                <span class="muted">Session 2</span>
                            </td>
                            <td><span class="pill green">Manual Mobilisation</span></td>
                            <td>Grade II cervicothoracic mobilisations; active stretch routine assigned.</td>
                            <td>Completed</td>
                            <td>
                                <button class="action-btn" type="button" onclick="editRow(this)">✎</button>
                                <button class="action-btn" type="button" onclick="viewRow(this)">◎</button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <strong>10 Oct 2024</strong><br>
                                <span class="muted">Session 1</span>
                            </td>
                            <td><span class="pill sand">Initial Assessment</span></td>
                            <td>Postural analysis, ergonomic briefing, and baseline range recorded.</td>
                            <td>Completed</td>
                            <td>
                                <button class="action-btn" type="button" onclick="editRow(this)">✎</button>
                                <button class="action-btn" type="button" onclick="viewRow(this)">◎</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div class="panel-title">▤ Medication & Topicals</div>
                <button class="add-med" type="button" onclick="openModal('medication')">
                    + Add Medication
                </button>
            </div>

            <div class="table-wrap">
                <table id="medTable">
                    <thead>
                        <tr>
                            <th>MEDICATION</th>
                            <th>DOSAGE & FREQUENCY</th>
                            <th>DURATION</th>
                            <th>INSTRUCTIONS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <span class="med-dot"></span>
                                <span class="med-name">Voltaren Emulgel 1%</span>
                                <div class="med-sub">Diclofenac Topical</div>
                            </td>
                            <td>Thin layer • 3x daily</td>
                            <td>24 Oct → 07 Nov 2024</td>
                            <td>Rub gently into right shoulder trigger zone. Avoid broken skin.</td>
                            <td><button class="action-btn" type="button" onclick="editRow(this)">✎</button></td>
                        </tr>

                        <tr>
                            <td>
                                <span class="med-dot"></span>
                                <span class="med-name">Paracetamol 500mg</span>
                                <div class="med-sub">Oral Tablet</div>
                            </td>
                            <td>2 Tablets • PRN as needed</td>
                            <td>12 Oct → 26 Oct 2024</td>
                            <td>Take after meals for breakthrough pain or discomfort.</td>
                            <td><button class="action-btn" type="button" onclick="editRow(this)">✎</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</main>

<div class="modal" id="modal">
    <div class="modal-box">
        <div class="modal-top">
            <h2 id="modalTitle">Add Record</h2>
            <button class="close" type="button" onclick="closeModal()">×</button>
        </div>

        <form id="modalForm">
            <div class="form-grid" id="formFields"></div>

            <div class="form-buttons">
                <button type="button" class="cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="save">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
let currentType = "treatment";
const modal = document.getElementById("modal");

function field(label, name, placeholder = "", type = "text") {
    return `
        <div class="form-group">
            <label>${label}</label>
            <input name="${name}" type="${type}" placeholder="${placeholder}" required>
        </div>
    `;
}

function openModal(type) {
    currentType = type;
    let fields = "";

    if (type === "treatment") {
        document.getElementById("modalTitle").innerText = "Add Treatment Record";
        fields =
            field("Date", "date", "", "date") +
            field("Session", "session", "Session 4") +
            field("Treatment", "treatment", "Treatment name") +
            field("Next Session", "next", "Next session date") +
            field("Observations", "observations", "Clinical observations");
    } else if (type === "medication") {
        document.getElementById("modalTitle").innerText = "Add Medication";
        fields =
            field("Medication", "medication", "Medication name") +
            field("Dosage & Frequency", "dosage", "Dosage") +
            field("Duration", "duration", "Duration") +
            field("Instructions", "instructions", "Instructions");
    } else {
        document.getElementById("modalTitle").innerText = "New Appointment";
        fields =
            field("Student ID", "student", "Student ID") +
            field("Patient Name", "patient", "Patient name") +
            field("Appointment Date", "date", "", "date") +
            field("Time", "time", "", "time");
    }

    document.getElementById("formFields").innerHTML = fields;
    modal.style.display = "flex";
}

function closeModal() {
    modal.style.display = "none";
    document.getElementById("modalForm").reset();
}

document.getElementById("modalForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(this).entries());

    if (currentType === "treatment") {
        const table = document.querySelector("#treatmentTable tbody");
        const row = table.insertRow(0);
        row.innerHTML = `
            <td><strong>${escapeHTML(data.date)}</strong><br><span class="muted">${escapeHTML(data.session)}</span></td>
            <td><span class="pill blue">${escapeHTML(data.treatment)}</span></td>
            <td>${escapeHTML(data.observations)}</td>
            <td>${escapeHTML(data.next)}</td>
            <td>
                <button class="action-btn" type="button" onclick="editRow(this)">✎</button>
                <button class="action-btn" type="button" onclick="viewRow(this)">◎</button>
            </td>
        `;
    } else if (currentType === "medication") {
        const table = document.querySelector("#medTable tbody");
        const row = table.insertRow(0);
        row.innerHTML = `
            <td><span class="med-dot"></span><span class="med-name">${escapeHTML(data.medication)}</span></td>
            <td>${escapeHTML(data.dosage)}</td>
            <td>${escapeHTML(data.duration)}</td>
            <td>${escapeHTML(data.instructions)}</td>
            <td><button class="action-btn" type="button" onclick="editRow(this)">✎</button></td>
        `;
    } else {
        alert("Appointment added for " + data.patient);
    }

    closeModal();
});

function viewRow(button) {
    const row = button.closest("tr");
    alert(Array.from(row.cells).map(cell => cell.innerText).join("\n\n"));
}

function editRow() {
    alert("Edit function is a demo. You can view the row details using the view button.");
}

document.getElementById("globalSearch").addEventListener("keydown", function(e) {
    if (e.key === "Enter") {
        alert("Searching patient: " + this.value);
    }
});

window.addEventListener("click", function(e) {
    if (e.target === modal) {
        closeModal();
    }
});

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, function(char) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        }[char];
    });
}
</script>

</body>
</html>