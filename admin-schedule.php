<?php
session_start();
$currentAdmin = $_SESSION["admin"] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PhysioAssist | Availability & Notices</title>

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
    --teal: #438e8d;
    --green: #438b75;
}

body {
    background: var(--cream);
    color: #263747;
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

.top-link.active {
    color: var(--navy);
    font-weight: bold;
    border-bottom: 2px solid var(--yellow);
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
    max-width: 1600px;
    margin: auto;
}

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.page-heading h1 {
    font-size: 19px;
}

.page-heading p {
    color: #879099;
    font-size: 10px;
    margin-top: 5px;
}

/* PANEL */
.panel {
    background: white;
    border: 1px solid var(--line);
    border-radius: 8px;
    margin-bottom: 20px;
    overflow: hidden;
}

.panel-head {
    padding: 16px 18px;
    border-bottom: 1px solid #f0eee7;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.panel-title {
    font-size: 13px;
    font-weight: bold;
}

.panel-subtitle {
    font-size: 9px;
    color: #92999e;
    margin-top: 4px;
}

/* SCHEDULE */
.schedule-content {
    padding: 18px;
}

.schedule-legend {
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 15px;
    font-size: 10px;
    color: #65717c;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.available-dot {
    background: #64aa91;
}

.booked-dot {
    background: #e4c34f;
}

.unavailable-dot {
    background: #9ba4ad;
}

.schedule-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
}

.slot {
    min-height: 105px;
    padding: 13px;
    border-radius: 8px;
    border: 1px solid #e5e8e3;
    background: #f3f9f6;
    cursor: pointer;
    transition: .2s;
}

.slot:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px #0000000d;
}

.slot.booked {
    background: #fff9e5;
    border-color: #f0e4b5;
}

.slot.unavailable {
    background: #f0f2f4;
    border-color: #e1e4e7;
    cursor: default;
}

.slot-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 5px;
}

.slot-time {
    font-size: 13px;
    font-weight: bold;
}

.slot-status {
    font-size: 8px;
    padding: 4px 6px;
    border-radius: 10px;
    white-space: nowrap;
}

.slot.available .slot-status {
    background: #e0f1e9;
    color: #3c8069;
}

.slot.booked .slot-status {
    background: #fff0bd;
    color: #96751d;
}

.slot.unavailable .slot-status {
    background: #e0e4e8;
    color: #65717c;
}

.slot-bottom {
    display: flex;
    justify-content: space-between;
    gap: 5px;
    margin-top: 17px;
    font-size: 9px;
    color: #78828b;
}

.slot-action {
    font-weight: bold;
    color: #4e8c7b;
}

.slot.booked .slot-action {
    color: #a18529;
}

.slot.unavailable .slot-action {
    color: #7d8790;
}

/* ANNOUNCEMENT AREA */
.bottom-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 20px;
    align-items: start;
}

.announcement-list {
    padding: 15px;
}

.announcement-card {
    border: 1px solid var(--line);
    border-radius: 7px;
    padding: 13px;
    margin-bottom: 12px;
}

.announcement-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.announcement-status {
    font-size: 8px;
    padding: 4px 7px;
    border-radius: 10px;
    font-weight: bold;
}

.published {
    background: #dff1eb;
    color: #42836d;
}

.scheduled {
    background: #fff1c4;
    color: #94751d;
}

.draft {
    background: #e8ebee;
    color: #687783;
}

.announcement-date {
    font-size: 9px;
    color: #92999e;
}

.announcement-card h3 {
    font-size: 11px;
    margin-bottom: 6px;
}

.announcement-card p {
    color: #7d8790;
    font-size: 9px;
    line-height: 1.5;
}

.announcement-target {
    font-size: 9px;
    color: #7d8790;
    margin-top: 8px;
}

.announcement-actions {
    display: flex;
    gap: 5px;
}

.small-btn {
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 13px;
    color: #78828b;
}

/* CREATE ANNOUNCEMENT */
.create-form {
    padding: 18px;
}

.form-group {
    margin-bottom: 14px;
}

.form-group label {
    display: block;
    font-size: 10px;
    font-weight: bold;
    color: #56616b;
    margin-bottom: 7px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #e3e1d9;
    border-radius: 5px;
    font-size: 10px;
    outline: none;
    background: white;
}

