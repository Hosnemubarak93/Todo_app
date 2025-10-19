<?php
// File path
$file = 'tasks.json';

// Load tasks
$tasks = [];
if (file_exists($file)) {
    $tasks = json_decode(file_get_contents($file), true);
    if (!is_array($tasks)) {
        $tasks = [];
    }
}

// Handle Add Task
if (isset($_POST['add'])) {
    $task = trim($_POST['task']);
    if ($task !== '') {
        $tasks[] = [
            'text' => htmlspecialchars($task),
            'done' => false
        ];
        file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
    }
    header("Location: index.php");
    exit;
}

// Handle Toggle Done/Undone
if (isset($_GET['toggle'])) {
    $index = (int)$_GET['toggle'];
    if (isset($tasks[$index])) {
        $tasks[$index]['done'] = !$tasks[$index]['done'];
        file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
    }
    header("Location: index.php");
    exit;
}

// Handle Delete Task
if (isset($_GET['delete'])) {
    $index = (int)$_GET['delete'];
    if (isset($tasks[$index])) {
        array_splice($tasks, $index, 1);
        file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
    }
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple To-Do App</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/milligram/1.4.1/milligram.min.css">
    <style>
        body { max-width: 600px; margin: 40px auto; }
        .done { text-decoration: line-through; color: gray; }
        .task-row { display: flex; justify-content: space-between; align-items: center; }
        .task-text { cursor: pointer; }
    </style>
</head>
<body>
    <h2>Simple To-Do App</h2>

    <!-- Add Task Form -->
    <form method="POST">
        <input type="text" name="task" placeholder="Enter a new task" required>
        <button type="submit" name="add">Add Task</button>
    </form>

    <ul>
        <?php foreach ($tasks as $index => $task): ?>
            <li class="task-row">
                <!-- Toggle done by clicking on text -->
                <a href="?toggle=<?= $index ?>" class="task-text <?= $task['done'] ? 'done' : '' ?>">
                    <?= $task['text'] ?>
                </a>
                <!-- Delete button -->
                <a href="?delete=<?= $index ?>" onclick="return confirm('Delete this task?')">Delete❌</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
