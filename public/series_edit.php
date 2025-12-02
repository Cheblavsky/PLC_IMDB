<?php
// public/series_edit.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('无效的剧集 ID。');
}

$error = '';
$success = '';

// 先查原始数据
$stmt = $pdo->prepare('SELECT id, title, genre, seasons, parts, release_year FROM series WHERE id = ?');
$stmt->execute([$id]);
$series = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$series) {
    die('未找到该剧集。');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $seasons = (int)($_POST['seasons'] ?? 0);
    $parts = (int)($_POST['parts'] ?? 0);
    $release_year = (int)($_POST['release_year'] ?? 0);

    if ($title === '' || $genre === '' || $seasons <= 0 || $parts <= 0 || $release_year <= 0) {
        $error = '所有字段都是必填，季数/集数/年份必须为正整数。';
    } else {
        $stmt = $pdo->prepare('UPDATE series SET title = ?, genre = ?, seasons = ?, parts = ?, release_year = ? WHERE id = ?');
        try {
            $stmt->execute([$title, $genre, $seasons, $parts, $release_year, $id]);
            $success = '修改成功！';

            $series['title'] = $title;
            $series['genre'] = $genre;
            $series['seasons'] = $seasons;
            $series['parts'] = $parts;
            $series['release_year'] = $release_year;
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
    <title>编辑剧集</title>
</head>
<body>
<h1>编辑剧集</h1>

<p><a href="series_list.php">返回剧集列表</a></p>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="series_edit.php?id=<?php echo (int)$series['id']; ?>">
    <div>
        <label>标题：</label>
        <input type="text" name="title"
               value="<?php echo htmlspecialchars($series['title'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div>
        <label>类型：</label>
        <input type="text" name="genre"
               value="<?php echo htmlspecialchars($series['genre'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div>
        <label>季数：</label>
        <input type="number" name="seasons" min="1"
               value="<?php echo (int)$series['seasons']; ?>" required>
    </div>
    <div>
        <label>集数：</label>
        <input type="number" name="parts" min="1"
               value="<?php echo (int)$series['parts']; ?>" required>
    </div>
    <div>
        <label>首播年份：</label>
        <input type="number" name="release_year" min="1900" max="2100"
               value="<?php echo (int)$series['release_year']; ?>" required>
    </div>
    <div>
        <button type="submit">保存修改</button>
    </div>
</form>

</body>
</html>
