<?php

// 成功したら {"status": "success"} を返す

// session_start();

// // セッションを破棄
// session_destroy();

// echo json_encode(['status' => 'success']);

session_start();
session_destroy();

header("Location: login.html");
exit;