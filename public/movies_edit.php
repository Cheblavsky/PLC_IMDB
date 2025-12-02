<?php
// public/movies_edit.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 获取要编辑的电影 ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('无效的电影 ID。');
}

$error = '';
$success = '';

// 先取出原始数据
$stmt = $pdo->prepare('SELECT id, title, running_time, genre, release_year FROM movie WHERE id = ?');
$stmt->execute([$id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    die('未找到该电影。');
}

// 如果是 POST 请求，说明在提交修改
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $running_time = (int)($_POST['running_time'] ?? 0);
    $release_year = (int)($_POST['release_year'] ?? 0);

    if ($title === '' || $genre === '' || $running_time <= 0 || $release_year <= 0) {
        $error = '所有字段都是必填，并且片长/年份必须为正整数。';
    } else {
        $stmt = $pdo->prepare('UPDATE movie SET title = ?, running_time = ?, genre = ?, release_year = ? WHERE id = ?');
        try {
            $stmt->execute([$title, $running_time, $genre, $release_year, $id]);
            $success = '修改成功！';

            // 更新 $movie 变量，让下面的表单显示新值
            $movie['title'] = $title;
            $movie['genre'] = $genre;
            $movie['running_time'] = $running_time;
            $movie['release_year'] = $release_year;
        } catch (PDOException $e) {
            $error = '修改失败：' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>编辑电影</title>
</head>
<body>
<h1>编辑电影</h1>

<p><a href="movies_list.php">返回电影列表</a></p>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="movies_edit.php?id=<?php echo (int)$movie['id']; ?>">
    <div>
        <label>标题：</label>
        <input type="text" name="title"
               value="<?php echo htmlspecialchars($movie['title'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div>
        <label>类型：</label>
        <input type="text" name="genre"
               value="<?php echo htmlspecialchars($movie['genre'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div>
        <label>片长（分钟）：</label>
        <input type="number" name="running_time" min="1"
               value="<?php echo (int)$movie['running_time']; ?>" required>
    </div>
    <div>
        <label>上映年份：</label>
        <input type="number" name="release_year" min="1900" max="2100"
               value="<?php echo (int)$movie['release_year']; ?>" required>
    </div>
    <div>
        <button type="submit">保存修改</button>
    </div>
</form>

</body>
</html>

