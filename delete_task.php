<?php
require 'connection.php';
if (isset($_GET['id'])) {
    $task_id = $_GET['id'];
    $sql = "DELETE FROM tasks WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    $stmt->bindParam(':id', $task_id);
    $stmt->execute();
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
}
header("location:index.php");
  exit();
?>