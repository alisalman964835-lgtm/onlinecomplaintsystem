COLLEGE ONLINE COMPLAINT SYSTEM - PHP + MYSQL BACKEND

SETUP IN XAMPP
1. Copy the whole folder `college_complaint_backend` into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Import `database.sql` using the Import tab.
5. If your MySQL root account has a password, update $pass in api/config.php.
6. For the provided frontend, copy your existing HTML into this folder and rename it index.html.
   The existing HTML still uses localStorage until its JavaScript functions are connected to these API endpoints.
7. To create an admin, open http://localhost/college_complaint_backend/create_admin.php ON YOUR OWN COMPUTER once.
   Then DELETE create_admin.php. Default demo admin: admin@college.local / ChangeMe@123.
   Change these defaults before exposing the project online.
8. Student APIs use PHP sessions. Open the site through http://localhost/... (not by double-clicking the HTML file).

API ENDPOINTS (JSON)
POST api/register.php
  {"name":"Student Name","registration_no":"230123","email":"student@example.com","mobile":"9876543210","password":"StrongPass123"}
POST api/login.php
  {"login_id":"230123","password":"StrongPass123"}
GET  api/me.php
POST api/logout.php
POST api/complaints.php (must be logged in)
  {"category":"Library","subject":"Library book issue","description":"Describe the issue in at least 10 characters.","priority":"Normal"}
GET  api/complaints.php (must be logged in; admin gets all, student gets own)
GET  api/track.php?id=CMP-XXXXXXXX (must be logged in; students can track only their own)
POST api/update_status.php (admin only)
  {"complaint_id":"CMP-XXXXXXXX","status":"In Progress","admin_note":"Being reviewed"}
POST api/contact.php
  {"name":"Student Name","email":"student@example.com","message":"Please contact me."}

IMPORTANT
- This is an academic starter backend, not a production security audit.
- Use a strong admin password; delete create_admin.php after use.
- Keep Apache/MySQL running while testing locally.
- Other devices cannot reach localhost on your laptop. To share across devices, deploy to a secure hosting/server and configure HTTPS.
- The current HTML needs JavaScript fetch() calls to these endpoints before its forms use this backend. The backend files are provided; the existing demo frontend is not automatically connected just by copying these files.
