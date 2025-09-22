<?php
require_once 'config.php';


$task_id = $_GET['id'] ?? null;

if (!$task_id || !is_numeric($task_id)) {
    header('Location: index.php?error=invalid_id');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, status FROM tasks WHERE id = ?");
    $stmt->execute([$task_id]);
    $task = $stmt->fetch();
    
    if (!$task) {
        header('Location: index.php?error=task_not_found');
        exit;
    }
    
    $new_status = $task['status'] === 'выполнена' ? 'не выполнена' : 'выполнена';
    
    $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $task_id]);
    
    $message = $new_status === 'выполнена' ? 'task_completed' : 'task_uncompleted';
    header('Location: index.php?success=' . $message);
    exit;
    
} catch(PDOException $e) {
    header('Location: index.php?error=status_update_failed');
    exit;
}
?>

