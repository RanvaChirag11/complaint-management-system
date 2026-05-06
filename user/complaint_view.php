<?php require '../config/db.php'; require '../includes/auth.php'; require_login(); include '../includes/header.php';
$id=(int)$_GET['id'];
$stmt=$pdo->prepare('SELECT c.*, cat.name category, s.name status_name, w.name ward, a.name area, sp.name spot FROM complaints c JOIN complaint_categories cat ON c.category_id=cat.id JOIN status_master s ON c.status_id=s.id JOIN wards w ON c.ward_id=w.id JOIN areas a ON c.area_id=a.id JOIN area_spots sp ON c.spot_id=sp.id WHERE c.id=?');
$stmt->execute([$id]); $c=$stmt->fetch();
$h=$pdo->prepare('SELECT h.*, s.name status_name, u.name updater FROM complaint_history h JOIN status_master s ON h.status_id=s.id JOIN users u ON h.updated_by=u.id WHERE complaint_id=? ORDER BY h.id'); $h->execute([$id]);
?>
<div class="card"><h2><?= htmlspecialchars($c['complaint_code']) ?> - <?= htmlspecialchars($c['title']) ?></h2>
<p><b>Status:</b> <?= $c['status_name'] ?> | <b>Category:</b> <?= $c['category'] ?> | <b>Area:</b> <?= $c['ward'].' > '.$c['area'].' > '.$c['spot'] ?></p>
<p><?= nl2br(htmlspecialchars($c['description'])) ?></p><p><?= $c['is_repeated'] ? '<span class="danger">Repeated complaint flagged</span>' : '' ?></p></div>
<div class="card"><h3>Complaint Timeline</h3><div class="timeline"><?php foreach($h as $x): ?><div><b><?= $x['status_name'] ?></b> by <?= htmlspecialchars($x['updater']) ?><br><small><?= $x['created_at'] ?></small><p><?= htmlspecialchars($x['remark']) ?></p></div><?php endforeach; ?></div></div>
<?php include '../includes/footer.php'; ?>
