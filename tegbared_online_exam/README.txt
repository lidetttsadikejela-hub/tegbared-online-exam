TEGBARED ONLINE EXAM - LOCAL XAMPP SETUP

1. Make a backup of your current database first if it contains any data.
2. Copy the tegbared_online_exam folder into C:\xampp\htdocs\
3. Start Apache and MySQL in XAMPP Control Panel.
4. Open http://localhost/phpmyadmin
5. Import tegbared_online_exam.sql from this folder.
   NOTE: This SQL recreates the project tables. Existing table data will be removed.
6. Open http://localhost/tegbared_online_exam/
7. Create the first administrator at:
   http://localhost/tegbared_online_exam/create_admin.php
   After the first admin exists, this page requires admin login.
8. Log in as admin, create teacher accounts, and manage users/exams.
9. Students can register from the home page. Teachers create exams and publish
   them from Manage Exams. Students can then take published exams and view results.

Database connection settings are in db.php (default XAMPP: root with blank password).
PHP syntax was checked with PHP CLI. A live MySQL/XAMPP integration test has not
been run in this environment, so test locally after importing the SQL file.
