<?php
// public/actors_edit.php
require_once __DIR__ . '/../src/init.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('无效的演员 ID。');
}

$error = '';
$success = '';

$stmt = $pdo->prepare('SELECT id, name, birth_date, nationality FROM actor WHERE id = ?');
$stmt->execute([$id]);
$actor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$actor) {
    die('未找到该演员。');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $birth_date = $_POST['birth_date'] ?? '';
    $nationality = trim($_POST['nationality'] ?? '');

    if ($name === '' || $birth_date === '' || $nationality === '') {
        $error = '所有字段都是必填。';
    } else {
        $stmt = $pdo->prepare('UPDATE actor SET name = ?, birth_date = ?, nationality = ? WHERE id = ?');
        try {
            $stmt->execute([$name, $birth_date, $nationality, $id]);
            $success = '修改成功！';

            $actor['name'] = $name;
            $actor['birth_date'] = $birth_date;
            $actor['nationality'] = $nationality;
        } catch (PDOException $e) {
            $error = '修改失败：' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>编辑演员</title>
</head>
<body>
<h1>编辑演员</h1>

<p><a href="actors_list.php">返回演员列表</a></p>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="actors_edit.php?id=<?php echo (int)$actor['id']; ?>">
    <div>
        <label>姓名：</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($actor['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div>
        <label>出生日期：</label>
        <input type="date" name="birth_date"
               value="<?php echo htmlspecialchars($actor['birth_date'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div>
        <label>国籍：</label>
        <input type="text" name="nationality"
               value="<?php echo htmlspecialchars($actor['nationality'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div>
        <button type="submit">保存修改</button>
    </div>
</form>

</body>
</html>

