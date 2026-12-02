<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "session_check.php";
require_once "functions/todo.php";

$user_id = login_user_id();
// TODO一覧取得
$todos = getTodoList($user_id);
$selected_date = $_GET["selected_date"] ?? "";
$selected_priority = $_POST["priority"] ?? "";
?>


<!DOCTYPE html>
<html lang="ja">

<head>

    <meta charset="UTF-8">

    <title>TODO一覧</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Yu Gothic", sans-serif;
        }

        body {
            background: #f5f6f8;
        }

        /* ---------- ヘッダー ---------- */

        header {
            background: white;
            height: 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            border-bottom: 1px solid #ccc;
        }

        form {
            display: inline-block;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
        }

        .user {
            font-size: 15px;
        }

        /* ---------- メイン ---------- */

        .container {
            width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .1);
        }

        .title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }


        .add {
            background: #003b8f;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
        }
        .update,
        .delete {
            display: inline-block;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
        }
        .update {
            background: #1d8f00;
            margin-right: 30px;
        }
        .update:hover {
            background: #166d00;
        }
        .delete{
            background: #8f1100;
        }
        .delete:hover{
            background: #6d0d00;
        }

        /* ---------- 検索 ---------- */

        .search {
            margin-bottom: 20px;
        }

        .search select {
            height: 30px;
            margin-right: 20px;
        }

        /* ---------- テーブル ---------- */

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f2f2f2;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        .priority {
            width: 28px;
            height: 28px;
            color: white;
            border-radius: 4px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: auto;
            font-size: 12px;
        }

        .high {
            background: #d9534f;
        }

        .middle {
            background: #f0ad4e;
        }

        .low {
            background: #4285f4;
        }

        /* ---------- ボタン ---------- */

        .btn {
            border: 1px solid #aaa;
            background: white;
            padding: 5px 10px;
            text-decoration: none;
            color: black;
            border-radius: 3px;
            font-size: 12px;
        }

        /* ---------- 下部 ---------- */

        .bottom {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
    </style>

</head>

<body>

    <header>
        <div class="logo">
            📋 TODO管理アプリ
        </div>
        <div class="user">
            👤 <?php echo htmlspecialchars($user_id); ?>
        </div>
    </header>

    <div class="container">

        <div class="title">
            <h2>📁 TODO一覧</h2>

            <?php
            echo "
            <a href='todo_form.php?selected_date={$selected_date}' class='add'>
                ＋ 新規登録
            </a>
            ";
            ?>
        </div>

        <div class="search">
            <form method="post" id="searchForm">
                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
                表示：
                <select name="priority" onchange="document.getElementById('searchForm').submit()">
                    <option value="" <?= $selected_priority=="" ? "selected" : "" ?>>すべて</option>
                    <option value="高" <?= $selected_priority=="高" ? "selected" : "" ?>>高</option>
                    <option value="中" <?= $selected_priority=="中" ? "selected" : "" ?>>中</option>
                    <option value="低" <?= $selected_priority=="低" ? "selected" : "" ?>>低</option>
                </select>
            </form>
        </div>

        <table>
            <tr>
                <th>優先度</th>
                <th>タイトル</th>
                <th>締切日</th>
                <th>状態</th>
                <th>操作</th>
            </tr>
            <?php createTodoList($todos, $selected_date, $selected_priority); ?>
        </table>

        <div class="bottom">
            <a href="index.php" class="btn">
                ← トップページへ
            </a>

            <a href="calendar.php" class="btn">
                カレンダー表示 →
            </a>
        </div>

    </div>

</body>

</html>
