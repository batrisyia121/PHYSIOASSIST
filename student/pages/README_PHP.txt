PHYSIO ASSIST - PHP CONVERSION STARTER
======================================

WHAT IS INCLUDED
- Existing Stitch-derived page designs preserved and converted to .php.
- PHP session guards on Studentdashboard, Bookappoinment, Myappoinment and Myprofile.
- api.php provides server-side registration, login, logout, profile update and password update endpoints.
- Passwords are stored using PHP password_hash(), not plain text.
- Temporary server-side JSON storage is used in /storage until your teammate's MySQL schema is ready.
- database_schema.sql is a starting proposal; coordinate it with your database teammate before importing.

IMPORTANT CURRENT LIMITATION
The original app.js is retained to preserve the current interactive prototype. Its appointment UI still uses browser localStorage at this stage. The PHP authentication endpoints are provided, but the current frontend login/signup handlers have not yet been switched to call them. Do not treat this package as a completed production system or claim the PHP endpoints are wired into every screen. The next integration step is to connect app.js to api.php for login/signup/session/profile and then migrate appointment CRUD to MySQL.

RUN
1. Copy the PHYSIO_ASSIST_PHP_FINALEEEE folder into C:\xampp\htdocs\.
2. Start Apache in XAMPP. MySQL is not required for this temporary JSON-storage phase.
3. Open http://localhost:8080/PHYSIO_ASSIST_PHP_FINALEEEE/Loginpage.php
4. Ensure PHP is enabled and the storage folder is writable by the web server.

SECURITY / DEMO NOTES
- Use test accounts only. This is a development starter, not an official UTeM login system.
- Use HTTPS and a proper MySQL user with limited privileges before deployment.
- Do not store medical data or real passwords in a classroom demo.
- JSON storage is temporary and intended only for local development; it is not suitable for concurrent or production use.
