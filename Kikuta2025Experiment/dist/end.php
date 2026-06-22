<!-- end.php -->

<?php

session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ======== agreeの書き込み処理 ======== //
if (isset($_SESSION['filename'])) {
    $save_dir = __DIR__ . '/output/';
    $file = $save_dir . $_SESSION['filename'];

    // 書き込みディレクトリが存在しない場合は作成
    $dir = dirname($file);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    // ファイルに "agreed" を追記
    if ($f = fopen($file, "a")) {
        fwrite($f, "agreed\n");
        fclose($f);
    } else {
        error_log("Failed to open file: $file");
    }
} else {
    error_log("Session filename not set.");
}

// ======== Googleフォームへのリダイレクト設定 ======== //
$group_id = $_SESSION['group_id'] ?? 0; 

// GoogleフォームURL
$base_url = "https://docs.google.com/forms/d/e/1FAIpQLSfNgZG_A5qwaN4FIHQXqeWEIKNutLWhPkQTUF66dIdCaUWy5w/viewform";

// Googleフォームの「グループID」項目のentry番号を指定
$entry_param = "entry.1854628785"; 

// group_idをクエリパラメータとして埋め込む
$form_url = $base_url . "?usp=pp_url&" . $entry_param . "=" . urlencode($group_id);

// ======== フォームへリダイレクト ======== //
header("Location: $form_url");
exit();
?>