.form-group textarea {
    min-height: 85px;
    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: var(--teal);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.publish-btn {
    width: 100%;
    padding: 11px;
    background: var(--yellow);
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    font-size: 10px;
}

.reset-btn {
    width: 100%;
    padding: 10px;
    background: #f0efe9;
    border: none;
    border-radius: 5px;
    margin-top: 8px;
    cursor: pointer;
    font-size: 10px;
}

.add-btn {
    background: var(--yellow);
    border: none;
    border-radius: 5px;
    padding: 9px 13px;
    font-size: 10px;
    font-weight: bold;
    cursor: pointer;
}

/* MODAL */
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
    background: white;
    width: min(450px, 100%);
    padding: 22px;
    border-radius: 8px;
}

.modal-head {
    display: flex;
    justify-content: space-between;
    margin-bottom: 18px;
}

.modal-head h2 {
    font-size: 16px;
}

.close-btn {
    border: none;
    background: transparent;
    font-size: 22px;
    cursor: pointer;
}

.modal-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 15px;
}

.modal-buttons button {
    padding: 9px 14px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 10px;
    font-weight: bold;
}

.cancel-btn {
    background: #eeede7;
}

.save-btn {
    background: var(--navy);
    color: white;
}

@media(max-width: 1100px) {
    .schedule-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .bottom-grid {
        grid-template-columns: 1fr;
    }

    .top-link {
        display: none;
    }
}

