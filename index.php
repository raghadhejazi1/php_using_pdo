<?php
require 'connection.php';

$sql_get_tasks = 'SELECT * FROM tasks';
$stmt_select = $pdo->prepare($sql_get_tasks);
$stmt_select->execute();

$tasks = $stmt_select->fetchAll(PDO::FETCH_ASSOC);
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">
        <form action="add_task.php" method="post" class="mt-5">
            <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Task Name</label>
                <input type="text" class="form-control" name="task_name" id="task_name" placeholder="name@example.com">
            </div>
            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Task description</label>
                <textarea class="form-control" name="task_description" id="task_description" rows="3"></textarea>
            </div>
            <button type="submit" name="add_task" class="btn btn-primary">Submit</button>

        </form>
    </div>
    <div class="container mt-5">
        
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tasks as $task) { ?>
                <tr>
                    <th scope="row"><?= $task['id']; ?></th>
                    <td><?= $task['name']; ?></td>
                    <td>
                        <a href="show_task.php?slug=<?= $task['slug']; ?>" class="btn btn-primary btn-sm">show</a>
                        <a href="edit_task.php?id=<?= $task['id']; ?>" class="btn btn-primary btn-sm">update</a>
                        <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn btn-primary btn-sm" onclick="return confirm ('Are you sure you want to delete this task?')">delete</a>
                    </td>

                </tr>
            <?php } ?>

        </tbody>
    </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>