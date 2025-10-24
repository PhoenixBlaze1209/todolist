<?php
include 'db.php';
$id = $_GET['id'];

if (isset($_POST['update'])) {
  $title = $_POST['title'];
  $description = $_POST['description'];
  $conn->query("UPDATE tasks SET title='$title', description='$description' WHERE id=$id");
  header("Location: index.php");
}

$result = $conn->query("SELECT * FROM tasks WHERE id=$id");
$task = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Task</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>body{background:#f9f5f2;}</style>
</head>
<body class="flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded-3xl shadow-lg w-full max-w-md border">
    <h1 class="text-2xl font-bold mb-6 text-gray-700">Edit Task</h1>
    <form method="POST">
      <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" class="w-full mb-4 p-3 border rounded-lg" required>
      <textarea name="description" placeholder="Add a note..." class="w-full mb-4 p-3 border rounded-lg"><?= htmlspecialchars($task['description']) ?></textarea>
      <div class="flex justify-between items-center">
        <a href="index.php" class="text-gray-500 hover:underline">Back</a>
        <button name="update" class="bg-[#d4b5a7] hover:bg-[#c9a392] text-white px-4 py-2 rounded-lg transition">Save</button>
      </div>
    </form>
  </div>
</body>
</html>
