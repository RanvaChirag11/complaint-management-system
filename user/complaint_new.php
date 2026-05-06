<?php require '../config/db.php'; require '../includes/auth.php'; require_role('user'); include '../includes/header.php';
$cats=$pdo->query('SELECT * FROM complaint_categories WHERE is_active=1')->fetchAll();
$wards=$pdo->query('SELECT * FROM wards')->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title=trim($_POST['title']); $desc=trim($_POST['description']);
  $category=(int)$_POST['category_id']; $ward=(int)$_POST['ward_id']; $area=(int)$_POST['area_id']; $spot=(int)$_POST['spot_id'];
  $priority=$_POST['priority']; $exact=trim($_POST['exact_location']);
  if(!$title || !$desc || !$category || !$ward || !$area || !$spot){ echo '<div class="alert">All required fields are mandatory.</div>'; }
  else {
    $dup=$pdo->prepare('SELECT COUNT(*) FROM complaints WHERE category_id=? AND spot_id=? AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)');
    $dup->execute([$category,$spot]); $isRepeated=$dup->fetchColumn()>0?1:0;
    $code='CMP'.date('YmdHis').rand(10,99); $status=1;
    $stmt=$pdo->prepare('INSERT INTO complaints(complaint_code,user_id,category_id,ward_id,area_id,spot_id,title,description,exact_location,priority,status_id,is_repeated,initial_response_due,resolution_due) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,DATE_ADD(NOW(), INTERVAL 7 HOUR),DATE_ADD(NOW(), INTERVAL 48 HOUR))');
    $stmt->execute([$code,$_SESSION['user']['id'],$category,$ward,$area,$spot,$title,$desc,$exact,$priority,$status,$isRepeated]);
    $cid=$pdo->lastInsertId();
    $pdo->prepare('INSERT INTO complaint_history(complaint_id,status_id,updated_by,remark) VALUES(?,?,?,?)')->execute([$cid,$status,$_SESSION['user']['id'],'Complaint submitted']);
    if(isset($_FILES['proof']) && $_FILES['proof']['error']==0){
      $allowed=['image/jpeg','image/png','application/pdf'];
      if(in_array($_FILES['proof']['type'],$allowed) && $_FILES['proof']['size'] <= 2*1024*1024){
        $ext=pathinfo($_FILES['proof']['name'],PATHINFO_EXTENSION); $name='proof_'.$cid.'_'.time().'.'.$ext; $path='../uploads/'.$name;
        move_uploaded_file($_FILES['proof']['tmp_name'],$path);
        $pdo->prepare('INSERT INTO complaint_attachments(complaint_id,file_path,attachment_type) VALUES(?,?,?)')->execute([$cid,'uploads/'.$name,'complaint_proof']);
      }
    }
    echo '<div class="card success">Complaint registered successfully. Complaint ID: '.$code.'</div>';
  }
}
?>
<div class="card"><h2>Register Road / Pathway Complaint</h2><div id="duplicateBox"></div><form method="post" enctype="multipart/form-data" onsubmit="return this.title.value.length>=5">
<label>Title</label><input name="title" minlength="5" required>
<label>Description</label><textarea name="description" required></textarea>
<label>Category</label><select name="category_id" id="category_id" onchange="checkDuplicate()" required><option value="">Select</option><?php foreach($cats as $c) echo "<option value='{$c['id']}'>{$c['name']}</option>"; ?></select>
<label>Ward</label><select name="ward_id" onchange="loadAreas(this.value)" required><option value="">Select Ward</option><?php foreach($wards as $w) echo "<option value='{$w['id']}'>{$w['name']}</option>"; ?></select>
<label>Area</label><select name="area_id" id="area_id" onchange="loadSpots(this.value)" required></select>
<label>Spot</label><select name="spot_id" id="spot_id" onchange="checkDuplicate()" required></select>
<label>Exact Location</label><input name="exact_location">
<label>Priority</label><select name="priority"><option>Low</option><option selected>Medium</option><option>High</option></select>
<label>Proof Image/PDF max 2MB</label><input type="file" name="proof" accept="image/jpeg,image/png,application/pdf">
<button class="btn">Submit Complaint</button></form></div><?php include '../includes/footer.php'; ?>
