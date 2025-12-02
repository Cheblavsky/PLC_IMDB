<?php
// public/stats_movies_per_year.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$sql = "
    SELECT release_year, COUNT(*) AS movie_count
    FROM movie
    WHERE release_year >= 2000
    GROUP BY release_year
    ORDER BY release_year DESC;
";

$stmt = $pdo->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>每年电影数量统计（2000年后）</title>
</head>
<body>

<h1>每年电影数量统计（2000年后）</h1>
<p><a href="index.php">返回首页</a></p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>年份</th>
        <th>电影数量</th>
    </tr>
    <?php foreach ($result as $row): ?>
        <tr>
            <td><?php echo (int)$row['release_year']; ?></td>
            <td><?php echo (int)$row['movie_count']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

