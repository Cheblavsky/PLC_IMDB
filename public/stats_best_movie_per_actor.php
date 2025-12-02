<?php
// public/stats_best_movie_per_actor.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 对每位演员，找他参与的电影中评分最高的那一部
$sql = "
    SELECT a.name AS actor_name, m.title AS movie_title, MAX(avg_score) AS best_rating
    FROM (
        SELECT ma.actor_id, m.title, AVG(r.rating) AS avg_score
        FROM movie m
        JOIN movie_actor ma ON m.id = ma.movie_id
        JOIN movie_rating r ON r.movie_id = m.id
        GROUP BY ma.actor_id, m.title
    ) AS x
    JOIN actor a ON x.actor_id = a.id
    JOIN movie m ON x.title = m.title
    GROUP BY a.id, actor_name, movie_title;
";

$stmt = $pdo->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>每个演员评分最高的电影</title>
</head>
<body>

<h1>每个演员评分最高的电影</h1>
<p><a href="index.php">返回首页</a></p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>演员</th>
        <th>电影</th>
        <th>最高平均分</th>
    </tr>
    <?php foreach ($result as $row): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['actor_name']); ?></td>
            <td><?php echo htmlspecialchars($row['movie_title']); ?></td>
            <td><?php echo number_format($row['best_rating'], 2); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

