# daily-study-data
毎日のプログラミング学習データ

## プログラミング勉強app（仮）

PHP と JavaScript を毎日学ぶ初学者向けのアプリです。DAY3 では PHP の起動画面と、MySQL に接続できるかを確認する CLI テストを用意しています。学習機能の仕様は [承認済み要件](docs/requirements.md) と [基本設計](docs/basic-design.md) を参照してください。

## 使用技術と動作環境

- Windows、XAMPP（Apache 2.4、PHP 8.1 以上の CLI と Apache 用 PHP、PDO、pdo_mysql）
- MySQL 8.0 または XAMPP 同梱の MariaDB（コントロールパネル上は MySQL）
- HTML、CSS、ブラウザー（Edge や Chrome など）。JavaScript は今後の学習画面で使用予定です。
- Git、PowerShell。追加のフレームワークやパッケージのインストールは不要です。

## フォルダ構成

```text
daily-study-data/
├── public/          Web 公開用の起動画面、CSS、画像
├── src/             PHP の処理（PDO 接続）
├── config/          接続設定の読み込み
├── database/        今後のテーブル定義など
├── data/            ローカルデータ（.gitkeep のみ追跡）
├── tests/           CLI テスト
├── docs/            要件・設計書
├── .env.example     設定のひな形
└── questions.json   既存ウィジェット用の公開データ
```

外部から参照される可能性のある `questions.json` は、現在の配置、内容、ファイル名、公開 URL を維持します。

## XAMPP での起動方法

### 1. 準備

例では [XAMPP](https://www.apachefriends.org/jp/index.html) を `C:\xampp` にインストールし、Git が利用できる状態で PowerShell を開きます。リポジトリは **htdocs などの Web 公開フォルダの外** に置きます。PR の確認時は clone の後で `git switch feature/day03-project-setup` をリポジトリ内で実行してください。

```powershell
git clone https://github.com/Wwakayama/daily-study-data.git C:\dev\daily-study-data
cd C:\dev\daily-study-data
$php = 'C:\xampp\php\php.exe'
& $php -v
& $php -m | Select-String '^(PDO|pdo_mysql)$'
```

PDO と pdo_mysql の両方が出ることを確認します。pdo_mysql が無効な場合は `& $php --ini` で設定ファイルを確認し、php.ini の `extension=pdo_mysql` の先頭の `;` を外して Apache を再起動します。PowerShell を開き直したときは、再び上記の `cd` と `$php` の設定を実行します。

### 2. Apache の DocumentRoot を public/ に限定する

1. `C:\xampp\apache\conf\httpd.conf` と `conf\extra\httpd-vhosts.conf` をバックアップします。
2. `httpd.conf` の `Include conf/extra/httpd-vhosts.conf` が有効であることを確認します。先頭に `#` がある場合は外します。
3. `C:\xampp\apache\conf\extra\httpd-vhosts.conf` に以下を追記します。ポート 8080 を既に使用している場合は、以下の設定と確認 URL の 8080 を同じ空きポートに置き換えます。

```apache
Listen 127.0.0.1:8080
<VirtualHost 127.0.0.1:8080>
    ServerName 127.0.0.1
    DocumentRoot "C:/dev/daily-study-data/public"
    <Directory "C:/dev/daily-study-data/public">
        Options None
        AllowOverride None
        Require local
        DirectoryIndex index.php
    </Directory>
</VirtualHost>
```

4. PowerShell で `& 'C:\xampp\apache\bin\httpd.exe' -t` を実行し、`Syntax OK` を確認します。XAMPP Control Panel で Apache を起動または再起動します。
5. ブラウザーで `http://127.0.0.1:8080/` を開き、アプリ名と「PHP は正常に動作しています」が表示されることを確認します。この表示は PHP の起動だけを確認します。

Apache の設定前に画面だけ確認する場合は、リポジトリ直下で以下を実行します。表示先は `http://127.0.0.1:8000/` です。終了するには Ctrl+C を押します。

```powershell
& $php -S 127.0.0.1:8000 -t public
```

## DB 接続設定

1. XAMPP Control Panel で Apache と MySQL を起動します。標準設定の場合は MySQL の「Admin」から phpMyAdmin を開きます。
2. 「データベース」で `daily_study` を照合順序 `utf8mb4_unicode_ci` で作成します。「ユーザアカウント」から開発専用ユーザーを追加し、ホストを `127.0.0.1` としてローカル専用のパスワードを設定します。グローバル権限は空のままにし、作成したユーザーの「特権を編集」から `daily_study` だけに SELECT 権限を付けます。テーブルは不要です。
3. 初回だけ次のコマンドでひな形をコピーし、エディターで `.env` を開きます。既にある場合はそのファイルを使います。

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
notepad .env
```

4. `DB_USER` と `DB_PASSWORD` に作成したユーザー名とパスワードを入力し、UTF-8（BOM なし）で保存します。`DB_HOST` はホスト名または IPv4 アドレス、`DB_PORT` は 1～65535（標準 3306）、`DB_NAME` は半角英数字とアンダースコアで指定します。すべて必須です。別途 MySQL を使用する場合はその接続先に合わせます。

接続時に `config/database.php` が PHP の `getenv()` で各項目を取得し、未定義の項目をリポジトリ直下の `.env` から読み込みます。1 行に `KEY=値` と書き、最初の `=` より後ろは空白・引用符・`#` も含めてそのまま値になります。値を引用符で囲まず、コメントは独立した行の先頭に `#` を付けます。実際の設定は Git 管理外の `.env` または環境変数にだけ保存してください。

## テスト方法

リポジトリ直下の PowerShell で実行します。

### 構文と DB

```powershell
Get-ChildItem public,src,config,tests -Recurse -Filter *.php | ForEach-Object { & $php -l $_.FullName }
& $php tests/database.php
$LASTEXITCODE
```

全ファイルで `No syntax errors detected`、DB は「DB 接続確認に成功しました。」と終了コード 0 を確認します。異常系は以下で存在しない DB 名を一時指定します。一般的な失敗メッセージと終了コード 1 が出て、接続先、認証情報、例外の詳細が表示されないことを確認します。

```powershell
$previous = $env:DB_NAME
try {
    $env:DB_NAME = 'daily_study_missing_test'
    & $php tests/database.php
    $LASTEXITCODE
} finally {
    $env:DB_NAME = $previous
}
```

### 表示・公開範囲

- ブラウザーの開発者ツールで幅 375px の縦画面にし、文字の欠けや横スクロールがないことを確認します。
- Apache 起動中に次を実行します。トップは 200、残りは 403 または 404 が期待値です。PHP 内蔵サーバーの場合はポートを 8000 に読み替えます。

```powershell
'/', '/.env', '/.env.example', '/.git/config', '/config/database.php', '/src/Database.php', '/tests/database.php', '/data/', '/database/', '/questions.json' | ForEach-Object {
    curl.exe -s -o NUL -w "%{http_code} $_\n" "http://127.0.0.1:8080$_"
}
```

### Git 管理範囲と既存データ

```powershell
git check-ignore -v .env .env.local config/local.php logs/app.log secrets/private.key data/answers.json
git ls-files -- .env .env.example
git diff --exit-code origin/main -- questions.json
```

1 行目は全項目で除外規則を表示し、2 行目は `.env.example` だけを表示します。最後のコマンドは出力なし・終了コード 0 が期待値です。
