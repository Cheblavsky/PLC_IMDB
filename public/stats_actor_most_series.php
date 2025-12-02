<?php
// public/stats_actor_most_series.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 查询参演电影最多的演员
$sql_actor = "
    SELECT actor_id, COUNT(*) AS movie_count
    FROM movie_actor
    GROUP BY actor_id
    ORDER BY movie_count DESC
    LIMIT 1;
";

$stmt = $pdo->query($sql_actor);
$actorRow = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$actorRow) {
    die("没有演员数据。");
}

$topActorId = $actorRow['actor_id'];

// 查询演员信息
$stmtActor = $pdo->prepare("SELECT name FROM actor WHERE id = ?");
$stmtActor->execute([$topActorId]);
$actor = $stmtActor->fetch(PDO::FETCH_ASSOC);

// 查询这个演员出演的所有剧集
$sql_series = "
    SELECT s.title, s.genre, s.seasons, s.parts, s.release_year
    FROM series s
    JOIN series_actor sa ON s.id = sa.series_id
    WHERE sa.actor_id = ?
";

$stmt = $pdo->prepare($sql_series);
$stmt->execute([$topActorId]);
$seriesList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>参演电影最多的演员的剧集</title>
</head>
<body>

<h1>参演电影最多的演员：<?php echo htmlspecialchars($actor['name']); ?></h1>
<p><a href="index.php">返回首页</a></p>

<?php if (empty($seriesList)): ?>
    <p>该演员没有出演任何剧集。</p>
<?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>标题</th>
            <th>类型</th>
            <th>季数</th>
            <th>集数</th>
            <th>年份</th>
        </tr>
        <?php foreach ($seriesList as $s): ?>
            <tr>
                <td><?php echo htmlspecialchars($s['title']); ?></td>
                <td><?php echo htmlspecialchars($s['genre']); ?></td>
                <td><?php echo (int)$s['seasons']; ?></td>
                <td><?php echo (int)$s['parts']; ?></td>
                <td><?php echo (int)$s['release_year']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>

