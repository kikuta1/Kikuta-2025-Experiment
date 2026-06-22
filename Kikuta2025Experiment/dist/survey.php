<!-- survey.php -->

<!DOCTYPE html>
<?php
session_start();
?>

<html>

<head>
  <meta charset="UTF-8" />
  <title>アンケートと最終同意</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
    <h2>アンケートと最終同意の確認</h2>
    <div style="font-size: large;">
    <p>
    タスクは以上で終了です。ご協力ありがとうございます。<br>
    最後に、実験への参加の同意を再確認します。<br>
    <br></p>
    <b>同意される場合には、「同意してアンケートへ進む」をクリックしてください。</b>
    <br><br>
    同意されない場合はこのままブラウザを閉じてください。
    </p>
    </div>
  <?php
// echo "(DEBUG) group_id={$_SESSION['group_id']}";
?>
  <input type="button" style="width: 240px; height: 50px; background-color: white; color: black; font-size: large; border-radius: 10px;" onclick="location.href='./end.php'" value="同意してアンケートへ進む" />

</body>

</html>