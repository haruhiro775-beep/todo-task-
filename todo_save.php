<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "session_check.php";
require_once "functions/todo.php";

$user_id = login_user_id();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: todo_form.php");
    exit;
}

$title = trim($_POST["title"]);
$detail = trim($_POST["detail"]);
$deadline = $_POST["deadline"];
$priority = $_POST["priority"];
$status = $_POST["status"];
$action = $_POST["action"];


if ($action === "add") {
    addTodo($user_id, $title, $detail, $deadline, $priority, $status);
}
else if ($action === "update"){
    $task_id = $_POST["task_id"];
    updateTodo($user_id, $task_id, $title, $detail, $deadline, $priority, $status);
}
else if ($action === "delete") {
    $task_id = $_POST["task_id"];
    deleteTodo($user_id, $task_id);
}


header("Location: todo_list.php");
exit;