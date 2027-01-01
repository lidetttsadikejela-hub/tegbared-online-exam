<?php
require_once 'session.php';
require_once 'csrf.php';
require_once 'db.php';
session_start_secure();
if(($_SESSION['role']??'')!=='teacher'&&($_SESSION['role']??'')!=='admin'){header('Location: login.php');exit;}
$isAdmin=$_SESSION['role']==='admin';
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['toggle'])){
    if(!csrf_validate()){http_response_code(403);exit('Invalid security token.');}
    $id=(int)$_POST['toggle'];
    if($isAdmin)$s=$conn->prepare('UPDATE exams SET is_published=1-is_published WHERE id=?');
    else $s=$conn->prepare('UPDATE exams SET is_published=1-is_published WHERE id=? AND teacher_id=?');
    if($isAdmin)$s->bind_param('i',$id);else $s->bind_param('ii',$id,$_SESSION['user_id']);
    $s->execute();header('Location: manage_exams.php');exit;
}
$sql=$isAdmin?'SELECT e.*,u.full_name teacher_name,(SELECT COUNT(*) FROM questions q WHERE q.exam_id=e.id) question_count FROM exams e JOIN users u ON u.id=e.teacher_id ORDER BY e.created_at DESC':'SELECT e.*,u.full_name teacher_name,(SELECT COUNT(*) FROM questions q WHERE q.exam_id=e.id) question_count FROM exams e JOIN users u ON u.id=e.teacher_id WHERE e.teacher_id=? ORDER BY e.created_at DESC';
$s=$conn->prepare($sql);if(!$isAdmin)$s->bind_param('i',$_SESSION['user_id']);$s->execute();$rows=$s->get_result();
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Manage Exams</title><link rel="stylesheet" href="style.css"></head><body><main class="page"><nav><a href="<?= $isAdmin?'admin_dashboard.php':'teacher.php' ?>">Dashboard</a><?php if(!$isAdmin):?><a href="create_exam.php">Create exam</a><?php endif;?><a href="logout.php">Logout</a></nav><h1>Manage Exams</h1><div class="tablewrap"><table><tr><th>Exam</th><th>Teacher</th><th>Questions</th><th>Duration</th><th>Marks</th><th>Status</th><th>Action</th></tr><?php while($r=$rows->fetch_assoc()):?><tr><td><?=htmlspecialchars($r['title'])?></td><td><?=htmlspecialchars($r['teacher_name'])?></td><td><?=$r['question_count']?></td><td><?=$r['duration_minutes']?> min</td><td><?=$r['total_marks']?></td><td><?=$r['is_published']?'Published':'Draft'?></td><td><form method="post"><?php csrf_field(); ?><button class="smallbtn" name="toggle" value="<?=$r['id']?>"><?=$r['is_published']?'Unpublish':'Publish'?></button></form></td></tr><?php endwhile;?></table></div></main></body></html>
