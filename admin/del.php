<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'connect.php';

if (isset($_GET["id"])) {

    $id = (int)$_GET["id"];

    $stmt = $connect->prepare("DELETE FROM news WHERE id=?");

    if (!$stmt) {
        die("Ошибка запроса: " . $connect->error);
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit();
}

header("Location: admin.php");
exit();