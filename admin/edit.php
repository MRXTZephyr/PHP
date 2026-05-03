<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include "connect.php";

$id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = $_POST['data'];
    $content = $_POST['content'];

    $stmt = $connect->prepare("UPDATE news SET data=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $data, $content, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit;
}

$stmt = $connect->prepare("SELECT * FROM news WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Редактировать</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow p-4">
<h3 class="mb-4">Редактировать новость</h3>

<form method="POST">
<div class="mb-3">
<label class="form-label">Дата</label>
<input type="date" name="data" class="form-control" value="<?= $row['data'] ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Текст</label>
<textarea name="content" class="form-control" rows="5" required><?= htmlspecialchars($row['content']) ?></textarea>
</div>

<button class="btn btn-success">Обновить</button>
<a href="admin.php" class="btn btn-secondary">Назад</a>
</form>

</div>
</div>

</body>
</html>