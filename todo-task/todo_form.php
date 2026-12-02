<?php
require_once 'session_check.php';
require_once 'functions/todo.php';
$user_id = login_user_id();
$action = $_POST["action"] ?? "add";
$task_id = $_POST["task_id"] ?? null;
$selected_date = $_GET["selected_date"] ?? "";

$todo = getTodo($user_id, $task_id);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>TODO登録・編集</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h2>TODO登録・編集</h2>

        <form action="todo_save.php" method="post">

            <!-- タイトル -->
            <div class="mb-3">
                <label class="form-label">タイトル（必須）</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($todo['title'] ?? '') ?>" required>
            </div>

            <!-- 詳細 -->
            <div class="mb-3">
                <label class="form-label">詳細</label>
                <textarea name="detail" class="form-control" rows="4"><?= htmlspecialchars($todo['detail'] ?? '') ?></textarea>
            </div>

            <!-- 締切日 -->
            <div class="mb-3">
                <label class="form-label">締切日（必須）</label>
                <input type="date" name="deadline" value="<?= htmlspecialchars($todo['deadline'] ?? $selected_date) ?>" class="form-control" required>
            </div>

            <!-- 優先度 -->
            <div class="mb-3">
                <label class="form-label">優先度（必須）</label><br>

                <input type="radio" name="priority" value="高" <?= (($todo['priority'] ?? '高') === '高') ? 'checked' : '' ?>>
                高

                <input type="radio" name="priority" value="中" <?= (($todo['priority'] ?? '高') === '中') ? 'checked' : '' ?>>
                中

                <input type="radio" name="priority" value="低" <?= (($todo['priority'] ?? '高') === '低') ? 'checked' : '' ?>>
                低
            </div>

            <!-- 状態 -->
            <div class="mb-3">
                <label class="form-label">状態</label><br>

                <input type="radio" name="status" value="未完了" <?= (($todo['status'] ?? '未完了') === '未完了') ? 'checked' : '' ?>>
                未完了

                <input type="radio" name="status" value="完了" <?= (($todo['status'] ?? '未完了') === '完了') ? 'checked' : '' ?>>
                完了
            </div>

            <input type="hidden" name="action" value="<?= htmlspecialchars($action) ?>">
            <input type="hidden" name="task_id" value="<?= htmlspecialchars($task_id) ?>">

            <!-- ボタン -->
            <?php if ($action === "add") : ?>
            <button type="submit" class="btn btn-primary">
                登録する
            </button>
            <?php else : ?>
            <button type="submit" class="btn btn-success">
                更新する
            </button>
            <?php endif; ?>

            <a href="todo_list.php" class="btn btn-secondary">
                キャンセル
            </a>

        </form>

        <div class="mt-3">
            <a href="todo_list.php" class="btn btn-outline-dark">
                ← TODO一覧に戻る
            </a>
        </div>

    </div>

</body>

</html>