<?php
require_once 'config.php';

$task_id = $_GET['id'] ?? null;

if (!$task_id || !is_numeric($task_id)) {
    header('Location: index.php?error=invalid_id');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id FROM tasks WHERE id = ?");
    $stmt->execute([$task_id]);
    
    if (!$stmt->fetch()) {
        header('Location: index.php?error=task_not_found');
        exit;
    }
    
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$task_id]);
    
    header('Location: index.php?success=task_deleted');
    exit;
    
} catch(PDOException $e) {
    header('Location: index.php?error=delete_failed');
    exit;
}
?>

