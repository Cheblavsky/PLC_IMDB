<?php
// public/series_add.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $seasons = (int)($_POST['seasons'] ?? 0);
    $parts = (int)($_POST['parts'] ?? 0);
    $release_year = (int)($_POST['release_year'] ?? 0);

    if ($title === '' || $genre === '' || $seasons <= 0 || $parts <= 0 || $release_year <= 0) {
        $error = '所有字段都是必填，季数/集数/年份必须为正整数。';
    } else {
        $stmt = $pdo->prepare('INSERT INTO series (title, genre, seasons, parts, release_year) VALUES (?, ?, ?, ?, ?)');
        try {
            $stmt->execute([$title, $genre, $seasons, $parts, $release_year]);
            $success = '剧集添加成功！';
        } catch (PDOException $e) {
            $error = '添加失败：' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>新增剧集</title>
</head>
<body>
<h1>新增剧集</h1>

<p><a href="series_list.php">返回剧集列表</a></p>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="series_add.php">
    <div>
        <label>标题：</label>
        <input type="text" name="title" required>
    </div>
    <div>
        <label>类型：</label>
        <input type="text" name="genre" placeholder="例如：Drama, Sci-Fi" required>
    </div>
    <div>
        <label>季数：</label>
        <input type="number" name="seasons" min="1" required>
    </div>
    <div>
        <label>集数：</label>
        <input type="number" name="parts" min="1" required>
    </div>
    <div>
        <label>首播年份：</label>
        <input type="number" name="release_year" min="1900" max="2100" required>
    </div>
    <div>
        <button type="submit">保存</button>
    </div>
</form>

</body>
</html>

