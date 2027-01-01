<?php
require_once 'session.php';
require_once 'csrf.php';
require_once 'db.php';
session_start_secure();
if(($_SESSION['role']??'')!=='student'){header('Location: login.php');exit;}
$student=(int)$_SESSION['user_id'];
$exam_id=(int)($_GET['id']??$_POST['exam_id']??0);
$s=$conn->prepare('SELECT * FROM exams WHERE id=? AND is_published=1');
$s->bind_param('i',$exam_id);$s->execute();$exam=$s->get_result()->fetch_assoc();
if(!$exam)exit('Exam not found or not published.');
$a=$conn->prepare('SELECT * FROM exam_attempts WHERE exam_id=? AND student_id=?');
$a->bind_param('ii',$exam_id,$student);$a->execute();$attempt=$a->get_result()->fetch_assoc();
if($attempt&&$attempt['status']!=='in_progress')exit('This exam has already been submitted. <a href="results.php">View results</a>');
if(!$attempt){$a=$conn->prepare("INSERT INTO exam_attempts(exam_id,student_id,total_marks,status) VALUES(?,?,?,'in_progress')");$a->bind_param('iii',$exam_id,$student,$exam['total_marks']);$a->execute();$attempt_id=$conn->insert_id;$started_at=date('Y-m-d H:i:s');}else{$attempt_id=(int)$attempt['id'];$started_at=$attempt['started_at'];}
$deadline=strtotime($started_at)+(int)$exam['duration_minutes']*60;
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['submit_exam'])){
    if(!csrf_validate()){http_response_code(403);exit('Invalid security token.');}
    $conn->begin_transaction();
    try{$del=$conn->prepare('DELETE FROM student_answers WHERE attempt_id=?');$del->bind_param('i',$attempt_id);$del->execute();$q=$conn->prepare('SELECT * FROM questions WHERE exam_id=?');$q->bind_param('i',$exam_id);$q->execute();$all=$q->get_result();$score=0;$manual=false;$ins=$conn->prepare('INSERT INTO student_answers(attempt_id,question_id,answer_text,selected_option,is_correct,marks_awarded,is_graded) VALUES(?,?,?,?,?,?,?)');
        while($question=$all->fetch_assoc()){$qid=(int)$question['id'];$answer=trim($_POST['answer'][$qid]??'');$selected=null;$correct=0;$awarded=0;$graded=1;if($question['question_type']==='multiple_choice'){$selected=$answer?:null;$correct=($answer===$question['correct_option'])?1:0;$awarded=$correct?(int)$question['marks']:0;}elseif($question['question_type']==='true_false'){$correct=(strcasecmp($answer,$question['correct_answer'])===0)?1:0;$awarded=$correct?(int)$question['marks']:0;}else{$manual=true;$graded=0;} $ins->bind_param('iissiii',$attempt_id,$qid,$answer,$selected,$correct,$awarded,$graded);$ins->execute();$score+=$awarded;}
        $status=$manual?'submitted':'graded';$u=$conn->prepare('UPDATE exam_attempts SET score=?,status=?,submitted_at=NOW() WHERE id=?');$u->bind_param('isi',$score,$status,$attempt_id);$u->execute();$conn->commit();header('Location: results.php?submitted=1');exit;
    }catch(Throwable $e){$conn->rollback();error_log('Exam submission failed: '.$e->getMessage());$error='Submission failed. Please try again.';}
}
$q=$conn->prepare('SELECT * FROM questions WHERE exam_id=? ORDER BY id');$q->bind_param('i',$exam_id);$q->execute();$questions=$q->get_result();
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=htmlspecialchars($exam['title'])?></title><link rel="stylesheet" href="style.css"></head><body><main class="page"><h1><?=htmlspecialchars($exam['title'])?></h1><p><?=htmlspecialchars($exam['description']??'')?> · Duration: <?=$exam['duration_minutes']?> minutes · Marks: <?=$exam['total_marks']?></p><p><b>Time remaining: <span id="timer">--:--</span></b></p><?php if(!empty($error)):?><div class="notice error"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post" id="examForm" onsubmit="return confirm('Submit your exam now? You cannot change answers after submission.')"><?php csrf_field(); ?><input type="hidden" name="exam_id" value="<?=$exam_id?>"><input type="hidden" name="submit_exam" value="1"><?php $n=1;while($qrow=$questions->fetch_assoc()):?><section class="qbox"><h3><?=$n++?>. <?=htmlspecialchars($qrow['question_text'])?> <small>(<?=$qrow['marks']?> marks)</small></h3><?php if($qrow['question_type']==='multiple_choice'):foreach(['A','B','C','D'] as $op):$val=$qrow['option_'.strtolower($op)];?><label class="choice"><input type="radio" name="answer[<?=$qrow['id']?>]" value="<?=$op?>" required> <?=$op?>. <?=htmlspecialchars($val)?></label><?php endforeach;elseif($qrow['question_type']==='true_false'):?><label class="choice"><input type="radio" name="answer[<?=$qrow['id']?>]" value="True" required> True</label><label class="choice"><input type="radio" name="answer[<?=$qrow['id']?>]" value="False"> False</label><?php else:?><textarea name="answer[<?=$qrow['id']?>]" required></textarea><?php endif;?></section><?php endwhile;?><button>Submit examination</button></form></main><script>
const deadline=<?=$deadline*1000?>;const form=document.getElementById('examForm');const timer=document.getElementById('timer');let autoSubmitted=false;
function submitAutomatically(){if(autoSubmitted)return;autoSubmitted=true;form.submit();}
function tick(){const remaining=Math.floor((deadline-Date.now())/1000);if(remaining<=0){timer.textContent='00:00';submitAutomatically();return;}const minutes=Math.floor(remaining/60);const seconds=remaining%60;timer.textContent=String(minutes).padStart(2,'0')+':'+String(seconds).padStart(2,'0');setTimeout(tick,250);}
tick();
</script></body></html>
