<?php
require_once "session_check.php";

$user_id = login_user_id();
// グラフ種別
$type = $_GET['type'] ?? 'monthly';
//期間
$start = $_GET["start"] ?? "";
$end = $_GET["end"] ?? "";

$labels = [];
$data = [];

$file = "usage.csv";

if (file_exists($file)) {

    $fp = fopen($file, "r");
    if ($type == "daily") {
    // 日別
    while (($row = fgetcsv($fp)) !== false) {

        if ($row[0] == $user_id) {
        if (($start == "" || $row[1] >= $start)) {
        if (($end == "" || $row[1] <= $end)) {
            $labels[] = $row[1];   // 日付
            $data[] = (int)$row[2]; // 利用時間
        }
        }
        }
    }

    } elseif ($type == "weekly") {
    // 週別
    $weeks = [];
    while (($row = fgetcsv($fp)) !== false) {
    if ($row[0] == $user_id) {

        $week = date("o-W", strtotime($row[1]));

        if (!isset($weeks[$week])) {
            $weeks[$week] = 0;
        }

        $weeks[$week] += (int)$row[2];

    }
    }
    $labels = array_keys($weeks);
    $data = array_values($weeks);

    } else {
    // 月別
    $months = [];
    while (($row = fgetcsv($fp)) !== false) {
    if ($row[0] == $user_id) {

        $month = date("Y-m", strtotime($row[1]));

        if (!isset($months[$month])) {
            $months[$month] = 0;
        }

        $months[$month] += (int)$row[2];
    }
    }
    $labels = array_keys($months);
    $data = array_values($months);
    }


    fclose($fp);
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>グラフ画面</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: "Yu Gothic", sans-serif;
            text-align: center;
        }

        .container {
            width: 800px;
            margin: auto;
        }

        form {
            margin: 20px;
        }

        button {
            padding: 6px 15px;
            margin: 5px;
        }

        canvas {
            margin-top: 20px;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>グラフ画面（表示更新）</h2>

        <form method="get">

            期間：
            <input type="date" name="start" value=<?= $start ?>>
            ～
            <input type="date" name="end" value=<?= $end ?>>

            <br><br>

            グラフ種別

            <label>
                <input type="radio" name="type" value="daily" <?= ($type == "daily") ? "checked" : ""; ?>>
                日別
            </label>

            <label>
                <input type="radio" name="type" value="weekly" <?= ($type == "weekly") ? "checked" : ""; ?>>
                週別
            </label>

            <label>
                <input type="radio" name="type" value="monthly" <?= ($type == "monthly") ? "checked" : ""; ?>>
                月別
            </label>

            <br><br>

            <button type="submit">表示更新</button>

        </form>

        <canvas id="graph" width="700" height="400"></canvas>

        <br>

        <button onclick="location.href='usage_form.php'">
            入力画面へ
        </button>

        <button onclick="location.href='calendar.php'">
            カレンダーへ
        </button>

        <button onclick="location.href='index.php'">
            トップへ
        </button>

    </div>

    <script>

        const ctx = document.getElementById('graph');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: '分',
                    data: <?= json_encode($data) ?>
                }]
            },
            options: {
                responsive: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

    </script>

</body>

</html>