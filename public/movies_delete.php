<?php
// public/movies_delete.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('无效的电影 ID。');
}

$stmt = $pdo->prepare('DELETE FROM movie WHERE id = ?');
$stmt->execute([$id]);

// 删除后直接跳回列表
header('Location: movies_list.php');
exit;

