<?php
include "db.php";

if (isset($_POST['save'])) {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];

    $stmt = $pdo->prepare(
        "INSERT INTO tasks (title, description, status, due_date)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([$title, $description, $status, $due_date]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>➕ Add New Task</h1>
        <a href="index.php" class="add-btn">Back to Dashboard</a>
    </div>

    <form method="POST">

        <label>Task Title</label>
        <input
            type="text"
            name="title"
            placeholder="Enter task title"
            required
        >

        <label>Description</label>
        <textarea
            name="description"
            placeholder="Enter task description"
            required
        ></textarea>

        <label>Status</label>
        <select name="status" required>
            <option value="">Select Status</option>
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>

        <label>Due Date</label>
        <input
            type="date"
            name="due_date"
            required
        >

        <button type="submit" name="save">
            Save Task
        </button>

    </form>

</div>

</body>
</html>

