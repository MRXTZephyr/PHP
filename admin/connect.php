<?php
if (basename($_SERVER['PHP_SELF']) == 'connect.php') {
    die("Доступ запрещён.");
}

$host = "localhost";
$user = "root";
$password = "";
$db = "iakr";

$connect = new mysqli($host, $user, $password, $db);

if ($connect->connect_error) {
    die("Ошибка подключения: " . $connect->connect_error);
}

$connect->set_charset("utf8mb4");
?>