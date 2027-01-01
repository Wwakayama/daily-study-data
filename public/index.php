<?php
declare(strict_types=1);

// PHP 内蔵サーバーが未定義のパスを転送した場合も 404 を返す。
if (($_SERVER['PATH_INFO'] ?? '') !== '') {
    http_response_code(404);
    exit;
}

$daily = [
    'php' => ['PHP', 5],
    'javascript' => ['JavaScript', 10],
];
$practice = [
    'guide' => '解説',
    'random' => 'ランダム出題',
    'review' => '間違い復習',
    'practice' => '実践演習',
];
$navigation = [
    'home' => 'ホーム',
    'records' => '記録',
    'titles' => '称号',
    'settings' => '設定',
];
$counts = [3, 5, 10];
?>
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>プログラミング勉強app（仮）</title>
    <link rel="icon" type="image/png" href="sprout.png">
    <script src="app.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <div class="container">
            <header>
                <img src="sprout.png" width="72" height="48" alt="">
                <h1 tabindex="-1">プログラミング<wbr>勉強app（仮）</h1>
            </header>
            <noscript>画面の切り替えには JavaScript を有効にしてください。</noscript>
            <div data-screen="home">
                <button type="button" class="goal card" aria-describedby="goal-hint">
                    <span class="goal-heading" aria-live="polite">
                        <span id="goal-label">次の称号まで</span>
                        <span class="swap" aria-hidden="true">⇄</span>
                    </span>
                    <span class="remaining">あと <strong id="days-left">3</strong> 日</span>
                    <span class="meter" aria-hidden="true"><span></span></span>
                    <span class="streak">
                        <span class="icon flame" aria-hidden="true"></span>
                        <span>連続学習 7日 / <span id="target">10</span>日</span>
                        <span class="sample">仮データ</span>
                    </span>
                </button>
                <span id="goal-hint" hidden>押すと次の称号までと初学者卒業までを切り替えます。</span>

                <section>
                    <h2>今日の学習</h2>
                    <div class="daily">
                        <?php foreach ($daily as $route => [$language, $count]): ?>
                            <a class="card <?= $route ?>" href="#<?= $route ?>">
                                <span class="icon" aria-hidden="true"></span>
                                <span><?= $language ?></span>
                                <span class="count"><?= $count ?>問</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section>
                    <h2>自由学習</h2>
                    <div class="free-grid">
                        <?php foreach ($practice as $route => $label): ?>
                            <a class="card <?= $route ?>" href="#<?= $route ?>">
                                <span class="icon" aria-hidden="true"></span>
                                <span><?= $label ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <section data-screen="random" hidden>
                <h2 tabindex="-1">ランダム出題</h2>
                <p>問題数を選んでください</p>
                <div class="choices">
                    <?php foreach ($counts as $count): ?>
                        <a class="card" href="#random/<?= $count ?>" data-count="<?= $count ?>"><?= $count ?>問</a>
                    <?php endforeach; ?>
                </div>
            </section>

            <section data-screen="settings" hidden>
                <h2 tabindex="-1">設定</h2>
                <label class="card setting">
                    ナイトモード
                    <input type="checkbox" role="switch" id="night-mode">
                </label>
                <p id="storage-notice" role="status" hidden>この環境では設定を保存できません。再読み込みまで適用します。</p>
            </section>

            <section data-screen="status" hidden>
                <h2 tabindex="-1">起動確認</h2>
                <p><?= 'PHP は正常に動作しています' ?></p>
            </section>

            <section data-screen="placeholder" hidden>
                <h2 tabindex="-1"></h2>
                <p>今後実装予定</p>
                <a class="card back" href="#home">ホームに戻る</a>
            </section>
        </div>
    </main>
    <nav aria-label="メイン">
        <div class="container">
            <?php foreach ($navigation as $route => $label): ?>
                <a class="<?= $route ?>" href="#<?= $route ?>">
                    <span class="icon" aria-hidden="true"></span>
                    <span><?= $label ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
</body>
</html>
