<?php
require __DIR__ . '/includes/db.php';
$q = trim($_GET['q'] ?? '');
$results = [];
if ($q !== '') {
    $stmt = db()->prepare('SELECT * FROM tasks WHERE title LIKE ? OR subject LIKE ? ORDER BY id DESC');
    $stmt->execute(["%$q%", "%$q%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Search Tasks</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<header><h1>Search Tasks</h1></header>
<main>
  <form method="get">
    <input type="text" name="q" placeholder="Search title or subject" value="<?= htmlspecialchars($q) ?>">
    <button type="submit">Search</button>
  </form>
  <?php if ($q !== ''): ?>
    <p><?= count($results) ?> result(s) for "<?= htmlspecialchars($q) ?>"</p>
  <?php endif; ?>
  <ul>
    <?php foreach ($results as $r): ?>
      <li><?= htmlspecialchars($r['title']) ?> (<?= htmlspecialchars($r['subject']) ?>)</li>
    <?php endforeach; ?>
  </ul>
  <?php if ($q !== '' && !$results): ?><p>No matching tasks found.</p><?php endif; ?>
  <p><a href="index.php">&larr; Back</a></p>
</main>
</body>
</html>
