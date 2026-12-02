<?php

// POST で ユーザーID入力、パスワード入力
// フォーマット {"user_id": "user1", "password": "pass1"}

// 成功したら {"status": "success"} を返す
// 失敗したら {"status": "error", "message": "エラーメッセージ"} を返す


session_start();

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

// POST データの整合性を確認
$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['user_id']) || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Bad Request']);
    exit;
}

// users.csv を開く
$csvFile = __DIR__ . '/users.csv';
$user_csv_file = fopen($csvFile, 'r');
if ($user_csv_file === false) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Internal Server Error']);
    exit;
}


$user_id = $input['user_id'] ?? '';
$password = $input['password'] ?? '';

// csv を読み込んでユーザー名とパスワードを検証
// while ($row = fgetcsv($user_csv_file, 0, ",", '"', "")) {
//     if (count($row) < 2) {
//         continue;
//     }
//     $storedUser_id = $row[0];
//     $storedPasswordHash = $row[1];

//     if ($user_id === $storedUser_id && password_verify($password, $storedPasswordHash)) {
//         // ログイン成功
//         fclose($user_csv_file);
//         echo json_encode(['status' => 'success']);
//         $_SESSION['id'] = $user_id;  // セッションにユーザーIDを保存してログイン永続化
//         exit;
//     }
// }

while (($row = fgetcsv($user_csv_file)) !== false) {

    if (count($row) < 2)
        continue;

    $storedUser_id = trim($row[0]);
    $storedPasswordHash = trim($row[1]);

    if (
        $user_id === $storedUser_id &&
        password_verify($password, $storedPasswordHash)
    ) {

        fclose($user_csv_file);

        $_SESSION['id'] = $user_id;

        echo json_encode(['status' => 'success']);
        exit;
    }
}

fclose($user_csv_file);
echo json_encode(['status' => 'error', 'message' => 'Invalid user_id or password']);
