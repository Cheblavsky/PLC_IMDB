<?php
// public/movie_rate.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int)$_SESSION['user_id'];

$movieId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($movieId <= 0) {
    die('无效的电影 ID。');
}

// 先查电影是否存在
$stmt = $pdo->prepare('SELECT id, title FROM movie WHERE id = ?');
$stmt->execute([$movieId]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    die('未找到该电影。');
}

$error = '';
$success = '';

// 先查当前用户是否已经给这部电影打过分
$stmt = $pdo->prepare('SELECT rating FROM movie_rating WHERE user_id = ? AND movie_id = ?');
$stmt->execute([$userId, $movieId]);
$existingRating = $stmt->fetch(PDO::FETCH_ASSOC);

$currentRating = $existingRating ? (int)$existingRating['rating'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)($_POST['rating'] ?? 0);

    if ($rating < 1 || $rating > 10) {
        $error = '评分必须是 1 到 10 之间的整数。';
    } else {
        try {
            if ($existingRating) {
                // 更新评分
                $stmt = $pdo->prepare('UPDATE movie_rating SET rating = ?, created_at = NOW() WHERE user_id = ? AND movie_id = ?');
                $stmt->execute([$rating, $userId, $movieId]);
            } else {
                // 新增评分
                $stmt = $pdo->prepare('INSERT INTO movie_rating (user_id, movie_id, rating) VALUES (?, ?, ?)');
                $stmt->execute([$userId, $movieId, $rating]);
            }

            // 更新平均分（可选，不更新也没关系，因为列表里已经动态算 AVG 了）
            $stmt = $pdo->prepare('
                SELECT AVG(rating) AS avg_rating
                FROM movie_rating
                WHERE movie_id = ?
            ');
            $stmt->execute([$movieId]);
            $avg = $stmt->fetch(PDO::FETCH_ASSOC);

            $stmt = $pdo->prepare('UPDATE movie SET avg_rating = ? WHERE id = ?');
            $stmt->execute([$avg['avg_rating'], $movieId]);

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
    <title>为《<?php echo htmlspecialchars($movie['title'], ENT_QUOTES, 'UTF-8'); ?>》评分</title>
</head>
<body>
<h1>为《<?php echo htmlspecialchars($movie['title'], ENT_QUOTES, 'UTF-8'); ?>》评分</h1>

<p><a href="movies_list.php">返回电影列表</a></p>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="movie_rate.php?id=<?php echo (int)$movie['id']; ?>">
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
