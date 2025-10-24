<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cozy To-Do List</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: #f9f5f2;
      font-family: 'Inter', sans-serif;
    }
    .glass {
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.6);
    }
  </style>
</head>
<body class="flex flex-col items-center py-12">

  <div class="w-full max-w-2xl glass p-8 rounded-3xl shadow-lg border border-gray-200">
    <h1 class="text-4xl font-bold text-center text-[#4b5563] mb-8">
      ☕ My-Kofe To-Do List
    </h1>

    <!-- Add Task Form -->
    <form action="add.php" method="POST" class="flex flex-col sm:flex-row gap-3 mb-8">
      <input type="text" name="title" placeholder="Write a task..." required
        class="flex-1 p-3 rounded-xl border border-gray-300 bg-[#fdfdfc] focus:outline-none focus:ring-2 focus:ring-[#d4b5a7] placeholder:text-gray-400">
      <button class="bg-[#d4b5a7] hover:bg-[#c9a392] text-white px-6 py-3 rounded-xl shadow-sm transition">
        Add
      </button>
    </form>

    <!-- Task List -->
    <div class="space-y-4">
      <?php
      $result = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
      if ($result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
      ?>
        <div class="flex justify-between items-center p-4 rounded-2xl bg-white shadow-sm border hover:shadow-md transition">
          <div>
            <h2 class="text-lg font-semibold <?= $row['is_done'] ? 'line-through text-gray-400' : 'text-gray-700' ?>">
              <?= htmlspecialchars($row['title']) ?>
            </h2>
            <?php if($row['description']): ?>
              <p class="text-sm text-gray-500 mt-1"><?= htmlspecialchars($row['description']) ?></p>
            <?php endif; ?>
          </div>

          <div class="flex items-center gap-3">
            <a href="toggle.php?id=<?= $row['id'] ?>"
               class="px-3 py-1 text-sm rounded-lg <?= $row['is_done'] ? 'bg-yellow-300 hover:bg-yellow-400 text-gray-800' : 'bg-green-400 hover:bg-green-500 text-white' ?> transition">
               <?= $row['is_done'] ? 'Undo' : 'Done' ?>
            </a>
            <a href="update.php?id=<?= $row['id'] ?>" class="text-[#8b5e34] hover:underline">Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>" class="text-[#b91c1c] hover:underline" onclick="return confirm('Delete this task?')">Delete</a>
          </div>
        </div>
      <?php 
        endwhile;
      else:
        echo "<p class='text-center text-gray-500'>✨ No tasks yet. Enjoy your day and add one above!</p>";
      endif;
      ?>
    </div>
  </div>



</body>
</html>
