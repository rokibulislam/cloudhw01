<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');

    if ($title !== '') {
        $stmt = $pdo->prepare("INSERT INTO tasks (title) VALUES (:title)");
        $stmt->execute(['title' => $title]);
    }

    header("Location: index.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
    $stmt->execute(['id' => $id]);

    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("SELECT id, title, created_at FROM tasks ORDER BY id DESC");
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP MySQL Task App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>PHP MySQL Task App</h1>
        <p class="subtitle">Simple Azure homework demo application</p>

        <form method="post" class="task-form">
            <input type="text" name="title" placeholder="Enter a task" required>
            <button type="submit">Add Task</button>
        </form>

        <h2>Task List</h2>

        <?php if (empty($tasks)): ?>
            <p>No tasks yet.</p>
        <?php else: ?>
            <ul class="task-list">
                <?php foreach ($tasks as $task): ?>
                    <li>
                        <div>
                            <strong><?php echo htmlspecialchars($task['title']); ?></strong><br>
                            <small><?php echo htmlspecialchars($task['created_at']); ?></small>
                        </div>
                        <a class="delete-btn" href="?delete=<?php echo $task['id']; ?>" onclick="return confirm('Delete this task?')">Delete</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</body>
</html>