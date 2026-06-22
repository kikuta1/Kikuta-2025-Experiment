<!-- receive-ans.php -->

<?php

session_start();

// POSTで送られたデータを取得
$task_id      = $_POST['task_id'][0];      // タスクID
$task_start   = $_POST['task_start'];      // 各問題の提示開始時刻（UNIX ms）
$answer_time  = $_POST['answer_time'];     // 回答時刻（UNIX ms）
$rt_list      = $_POST['rt'];              // 反応時間（answer_time - task_start）
$res_result   = $_POST['res_result'];      // 回答（2 or 3）
$res_win_w    = isset($_POST['res_win_w']) ? $_POST['res_win_w'] : []; // 回答時のウィンドウサイズ
$res_win_h    = isset($_POST['res_win_h']) ? $_POST['res_win_h'] : [];

// 出力ファイル名
$filename = isset($_SESSION['filename']) ? $_SESSION['filename'] : "output.csv";
//$filename = "output.csv";

$save_dir = __DIR__ . '/output/';
$filepath = $save_dir . $filename;

$f = fopen($filepath, "a");

// ヘッダ部分書き込み
fputs($f, "task,{$task_id},{$_SESSION['group_id']},{$_SESSION['taskset_id']}\n");
fputs($f, "index,start_time,answer_time,res_time,answer,win_w,win_h\n");

// 試行ごとのデータを書き込み
$num = count($res_result);

for ($i = 0; $i < $num; $i++) {
    $start  = isset($task_start[$i])   ? $task_start[$i]   : "";
    $ans_t  = isset($answer_time[$i])  ? $answer_time[$i]  : "";
    $rt     = isset($rt_list[$i])      ? $rt_list[$i]      : "";
    $ans    = isset($res_result[$i])   ? $res_result[$i]   : "";
    $win_w  = isset($res_win_w[$i])    ? $res_win_w[$i]    : "";
    $win_h  = isset($res_win_h[$i])    ? $res_win_h[$i]    : "";

    // 1行ずつ書き込み
    fputcsv($f, [
        $i + 1,
        $start,
        $ans_t,
        $rt,
        $ans,
        $win_w,
        $win_h
    ]);
}

fclose($f);

// 正常終了
echo "OK";
?>
