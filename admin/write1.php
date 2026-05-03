<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = $_POST['data'];
    $content = $_POST['content'];

    $stmt = $connect->prepare("INSERT INTO news (data, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $data, $content);
    $stmt->execute();
    $stmt->close();

    header("Location: news.php");
    exit();
}
?>