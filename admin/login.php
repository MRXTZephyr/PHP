<?php
session_start();
require_once "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = $_POST['login'];
    $password = $_POST['password'];

    $query = mysqli_query($connect, "SELECT * FROM admin WHERE login='$login'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Неверный логин или пароль";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

<div class="card p-4 shadow" style="width: 350px;">
    <h4 class="text-center mb-3">Вход в админку</h4>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="login" class="form-control mb-3" placeholder="Логин" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Пароль" required>
        <button class="btn btn-dark w-100">Войти</button>
    </form>
</div>

</body>
</html>