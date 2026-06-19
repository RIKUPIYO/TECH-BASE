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

// 表示するテーマIDの決定（一覧からのPOST、または自身のページからの投稿POST）
if (isset($_POST['theme_id'])) {
    $theme_id = $_POST['theme_id'];
    $_SESSION['current_theme_id'] = $theme_id; // 画面リフレッシュ対策にセッションに保持
} elseif (isset($_SESSION['current_theme_id'])) {
    $theme_id = $_SESSION['current_theme_id'];
} else {
    // テーマIDがない場合は一覧に戻す
    header("Location: m6_list.php");
    exit;
}

// 【重要】動的に使用するテーブル名を決定
$comment_table_name = "m6_comment_" . intval($theme_id);

// 【修正】テーマごとに個別のコメント用テーブルを作成する
$pdo->query("CREATE TABLE IF NOT EXISTS {$comment_table_name} (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comment_no INT NOT NULL,
    username VARCHAR(50) NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// コメントの投稿処理
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment'])) {
    $comment = $_POST['comment'];
    if (!empty($comment)) {
        // 現在のテーマのテーブルから最大の comment_no を取得
        $res = $pdo->query("SELECT MAX(comment_no) as max_no FROM {$comment_table_name}")->fetch();
        $next_no = $res['max_no'] ? intval($res['max_no']) + 1 : 1;

        $sql = "INSERT INTO {$comment_table_name} (comment_no, username, comment) VALUES (:comment_no, :username, :comment)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':comment_no' => $next_no,
            ':username' => $_SESSION['username'],
            ':comment' => $comment
        ]);
        
        // 投稿完了後にページをリロードしてPOST二重送信を防ぐ
        header("Location: m6_detail.php#bottom");
        exit;
    }
}

$search_no = isset($_POST['search_no']) ? trim($_POST['search_no']) : '';

// テーマ情報の取得
$stmt = $pdo->prepare("SELECT * FROM m6_themes WHERE id = :id");
$stmt->execute([':id' => $theme_id]);
$theme = $stmt->fetch();

// コメント一覧の取得
if ($search_no !== '') {
    $stmt = $pdo->prepare("SELECT * FROM {$comment_table_name} WHERE comment_no = :search_no ORDER BY created_at ASC");
    $stmt->execute([':search_no' => intval($search_no)]);
    $comments = $stmt->fetchAll();
} else {
    $comments = $pdo->query("SELECT * FROM {$comment_table_name} ORDER BY created_at ASC")->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <link rel="stylesheet" href="m6_detail.css">
    <meta charset="UTF-8"><title>テーマ詳細</title>
</head>
<body>
    <div class="detail-container">
        <div class="comment-list-wrapper">
            <p><a href="m6_list.php">テーマ一覧に戻る</a></p>
            <h2>テーマ: <?php echo htmlspecialchars($theme['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <h3>コメント一覧</h3>
            
            <?php if (empty($comments)): ?>
                <p>まだコメントはありません。</p>
            <?php else: ?>
                <div class="comment-scroll-area">
                    <table border="1" cellpadding="5" style="border-collapse: collapse;">
                        <tr>
                            <th class="id">No</th>
                            <th class="name">投稿者</th>
                            <th class="comment">コメント</th>
                            <th class="date">投稿日時</th>
                        </tr>
                        <?php foreach ($comments as $c): ?>
                            <tr id="comment-<?php echo $c['comment_no']; ?>">
                                <td class="id"><?php echo $c['comment_no']; ?></td>
                                <td class="name"><?php echo htmlspecialchars($c['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="comment"><?php echo nl2br(htmlspecialchars($c['comment'], ENT_QUOTES, 'UTF-8')); ?></td>
                                <td class="date"><?php echo date('Y/m/d H:i', strtotime($c['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <div id="bottom"></div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="post-form-wrapper">
            <div class="post-box">
                <h3>コメントを投稿する</h3>
                <form action="" method="POST">
                    <input type="hidden" name="theme_id" value="<?php echo $theme_id; ?>">
                    <textarea name="comment" rows="4" cols="40" required placeholder="コメントを入力してください"></textarea><br>
                    <button type="submit">送信</button>
                </form>
            </div>
            
            <hr>
            <div class="scroll-box">
                <h3>投稿を検索する</h3>
                <input type="number" id="scroll_id" placeholder="スクロールしたいNo"><br>
                <button type="button" onclick="scrollToComment()" class="button">スクロール</button>
            </div>
        </div>
    </div>

<script>
function scrollToComment() {
  const inputNum = document.getElementById('scroll_id').value;
  
  if (!inputNum) {
    alert('番号を入力してください');
    return;
  }
  
  const targetElement = document.getElementById('comment-' + inputNum);
  
  if (targetElement) {
    targetElement.scrollIntoView({ block: 'start', behavior: 'smooth' });
  } else {
    alert('指定された番号の投稿が見つかりません');
  }
}
</script>
</body>
</html>