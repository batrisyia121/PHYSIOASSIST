PHYSIO ASSIST – PHP INTEGRATION STARTER
=======================================

This starter converts the existing HTML pages to PHP pages while preserving the existing interface and JavaScript. PHP session initialization is embedded at the top of each page.

RUN WITH XAMPP
1. Copy the whole physioassist_project folder into C:\xampp\htdocs\physioassist_project
2. Start Apache in XAMPP. (MySQL can be started when your teammate provides the database.)
3. Open http://localhost/physioassist_project/Homepage.php
4. Do not open .php files directly or use Live Server; PHP must run through Apache.

IMPORTANT CURRENT STATUS
- HTML pages have been converted to .php and internal navigation now points to .php pages.
- Existing front-end JavaScript interactions are preserved, including time-slot selection.
- PHP sessions are initialized, but login, signup, booking, profile, rescheduling and cancellation are NOT yet connected to MySQL.
- The current app.js still contains the original localStorage demo logic. This will be replaced feature-by-feature after your teammate shares the database name, table names, columns, keys and SQL file.
- Do not use real passwords or sensitive medical information in this demo.
