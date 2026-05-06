<?php require 'config/db.php'; require 'includes/auth.php'; include 'includes/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email']); $pass=$_POST['password'];
  $stmt=$pdo->prepare('SELECT u.*, r.name role FROM users u JOIN roles r ON u.role_id=r.id WHERE email=?');
  $stmt->execute([$email]); $u=$stmt->fetch();
  if($u && password_verify($pass,$u['password'])){
    $_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
    setcookie('theme', $_POST['theme'] ?? 'light', time()+86400*30, '/');
    redirect_dashboard($u['role']);
  } else echo '<div class="alert">Invalid email or password</div>';
}
?>
<div class="card"><h2>Login</h2><p>Demo: user@gmail.com / staff@gmail.com / admin@gmail.com — password: 123456</p><form method="post">
<label>Email</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" required>
<label>Theme Cookie</label><select name="theme"><option value="light">Light</option><option value="dark">Dark</option></select>
<button class="btn">Login</button>
</form></div><?php include 'includes/footer.php'; ?>
