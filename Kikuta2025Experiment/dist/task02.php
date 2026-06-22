<!-- task02.php -->

<?php
session_start();

if (!isset($_SESSION['group_id'])) $_SESSION['group_id'] = 28;
if (!isset($_SESSION['taskset_id'])) $_SESSION['taskset_id'] = 0;
if (!isset($_SESSION['filename'])) $_SESSION['filename'] = "output.csv";
?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <title>本番</title>
  <link rel="stylesheet" type="text/css" href="style.css">

  <script src="./jquery-3.7.1.min.js"></script>
  <script src="./canvas.js"></script>
  <script src="./main.js"></script>

  <style>
    body {
      margin: 0;
      display: flex;
      height: 100vh;
      background-color: #ffffffff;
    }
    .left-panel {
      width: 50%;
      padding: 2%;
      box-sizing: border-box;
    }
    .right-panel {
      width: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #ffffff;
    }
  </style>
</head>

<body>

  <div class="left-panel">
    <h2>本番問題</h2>
    <h2 id="progress">1 / 27</h2>

    <div style="background-color: #caf8ee; border-radius: 10px; padding: 1em; color: black;">
      <b>タスク</b><br>
      ハイライトされた2つの点は何本の線で繋がっていますか？<br>
      できるだけ早く正確に、最小の数を答えてください
    </div>
    <br>

    <?php
    echo '<div id="filename" value="' . $_SESSION['filename'] . '"></div>';
    echo '<div id="group_id" value="' . $_SESSION['group_id'] . '"></div>';
    echo '<div id="taskset_id" value="' . $_SESSION['taskset_id'] . '"></div>';
    echo '<div id="next_page" value="./survey.php"></div>';
    ?>

    <div id="taskid" value="2"></div>
    <div id="trialnum" value="27"></div>

    <div style="text-align: center; margin-top: 40px;">
      <button type="button"
        style="width: 200px; height: 200px; background-color: white; color: black; font-size: 64px; border-radius: 10px;"
        class="btn" id="button_2" value="2">2</button>

      <button type="button"
        style="width: 200px; height: 200px; background-color: white; color: black; font-size: 64px; border-radius: 10px; margin-left: 15%;"
        class="btn" id="button_3" value="3">3</button>
    </div>
  </div>

  <div class="right-panel">
    <canvas id="canvas" width="700" height="700"></canvas>
  </div>
</body>

</html>
