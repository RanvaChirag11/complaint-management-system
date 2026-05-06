<?php require '../config/db.php'; require '../includes/auth.php'; require_role('admin'); include '../includes/header.php';
$total=$pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn();
$over=$pdo->query("SELECT COUNT(*) FROM complaints c JOIN status_master s ON c.status_id=s.id WHERE resolution_due<NOW() AND s.name NOT IN ('Resolved','Closed')")->fetchColumn();
$repeat=$pdo->query('SELECT COUNT(*) FROM complaints WHERE is_repeated=1')->fetchColumn();
$rows=$pdo->query('SELECT c.*, s.name status_name FROM complaints c JOIN status_master s ON c.status_id=s.id ORDER BY c.id DESC')->fetchAll();
?>
<div class="grid"><div class="card"><h3>Total</h3><h1><?= $total ?></h1></div><div class="card"><h3>Overdue</h3><h1><?= $over ?></h1></div><div class="card"><h3>Repeated</h3><h1><?= $repeat ?></h1></div></div>
<div class="card"><h2>All Complaints</h2><a class="btn blue" href="report_reopened.php">Mandatory Report: Reopened Summary</a><br><br><table><tr><th>ID</th><th>Title</th><th>Status</th><th>Repeated</th><th>Action</th></tr><?php foreach($rows as $r): ?><tr><td><?= $r['complaint_code'] ?></td><td><?= htmlspecialchars($r['title']) ?></td><td><?= $r['status_name'] ?></td><td><?= $r['is_repeated']?'Yes':'No' ?></td><td><a class="btn" href="assign.php?id=<?= $r['id'] ?>">Assign/Update</a></td></tr><?php endforeach; ?></table></div><?php include '../includes/footer.php'; ?>
