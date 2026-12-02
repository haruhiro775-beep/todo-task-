#!/usr/bin/env bash

set -e

BASE="http://localhost:8000"
ROOT="../"
COOKIE="cookies.txt"
TEST_USER="test_register_$$"
CSV="../users.csv"

rm -f "$COOKIE"

start_server() {
  php -S "localhost:8000" -t "$ROOT" > /tmp/php-server.log 2>&1 &
  SERVER_PID=$!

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

cleanup() {
  kill "$SERVER_PID" 2>/dev/null || true
  wait "$SERVER_PID" 2>/dev/null || true
  rm -f "$COOKIE"
  # テストユーザーを CSV から削除
  if [ -f "$CSV" ]; then
    grep -v "^${TEST_USER}," "$CSV" > "$CSV.tmp" && mv "$CSV.tmp" "$CSV"
  fi
}
trap cleanup EXIT


# ユーザー登録
reg_body=$(curl -s -c "$COOKIE" \
  -X POST "$BASE/register.php" \
  -H "Content-Type: application/json" \
  -d "{\"user_id\":\"$TEST_USER\",\"password\":\"testpass\"}")

if echo "$reg_body" | grep -q '"status":"success"'; then
  echo "[   OK   ]  ユーザー登録成功"
else
  echo "[   NG   ]  ユーザー登録レスポンスが不正: $reg_body"
  exit 1
fi


# 登録後のセッション確認（登録と同時にログインされるか）
check_code=$(curl -s -b "$COOKIE" -o /dev/null -w '%{http_code}' "$BASE/session_check.php")
if [ "$check_code" = "200" ]; then
  echo "[   OK   ]  登録後のセッション確認"
else
  echo "[   NG   ]  セッションチェックが $check_code"
  exit 1
fi


# 異常系/同一ユーザーの重複登録
dup_body=$(curl -s \
  -X POST "$BASE/register.php" \
  -H "Content-Type: application/json" \
  -d "{\"user_id\":\"$TEST_USER\",\"password\":\"testpass\"}")

if echo "$dup_body" | grep -q '"status":"error"'; then
  echo "[   OK   ]  重複登録エラー確認"
else
  echo "[   NG   ]  重複登録が検知されませんでした: $dup_body"
  exit 1
fi


# 異常系/空のユーザーID・パスワードでの登録
empty_body=$(curl -s \
  -X POST "$BASE/register.php" \
  -H "Content-Type: application/json" \
  -d '{"user_id":"","password":""}')

if echo "$empty_body" | grep -q '"status":"error"'; then
  echo "[   OK   ]  空入力エラー確認"
else
  echo "[   NG   ]  空入力が検知されませんでした: $empty_body"
  exit 1
fi
