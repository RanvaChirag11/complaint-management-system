<?php require 'config/db.php'; include 'includes/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']); $email=trim($_POST['email']); $pass=$_POST['password'];
  if($name && filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($pass)>=6){
    $stmt=$pdo->prepare('INSERT INTO users(name,email,password,role_id) VALUES(?,?,?,1)');
    $stmt->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
    echo '<div class="card success">Registration successful. Login now.</div>';
  } else echo '<div class="alert">Enter valid data. Password minimum 6 characters.</div>';
}
?>
<div class="card"><h2>User Registration</h2><form method="post">
<label>Name</label><input name="name" required>
<label>Email</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" minlength="6" required>
<button class="btn">Register</button>
</form></div><?php include 'includes/footer.php'; ?>
