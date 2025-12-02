<?php
// public/movies_add.php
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
    $running_time = (int)($_POST['running_time'] ?? 0);
    $release_year = (int)($_POST['release_year'] ?? 0);

    if ($title === '' || $genre === '' || $running_time <= 0 || $release_year <= 0) {
        $error = '所有字段都是必填，并且片长/年份必须为正整数。';
    } else {
        $stmt = $pdo->prepare('INSERT INTO movie (title, running_time, genre, release_year) VALUES (?, ?, ?, ?)');
        try {
            $stmt->execute([$title, $running_time, $genre, $release_year]);
            $success = '电影添加成功！';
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
    <title>新增电影</title>
</head>
<body>
<h1>新增电影</h1>

<p><a href="movies_list.php">返回电影列表</a></p>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="movies_add.php">
    <div>
        <label>标题：</label>
        <input type="text" name="title" required>
    </div>
    <div>
        <label>类型：</label>
        <input type="text" name="genre" placeholder="例如：Drama, Sci-Fi" required>
    </div>
    <div>
        <label>片长（分钟）：</label>
        <input type="number" name="running_time" min="1" required>
    </div>
    <div>
        <label>上映年份：</label>
        <input type="number" name="release_year" min="1900" max="2100" required>
    </div>
    <div>
        <button type="submit">保存</button>
    </div>
</form>

</body>
</html>

