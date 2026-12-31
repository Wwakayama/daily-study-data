<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/src/Database.php';

try {
    $pdo = Database::connect();
    if ((int) $pdo->query('SELECT 1')->fetchColumn() !== 1) {
        throw new RuntimeException();
    }
} catch (RuntimeException) {
    fwrite(STDERR, "DB 接続確認に失敗しました。設定と DB の起動状態を確認してください。\n");
    exit(1);
}

echo "DB 接続確認に成功しました。\n";
