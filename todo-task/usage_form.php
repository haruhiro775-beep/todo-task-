<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "session_check.php";

$user_id = login_user_id();
// 現在の日付を取得
$today = date("Y-m-d");
// 選択日時
$selected_date = $_GET["selected_date"] ?? $today;;
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>スマホ使用時間入力</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: "Yu Gothic", sans-serif;
            }

            body {
                background: #f4f6f9;
            }

            header {
                background: #ffffff;
                border-bottom: 1px solid #ccc;
                height: 60px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0 30px;
            }

            .container {
                width: 600px;
                margin: 40px auto;
                background: #ffffff;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                padding: 30px;
            }

            h2 {
                margin-bottom: 25px;
                color: #003b8f;
            }

            table {
                width: 100%;
            }

            td {
                padding: 12px;
            }

            input[type=text] {
                width: 100%;
                padding: 8px;
                border: 1px solid #ccc;
                border-radius: 5px;
            }

            textarea {
                width: 100%;
                height: 120px;
                padding: 8px;
                border: 1px solid #ccc;
                border-radius: 5px;
                resize: none;
            }

            .button-area {
                margin-top: 30px;
                display: flex;
                justify-content: space-between;
            }

            .save-btn {
                background: #003b8f;
                color: white;
                border: none;
                padding: 10px 25px;
                border-radius: 5px;
                cursor: pointer;
            }

            .back-btn {
                background: #ffffff;
                border: 1px solid #999;
                color: black;
                text-decoration: none;
                padding: 10px 25px;
                border-radius: 5px;
            }
        </style>

    </head>

    <body>
        <header>
            <h3>📋 TODO管理アプリ</h3>
        </header>

        <div class="container">

            <h2>使用時間入力</h2>
            <form action="create_graph.php" method="post">
                <input type="hidden" name="selected_date" value="<?= htmlspecialchars($selected_date) ?>">
                <table>
                    <tr>
                        <td>日付</td>
                        <td><?= htmlspecialchars($selected_date) ?></td>
                    </tr>
                    <tr>
                        <td>スマホ使用時間</td>
                        <td>
                            <input type="text" name="usage_time" placeholder="例：2.5">
                        </td>
                    </tr>
                </table>

                <div class="button-area">
                    <input type="submit" value="保存" class="save-btn">

                    <input type="button" value="キャンセル／戻る" onclick="history.back()" class="back-btn">
                </div>

            </form>

        </div>

    </body>

    </html>
