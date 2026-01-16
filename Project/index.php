<?php
$pdo = new PDO("mysql:host=localhost;dbname=todo;charset=utf8mb4", "root", "0000");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$tasks = $pdo->query("SELECT * FROM tasks ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>TodoList</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Список задач</h1>

<form id="taskForm">
  <input type="text" id="taskInput" placeholder="Новая задача" required>
  <button type="submit">Добавить</button>
</form>

<ul id="taskList">
  <?php foreach ($tasks as $task): ?>
    <li data-id="<?= $task['id'] ?>" class="<?= $task['is_completed'] ? 'done' : '' ?>">
      <span><?= htmlspecialchars($task['task']) ?></span>
      <div class="checkboxes">
      <button class="toggle">✔</button>
      <button class="delete">✖</button>
      </div>
      
    </li>
  <?php endforeach; ?>
</ul>

<script src="script.js" defer></script>
</body>
</html>