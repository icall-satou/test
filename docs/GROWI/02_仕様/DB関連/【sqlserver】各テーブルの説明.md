# 【sqlserver】 各テーブルの説明
## 各DB説明
本番テーブルではselectのみ使用するようにしてください（insert, update, delete等データに影響を与える操作は必ずしないこと）。<br>
insert等行いたい場合は、開発用のテーブルで行ってください。

#### 本番用テーブル
- iPAX_Client_Manage
- iPAX_SELECT
#### 開発用テーブル
- **Dev_** iPAX_Client_Manage
- **Dev_** iPAX_SELECT

## 各テーブル
開発で使用するテーブルをまとめます。<br>
本番にしかないテーブルを使いたい場合は、**Dev_** が付いている開発用DBにコピーして使ってください。<br>
テーブルを新規する際も、**Dev_** が付いている開発用DBで行ってください。

### ■ Dev_iPAX_Client_Manage
※**iPAX_Client_Manage**というDBがありますが、あちらは本番用です。<br>

| テーブル名        | 内容 |
| :-------------- | :------------------------------------------------------------------------------------ |
| M_Client                | 顧客マスターデータ。<br>「use_〇〇」のカラムは各商材の利用状況を表します。<br>（例えば、use_checkmail_adminはCheck+の利用状況です。）<br> :warning: **「配信ソリューション」画面でも使用しているので、カラムの削除・移動・名前の変更を行う場合は必ず確認するようにしてください。**                                                                                      |
| M_ClientCode    | 顧客コード+設定名を管理。                                                                            |
| D_ClientAccount | 顧客アカウント管理。                                                                    |
| D_ClientAllowIP | 許可IP一覧。<br>「memo」カラムはシステム用のメモで、「comment」カラムは顧客が編集できるメモです。                                                                            |
| D_Setting       | 各種設定で設定した内容を保存。                                                        |
| D_SettingMail   | 各種設定の通知先メールアドレスを保存。<br>1顧客に対して複数のメールアドレス登録可能。 |


### ■ Dev_iPAX_SELECT
※**iPAX_SELECT**というDBは本番用です。<br>

テーブル名|内容|他テーブルとの関連
:-|:-|:-|
L_CheckmailSend|送信データ|`L_ReplaceDomain.send_log_id` = `L_CheckmailSend.log_id`<br>mail_idが0のデータは取れていないものなので、メールデータをL_CheckmailSendから取得する時は除外するようにする。
L_ReplaceDomain|着弾データ|着弾データがあれば送信データはあるように設定、`L_CheckmailSend`とセットで取得するようにする。<br>また、着弾データを集計する際のベースとなる時間は送信時間。
L_TotalMailByTime|時間別の集計データ|送信・着弾データから1時間分のデータを集計した結果を格納。<br>1時間に1回集計（何時間毎に集計するかはconfigで設定可能）
L_TotalMailDaily|時間別の集計データ|送信・着弾データから1日分のデータを集計した結果を格納。<br>1日毎に1回集計。

# DB設定
## Config
`config\database.php`にて、下記のように定義。
```php:database.php
return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
    */

    'default' => env('DB_CONNECTION', 'ipax_client_manage'),

    'ipax_select' => env('DB_CONNECTION_iPAX_SELECT', 'ipax_select'),
    'ipax_client_manage' => env('DB_CONNECTION', 'ipax_client_manage'),
```

## envファイル
本番と開発で設定を変更しています。<br>
開発では、Dev_・・・のDBのみ使用できるのでご注意ください。

#### DB_DATABASE_iPAX_SELECT
本番：**DB_DATABASE_iPAX_SELECT=iPAX_SELECT**<br>
開発：**DB_DATABASE_iPAX_SELECT=Dev_iPAX_SELECT**

#### DB_DATABASE
本番：**DB_DATABASE=iPAX_Client_Manage**<br>
開発：**DB_DATABASE=Dev_iPAX_Client_Manage**



