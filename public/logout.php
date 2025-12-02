<?php
// public/logout.php
require_once __DIR__ . '/../src/init.php';

// 清除所有 session 数据
$_SESSION = [];
session_destroy();

// 跳转回登录页
header('Location: login.php');
exit;
