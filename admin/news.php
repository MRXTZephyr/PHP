<?php
include 'connect.php';

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$totalResult = $connect->query("SELECT COUNT(*) as total FROM news");
$totalRow = $totalResult->fetch_assoc();
$totalPages = ceil($totalRow['total'] / $limit);

$result = $connect->query("SELECT * FROM news ORDER BY data DESC LIMIT $offset, $limit");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Новости</title>
<link rel="stylesheet" href="style56.css">
</head>
<body>

<div class="admin-wrapper">
<h2>Новости</h2>

<?php while($row = $result->fetch_assoc()): ?>
<div class="news-card">
<div class="news-date"><?= $row['data'] ?></div>
<div><?= $row['content'] ?></div>
</div>
<?php endwhile; ?>

<div class="pagination">
<?php for($i=1; $i<=$totalPages; $i++): ?>
<a class="pagination-link" href="?page=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

</div>
</body>
</html>