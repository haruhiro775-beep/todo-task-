<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "session_check.php";
$user_id = login_user_id();
$selected_date = $_POST["selected_date"];
$usage_time = $_POST["usage_time"];

$filename = "usage.csv";
$data = [];

// CSVが存在する場合は読み込む
if (file_exists($filename)) {
    $fp = fopen($filename, "r");

    while (($row = fgetcsv($fp)) !== false) {

        // 同じユーザー・同じ日付なら利用時間を更新
        if ($row[0] == $user_id && $row[1] == $selected_date) {
            $row[2] = $usage_time;
        }

        $data[] = $row;
    }

    fclose($fp);
}

// 同じデータが無かった場合は追加
$found = false;

foreach ($data as $row) {
    if ($row[0] == $user_id && $row[1] == $selected_date) {
        $found = true;
        break;
    }
}

if (!$found) {
    $data[] = [
        $user_id,
        $selected_date,
        $usage_time
    ];
}

// CSVを書き直す
$fp = fopen($filename, "w");

foreach ($data as $row) {
    fputcsv($fp, $row);
}

fclose($fp);

header("Location: graph.php");
exit;
