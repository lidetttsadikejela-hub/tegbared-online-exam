TEGBARED ONLINE EXAM - LOCAL XAMPP SETUP

1. Back up your current database before importing the SQL file.
2. Copy the tegbared_online_exam folder into C:\\xampp\\htdocs\\
3. Start Apache and MySQL in XAMPP Control Panel.
4. Open http://localhost/phpmyadmin
5. Import tegbared_online_exam.sql from this folder. WARNING: this SQL recreates the project tables and removes existing table data.
6. Open http://localhost/tegbared_online_exam/
7. Create the first administrator at http://localhost/tegbared_online_exam/create_admin.php
8. Log in as admin, create teacher accounts, and manage users/exams.
9. Students can register from the home page. Teachers create and publish exams; students can then take published exams and view results.

Database settings are in db.php (default XAMPP: root with blank password).
PHP syntax checks passed. A live MySQL/XAMPP integration test has not been run in this environment.
