<?php
include "db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];

    $stmt = $pdo->prepare(
        "UPDATE tasks
         SET title = ?, description = ?, status = ?, due_date = ?
         WHERE id = ?"
    );

    $stmt->execute([
        $title,
        $description,
        $status,
        $due_date,
        $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Task</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="header">
<h1>✏️ Edit Task</h1>

<a href="index.php" class="add-btn">
Back to Dashboard
</a>

</div>

<form method="POST">

<label>Task Title</label>

<input
type="text"
name="title"
value="<?= htmlspecialchars($task['title']) ?>"
required>

<label>Description</label>

<textarea
name="description"
required><?= htmlspecialchars($task['description']) ?></textarea>

<label>Status</label>

<select name="status" required>

<option value="Pending"
<?= $task['status']=="Pending" ? "selected" : "" ?>>
Pending
</option>

<option value="In Progress"
<?= $task['status']=="In Progress" ? "selected" : "" ?>>
In Progress
</option>

<option value="Completed"
<?= $task['status']=="Completed" ? "selected" : "" ?>>
Completed
</option>

</select>

<label>Due Date</label>

<input
type="date"
name="due_date"
value="<?= htmlspecialchars($task['due_date']) ?>"
required>

<button type="submit" name="update">
Update Task
</button>

</form>

</div>

</body>
</html>
