<?php
// public/actors_list.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query('SELECT id, name, birth_date, nationality FROM actor ORDER BY name ASC');
$actors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>演员列表</title>
</head>
<body>
<h1>演员列表</h1>

<p><a href="index.php">返回首页</a></p>
<p><a href="actors_add.php">➕ 新增演员</a></p>

<?php if (empty($actors)): ?>
    <p>目前还没有任何演员记录。</p>
<?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
        <tr>
            <th>ID</th>
            <th>姓名</th>
            <th>出生日期</th>
            <th>国籍</th>
            <th>操作</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($actors as $a): ?>
            <tr>
                <td><?php echo (int)$a['id']; ?></td>
                <td><?php echo htmlspecialchars($a['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($a['birth_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($a['nationality'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <a href="actors_edit.php?id=<?php echo (int)$a['id']; ?>">编辑</a>
                    |
                    <a href="actors_delete.php?id=<?php echo (int)$a['id']; ?>"
                       onclick="return confirm('确定要删除这位演员吗？');">删除</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>

