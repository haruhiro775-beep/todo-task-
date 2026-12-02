#!/usr/bin/env bash

set -e

BASE="http://localhost:8000"
ROOT="../"
COOKIE="cookies.txt"

rm -f "$COOKIE"

start_server() {
  php -S "localhost:8000" -t "$ROOT" > /tmp/php-server.log 2>&1 &
  SERVER_PID=$!

  # 起動完了を待つ
  for _ in $(seq 1 30); do
    if curl -s -o /dev/null "$BASE/"; then
      echo "[   OK   ]  サーバー起動 (PID: $SERVER_PID)"
      return 0
    fi
    sleep 0.2
  done

  echo "[   NG   ]  サーバーが起動しませんでした"
  return 1
}
start_server

# 後片付け
stop_server() {
  kill "$SERVER_PID" 2>/dev/null || true
  wait "$SERVER_PID" 2>/dev/null || true
  rm -f "$COOKIE"
}
trap stop_server EXIT




# ログイン
login_code=$(curl -s -c "$COOKIE" -o /dev/null -w '%{http_code}' \
  -X POST "$BASE/login.php" \
  -H "Content-Type: application/json" \
  -d '{"user_id":"a","password":"a"}')

if [ "$login_code" != "200" ]; then
  echo "[   NG   ]  ログインのステータスが $login_code"
  exit 1
fi


# セッションが残っているかチェック
check_code=$(curl -s -b "$COOKIE" -o /dev/null -w '%{http_code}' "$BASE/session_check.php")
if [ "$check_code" = "200" ]; then
  echo "[   OK   ]  セッション維持成功"
else
  echo "[   NG   ]  セッションチェックが $check_code"
  exit 1
fi
