<?php
declare(strict_types=1);

$path = dirname(__DIR__) . '/.env';
$values = [];
if (is_file($path)) {
    // 読み込みエラーの詳細（絶対パスなど）を出力せず、固定文言に置き換える。
    $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        throw new RuntimeException('DB 設定を読み込めません。');
    }

    foreach ($lines as $line) {
        if (trim($line) === '' || str_starts_with(ltrim($line), '#')) {
            continue;
        }
        if (!str_contains($line, '=')) {
            throw new RuntimeException('DB 設定の書式が不正です。');
        }
        [$key, $value] = explode('=', $line, 2);
        $values[trim($key)] = $value;
    }
}

$config = [];
foreach (['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'] as $key) {
    $env = getenv($key);
    $value = $env === false ? ($values[$key] ?? '') : $env;
    if ($value === '') {
        throw new RuntimeException('DB 設定に未入力の項目があります。');
    }
    $config[$key] = $value;
}

// DSN に入れる値はローカル開発で使う形式に限定する。
if (!preg_match('/\A[a-zA-Z0-9.-]+\z/', $config['DB_HOST'])
    || !preg_match('/\A[a-zA-Z0-9_]+\z/', $config['DB_NAME'])
    || !filter_var($config['DB_PORT'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 65535],
    ])) {
    throw new RuntimeException('DB 接続先の形式が不正です。');
}

return $config;
