<?php
require_once 'session_check.php';

$user_id = login_user_id();


$todoDates = [];
$usageTimes = [];

$file = __DIR__ . "/todos.csv";
$usage_file = __DIR__ . "/usage.csv";


if (file_exists($file)) {

    $fp = fopen($file, "r");

    while (($row = fgetcsv($fp)) !== false) {

        if (count($row) < 7) {
            continue;
        }

        // 自分のTODOだけ表示
        if ($row[0] !== $user_id) {
            continue;
        }

        $todoDates[$row[4]][] = $row[5];
    }

    fclose($fp);
}

if (file_exists($usage_file)) {

    $fp = fopen($usage_file, "r");

    while (($row = fgetcsv($fp)) !== false) {

        if (count($row) < 3) {
            continue;
        }

        // 自分のデータだけ
        if ($row[0] !== $user_id) {
            continue;
        }

        // 日付 => 利用時間
        $usageTimes[$row[1]] = $row[2];
    }

    fclose($fp);
}

$year = $_GET["year"] ?? date("Y");
$month = $_GET["month"] ?? date("n");

// 前月・翌月を計算
$current = mktime(0, 0, 0, $month, 1, $year);
$prevYear = date("Y", strtotime("-1 month", $current));
$prevMonth = date("n", strtotime("-1 month", $current));
$nextYear = date("Y", strtotime("+1 month", $current));
$nextMonth = date("n", strtotime("+1 month", $current));
// 月初と最終日
$firstDay = mktime(0, 0, 0, $month, 1, $year);
$lastDay = date("t", $firstDay);
$startWeek = date("w", $firstDay);
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>カレンダー</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }

        .container {
            margin-top: 40px;
            max-width: 900px;
        }

        .calendar {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .1);
        }

        table {
            table-layout: fixed;
        }

        td {
            height: 90px;
            vertical-align: top;
        }

        .day {
            font-weight: bold;
        }
        .today{
            display: inline-block;
            width: 32px;
            height: 32px;
            line-height: 32px;
            text-align: center;
            border-radius: 50%;
            background: #0d6efd;
            color: white;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-top: 5px;
        }

        .high {
            background: red;
        }

        .middle {
            background: orange;
        }

        .low {
            background: blue;
        }

        .calendar-link {
            display: block;
            width: 100%;
            height: 100%;
            color: black;
            text-decoration: none;
            padding: 5px;
        }

        .calendar-link:hover {
            background-color: #e9f5ff;
        }

        .calendar-cell {
            position: relative;
        }

        .hover-buttons {
            position: absolute;
                top: 5px;
                left: 70%;

            display: flex;
            flex-direction: column;
            gap: 5px;

            opacity: 0;
            visibility: hidden;

            transition: 0.2s;
            z-index: 100;
        }

        .calendar-cell:hover .hover-buttons {
            opacity: 1;
            visibility: visible;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="calendar">

            <div class="d-flex justify-content-between align-items-center mb-4">

    <a href="?year=<?= $prevYear ?>&month=<?= $prevMonth ?>"
       class="btn btn-outline-primary">
        ← 前月
    </a>

    <h2>
        <?= $year ?>年 <?= $month ?>月
    </h2>

    <a href="?year=<?= $nextYear ?>&month=<?= $nextMonth ?>"
       class="btn btn-outline-primary">
        翌月 →
    </a>

</div>

            <table class="table table-bordered text-center">

                <thead>

                    <tr>

                        <th class="text-danger">日</th>
                        <th>月</th>
                        <th>火</th>
                        <th>水</th>
                        <th>木</th>
                        <th>金</th>
                        <th class="text-primary">土</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <?php
                        $day = 1;
                        for ($i = 0; $i < 42; $i++) {

                            if ($i < $startWeek || $day > $lastDay) {
                                echo "<td></td>";
                            } else {
                                $date = sprintf("%04d-%02d-%02d", $year, $month, $day);
                                $today = date("Y-m-d");

                                $class = ($date === $today) ? "today" : "";

                                echo "<td class='calendar-cell'>";
                                echo "<div class='day-area'>";
                                echo "<div class='day {$class}'>{$day}</div>";
                                echo "</div>";

                                if (isset($todoDates[$date])) {
                                foreach ($todoDates[$date] as $priority) { 

                                    switch ($priority) {

                                        case "高":
                                            $class = "high";
                                            break;

                                        case "中":
                                            $class = "middle";
                                            break;

                                        default:
                                            $class = "low";
                                    }

                                    echo "<span class='dot {$class}'></span>";
                                }
                                
                                }
                                if (isset($usageTimes[$date])) {
                                    echo "<div>{$usageTimes[$date]}分</div>";
                                }

                                echo "<div class='hover-buttons'>";
                                echo "<a href='todo_list.php?selected_date={$date}' class='btn btn-sm btn-primary'>TODO</a>";
                                echo "<a href='usage_form.php?selected_date={$date}' class='btn btn-sm btn-success'>スマホ利用時間</a>";
                                echo "</div>";
                                echo "</td>";

                                $day++;
                            }

                            if (($i + 1) % 7 == 0 && $i != 41) {
                                echo "</tr><tr>";
                            }
                        }
                        ?>

                    </tr>

                </tbody>

            </table>

            <div class="text-center mt-4">
                <a href="todo_list.php" class="btn btn-primary">
                    TODO一覧へ
                </a>

                <a href="index.php" class="btn btn-secondary">
                    トップページへ
                </a>
            </div>

        </div>

    </div>

</body>

</html>