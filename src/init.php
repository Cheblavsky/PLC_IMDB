<?php
// src/init.php

// 开启 session（用来保存登录状态）
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 引入数据库连接
require_once __DIR__ . '/../config/db.php';

