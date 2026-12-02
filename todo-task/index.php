<?php
require_once 'session_check.php';

$user_id = login_user_id();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODO管理アプリ</title>

    <style>
        body {
            font-family: "Yu Gothic", sans-serif;
            background: #f5f5f5;
        }

        .container {
            width: 800px;
            margin: 30px auto;
            background: white;
            border: 1px solid #ccc;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 25px;
            border-bottom: 1px solid #ddd;
        }

        header h2 {
            margin: 0;
        }

        .user {
            font-size: 18px;
        }

        .welcome {
            width: 90%;
            margin: 30px auto;
            background: #eef5ff;
            text-align: center;
            padding: 30px;
            border-radius: 5px;
        }

        .welcome h1 {
            margin: 0;
        }

        .menu {
            width: 90%;
            margin: 20px auto;
        }

        .card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            margin-bottom: 20px;
            border: 2px solid #ccc;
            border-radius: 8px;
            text-decoration: none;
            color: black;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 3px 10px rgba(0, 0, 0, .2);
        }

        .todo {
            background: #eef5ff;
        }

        .calendar {
            background: #eefbe9;
        }

        .graph {
            background: #fff8dd;
        }

        .left {
            display: flex;
            align-items: center;
        }

        .icon {
            font-size: 48px;
            margin-right: 20px;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
        }

        .sub {
            color: #555;
        }

        .arrow {
            font-size: 40px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>

</head>

<body>

    <div class="container">

        <header>
            <h2>TODO管理アプリ</h2>

            <div class="user">
                👤 <?php echo htmlspecialchars($user_id); ?>
            </div>
        </header>

        <div class="welcome">
            <h1>ようこそ！</h1>
            <p>メニューを選択してください。</p>
        </div>

        <div class="menu">

            <!-- TODO一覧 -->
            <a href="todo_list.php" class="card todo" style="width:100%;">
                <div class="left">
                    <div class="icon">📋</div>

                    <div>
                        <div class="title">TODO一覧</div>
                        <div class="sub">タスクの確認・管理をします</div>
                    </div>
                </div>

                <div class="arrow">›</div>
            </a>

            <!-- カレンダー -->
            <a href="calendar.php" class="card calendar" style="width:100%;">
                <div class="left">
                    <div class="icon">📅</div>

                    <div>
                        <div class="title">カレンダー</div>
                        <div class="sub">締切をカレンダーで確認します</div>
                    </div>
                </div>

                <div class="arrow">›</div>
            </a>

            <!-- グラフ -->
            <a href="graph.php" class="card graph" style="width:100%;">
                <div class="left">
                    <div class="icon">📊</div>

                    <div>
                        <div class="title">スマホ使用時間グラフ</div>
                        <div class="sub">スマホの使用時間をグラフで確認します</div>
                    </div>
                </div>

                <div class="arrow">›</div>
            </a>

        </div>

        <footer>
            © 2026 TODO管理アプリ
        </footer>

    </div>

</body>

</html>
