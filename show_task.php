<?php
require 'connection.php';
if (isset($_GET['slug'])) {
    $task_slug = $_GET['slug'];
    $sql = "SELECT * FROM tasks WHERE slug = :slug";
    $stmt = $pdo->prepare($sql);
    
    $stmt->bindParam(':slug', $task_slug);
    $stmt->execute();
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$task){
        echo "Task not found";
        exit();
    }
    

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?= $task['name'] ;?></h1>
    <p><?= $task['descriotion']; ?></p>
</body>
</html>
