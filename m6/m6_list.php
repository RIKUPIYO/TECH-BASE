<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: m6_login.php");
    exit;
}

$dsn = 'mysql:dbname=データベース名;host=localhost';
$user = 'ユーザー名';
$password = 'パスワード';
$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));

// テーマ用テーブルの作成
$pdo->query("CREATE TABLE IF NOT EXISTS m6_themes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// テーマの新規作成
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'])) {
    $title = $_POST['title'];
    if (!empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO m6_themes (title) VALUES (:title)");
        $stmt->execute([':title' => $title]);
        
        $new_theme_id = $pdo->lastInsertId();
        $comment_table_name = "m6_comment_" . intval($new_theme_id);
        
        $create_table_sql = "CREATE TABLE IF NOT EXISTS {$comment_table_name} (
            id INT AUTO_INCREMENT PRIMARY KEY,
            comment_no INT NOT NULL, -- カラム追加
            username VARCHAR(50) NOT NULL,
            comment TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->query($create_table_sql);

        // ★追加：処理が終わったらリダイレクトして二重送信を防止
        header("Location: m6_list.php");
        exit;
    }
}
// テーマ一覧の取得
$themes = $pdo->query("SELECT * FROM m6_themes ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <link rel="stylesheet" href="m6_list.css">
    <meta charset="UTF-8"><title>テーマ一覧</title></head>
<body>
    <div class="list-form">
    <h2>ようこそ、<?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?> さん</h2>
    <p><a href="m6_login.php">ログアウト</a>（※簡易的にセッションを外す場合はログイン画面へ）</p>
    
    <h3>新しいテーマを作成する</h3>
    <form action="" method="POST">
        テーマ名: <input type="text" name="title" required>
        <button type="submit">作成</button>
    </form>

    <h3>テーマ一覧</h3>
    <ul>
        <?php foreach ($themes as $theme): ?>
            <li>
                <form action="m6_detail.php" method="POST" style="display:inline;">
                    <input type="hidden" name="theme_id" value="<?php echo $theme['id']; ?>">
                    <button type="submit" style="background:none; border:none; color:blue; text-decoration:underline; cursor:pointer;">
                        <?php echo htmlspecialchars($theme['title'], ENT_QUOTES, 'UTF-8'); ?>
                    </button>
                </form>
                (<?php echo $theme['created_at']; ?>)
            </li>
        <?php endforeach; ?>
    </ul>
    </div>
</body>
</html>