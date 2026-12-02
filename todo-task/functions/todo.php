<?php

// ==============================
// TODO一覧取得（CSV版）
// ==============================
function getTodoList($user_id)
{
    $file = __DIR__ . '/../todos.csv';

    if (!file_exists($file)) {
        return [];
    }

    $fp = fopen($file, 'r');
    $list = [];

    while (($row = fgetcsv($fp)) !== false) {

        if (count($row) < 7) {
            continue;
        }

        if ($row[0] === $user_id) {
            $list[] = [
                'task_id' => $row[1],
                'title' => $row[2],
                'detail' => $row[3],
                'deadline' => $row[4],
                'priority' => $row[5],
                'status' => $row[6],
            ];
        }
    }

    fclose($fp);

    return $list;
}

// ==============================
// TODO取得
// ==============================
function getTodo($user_id, $task_id)
{
    $file = __DIR__ . '/../todos.csv';

    if (!file_exists($file)) {
        return null;
    }

    $fp = fopen($file, 'r');

    while (($row = fgetcsv($fp)) !== false) {

        if (count($row) < 7) {
            continue;
        }

        if ($row[0] === $user_id && $row[1] === $task_id) {

            fclose($fp);

            return [
                'task_id' => $row[1],
                'title' => $row[2],
                'detail' => $row[3],
                'deadline' => $row[4],
                'priority' => $row[5],
                'status' => $row[6],
            ];
        }
    }

    fclose($fp);

    return null;
}

// ==============================
// TODO追加
// ==============================
function addTodo($user_id, $title, $detail, $deadline, $priority, $status)
{
    $file = __DIR__ . '/../todos.csv';

    $fp = fopen($file, 'a');


    $task_id =  getNextTaskId($user_id);//id追加処理
    fputcsv($fp, [
        $user_id,
        $task_id,
        $title,
        $detail,
        $deadline,
        $priority,
        $status
    ]);

    fclose($fp);
}
function getNextTaskId($user_id)
{
    $file = __DIR__ . '/../todos.csv';

    if (!file_exists($file)) {
        return 1;
    }

    $fp = fopen($file, 'r');

    $maxId = 0;

    while (($row = fgetcsv($fp)) !== false) {
        if (count($row) < 7) {
            continue;
        }

        if ($row[0] === $user_id && (int)$row[1] > $maxId) {
            $maxId = (int)$row[1];
        }
    }

    fclose($fp);

    return $maxId + 1;
}

// ==============================
// TODO一覧表示
// ==============================
function createTodoList($todos, $selected_date , $selected_priority)
{
    if (empty($todos)) {
        echo '<tr><td colspan="5">TODOは登録されていません。</td></tr>';
        return;
    }

    foreach ($todos as $todo) {
        
        if ($selected_date !== "" && $todo["deadline"] !== $selected_date) {
            continue;
        }
        if ($selected_priority !== "" && $todo["priority"] !== $selected_priority) {
            continue;
        }

        switch ($todo['priority']) {
            case '高':
                $class = 'high';
                break;
            case '中':
                $class = 'middle';
                break;
            default:
                $class = 'low';
                break;
        }

        echo '<tr>';

        echo '<td><div class="priority ' . $class . '">'
            . htmlspecialchars($todo['priority'])
            . '</div></td>';

        echo '<td>' . htmlspecialchars($todo['title']) . '</td>';

        echo '<td>' . htmlspecialchars($todo['deadline']) . '</td>';

        echo '<td>' . htmlspecialchars($todo['status']) . '</td>';

        echo '<td>
        <form action="todo_form.php" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="task_id" value="' . htmlspecialchars($todo["task_id"]) . '">
            <input type="submit" value="更新" class="update">
        </form>

        <form action="todo_save.php" method="post">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="task_id" value="' . htmlspecialchars($todo["task_id"]) . '">
            <input type="submit" value="削除" class="delete">
        </form>

        </td>';

        echo '</tr>';
    }
}

// ==============================
// TODO削除
// ==============================
function deleteTodo($user_id, $task_id)
{
    $file = __DIR__ . '/../todos.csv';

    if (!file_exists($file)) {
        return;
    }

    $todos = [];

    // CSVを読み込む
    $fp = fopen($file, 'r');

    while (($row = fgetcsv($fp)) !== false) {

        if (count($row) < 7) {
            continue;
        }

        // 削除対象なら保存しない
        if ($row[0] === $user_id && $row[1] === $task_id) {
            continue;
        }

        $todos[] = $row;
    }

    fclose($fp);

    // CSVを書き直す
    $fp = fopen($file, 'w');

    foreach ($todos as $todo) {
        fputcsv($fp, $todo);
    }

    fclose($fp);
}

function updateTodo($user_id, $task_id, $title, $detail, $deadline, $priority, $status)
{
    $file = __DIR__ . '/../todos.csv';

    if (!file_exists($file)) {
        return;
    }

    $todos = [];

    // CSVを読み込む
    $fp = fopen($file, 'r');

    while (($row = fgetcsv($fp)) !== false) {

        if (count($row) < 7) {
            continue;
        }

        // 更新対象なら新しい内容に置き換える
        if ($row[0] === $user_id && $row[1] === $task_id) {
            $row = [
                $user_id,
                $task_id,
                $title,
                $detail,
                $deadline,
                $priority,
                $status
            ];
        }

        $todos[] = $row;
    }

    fclose($fp);

    // CSVを書き直す
    $fp = fopen($file, 'w');

    foreach ($todos as $todo) {
        fputcsv($fp, $todo);
    }

    fclose($fp);
}