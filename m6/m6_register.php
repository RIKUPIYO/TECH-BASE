<?php
session_start();

// データベース接続設定
$dsn = 'mysql:dbname=データベース名;host=localhost';
$user = 'ユーザー名';
$password = 'パスワード';

try {
    $pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    
    // テーブルが存在しない場合は作成（初回用）
    $pdo->query("CREATE TABLE IF NOT EXISTS m6_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL
    )");
} catch (PDOException $e) {
    die("接続失敗: " . $e->getMessage());
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $pass = $_POST['password'];

    if (!empty($username) && !empty($pass)) {
        // パスワードのハッシュ化
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        // ユーザー名の重複チェック＆挿入
        $sql = "INSERT INTO m6_users (username, password) VALUES (:username, :password)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([':username' => $username, ':password' => $hash]);
            $_SESSION['message'] = "登録が完了しました。ログインしてください。";
            header("Location: m6_login.php");
            exit;
        } catch (PDOException $e) {
            $error = "そのユーザー名は既に使われています。";
        }
    } else {
        $error = "すべての項目を入力してください。";
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <link rel="stylesheet" href="m6_register.css">
    <meta charset="UTF-8"><title>ユーザー登録</title></head>
<body>
    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
    <div class="container">
    <form action="" method="POST" class="login-form">
    <h2>ユーザー登録</h2>
        ユーザー名: <input type="text" name="username" required><br><br>
        パスワード: <input type="password" name="password" required><br><br>
        <button type="submit">登録</button>
        <p><a href="m6_login.php">ログインはこちら</a></p>
    </form>
    </div>
    
</body>
</html>