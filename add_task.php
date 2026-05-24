<?php
require 'connection.php';
if (isset($_POST['add_task'])) {
    $id = null;
    $task_name = $_POST['task_name'];
    $task_description = $_POST['task_description'];
    $task_slug = strtolower(str_replace('', '-', $task_name));
    $sql = "INSERT INTO tasks VALUES (:id , :name , :slug , :description)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $task_name);
    $stmt->bindParam(':slug', $task_slug);
    $stmt->bindParam(':description', $task_description);
    $stmt->execute();


    // $stmt->execute([
    //     ':id' => null,
    //     ':name' => $task_name,
    //     ':slug' => $task_slug,
    //     ':description' => $task_description
    // ]);
    header("location:index.php");
}
