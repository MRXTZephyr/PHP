<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = $_POST['data'];
    $content = $_POST['content'];

    $stmt = $connect->prepare("INSERT INTO news (data, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $data, $content);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Добавить новость</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow p-4">
<h3 class="mb-4">Добавить новость</h3>

<form method="POST">
<div class="mb-3">
<label class="form-label">Дата</label>
<input type="date" name="data" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Текст новости</label>
<textarea name="content" class="form-control" rows="5" required></textarea>
</div>

<button class="btn btn-primary">Сохранить</button>
<a href="admin.php" class="btn btn-secondary">Назад</a>
</form>

</div>
</div>

</body>
</html>