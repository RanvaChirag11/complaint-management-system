<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Road Complaint System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/complaint_project/assets/css/style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="<?php echo $_COOKIE['theme'] ?? 'light'; ?>">
<nav>
  <div class="brand">Road / Pathway Complaint System</div>
  <div>
    <?php if(isset($_SESSION['user'])): ?>
      <span><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
      <a href="/complaint_project/logout.php">Logout</a>
    <?php else: ?>
      <a href="/complaint_project/login.php">Login</a>
      <a href="/complaint_project/register.php">Register</a>
    <?php endif; ?>
  </div>
</nav>
<main>
