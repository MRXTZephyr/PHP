<?php
session_start();
require_once "connect.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($connect, "SELECT * FROM news ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-2 bg-dark text-white min-vh-100 p-3">
            <h4>Admin Panel</h4>
            <hr>
            <a href="admin.php" class="btn btn-outline-light w-100 mb-2">Новости</a>
            <a href="write.php" class="btn btn-outline-light w-100 mb-2">Добавить новость</a>
            <a href="logout.php" class="btn btn-danger w-100">Выход</a>
        </div>

        <!-- Content -->
        <div class="col-10 p-4">
            <h2 class="mb-4">Список новостей</h2>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Заголовок</th>
                        <th>Дата</th>
                        <th width="200">Действия</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= mb_substr(strip_tags($row['content']), 0, 50) ?>...</td>
                        <td><?= $row['data'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Редактировать</a>
                            <a href="del.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Удалить новость?')">Удалить</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

        </div>

    </div>
</div>

</body>
</html>