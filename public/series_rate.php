<?php
// public/series_rate.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int)$_SESSION['user_id'];

$seriesId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($seriesId <= 0) {
    die('无效的剧集 ID。');
}

// 查剧集
$stmt = $pdo->prepare('SELECT id, title FROM series WHERE id = ?');
$stmt->execute([$seriesId]);
$series = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$series) {
    die('未找到该剧集。');
}

$error = '';
$success = '';

// 查是否已有评分
$stmt = $pdo->prepare('SELECT rating FROM series_rating WHERE user_id = ? AND series_id = ?');
$stmt->execute([$userId, $seriesId]);
$existingRating = $stmt->fetch(PDO::FETCH_ASSOC);
$currentRating = $existingRating ? (int)$existingRating['rating'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)($_POST['rating'] ?? 0);

    if ($rating < 1 || $rating > 10) {
        $error = '评分必须是 1 到 10 之间的整数。';
    } else {
        try {
            if ($existingRating) {
                $stmt = $pdo->prepare('UPDATE series_rating SET rating = ?, created_at = NOW() WHERE user_id = ? AND series_id = ?');
                $stmt->execute([$rating, $userId, $seriesId]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO series_rating (user_id, series_id, rating) VALUES (?, ?, ?)');
                $stmt->execute([$userId, $seriesId, $rating]);
            }

            // 更新平均分（同样是可选）
            $stmt = $pdo->prepare('SELECT AVG(rating) AS avg_rating FROM series_rating WHERE series_id = ?');
            $stmt->execute([$seriesId]);
            $avg = $stmt->fetch(PDO::FETCH_ASSOC);

            $stmt = $pdo->prepare('UPDATE series SET avg_rating = ? WHERE id = ?');
            $stmt->execute([$avg['avg_rating'], $seriesId]);

            $success = '评分已保存！';
            $currentRating = $rating;
        } catch (PDOException $e) {
            $error = '保存评分失败：' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>为《<?php echo htmlspecialchars($series['title'], ENT_QUOTES, 'UTF-8'); ?>》评分</title>
</head>
<body>
<h1>为《<?php echo htmlspecialchars($series['title'], ENT_QUOTES, 'UTF-8'); ?>》评分</h1>

<p><a href="series_list.php">返回剧集列表</a></p>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="series_rate.php?id=<?php echo (int)$series['id']; ?>">
    <div>
        <label>评分（1–10）：</label>
        <input type="number" name="rating" min="1" max="10"
               value="<?php echo $currentRating !== null ? (int)$currentRating : ''; ?>" required>
    </div>
    <div>
        <button type="submit">保存评分</button>
    </div>
</form>

</body>
</html>

