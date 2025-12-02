<?php
// public/actors_add.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $birth_date = $_POST['birth_date'] ?? '';
    $nationality = trim($_POST['nationality'] ?? '');

    if ($name === '' || $birth_date === '' || $nationality === '') {
        $error = '所有字段都是必填。';
    } else {
        $stmt = $pdo->prepare('INSERT INTO actor (name, birth_date, nationality) VALUES (?, ?, ?)');
        try {
            $stmt->execute([$name, $birth_date, $nationality]);
            $success = '演员添加成功！';
        } catch (PDOException $e) {
            $error = '添加失败：' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>新增演员</title>
</head>
<body>
<h1>新增演员</h1>

<p><a href="actors_list.php">返回演员列表</a></p>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="actors_add.php">
    <div>
        <label>姓名：</label>
        <input type="text" name="name" required>
    </div>
    <div>
        <label>出生日期：</label>
        <input type="date" name="birth_date" required>
    </div>
    <div>
        <label>国籍：</label>
        <input type="text" name="nationality" required>
    </div>
    <div>
        <button type="submit">保存</button>
    </div>
</form>

</body>
</html>

