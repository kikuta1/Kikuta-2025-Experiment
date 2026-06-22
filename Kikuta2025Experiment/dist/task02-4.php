<!-- task02-4.php -->

<!DOCTYPE html>
<?php
session_start();
date_default_timezone_set('Asia/Tokyo');
$date = date("Ymd_His")."JST_";
$random = rand();
$_SESSION['filename'] = $date . $random . '.csv';
?>

<html>

<head>
  <meta charset="UTF-8" />
  <title>タスク説明ページ（4/4）</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

  <h2>タスク説明ページ（4/4）</h2>
  <div style="float: left; font-size: large;">
        <b>次のページから本番問題が始まります。</b>
        <ul type="disc">
            <br>
            <li>問題は<span style="font-weight: bold">27問</span>あります。
            <br>ボタンをクリックする、またはキーボードで2か3を入力すると次の問題に移ります。</li>
            <br>
            <li>解答時間を計測するため、画面を閉じたり問題途中で休憩したりしないようお願いします。
            <br>このページや27問終了後、アンケート画面での休憩は可能です。</li>
            <br>
            <li>タスクを開始する際は、時間に余裕をもって始めてください。</li>
            <br>
            <li>本番問題中はブラウザ上の戻る機能を使用しないようにお願いします。</li>
            <br>
            <li>解答の修正はできません。後から間違いに気づいた場合もそのまま最後まで行ってください。</li>
            <br>
            <li>タスクの説明を確認したい場合は「<a href="./task02-1.php">説明をもう1度見る</a>」をクリックしてください
            <br><br>
        </ul>
  </div>
  <input type="button" style="width: 200px; height: 50px; background-color: white; color: black; font-size: large; border-radius: 10px;" onclick="location.href='./task02.php'" value="タスクを開始する" />

  <p>
    <?php
    //echo "(DEBUG) group_id={$_SESSION['group_id']}<br>";
    //echo "(DEBUG) filename={$_SESSION['filename']}";
    ?>
  </p>
</body>

</html>