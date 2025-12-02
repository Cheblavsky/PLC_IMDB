<?php
// public/stats_top_series.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 复杂查询：2019年后评分最高的5部剧集
$sql = "
    SELECT s.title, s.genre, s.seasons, s.parts, s.release_year,
           AVG(r.rating) AS avg_rating
    FROM series s
    JOIN series_rating r ON s.id = r.series_id
    WHERE s.release_year > 2019
    GROUP BY s.id, s.title, s.genre, s.seasons, s.parts, s.release_year
    ORDER BY avg_rating DESC
    LIMIT 5;
";

$stmt = $pdo->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>2019年后评分最高的剧集（TOP 5）</title>
</head>
<body>

<h1>2019年后评分最高的剧集（TOP 5）</h1>
<p><a href="index.php">返回首页</a></p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>标题</th>
        <th>类型</th>
        <th>季数</th>
        <th>集数</th>
        <th>年份</th>
        <th>平均评分</th>
    </tr>
    <?php foreach ($result as $row): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['genre']); ?></td>
            <td><?php echo (int)$row['seasons']; ?></td>
            <td><?php echo (int)$row['parts']; ?></td>
            <td><?php echo (int)$row['release_year']; ?></td>
            <td><?php echo number_format($row['avg_rating'], 2); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

