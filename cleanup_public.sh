#!/bin/bash
set -e

echo "=========================================="
echo " TaskManager クリーンアップツール "
echo "=========================================="

# 削除対象一覧（dry-run 表示用）
TARGETS=(
    "app/Controller/AdminController.php"
    "app/Views/AdminLoginView.php"
    "app/Views/AdminMigrateView.php"
    "app/Setup/resource/InsertAdminData.php"
    "app/Setup/resource/InsertManagerData.php"
    "app/Setup/resource/InsertMembersData.php"
    "app/Setup/resource/InsertMessageData.php"
    "app/Setup/resource/InsertTaskData.php"
    "log/error.log"
    "vendor"
    "session_check.php"
    "session_destroy.php"
    "test.php"
    "memo"
    "README.html"
)

echo ""
echo "🔍 以下のファイル・ディレクトリを削除します："
echo ""

for TARGET in "${TARGETS[@]}"; do
    echo " - $TARGET"
done

echo ""
read -p "本当に削除しますか？ (y/N): " CONFIRM

if [[ "$CONFIRM" != "y" && "$CONFIRM" != "Y" ]]; then
    echo "キャンセルしました。"
    exit 1
fi

echo ""
echo "🧹 削除処理を開始します..."
echo ""

# 削除処理
for TARGET in "${TARGETS[@]}"; do
    if ls $TARGET >/dev/null 2>&1; then
        rm -rf $TARGET
        echo "✔ 削除: $TARGET"
    else
        echo "⚠ なし: $TARGET"
    fi
done

echo ""
echo "=========================================="
echo "  Clean up 完了しました！"
echo "=========================================="