<?php require '../config/db.php'; require '../includes/auth.php'; require_role('staff'); include '../includes/header.php';
$stmt=$pdo->prepare('SELECT c.*, s.name status_name FROM complaints c JOIN assignments a ON c.id=a.complaint_id JOIN status_master s ON c.status_id=s.id WHERE a.staff_id=? ORDER BY c.id DESC');
$stmt->execute([$_SESSION['user']['id']]); $rows=$stmt->fetchAll();
?>
<div class="card"><h2>Assigned Complaints</h2><table><tr><th>ID</th><th>Title</th><th>Status</th><th>Action</th></tr><?php foreach($rows as $r): ?><tr><td><?= $r['complaint_code'] ?></td><td><?= htmlspecialchars($r['title']) ?></td><td><?= $r['status_name'] ?></td><td><a class="btn" href="update_status.php?id=<?= $r['id'] ?>">Update</a></td></tr><?php endforeach; ?></table></div><?php include '../includes/footer.php'; ?>
