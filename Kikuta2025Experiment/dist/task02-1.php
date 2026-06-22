<!-- task02-1.php -->

<!DOCTYPE html>
<?php
session_start();
?>

<html>

<head>
  <meta charset="UTF-8" />
  <title>タスク説明ページ（1/4）</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
    <h2>タスク説明ページ（1/4）</h2>

    <div style="width: 50%; float: left; font-size: large;">
    <div style="background-color: #caf8eeff; border-radius: 10px;">
        <div style="color: black; width: 95%; margin-left: 2.5%; padding-bottom: 1.5%; padding-top: 1.5%;">
            <b>タスク</b><br>
            ハイライトされた2つの点は何本の線で繋がっていますか？<br>
            できるだけ早く正確に、最小の数を答えてください
        </div>
    </div>
    <p><br><br>
      赤くハイライトされている点が2つあるネットワーク図が表示されます。<br>
      表示されたネットワーク図それぞれで上記の<b>タスク</b>を行っていただきます。<br>
      <br>
      選択肢としては<b>2</b>と<b>3</b>のみです。最短2本か3本の線で繋がっている2点がハイライトされることとなっています。<br>
      そのため、2でないことが分かった時点で3と解答してください。3本で繋がっている経路を探す必要はありません。<br>
      <br>
      この図では、右側真ん中の点を経由するようにすると2本の線で繋がっていることが見て取れるため、正解は2となります。<br>
      2本でも3本でも繋がっている場合は数の小さい"2"が正解となります。<br>
    </p>
    </div>
    
    
    <div class="items-center gap-2">
    <img src="./assets/1.png" class="task-exp-img"/>
    </div>

  <?php
//echo "(DEBUG) group_id={$_SESSION['group_id']}";
?>

  <input type="button" style="width: 200px; height: 50px; background-color: white; color: black; font-size: large; border-radius: 10px;" onclick="location.href='./task02-2.php'" value="次のページへ" />
</body>

</html>