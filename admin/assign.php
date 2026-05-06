<?php require '../config/db.php'; require '../includes/auth.php'; require_role('admin'); include '../includes/header.php';
$id=(int)$_GET['id']; $staff=$pdo->query("SELECT * FROM users WHERE role_id=2")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $staffId=(int)$_POST['staff_id'];
 $pdo->prepare('INSERT INTO assignments(complaint_id,staff_id,assigned_by) VALUES(?,?,?)')->execute([$id,$staffId,$_SESSION['user']['id']]);
 $pdo->prepare('UPDATE complaints SET status_id=3 WHERE id=?')->execute([$id]);
 $pdo->prepare('INSERT INTO complaint_history(complaint_id,status_id,updated_by,remark) VALUES(?,?,?,?)')->execute([$id,3,$_SESSION['user']['id'],'Assigned to staff']);
 echo '<div class="card success">Complaint assigned.</div>';
}
?>
<div class="card"><h2>Assign Complaint</h2><form method="post"><label>Staff</label><select name="staff_id"><?php foreach($staff as $s) echo "<option value='{$s['id']}'>{$s['name']}</option>"; ?></select><button class="btn">Assign</button></form></div><?php include '../includes/footer.php'; ?>
