<?php
declare(strict_types=1);

// PHP 内蔵サーバーが未定義のパスを起動画面に転送した場合も 404 を返す。
if (($_SERVER['PATH_INFO'] ?? '') !== '') {
    http_response_code(404);
    exit;
}

$status = 'PHP は正常に動作しています';
?>
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>起動確認 | プログラミング勉強app（仮）</title>
    <link rel="icon" type="image/png" href="sprout.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <div class="title-bar">起動確認</div>
        <section>
            <img src="sprout.png" width="216" height="144" alt="">
            <h1>プログラミング<wbr>勉強app（仮）</h1>
            <p><?= $status ?></p>
        </section>
    </main>
</body>
</html>
