<?php
require_once 'session.php';
require_once 'csrf.php';
require_once 'db.php';
session_start_secure();
$message = '';
$ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate()) {
        $message = 'Security token expired. Refresh this page and try again.';
    } else {
        $student_id = trim($_POST['student_id'] ?? '');
        $full_name = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $year_level = trim($_POST['year_level'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!$student_id || !$full_name || !$username || !$department || !$year_level || strlen($password) < 8 || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            $message = 'Please complete all required fields. Password must be at least 8 characters and email must be valid.';
        } else {
            $check = $conn->prepare("SELECT id FROM users WHERE student_id=? OR username=? OR (email != '' AND email = ?)");
            $check->bind_param('sss', $student_id, $username, $email);
            $check->execute();
            if ($check->get_result()->num_rows) {
                $message = 'Student ID, username or email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $role = 'student';
                $stmt = $conn->prepare('INSERT INTO users(student_id,full_name,username,email,password_hash,role,department,year_level) VALUES(?,?,?,?,?,?,?,?)');
                $stmt->bind_param('ssssssss', $student_id, $full_name, $username, $email, $hash, $role, $department, $year_level);
                $stmt->execute();
                $ok = true;
                $message = 'Registration successful. You can now log in.';
            }
        }
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Student Registration</title><link rel="stylesheet" href="style.css"></head><body><main class="auth"><h1>Student Registration</h1><p>Hawassa Tegbareid Online Examination System</p><?php if($message):?><div class="notice <?= $ok?'success':'error' ?>"><?=htmlspecialchars($message)?></div><?php endif;?><form method="post"><?php csrf_field(); ?><label>Student ID</label><input name="student_id" required><label>Full Name</label><input name="full_name" required><label>Username</label><input name="username" required><label>Email (optional)</label><input type="email" name="email"><label>Department</label><input name="department" required><label>Year / Level</label><select name="year_level" required><option value="">Select year</option><?php foreach(['Year 1','Year 2','Year 3','Year 4','Year 5'] as $y):?><option><?= $y ?></option><?php endforeach;?></select><label>Password (at least 8 characters)</label><input type="password" name="password" minlength="8" required><button>Register</button></form><p><a href="login.php">Already registered? Login</a> · <a href="index.php">Home</a></p></main></body></html>