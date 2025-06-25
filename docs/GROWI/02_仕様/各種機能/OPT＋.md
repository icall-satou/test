# OPT+
## 画面
$lsx(./)

## 概要
- OPT+のデータを使用している画面です。
- 左メニューでは、大項目「OPT+」の下に各画面の項目を表示します。

## 閲覧・表示条件
以下の条件を満たしていない場合、左メニューにOPT+画面の項目は表示されません。<br>
また、直接リンクから遷移しても各画面のデータ閲覧は不能です。
1. Opt+利用中のアカウントであること。<br>
    - ログイン中の顧客が持つ顧客コードのうち最低1つ以上、OPT+の契約をしている必要があります。
    - OPT+は顧客コード毎に商材の契約状況を管理します。
2. Opt+のMongoDB接続設定を行っている。
    - configの`database.php`に設定を登録する必要があります。
    - 設定方法は以下を参照してください。
        - [/project/iPAX/iPAX管理画面/02_仕様/設定値/OptのMongoDB接続設定](https://growi.kl.5963.tv/6405c0a0fdb152db69db0a2b)


## ルーティングについて
- 以下のミドルウェアを使用して、OPT+を契約しているかどうか判定します。
    - **app\Http\Middleware\CheckMongoDbSetting.php**
- Kernel.phpで、上記ミドルウェアを「**check_use_cleanplus_admin**」と名付けて登録しています。
- OPT+の画面を追加する場合は、「**check_use_cleanplus_admin**」を通るようにルーティングを設定してください。
    ```php:ルーティング例
    // 以下、Opt+利用中の顧客に表示する画面
    Route::middleware('check_mongodb_setting')->group(function () {
        // 「オプトデータ検索」
        Route::get('/receive_opt', 'ReceiveOpt\IndexOptController@index')->name('receive_opt.index');
        Route::get('/receive_opt/{client_code}', 'ReceiveOpt\IndexOptController@index')->name('receive_opt.index');
        Route::post('/receive_opt', 'ReceiveOpt\IndexOptController@index')->name('receive_opt.index');

        // 「配信集計」画面
        Route::get('/receive_total_opt', 'ReceiveTotalOpt\TotalOptController@index')->name('receive_total_opt.index');
        Route::get('/receive_total_opt/{client_code}', 'ReceiveTotalOpt\TotalOptController@index')->name('receive_total_opt.index');
        Route::get('/receive_total_opt/{client_code}/{search_type}/{search_date}', 'ReceiveTotalOpt\TotalOptController@index')->name('receive_total_opt.index');
        Route::post('/receive_total_opt', 'ReceiveTotalOpt\TotalOptController@index')->name('receive_total_opt.index');
    });
    ```

## マスク機能
### 概要
- 機能詳細：[20240826_＃2408_【OPT＋】メールアドレス管理画面表示時の一部マスク機能](https://growi.kl.5963.tv/66cbe3e04b4515547cdb14b3)
- 以下画面のメールアドレスを、マスク表示することができます。
    - オプトデータ管理
    - バウンスデータ検索
- マスク文字として使用する値は、「**OPT_SYMBOL_MASK**」で管理しています。
    - 顧客ID毎に管理中です。
- デフォルトのマスク文字は、「**DEFAULT_WILDCARD_SYMBOL**」で管理しています。
    - 「**OPT_SYMBOL_MASK**」に設定が無い顧客の場合は、デフォルトのマスク文字が使用されます。

### すべての文字をマスク化する場合
#### 設定手順
1. ロール設定にて、「情報表示」のチェックを外します。
2. 「D_ClientRole」テーブルのデータを、以下のように修正します。
    - 「wildcard_flag」カラム：0（マスク化フラグ）
    - 「wildcard_count」カラム：0（ワイルドカード数）

#### マスク文字について
- 現状、マスク文字として「<b>*</b>」が使用される状態です。（全顧客共通）
- もし、「**OPT_SYMBOL_MASK**」に指定した文字で全てマスク化したい場合・・・
    - 「D_ClientRole」テーブルのデータを、以下のように修正してください。
        - 「wildcard_flag」カラム：1
        - 「wildcard_count」カラム：99（先頭から99文字までをマスク化する指定です、実質全ての文字をマスク化する指定になります）
    - ※一時的な修正方法のため、動作は保証できません。

### 先頭からn文字をマスク化する場合
#### 設定手順
1. ロール設定にて、「情報表示」のチェックを外します。
2. 「D_ClientRole」テーブルのデータを、以下のように修正します。
    - 「wildcard_flag」カラム：1
    - 「wildcard_count」カラム：1以上の値（マスク化したい文字数を指定します）

#### マスク文字について
- 「**OPT_SYMBOL_MASK**」に指定した文字を使用します。
- 上記定数に設定が無い顧客の場合は、「**DEFAULT_WILDCARD_SYMBOL**」をマスク文字として使用します。