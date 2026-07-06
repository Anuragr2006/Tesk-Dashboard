<?php
include "db.php";

$totalTasks = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
$stmt = $pdo->query("SELECT * FROM tasks ORDER BY id DESC");
?>

<!-- ak9910950@gmail.com -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>📋 Task Manager Dashboard</h1>

        <a href="add.php" class="add-btn">+ Add New Task</a>
    </div>

    <div class="summary">
        Total Tasks: <?= htmlspecialchars($totalTasks) ?>
    </div>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($stmt as $row): ?>

            <tr>

                <td><?= htmlspecialchars($row['id']) ?></td>

                <td><?= htmlspecialchars($row['title']) ?></td>

                <td><?= htmlspecialchars($row['description']) ?></td>

                <td><?= htmlspecialchars($row['status']) ?></td>

                <td><?= htmlspecialchars($row['due_date']) ?></td>

                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="edit-btn">
                        Edit
                    </a>

                    <a href="delete.php?id=<?= $row['id'] ?>"
                       class="delete-btn"
                       onclick="return confirm('Are you sure you want to delete this task?');">
                        Delete
                    </a>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

</body>
</html>

