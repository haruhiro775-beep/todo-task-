<?php

session_start();

// 未ログインの場合はログインページへリダイレクト
if (!isset($_SESSION['id'])) {
    http_response_code(302);
    header('Location: login.html');
    exit;
}

/**
 * ログインしているユーザーのIDを取得する
 * 
 * @return string ユーザーID
 */
function login_user_id() {
    return $_SESSION['id'];
}
