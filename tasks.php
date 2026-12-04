<?php
require __DIR__ . '/includes/db.php';
$tasks = db()->query('SELECT * FROM tasks ORDER BY done ASC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Tasks</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<header><h1>My Tasks</h1></header>
<main>
  <table>
    <tr><th>Task</th><th>Subject</th><th>Status</th></tr>
    <?php foreach ($tasks as $t): ?>
      <tr>
        <td><?= htmlspecialchars($t['title']) ?></td>
        <td><?= htmlspecialchars($t['subject']) ?></td>
        <td><?= $t['done'] ? 'Done' : 'Pending' ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="index.php">&larr; Back</a></p>
</main>
</body>
</html>
