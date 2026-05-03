<?php
include "connect.php";

if(isset($_GET['id']))
{
    $id = intval($_GET['id']);
    $query = mysqli_query($connect, "SELECT * FROM news WHERE id=$id");

    if(mysqli_num_rows($query) > 0)
    {
        $article = mysqli_fetch_assoc($query);
        $pageTitle = "Новость от " . $article['data'];
    }
    else
    {
        $pageTitle = "Новость не найдена";
    }
}
else
{
    $pageTitle = "Новость";
}

include "header.php";
?>

<div class="main">

<?php
if(isset($article))
{
    echo '<div class="news-card">';
        echo '<div class="news-date">'.$article['data'].'</div>';
        echo '<div class="news-content">'.nl2br($article['content']).'</div>';
    echo '</div>';

    echo '<div style="margin-top:20px;">';
        echo '<a class="pagination-link" href="news.php">← Назад к новостям</a>';
    echo '</div>';
}
else
{
    echo "<p>Новость не найдена.</p>";
}
?>

</div>

<?php include "footer.php"; ?>