<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo isset($pageTitle) ? $pageTitle : "Инженерная академия КР"; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" type="text/css" href="css/style.css?v=3.2.0">
</head>
<body>
<div class="container">

<div class="header">
    <h1>ИНЖЕНЕРНАЯ АКАДЕМИЯ КЫРГЫЗСКОЙ РЕСПУБЛИКИ</h1>
    <p class="subtitle">Web-сайт: www.iakr.kg</p>
</div>
	
<div class="nav">
<ul>
	<li><a href="index.php">Главная</a></li>   
	<li><a href="academy.php">Об Академии</a></li>          
    <li>
  <a href="news.php" class="<?php if($currentPage=='news.php') echo 'active'; ?>">
    Новости
  </a>
</li>
  <li><a href="membership.php">Членство</a></li>      
  <li><a href="developments.php">Разработки</a></li>
	<li><a href="conferences.php">Конференции</a></li>
	<li><a href="publications.php">Публикации</a></li>
	<li><a href="admin/admin.php">Админ блок</a></li>
</ul>
</div>