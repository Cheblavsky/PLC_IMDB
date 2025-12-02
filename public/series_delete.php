<?php
// public/series_delete.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('无效的剧集 ID。');
}

$stmt = $pdo->prepare('DELETE FROM series WHERE id = ?');
$stmt->execute([$id]);

header('Location: series_list.php');
exit;

