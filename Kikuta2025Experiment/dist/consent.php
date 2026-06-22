<!-- consent.php -->

<!DOCTYPE html>
<?php
session_start();
?>

<html>

<head>
  <meta charset="UTF-8" />
  <title>同意の確認</title>
  <link rel="stylesheet" type="text/css" href="style.css">

  <style>
    /* ▼スクロールして見せる同意書ボックスのデザイン */
    .consent-box {
      width: 80%;
      max-height: 400px;      /* ←高さ調整可 */
      margin-top: 20px;
      padding: 20px;

      background-color: #fafafa;  /* ←背景色（少しだけグレー） */
      border: 2px solid #ccc;     /* ←縁取り */
      border-radius: 10px;

      overflow-y: scroll;         /* ←スクロール可能にする */
      box-shadow: 0 0 8px rgba(0,0,0,0.1); /* ほんのり影 */

      /* ▼ここから「主張を抑える」ための指定 */
      font-size: 0.9em;           /* 外側より少し小さく */
      color: #555;                /* 少し淡いグレー文字 */
      line-height: 1.6;           /* 読みやすいけどギラつかない */
    }

    /* 見出しも少し控えめに */
    .consent-box h3,
    .consent-box h4 {
      margin-top: 0.8em;
      margin-bottom: 0.4em;
      font-size: 1em;        /* 大きくしすぎない */
      font-weight: 600;      /* 太字だけどやや控えめ */
      color: #444;           /* 本文より少し濃いくらい */
    }

    .consent-box ul {
      margin-top: 0.2em;
      margin-bottom: 0.8em;
      padding-left: 1.4em;
    }

    .consent-box li {
      margin-bottom: 0.3em;
    }

    /* スクロールバーを細くきれいにする（お好みで） */
    .consent-box::-webkit-scrollbar {
      width: 8px;
    }
    .consent-box::-webkit-scrollbar-thumb {
      background: #bbb;
      border-radius: 5px;
    }
  </style>
</head>

<body>

  <div style="width: 80%; font-size: large;">

    <?php
    echo '最初のページで入力した数字は<b><span style="color:red;">「 ' . $_SESSION['group_id'] . ' 」</span></b>です。';
    ?>

    <p>間違えた場合は<a href="./index.php">最初のページに戻る</a>をクリックし正しい数字を入力してください。</p>

    <hr>
    <p>同意される方は右下の「同意する」から次のページへ進んでください。</p>
    <b>同意書</b>

    <!-- ▼▼▼ ここからスクロール領域 ▼▼▼ -->
    <div class="consent-box">

      <h3>研究および実験についての説明</h3>

      <h4>「視覚的表現の設計および評価」について</h4>

      <p>
        この度は「ネットワーク図におけるエッジの不透明度変化アニメーションと可読性の検証」の実験にご関心をお持ちいただきありがとうございます。
        本ページの説明をお読みいただき、本調査にご協力いただける方は回答にお進みください。
      </p>

      <h4>概要</h4>

      <ul>
        <li><b>研究の意義：</b>視覚的表現（チャートやグラフなど）の新規設計・改善によりデータの有効活用を促進します。</li>
        <li><b>実験の目的：</b>視覚的表現の設計・改善に有用な知見を収集します。</li>
        <li><b>対象の実験参加者：</b>18歳以上の方を対象としています。</li>
        <li><b>実験の方法：</b>画面に表示された視覚的表現（図）を見て簡単な質問に答えてもらいます。具体的な作業は別の画面で説明します。</li>
        <li><b>研究期間：</b>本研究は 2027 年 3 月 31 日までの実施を予定しています。</li>
      </ul>

      <h4>実験への参加について</h4>

      <ul>
        <li>実験への参加は任意です。</li>
        <li>実験への参加は無償です。</li>
        <li>実験への参加に同意しないことで不利益を受けることはありません。</li>
        <li>
          実験への参加に同意した後であっても、不利益を被ることなく、いつでも実験への参加を中止できます。
          中止の際にはブラウザあるいはタブを閉じてください。
        </li>
        <li>
          実験には参加者の PC あるいはタブレットを利用してもらいます。
        </li>
      </ul>

      <h4>安全性、個人情報保護、データ管理について</h4>

      <ul>
        <li>
          視覚的表現を見てもらう実験であるため、長時間続けると目が疲労する場合があります。
          休憩のタイミングを提示しますので、自分自身のペースで適宜休憩を挟んでください。
        </li>
        <li>
          視覚的表現には色の点滅を含むものがあります。光過敏性の方は自分自身でも注意するとともに、
          心配な場合には実験への参加を中止してください。
        </li>
        <li>
          この実験によって収集するデータは、日時（タイムスタンプ）、表示内容を識別する ID、
          作業毎の参加者の回答、アンケートの回答です。
        </li>
        <li>
          この実験によって、個人を特定できるような情報（氏名、住所、電話番号、メールアドレス、IP アドレス等）は収集しません。
        </li>
        <li>
          本調査より得られたデータの分析結果は、学会発表や学術論文を通じて公表されますが、
          情報はすべて統計的に処理されますので、個人が特定されることはありません。
        </li>
        <li>
          本調査を通じて得られたデータは筑波大学の規定に従い成果公表後 10 年間保存されます。
        </li>
      </ul>

      <h4>連絡先等</h4>

      <p>
        実施分担者　菊田尚斗<br>
        （所属：筑波大学　Email：kikuta@vislab.cs.tsukuba.ac.jp）
      </p>

      <p>
        実施責任者　三末和男<br>
        （所属：筑波大学システム情報系　Email：misue@cs.tsukuba.ac.jp）
      </p>

      <p>
        事務担当者　筑波大学 システム情報系 研究倫理委員会 事務局<br>
        （システム情報エリア支援室 TEL：029-853-4989）
      </p>

    </div>
    <!-- ▲▲▲ スクロール領域ここまで ▲▲▲ -->

    <!-- ▼Wordファイルのダウンロードリンク -->
    <p style="margin-top: 20px;">
      上記の同意書をダウンロードはこちらから：
      <a href="./assets/同意書.pdf" download>同意書.pdf</a>
    </p>

    <!-- 同意ボタン -->
    <p style="margin-top: 40px;">
      <input
        type="button"
        style="width: 200px; height: 50px; background-color: white; color: black; font-size: large; border-radius: 10px;"
        onclick="location.href='./task02-1.php'"
        value="同意する"
      />
    </p>

  </div>
</body>

</html>
