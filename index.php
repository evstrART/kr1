<?php
require_once 'config.php';


$message = '';
$messageType = '';

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'task_deleted':
            $message = 'Задача успешно удалена!';
            $messageType = 'success';
            break;
        case 'task_completed':
            $message = 'Задача отмечена как выполненная!';
            $messageType = 'success';
            break;
        case 'task_uncompleted':
            $message = 'Задача отмечена как не выполненная!';
            $messageType = 'info';
            break;
    }
}

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'invalid_id':
            $message = 'Неверный ID задачи!';
            $messageType = 'danger';
            break;
        case 'task_not_found':
            $message = 'Задача не найдена!';
            $messageType = 'danger';
            break;
        case 'delete_failed':
            $message = 'Ошибка при удалении задачи!';
            $messageType = 'danger';
            break;
        case 'status_update_failed':
            $message = 'Ошибка при обновлении статуса задачи!';
            $messageType = 'danger';
            break;
    }
}


try {
    $stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
    $tasks = $stmt->fetchAll();
} catch(PDOException $e) {
    die("Ошибка при получении задач: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Система управления задачами</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    Система управления задачами
                </h1>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Список дел</h2>
                    <a href="add.php" class="btn btn-primary">
                        ➕ Добавить задачу
                    </a>
                </div>

                <?php if (empty($tasks)): ?>
                    <div class="alert alert-info">
                        ℹ️ У вас пока нет задач. 
                        <a href="add.php" class="alert-link">Добавьте первую задачу</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Описание</th>
                                    <th>Приоритет</th>
                                    <th>Срок выполнения</th>
                                    <th>Статус</th>
                                    <th>Дата создания</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $task): ?>
                                    <tr class="<?php echo $task['status'] === 'выполнена' ? 'task-completed' : ''; ?>">
                                        <td><?php echo htmlspecialchars($task['title']); ?></td>
                                        <td><?php echo htmlspecialchars($task['description'] ?? ''); ?></td>
                                        <td>
                                            <span class="priority-<?php echo $task['priority']; ?>">
                                                <?php echo ucfirst($task['priority']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($task['due_date']): ?>
                                                <?php 
                                                $dueDate = new DateTime($task['due_date']);
                                                $today = new DateTime();
                                                $diff = $today->diff($dueDate);
                                                
                                                if ($dueDate < $today && $task['status'] !== 'выполнена') {
                                                    echo '<span class="due-date-overdue">';
                                                } elseif ($dueDate->format('Y-m-d') === $today->format('Y-m-d')) {
                                                    echo '<span class="due-date-today">';
                                                } else {
                                                    echo '<span>';
                                                }
                                                echo date('d-m-Y', strtotime($task['due_date']));
                                                echo '</span>';
                                                ?>
                                            <?php else: ?>
                                                <span class="text-muted">Не указан</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $task['status'] === 'выполнена' ? 'bg-success' : 'bg-warning'; ?>">
                                                <?php echo $task['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d-m-Y H:i', strtotime($task['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <?php if ($task['status'] !== 'выполнена'): ?>
                                                <a href="update_status.php?id=<?php echo $task['id']; ?>" 
                                                   class="btn btn-success btn-sm" 
                                                   onclick="return confirm('Отметить задачу как выполненную?')">
                                                    ✅
                                                </a>
                                                <?php endif; ?>
                                                
                                                <a href="edit.php?id=<?php echo $task['id']; ?>" 
                                                   class="btn btn-primary btn-sm">
                                                    ✏️
                                                </a>
                                                
                                                <a href="delete.php?id=<?php echo $task['id']; ?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Вы уверены, что хотите удалить эту задачу?')">
                                                    🗑️
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
