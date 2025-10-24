<?php
include 'db.php';
$id = $_GET['id'];

$conn->query("UPDATE tasks SET is_done = IF(is_done=1, 0, 1) WHERE id=$id");
header("Location: index.php");
?>
