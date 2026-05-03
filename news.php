
<?php
$pageTitle = "Новости | Инженерная академия КР";
include "header.php"; ?>
<div class="mains">
<h2 class="page-title">
    Новости Инженерной академии Кыргызской Республики
</h2>
<?php
	 include "connect.php";
    /* if($query == true)
	 {
	    echo "<center>Таблицанын талаалары тандалды!</center><br>";
     }
     else 
	 {
        echo "<center>Таблицанын талаалары тандалбады!</center><br>";
     }	
	 */
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$limit = 2;
$offset = ($page - 1) * $limit;

/* Общее количество записей */
$res_count = mysqli_query($connect, "SELECT COUNT(*) FROM news");
$row = mysqli_fetch_row($res_count);
$total = $row[0];

$total_pages = ceil($total / $limit);

if ($page > $total_pages && $total_pages > 0) {
    $page = $total_pages;
}

/* Получение новостей */
$query = mysqli_query($connect, 
    "SELECT * FROM news ORDER BY data DESC LIMIT $offset, $limit"
);

if(mysqli_num_rows($query) == 0) {
    echo "Нет записей";
} else {

    echo '<div class="news-list">';

    while($article = mysqli_fetch_assoc($query)) {
        echo '<div class="news-card">';
        echo '<div class="news-date">'.htmlspecialchars($article['data']).'</div>';

        $text = strip_tags($article['content']);
        $short = mb_substr($text, 0, 250);

        echo '<div class="news-content">'.nl2br(htmlspecialchars($short)).'...</div>';
        echo '<a class="read-more" href="news_detail.php?id='.(int)$article['id'].'">Читать полностью</a>';
        echo '</div>';
    }

    echo '</div>';

    /* Пагинация */
    if ($total_pages > 1) {
        echo '<div class="pagination">';

        if ($page > 1) {
            echo '<a class="pagination-link" href="news.php?page='.($page-1).'">Предыдущий</a>';
        }

        for ($i = 1; $i <= $total_pages; $i++) {
            if ($i == $page) {
                echo '<span class="pagination-current">'.$i.'</span>';
            } else {
                echo '<a class="pagination-link" href="news.php?page='.$i.'">'.$i.'</a>';
            }
        }

        if ($page < $total_pages) {
            echo '<a class="pagination-link" href="news.php?page='.($page+1).'">Следующий</a>';
        }

        echo '</div>';
    }
}


?>   
</div>
<div class="message">
<h2 class="message-title">Объявления</h2>
<ul>
	<li>
		<a href="http://info-iae.ru/ru/o-deyatelnosti-azerbajdzhanskoj-inzhenernoj-akademii/">О деятельности Азербайджанской инженерной академии</a>
	</li>
	<li>
		<a href="http://info-iae.ru/ru/27-noyabrya-2024-goda-sostoyalos-sobranie-predstavitelej-mezhdunarodnoj-obshhestvennoj-organizacii-mezhdunarodnaya-inzhenernaya-akademiya/">27 ноября 2024 года состоялось Собрание представителей Международной общественной организации «Международная инженерная академия»</a>
	</li>
	
	
</ul>
</div>

<?php include "footer.php"; ?>