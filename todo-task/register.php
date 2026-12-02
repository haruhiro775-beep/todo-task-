<?php


session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=UTF-8');

// 開発中は Deprecated 警告を非表示
// error_reporting(E_ALL & ~E_DEPRECATED);

// POST で ユーザーID入力、パスワード入力
// フォーマット {"user_id": "user1", "password": "pass1"}

// JSONデータを受け取る
$data = json_decode(file_get_contents("php://input"), true);

$userID = $data['user_id'] ?? '';
$pass = $data['password'] ?? '';

// 入力チェック
if ($userID === '' || $pass === '') {
    echo json_encode([
        "status" => "error",
        "message" => "ユーザー名とパスワードを入力してください"
    ]);
    exit;
}

// users.csv が存在しなければ作成
if (!file_exists("users.csv")) {
    touch("users.csv");
}

// 重複チェック
$file = fopen("users.csv", "r");

while (($row = fgetcsv($file, 0, ",", "\"", "\\")) !== false) {
    if (isset($row[0]) && $row[0] === $userID) {
        fclose($file);

        echo json_encode([
            "status" => "error",
            "message" => "このユーザー名は既に登録されています"
        ]);
        exit;
    }
}

fclose($file);

// パスワードをハッシュ化
$hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

// CSVへ追記
$file = fopen("users.csv", "a");

fputcsv($file, [$userID, $hashedPassword], ",", "\"", "\\");

fclose($file);

// 登録成功
$_SESSION['id'] = $userID; // セッションにユーザーIDを保存してログイン永続化
echo json_encode([
    "status" => "success"
]);
?>