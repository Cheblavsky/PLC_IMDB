<?php
// public/register.php
require_once __DIR__ . '/../src/init.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // 1. 基本检查
    if ($username === '' || $full_name === '' || $password === '' || $password_confirm === '') {
        $error = '所有字段都是必填的。';
    } elseif ($password !== $password_confirm) {
        $error = '两次输入的密码不一致。';
    } else {
        // 2. 检查用户名是否已存在
        $stmt = $pdo->prepare('SELECT id FROM user WHERE username = ?');
        $stmt->execute([$username]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $error = '该用户名已被使用，请换一个。';
        } else {
            // 3. 写入数据库（密码用 hash）
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO user (username, password_hash, full_name) VALUES (?, ?, ?)');
            try {
                $stmt->execute([$username, $password_hash, $full_name]);
                $success = '注册成功！现在可以去登录页面登录。';
            } catch (PDOException $e) {
                $error = '注册失败：' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>用户注册</title>
</head>
<body>
<h1>注册</h1>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="register.php">
    <div>
        <label>用户名：</label>
        <input type="text" name="username" required>
    </div>
    <div>
        <label>姓名：</label>
        <input type="text" name="full_name" required>
    </div>
    <div>
        <label>密码：</label>
        <input type="password" name="password" required>
    </div>
    <div>
        <label>重复密码：</label>
        <input type="password" name="password_confirm" required>
    </div>
    <div>
        <button type="submit">注册</button>
    </div>
</form>

<p>已经有账号？<a href="login.php">去登录</a></p>
</body>
</html>

