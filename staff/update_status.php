<?php require '../config/db.php'; require '../includes/auth.php'; require_role('staff'); include '../includes/header.php';
$id=(int)$_GET['id']; $statuses=$pdo->query("SELECT * FROM status_master WHERE name IN ('In Progress','Resolved','Escalated')")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $status=(int)$_POST['status_id']; $remark=trim($_POST['remark']);
 $pdo->prepare('UPDATE complaints SET status_id=? WHERE id=?')->execute([$status,$id]);
 $pdo->prepare('INSERT INTO complaint_history(complaint_id,status_id,updated_by,remark) VALUES(?,?,?,?)')->execute([$id,$status,$_SESSION['user']['id'],$remark]);
 if(isset($_FILES['proof']) && $_FILES['proof']['error']==0){
   $ext=pathinfo($_FILES['proof']['name'],PATHINFO_EXTENSION); $name='action_'.$id.'_'.time().'.'.$ext; $path='../uploads/'.$name;
   move_uploaded_file($_FILES['proof']['tmp_name'],$path);
   $pdo->prepare('INSERT INTO complaint_attachments(complaint_id,file_path,attachment_type) VALUES(?,?,?)')->execute([$id,'uploads/'.$name,'action_proof']);
 }
 echo '<div class="card success">Status updated.</div>';
}
?>
<div class="card"><h2>Update Complaint Status</h2><form method="post" enctype="multipart/form-data"><label>Status</label><select name="status_id"><?php foreach($statuses as $s) echo "<option value='{$s['id']}'>{$s['name']}</option>"; ?></select><label>Remark</label><textarea name="remark" required></textarea><label>Action Proof</label><input type="file" name="proof"><button class="btn">Update</button></form></div><?php include '../includes/footer.php'; ?>
