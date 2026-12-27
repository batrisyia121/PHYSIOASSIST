PHYSIO ASSIST - Consolidated fixes (JSON storage retained; no MySQL integration)

1. Extract this folder into C:\xampp\htdocs.
2. Start Apache in XAMPP.
3. Open Loginpage.php through localhost.
4. Register/login as usual.
5. From the sidebar, Dashboard, Book Appointment, My Appointments and My Profile now open their actual PHP pages.
6. My Appointments reads the signed-in user's bookings from the existing JSON API and shows a helpful empty state when there are none.
7. My Profile supports JPG/PNG/WEBP profile pictures up to 2 MB. Images are stored in uploads/profile_pictures and the relative path is saved in storage/users.json.
8. Password visibility is handled by app.js (the duplicate demo handler was removed).

IMPORTANT: This version keeps the existing JSON file storage. It does not connect to MySQL. Keep a backup of your previous project folder.
