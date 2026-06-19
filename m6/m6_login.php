<?php
session_start();

$dsn = 'mysql:dbname=データベース名;host=localhost';
$user = 'ユーザー名';
$password = 'パスワード';
$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM m6_users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':username' => $username]);
    $user_data = $stmt->fetch();

    // ユーザーが存在し、パスワードが一致するか検証
    if ($user_data && password_verify($pass, $user_data['password'])) {
        $_SESSION['user_id'] = $user_data['id'];
        $_SESSION['username'] = $user_data['username'];
        header("Location: m6_list.php");
        exit;
    } else {
        $error = "ユーザー名またはパスワードが正しくありません。";
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <link rel="stylesheet" href="m6_login.css">
    <meta charset="UTF-8"><title>ログイン</title></head>
<body>
    <?php 
    if(isset($_SESSION['message'])) {
        echo "<p style='color:green;'>".$_SESSION['message']."</p>";
        unset($_SESSION['message']);
    }
    if($error) echo "<p style='color:red;'>$error</p>"; 
    ?>
    <div class="container">
    <form action="" method="POST" class="login-form">
        <h2>ログイン</h2>
        ユーザー名: <input type="text" name="username" required><br><br>
        パスワード: <input type="password" name="password" required><br><br>
        <button type="submit">ログイン</button>
         <p><a href="m6_register.php">新規登録はこちら</a></p>
    </form>
    </div>
</body>
</html>