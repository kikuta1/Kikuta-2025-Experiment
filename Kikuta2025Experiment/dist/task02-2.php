<!-- task02-2.php -->

<!DOCTYPE html>
<?php
session_start();
?>

<html>

<head>
  <meta charset="UTF-8" />
  <title>タスク説明ページ（2/4）</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
  <h2>タスク説明ページ（2/4）</h2>
  
  <div style="width: 50%; float: left; font-size: large;">
  <div style="background-color: #caf8eeff; border-radius: 10px;">
      <div style="color: black; width: 95%; margin-left: 2.5%; padding-bottom: 1.5%; padding-top: 1.5%;">
          <b>タスク</b><br>
          ハイライトされた2つの点は何本の線で繋がっていますか？<br>
          できるだけ早く正確に、最小の数を答えてください
      </div>
  </div>

  <p><br><br>
    線の濃さが変化するアニメーションつきのネットワーク図も出題されます。<br>
    線が薄くなるときもありますが、濃度に関係なく<b>薄い線でも繋がっています</b>。<br>
    <br>
    右の図は前ページの図と同じ関係を表しているものです。線が薄い部分もありますが同様に考えてください。<br>
    答えは変わらず、2となります。<br>
    <br>
    次のページではアニメーションつきの練習問題を行います。<br>
  </p>
  </div>

  <div class="items-center gap-2">
    <img src="./assets/2.gif" class="task-exp-img"/>
  </div>

  <?php
  //echo "(DEBUG) group_id={$_SESSION['group_id']}";
  ?>

  <input type="button" style="width: 200px; height: 50px; background-color: white; color: black; font-size: large; border-radius: 10px;" onclick="location.href='./task02-3.php'" value="次のページへ" />
</body>
</body>

</html>
