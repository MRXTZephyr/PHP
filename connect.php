<?php
if (basename($_SERVER['PHP_SELF']) == 'connect.php') {
    die("Доступ запрещён.");
}

$host="localhost";
$user="root";
$password="";
$db="iakr";

$connect = mysqli_connect($host, $user, $password, $db);

if (!$connect) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

mysqli_set_charset($connect, "utf8mb4");
?>