<?php
require 'connection.php';

if (!isset($_GET['id'])) {
    echo "No ID provided";
    exit();
}

$id = $_GET['id'];

// SELECT
$sql = "SELECT * FROM tasks WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    echo "Task not found";
    exit();
}

// UPDATE
if (isset($_POST["update_task"])) {

    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql = "UPDATE tasks 
            SET name = :name, descriotion = :descriotion 
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':descriotion' => $description,
        ':id' => $id
    ]);

    echo "updated successfully";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
    <form method="post">
        <input type="text" name="name" id="name" value="<?= $task['name']; ?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
        <textarea class="form-control" name="description" id="description"> <?= $task['descriotion']; ?></textarea>

        <button type="submit" name="update_task">update_task</button>

    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>