<?php
// public/series_list.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 动态计算每部剧集的平均评分
$sql = '
    SELECT s.id, s.title, s.genre, s.seasons, s.parts, s.release_year,
           AVG(r.rating) AS avg_rating
    FROM series s
    LEFT JOIN series_rating r ON s.id = r.series_id
    GROUP BY s.id, s.title, s.genre, s.seasons, s.parts, s.release_year
    ORDER BY s.release_year DESC, s.title ASC
';
$stmt = $pdo->query($sql);
$seriesList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>剧集列表</title>
</head>
<body>
<h1>剧集列表</h1>

<p><a href="index.php">返回首页</a></p>
<p><a href="series_add.php">➕ 新增剧集</a></p>

<?php if (empty($seriesList)): ?>
    <p>目前还没有任何剧集记录。</p>
<?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
        <tr>
            <th>ID</th>
            <th>标题</th>
            <th>类型</th>
            <th>季数</th>
            <th>集数</th>
            <th>首播年份</th>
            <th>平均评分</th>
            <th>操作</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($seriesList as $s): ?>
            <tr>
                <td><?php echo (int)$s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($s['genre'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo (int)$s['seasons']; ?></td>
                <td><?php echo (int)$s['parts']; ?></td>
                <td><?php echo (int)$s['release_year']; ?></td>
                <td>
                    <?php
                    if ($s['avg_rating'] === null) {
                        echo '暂无评分';
                    } else {
                        echo number_format($s['avg_rating'], 2);
                    }
                    ?>
                </td>
                <td>
                    <a href="series_edit.php?id=<?php echo (int)$s['id']; ?>">编辑</a>
                    |
                    <a href="series_delete.php?id=<?php echo (int)$s['id']; ?>"
                       onclick="return confirm('确定要删除这部剧集吗？');">删除</a>
                    |
                    <a href="series_rate.php?id=<?php echo (int)$s['id']; ?>">去评分</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>
