<?php
require_once 'config.php';

$message = '';
$messageType = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'средний';
    $due_date = $_POST['due_date'] ?? null;
    
    if (empty($title)) {
        $message = 'Название задачи обязательно для заполнения!';
        $messageType = 'danger';
    } elseif ($due_date && $due_date < date('Y-m-d')) {
        $message = 'Нельзя выбрать дату в прошлом!';
        $messageType = 'danger';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO tasks (title, description, priority, due_date) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$title, $description, $priority, $due_date ?: null]);
            
            $message = 'Задача успешно добавлена!';
            $messageType = 'success';
            
            $title = '';
            $description = '';
            $priority = 'средний';
            $due_date = '';
            
        } catch(PDOException $e) {
            $message = 'Ошибка при добавлении задачи: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить задачу - Система управления задачами</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0">
                            ➕ Добавить новую задачу
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="title" class="form-label">
                                    📝 Название задачи *
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="title" 
                                       name="title" 
                                       value="<?php echo htmlspecialchars($title ?? ''); ?>" 
                                       required 
                                       maxlength="255"
                                       placeholder="Введите название задачи">
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    📄 Описание
                                </label>
                                <textarea class="form-control" 
                                          id="description" 
                                          name="description" 
                                          rows="4" 
                                          placeholder="Введите подробное описание задачи (необязательно)"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="priority" class="form-label">
                                    🏷️ Приоритет
                                </label>
                                <select class="form-select" id="priority" name="priority">
                                    <option value="низкий" <?php echo ($priority ?? '') === 'низкий' ? 'selected' : ''; ?>>
                                        🟢 Низкий
                                    </option>
                                    <option value="средний" <?php echo ($priority ?? '') === 'средний' ? 'selected' : ''; ?>>
                                        🟡 Средний
                                    </option>
                                    <option value="высокий" <?php echo ($priority ?? '') === 'высокий' ? 'selected' : ''; ?>>
                                        🔴 Высокий
                                    </option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="due_date" class="form-label">
                                    📅 Срок выполнения
                                </label>
                                <input type="date" 
                                       class="form-control" 
                                       id="due_date" 
                                       name="due_date" 
                                       value="<?php echo htmlspecialchars($due_date ?? ''); ?>"
                                       min="<?php echo date('Y-m-d'); ?>">
                                <div class="form-text">Укажите дату, до которой нужно выполнить задачу (необязательно).</div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="index.php" class="btn btn-secondary me-md-2">
                                    ← Назад к списку
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    💾 Сохранить задачу
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        document.getElementById('due_date').addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0); 
            
            if (selectedDate < today) {
                alert('Нельзя выбрать дату в прошлом!');
                this.value = '';
            }
        });
        
        document.querySelector('form').addEventListener('submit', function(e) {
            const dueDate = document.getElementById('due_date').value;
            if (dueDate) {
                const selectedDate = new Date(dueDate);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (selectedDate < today) {
                    e.preventDefault();
                    alert('Нельзя выбрать дату в прошлом!');
                    return false;
                }
            }
        });
    </script>
</body>
</html>
