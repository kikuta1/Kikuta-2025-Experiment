<!-- index.php -->
 
<!DOCTYPE html>
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['group_id'])) {
    $group_id = intval($_POST['group_id']);
    if ($group_id >= 1 && $group_id <= 27) {
        $_SESSION['group_id'] = $group_id;
        $_SESSION['taskset_id'] = random_int(0, 3);
        header("Location: ./consent.php");
        exit;
    } else {
        $message = "正しい数字を入力してください。";
    }
}
?>

<html>

<head>
  <meta charset="UTF-8" />
  <title>実験全体の概要説明</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

  <h2>実験全体の概要説明</h2>
  <h3>この実験は以下の流れで進みます。</h3>
  1. 実験の概要説明<br>
  2. 参加の同意の確認<br>
  3. タスク (説明パート　→　作業パート)<br>
  4. 参加の同意の再確認<br>
  5. アンケート(Googleフォーム)<br>
  <br>
  <h3>実験の所要時間</h3>
  実験は30分以内で完了する見込みです。<br>
  <br>
  <h3>お願い</h3>
  スマートフォンや縦長のウィンドウは避け、パソコンやタブレットでの作業を推奨しています。<br>
  <b>右下の欄に数字を入力しエンターを押すと次のページへ移行します。</b><br>

  <form method="POST" action="">
    <input type="number" name="group_id" min="1" max="27" required
           style="width:200px; height:30px; font-size:large;" placeholder="伝えられた数字を入力">
  </form>

  <?php if (isset($message)) echo "<p style='color:red; font-weight:bold;'>{$message}</p>"; ?>

  <?php
  if (isset($_SESSION['group_id'])) {
    //  echo "group_id = {$_SESSION['group_id']}<br>";
  } else {
    //  echo "group_id 未設定<br>";
  }
  if (isset($_SESSION['taskset_id'])) {
    //  echo "taskset_id = {$_SESSION['taskset_id']}";
  }
  ?>
</body>

</html>
