<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = 'localhost'; $username = 'root'; $password = ''; $database = 'tegbared_online_exam';
try { $conn = new mysqli($host, $username, $password, $database); $conn->set_charset('utf8mb4'); }
catch (mysqli_sql_exception $e) { http_response_code(500); exit('Database connection failed. Import tegbared_online_exam.sql in phpMyAdmin and check db.php settings.'); }
?>