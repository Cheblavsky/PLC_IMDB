<?php
// public/movies_list.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 这里用 LEFT JOIN + AVG 计算每部电影的平均分
$sql = '
    SELECT m.id, m.title, m.running_time, m.genre, m.release_year,
           AVG(r.rating) AS avg_rating
    FROM movie m
    LEFT JOIN movie_rating r ON m.id = r.movie_id
    GROUP BY m.id, m.title, m.running_time, m.genre, m.release_year
    ORDER BY m.release_year DESC, m.title ASC
';
$stmt = $pdo->query($sql);
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>电影列表</title>
</head>
<body>
<h1>电影列表</h1>

<p><a href="index.php">返回首页</a></p>
<p><a href="movies_add.php">➕ 新增电影</a></p>

<?php if (empty($movies)): ?>
    <p>目前还没有任何电影记录。</p>
<?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
        <tr>
            <th>ID</th>
            <th>标题</th>
            <th>类型</th>
            <th>片长（分钟）</th>
            <th>上映年份</th>
            <th>平均评分</th>
            <th>操作</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($movies as $movie): ?>
            <tr>
                <td><?php echo (int)$movie['id']; ?></td>
                <td><?php echo htmlspecialchars($movie['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($movie['genre'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo (int)$movie['running_time']; ?></td>
                <td><?php echo (int)$movie['release_year']; ?></td>
                <td>
                    <?php
                    if ($movie['avg_rating'] === null) {
                        echo '暂无评分';
                    } else {
                        echo number_format($movie['avg_rating'], 2);
                    }
                    ?>
                </td>
                <td>
                    <a href="movies_edit.php?id=<?php echo (int)$movie['id']; ?>">编辑</a>
                    |
                    <a href="movies_delete.php?id=<?php echo (int)$movie['id']; ?>"
                       onclick="return confirm('确定要删除这部电影吗？');">删除</a>
                    |
                    <a href="movie_rate.php?id=<?php echo (int)$movie['id']; ?>">去评分</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>

