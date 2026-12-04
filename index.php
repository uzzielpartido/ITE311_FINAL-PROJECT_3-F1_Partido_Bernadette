<?php
$pages = [
    'add.php'    => 'Add a Task',
    'tasks.php'  => 'View Tasks',
    'search.php' => 'Search Tasks',
];
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Student Task Manager</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<header><h1>Student Task Manager</h1></header>
<main>
  <h2>Welcome!</h2>
  <p>Keep track of your school tasks in one place.</p>
  <ul>
  <?php foreach ($pages as $file => $label): ?>
    <?php if (file_exists(__DIR__ . '/' . $file)): ?>
      <li><a href="<?= $file ?>"><?= $label ?></a></li>
    <?php endif; ?>
  <?php endforeach; ?>
  </ul>
</main>
</body>
</html>
