<?php
// public/login.php
require_once __DIR__ . '/../src/init.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = '请输入用户名和密码。';
    } else {
        // 1. 查找用户
        $stmt = $pdo->prepare('SELECT id, username, password_hash, full_name FROM user WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = '用户名或密码错误。';
        } else {
            // 2. 验证密码
            if (password_verify($password, $user['password_hash'])) {
                // 登录成功，保存到 session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];

                // 跳转到首页（我们马上建）
                header('Location: index.php');
                exit;
            } else {
                $error = '用户名或密码错误。';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>登录</title>
</head>
<body>
<h1>登录</h1>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="login.php">
    <div>
        <label>用户名：</label>
        <input type="text" name="username" required>
    </div>
    <div>
        <label>密码：</label>
        <input type="password" name="password" required>
    </div>
    <div>
        <button type="submit">登录</button>
    </div>
</form>

<p>还没有账号？<a href="register.php">去注册</a></p>
</body>
</html>

