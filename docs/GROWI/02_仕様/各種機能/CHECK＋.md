# CHECK+
## 画面
$lsx(./)

## 概要
- CHECK+のデータを使用している画面です。
- 左メニューでは、大項目「CHECK+」の下に各画面の項目を表示します。

## 閲覧・表示条件
- CHECK+を契約していない顧客は、商材ページを閲覧することができません。
- CHECK+未契約の顧客が商材ページを閲覧しようとした場合、403エラー画面に遷移します。
- 直接リンクから遷移しても各画面のデータ閲覧は不能です。


## ルーティングについて
- 以下のミドルウェアを使用して、CHECK+を契約しているかどうか判定します。
    - **app\Http\Middleware\CheckUseCheckMailAdmin.php**
- Kernel.phpで、上記ミドルウェアを「**check_use_checkmail_admin**」と名付けて登録しています。
- CHECK+の画面を追加する場合は、「**check_use_checkmail_admin**」を通るようにルーティングを設定してください。
    ```php:ルーティング例
    // 以下、Check+利用中の顧客に表示する画面
    Route::middleware('check_use_checkmail_admin')->group(function () {
        // 「着弾メール確認」画面
        Route::get('/receive_check', 'ReceiveCheck\IndexController@index')->name('receive_check.index');
        Route::get('/receive_check/{client_code}', 'ReceiveCheck\IndexController@index')->name('receive_check.index');
        Route::post('/receive_check', 'ReceiveCheck\IndexController@index')->name('receive_check.index');
        Route::get('/receive_check/detail/{log_id}/{type}', 'ReceiveCheck\DetailController@index')->name('receive_check.detail');

        // 「着弾集計」画面
        Route::get('/receive_total', 'ReceiveTotal\TotalController@index')->name('receive_total.index');
        Route::get('/receive_total/{client_code}', 'ReceiveTotal\TotalController@index')->name('receive_total.index');
        Route::get('/receive_total/{client_code}/{search_type}/{search_date}', 'ReceiveTotal\TotalController@index')->name('receive_total.index');
        Route::post('/receive_total', 'ReceiveTotal\TotalController@index')->name('receive_total.index');
    });
    ```

