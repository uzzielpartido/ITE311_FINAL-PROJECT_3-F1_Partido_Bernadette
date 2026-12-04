<?php
require __DIR__ . '/includes/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $stmt = db()->prepare('INSERT INTO tasks (title, subject) VALUES (?, ?)');
    $stmt->execute([$title, $subject]);
    $message = 'Task added!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Add Task</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<header><h1>Add a Task</h1></header>
<main>
  <p class="success"><?= htmlspecialchars($message) ?></p>
  <form method="post">
    <label>Task title<br><input type="text" name="title"></label><br>
    <label>Subject<br><input type="text" name="subject"></label><br>
    <button type="submit">Save Task</button>
  </form>
  <p><a href="index.php">&larr; Back</a></p>
</main>
</body>
</html>
