# （旧）TOP画面

## :warning: 現在廃止になっています
- 現在のTOP画面は、「[ダッシュボード](https://growi.kl.5963.tv/661ca93ad720db62b67d7e30)」です。
- 何かの参考になる可能性があるので、一応ドキュメントは残してあります。

## :bookmark: 概要
```
iPAX管理画面アクセス時に表示されるページです。
ログインした顧客の商材契約状況に応じて、表示する画面を設定します。
（例：CHECK+未契約でOPT+契約中の顧客の場合、TOP画面には「オプトデータ検索」が表示されます。

アイコールIPの場合は、商材の契約状況関係なくCHECK+の画面がTOPに表示されます。
```

## :computer: URL
- http://dev.ipax-admin.net/
- http://dev.ipax-admin.net/home


## :ballot_box_with_check: チートシート
- 利用商材が増えた
    - `config\const.php` に追加する商材の契約状況管理カラムを定義してください。
        ```php:設定例
        // 「Check+」の契約状況管理カラム（M_Client）
        'USE_CHECKMAIL_ADMIN_COLUMN_NAME' => "use_checkmail_admin",
        ```
    - `config\const.php`  の `TOP_PAGE` に、追加する商材のTOPに表示したい画面を設定してください。
        ```php:設定例
        // 各商材のTOP画面
        // 左メニューの表示順（上から下）に記載するようにしてください
        // Key部分  ：商材の契約状況を管理するカラム名
        // Value部分：各商材のTOPページ（ルーティングで設定したページ名）
        'TOP_PAGE' => [
            'use_checkmail_admin' => 'receive_check',   // CHECK+商材ページTOP
            'use_optplus_admin' => 'receive_opt',       // OPT+商材ページTOP
            'use_cleanplus_admin' => 'csv_cleaning',    // CLEAN商材ページTOP
        ],
        ```
    - `app\Libs\CommonCheckUseProductsClass.php` の `$check_use_products` という変数に、const.phpに追加した契約状況管理カラムを追加してください。
        ```php:設定例
        // 各商材の契約状況（true：契約中, false：未契約（デフォルト値））
        // iPAX管理画面で扱う商材が増えた場合、configに設定した商材契約管理カラムを追加してください
        // 左メニューの並び順通りに、商材契約カラムを下記配列にセットしてください
        $check_use_products = [
            config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME') => false,
            config('const.USE_OPTPLUS_COLUMN_NAME') => false,
            config('const.USE_CLEANPLUS_COLUMN_NAME') => false
        ];
        ```
    - 上記3点について全て追加してください。


## TOPページ表示の設定の流れについて
### ルーティングの設定
TOPページのルーティングは、以下のように設定しています。<br>
アクセス時に「TopPageController.php」が実行されます。
```php
// TOP・HOME画面の表示
Route::get('/', 'TopPage\TopPageController@index');
Route::get('/home', 'TopPage\TopPageController@index');
```        

### コントロールファイル(TopPageController)での処理
商材契約状況確認クラス内の関数「setTopPageProduct」を使用して、顧客の契約状況に合わせてTOPページを設定します。<br>
redirect で、取得したTOPページへ遷移します。
