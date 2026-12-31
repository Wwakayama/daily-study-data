<?php
declare(strict_types=1);

$status = 'PHP は正常に動作しています';
?>
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>起動確認 | プログラミング勉強app（仮）</title>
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
