<?php
require __DIR__ . '/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'done') {
        db()->prepare('UPDATE tasks SET done = 1 WHERE id = ?')->execute([$id]);
    } elseif (($_POST['action'] ?? '') === 'delete') {
        db()->prepare('DELETE FROM tasks WHERE id = ?')->execute([$id]);
    }
}
header('Location: tasks.php');
exit;
