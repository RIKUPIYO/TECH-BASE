<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>運営用</title>
    </head>
　　<body>
　　    <form action="" method="POST">
            <input type="text" name="table">
            <input type="submit" name="submit">
        </form>
        <p>テーブル一覧(m6_○○から選択)</p>
<?php
session_start();

$dsn = 'mysql:dbname=データベース名;host=localhost';
$user = 'ユーザー名';
$password = 'パスワード';
$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));

$sql = 'SHOW TABLES';
$result = $pdo->query($sql);
 
// 取得したテーブル名を表示・複数テーブルがあれば複数表示される
foreach ($result as $row){
  echo $row[0];
  echo '<br />';
}
echo "<hr>";

if(!empty($_POST['table'])){
    $table=$_POST['table'];
    $sql = "SELECT * FROM {$table}";
    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll();
    foreach ($results as $row) {
  // $row の中にはテーブルのカラム名が入る
  if(!empty($row['id'])){
      echo $row['id'].',';
  }
  if(!empty($row['comment'])){
      echo $row['comment_no'].',';
  }
  if(!empty($row['username'])){
      echo $row['username'].',';
  }
  if(!empty($row['title'])){
  echo $row['title'].',';
  }
  if(!empty($row['comment'])){
      echo $row['comment'].',';
  }
  if(!empty($row['created_at'])){
      echo $row['created_at'].',';
  }
  if(!empty($row['password'])){
      echo $row['password'].'<br />';
  }
  echo "<hr>";
  }
}
?>
        
    </body>
</html>