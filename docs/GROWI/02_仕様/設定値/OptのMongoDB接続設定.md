# Opt+のMongoDB接続設定
- OPT+のMongoDB接続設定は、`config/database.php` に記載してください。
- 顧客ID・顧客コード毎に記載してください。
- `connections` に、各顧客の接続設定を管理する配列「**filter顧客ID**」を追加してください。
    - この配列の中に、顧客コード毎の接続設定を追加してください。
    - 例）顧客IDが3、顧客コードがicの接続設定は、**filter3['ic']** に記載してください。
- 各設定は、顧客ID・顧客ID毎に直書きで指定してください。
- この設定が登録されていない顧客は、Opt+関連の画面（オプトデータ検索画面など）を表示することができません。


```php:database.php
// MongoDB接続設定記載例
'connections' => [
    // 顧客ID「3」のMongoDB接続情報
    'filter3' => [
        // 顧客ID「3」、顧客コード「ic」の接続設定
        'ic' => [
            'driver' => 'mongodb',
            'host' => '172.17.4.31',
            'port' => '27017',
            'database' => 'filter',
            'username' => 'worker',
            'password' => 'パスワード',
         ],
        // 顧客ID「3」、顧客コード「ic2」の接続設定
        'ic2' => [
            'driver' => 'mongodb',
            'host' => '172.17.4.31',
            'port' => '27017',
            'database' => 'filter',
            'username' => 'worker',
            'password' => 'パスワード',
         ],

    ],
    // 顧客ID「5」のMongoDB接続情報
    'filter5' => [
        // 顧客ID「5」、顧客コード「arl」の接続設定
        'arl' => [
            'driver' => 'mongodb',
            'host' => '172.17.4.31',
            'port' => '27017',
            'database' => 'filter',
            'username' => 'worker',
            'password' => 'パスワード',
         ],
    ],
    ・
    ・
    ・
],