@media(max-width: 650px) {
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
        padding: 12px;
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

    .schedule-grid {
        grid-template-columns: 1fr;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    @media(max-width: 650px) {
    /* Mobile responsive settings */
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

    <button class="new-btn" onclick="openSlotModal()">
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

        <a href="admin-schedule.php" class="active">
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
        <div class="portal-title">UTEM Physio Assist Portal</div>

        <div class="search-box">
            ⌕
            <input type="text" placeholder="Search appointments, patients or slots...">
        </div>

        <a href="admin-appointments.php" class="top-link">Clinic Overview</a>
        <a href="admin-schedule.php" class="top-link active">Daily Schedule</a>

        <div class="topbar-right">
            <button class="icon-btn" title="Notifications">♧</button>
            <button class="icon-btn" title="Calendar">▢</button>

            <button class="quick-action" onclick="openSlotModal()">
                + Quick Action
            </button>

            <div class="profile-icon">D</div>
        </div>
    </header>

    <section class="content">
        <div class="page-heading">
            <div>
                <h1>Availability & Notices</h1>
                <p>Manage clinic availability, daily schedule and announcements.</p>
            </div>
        </div>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <div class="panel-title">Daily Schedule</div>
                    <div class="panel-subtitle">Clinic appointment slots and availability</div>
                </div>

                <button class="add-btn" onclick="openSlotModal()">
                    + Add Time Slot
                </button>
            </div>

            <div class="schedule-content">
                <div class="schedule-legend">
                    <div class="legend-item">
                        <span class="legend-dot available-dot"></span>
                        Available
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot booked-dot"></span>
                        Booked
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot unavailable-dot"></span>
                        Unavailable
                    </div>
                </div>

                <div class="schedule-grid" id="scheduleGrid">
                    <div class="slot available" onclick="showSlot('09:00 - 09:30','Available','General Slot')">
                        <div class="slot-top">
                            <div class="slot-time">09:00 - 09:30</div>
                            <span class="slot-status">Available</span>
                        </div>
                        <div class="slot-bottom">
                            <span>General Slot</span>
                            <span class="slot-action">Hold</span>
                        </div>
                    </div>

                    <div class="slot booked" onclick="showSlot('09:30 - 10:00','Booked','Farhan B032110045')">
                        <div class="slot-top">
                            <div class="slot-time">09:30 - 10:00</div>
                            <span class="slot-status">Booked</span>
                        </div>
                        <div class="slot-bottom">
                            <span>Farhan B032110045</span>
                            <span class="slot-action">Chart</span>
                        </div>
                    </div>

                    <div class="slot available" onclick="showSlot('10:00 - 10:30','Available','General Slot')">
                        <div class="slot-top">
                            <div class="slot-time">10:00 - 10:30</div>
                            <span class="slot-status">Available</span>
                        </div>
                        <div class="slot-bottom">
                            <span>General Slot</span>
                            <span class="slot-action">Hold</span>
                        </div>
                    </div>

                    <div class="slot available" onclick="showSlot('11:00 - 11:30','Available','General Slot')">
                        <div class="slot-top">
                            <div class="slot-time">11:00 - 11:30</div>
                            <span class="slot-status">Available</span>
                        </div>
                        <div class="slot-bottom">
                            <span>General Slot</span>
                            <span class="slot-action">Hold</span>
                        </div>
                    </div>

                    <div class="slot booked" onclick="showSlot('11:30 - 12:00','Booked','Student Appointment')">
                        <div class="slot-top">
                            <div class="slot-time">11:30 - 12:00</div>
                            <span class="slot-status">Booked</span>
                        </div>
                        <div class="slot-bottom">
                            <span>Student Appointment</span>
                            <span class="slot-action">Chart</span>
                        </div>
                    </div>

                    <div class="slot unavailable" onclick="showSlot('01:00 - 02:00','Unavailable','Sanitization & Lunch')">
                        <div class="slot-top">
                            <div class="slot-time">01:00 - 02:00</div>
                            <span class="slot-status">Unavailable</span>
                        </div>
                        <div class="slot-bottom">
                            <span>Sanitization & Lunch</span>
                            <span class="slot-action">Restricted</span>
                        </div>
                    </div>

                    <div class="slot available" onclick="showSlot('02:00 - 02:30','Available','General Slot')">
                        <div class="slot-top">
                            <div class="slot-time">02:00 - 02:30</div>
                            <span class="slot-status">Available</span>
                        </div>
                        <div class="slot-bottom">
                            <span>General Slot</span>
                            <span class="slot-action">Hold</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="bottom-grid">
            <section class="panel">
                <div class="panel-head">
                    <div>
                        <div class="panel-title">Announcements</div>
                        <div class="panel-subtitle">Manage clinic announcements</div>
                    </div>

                    <button class="add-btn" onclick="focusAnnouncementForm()">
                        + New
                    </button>
                </div>

                <div class="announcement-list" id="announcementList">
                    <div class="announcement-card">
                        <div class="announcement-top">
                            <span class="announcement-status published">Published</span>
                            <span class="announcement-date">Expires 30 Oct 2024</span>
                            <div class="announcement-actions">
                                <button class="small-btn" onclick="editAnnouncement(this)">✎</button>
                                <button class="small-btn" onclick="deleteAnnouncement(this)">▤</button>
                            </div>
                        </div>
                        <h3>Mid-Semester Exam Hours Adjustment</h3>
                        <p>The clinic operating hours will be adjusted during the mid-semester examination period.</p>
                        <div class="announcement-target">Target: All Students</div>
                    </div>

                    <div class="announcement-card">
                        <div class="announcement-top">
                            <span class="announcement-status scheduled">Scheduled</span>
                            <span class="announcement-date">Starts 04 Nov 2024</span>
                            <div class="announcement-actions">
                                <button class="small-btn" onclick="editAnnouncement(this)">✎</button>
                                <button class="small-btn" onclick="deleteAnnouncement(this)">▤</button>
                            </div>
                        </div>
                        <h3>Clinic Closure: Convocation Day</h3>
                        <p>Physiotherapy services will be temporarily unavailable during the convocation event.</p>
                        <div class="announcement-target">Target: All Students</div>
                    </div>
                </div>
            </section>

            <section class="panel" id="announcementFormPanel">
                <div class="panel-head">
                    <div>
                        <div class="panel-title">Create Announcement</div>
                        <div class="panel-subtitle">Publish information for students</div>
                    </div>
                </div>

                <form class="create-form" id="announcementForm">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" id="announcementTitle" placeholder="Enter announcement title" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="announcementDescription" placeholder="Write announcement details..." required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Target</label>
                            <select id="announcementTarget">
                                <option>All Students</option>
                                <option>FTMK Students</option>
                                <option>Staff Only</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select id="announcementStatus">
                                <option>Published</option>
                                <option>Scheduled</option>
                                <option>Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Expiry Date</label>
                        <input type="date" id="expiryDate">
                    </div>

                    <button type="submit" class="publish-btn">Publish Announcement</button>
                    <button type="reset" class="reset-btn">Clear Form</button>
                </form>
            </section>
        </div>
    </section>
</main>

<div class="modal" id="slotModal">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Add Time Slot</h2>
            <button class="close-btn" onclick="closeSlotModal()">×</button>
        </div>

        <form id="slotForm">
            <div class="form-group">
                <label>Start Time</label>
                <input type="time" id="startTime" required>
            </div>

            <div class="form-group">
                <label>End Time</label>
                <input type="time" id="endTime" required>
            </div>

            <div class="form-group">
                <label>Slot Type</label>
                <select id="slotType">
                    <option value="available">Available</option>
                    <option value="booked">Booked</option>
                    <option value="unavailable">Unavailable</option>
                </select>
            </div>

            <div class="form-group">
                <label>Description</label>
                <input type="text" id="slotDescription" placeholder="e.g. General Slot">
            </div>

            <div class="modal-buttons">
                <button type="button" class="cancel-btn" onclick="closeSlotModal()">Cancel</button>
                <button type="submit" class="save-btn">Save Slot</button>
            </div>
        </form>
    </div>
</div>

<script>
function openSlotModal() {
    document.getElementById("slotModal").style.display = "flex";
}

function closeSlotModal() {
    document.getElementById("slotModal").style.display = "none";
    document.getElementById("slotForm").reset();
}

document.getElementById("slotForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const start = document.getElementById("startTime").value;
    const end = document.getElementById("endTime").value;
    const type = document.getElementById("slotType").value;
    const description = document.getElementById("slotDescription").value;

    if (start >= end) {
        alert("End time must be later than start time.");
        return;
    }

    const grid = document.getElementById("scheduleGrid");
    const slot = document.createElement("div");
    slot.className = "slot " + type;

    const statusText = type.charAt(0).toUpperCase() + type.slice(1);

    slot.innerHTML = `
        <div class="slot-top">
            <div class="slot-time">${start} - ${end}</div>
            <span class="slot-status">${statusText}</span>
        </div>

        <div class="slot-bottom">
            <span>${escapeHTML(description || "General Slot")}</span>
            <span class="slot-action">${type === "unavailable" ? "Restricted" : type === "booked" ? "Chart" : "Hold"}</span>
        </div>
    `;

    slot.addEventListener("click", function() {
        showSlot(start + " - " + end, statusText, description);
    });

    grid.appendChild(slot);
    closeSlotModal();
});

function showSlot(time, status, description) {
    alert(
        "Time: " + time +
        "\nStatus: " + status +
        "\nDescription: " + description
    );
}

document.getElementById("announcementForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const title = document.getElementById("announcementTitle").value;
    const description = document.getElementById("announcementDescription").value;
    const target = document.getElementById("announcementTarget").value;
    const status = document.getElementById("announcementStatus").value;
    const expiry = document.getElementById("expiryDate").value;

    const list = document.getElementById("announcementList");
    const card = document.createElement("div");
    card.className = "announcement-card";

    const statusClass = status.toLowerCase();

    card.innerHTML = `
        <div class="announcement-top">
            <span class="announcement-status ${statusClass}">${status}</span>
            <span class="announcement-date">${expiry ? "Expires " + expiry : "No expiry date"}</span>
            <div class="announcement-actions">
                <button class="small-btn" onclick="editAnnouncement(this)">✎</button>
                <button class="small-btn" onclick="deleteAnnouncement(this)">▤</button>
            </div>
        </div>

        <h3>${escapeHTML(title)}</h3>
        <p>${escapeHTML(description)}</p>
        <div class="announcement-target">Target: ${escapeHTML(target)}</div>
    `;

    list.prepend(card);
    this.reset();
    alert("Announcement added successfully!");
});

function deleteAnnouncement(button) {
    if (confirm("Are you sure you want to delete this announcement?")) {
        button.closest(".announcement-card").remove();
    }
}

function editAnnouncement(button) {
    const card = button.closest(".announcement-card");
    const title = card.querySelector("h3").innerText;
    const description = card.querySelector("p").innerText;
    const target = card.querySelector(".announcement-target").innerText;

    document.getElementById("announcementTitle").value = title;
    document.getElementById("announcementDescription").value = description;
    document.getElementById("announcementTarget").value = target.replace("Target: ", "");

    document.getElementById("announcementFormPanel").scrollIntoView({ behavior: "smooth" });
    card.remove();
}

function focusAnnouncementForm() {
    document.getElementById("announcementFormPanel").scrollIntoView({ behavior: "smooth" });
    document.getElementById("announcementTitle").focus();
}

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

window.addEventListener("click", function(e) {
    const modal = document.getElementById("slotModal");
    if (e.target === modal) {
        closeSlotModal();
    }
});
</script>

</body>
</html>