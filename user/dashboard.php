<?php require '../config/db.php'; require '../includes/auth.php'; require_role('user'); include '../includes/header.php';
$stmt=$pdo->prepare('SELECT c.*, s.name status_name FROM complaints c JOIN status_master s ON c.status_id=s.id WHERE user_id=? ORDER BY c.id DESC');
$stmt->execute([$_SESSION['user']['id']]); $rows=$stmt->fetchAll();
?>
<div class="hero"><h1>User Dashboard</h1><a class="btn" href="complaint_new.php">Register Complaint</a></div>
<div class="card"><h2>My Complaints</h2><table><tr><th>ID</th><th>Title</th><th>Status</th><th>SLA</th><th>Action</th></tr>
<?php foreach($rows as $r): ?><tr>
<td><?= $r['complaint_code'] ?></td><td><?= htmlspecialchars($r['title']) ?></td><td><span class="badge"><?= $r['status_name'] ?></span></td>
<td><?= strtotime($r['resolution_due']) < time() && !in_array($r['status_name'],['Resolved','Closed']) ? '<span class="danger">Overdue</span>' : 'OK' ?></td>
<td><a class="btn blue" href="complaint_view.php?id=<?= $r['id'] ?>">View</a></td></tr><?php endforeach; ?>
</table></div><?php include '../includes/footer.php'; ?>
