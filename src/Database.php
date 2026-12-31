<?php
declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $config = require dirname(__DIR__) . '/config/database.php';
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['DB_HOST'],
            $config['DB_PORT'],
            $config['DB_NAME']
        );

        try {
            return new PDO($dsn, $config['DB_USER'], $config['DB_PASSWORD'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException) {
            // 接続先やユーザー名を含む元の例外は外へ渡さない。
            throw new RuntimeException('DB に接続できません。');
        }
    }
}
