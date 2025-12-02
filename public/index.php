<?php
// public/index.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>首页</title>
</head>
<body>
<h1>欢迎，<?php echo htmlspecialchars($_SESSION['full_name'], ENT_QUOTES, 'UTF-8'); ?>！</h1>

<h2>功能菜单</h2>
<ul>
    <li><a href="movies_list.php">电影管理（列表 / 新增 / 修改 / 删除）</a></li>
    <li><a href="series_list.php">剧集管理（列表 / 新增 / 修改 / 删除）</a></li>
    <li><a href="actors_list.php">演员管理（列表 / 新增 / 修改 / 删除）</a></li>
    <li><a href="stats_top_series.php">2019年后评分最高的剧集（TOP 5）</a></li>
    <li><a href="stats_movies_per_year.php">2000年后每年电影数量统计</a></li>
    <li><a href="stats_actor_most_series.php">参演电影最多的演员 → 他出演的剧集</a></li>
    <li><a href="stats_best_movie_per_actor.php">每个演员评分最高的电影</a></li>
    <!-- 功能 -->
</ul>

<p><a href="logout.php">登出</a></p>
</body>
</html>


