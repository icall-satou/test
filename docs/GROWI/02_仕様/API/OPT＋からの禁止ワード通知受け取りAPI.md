# OPT+からの禁止ワード通知受け取りAPI

## ファイル
- **app\Http\Controllers\API\CheckOptNgWordApi.php**

## 概要
- OPT+の「[禁止ワードチェック](https://growi.kl.5963.tv/672d7dbd4b4515547c523f6b)」にて、実行されるAPIです。
- ダッシュボードの「緊急連絡」に、禁止ワードチェックに引っかかっていること通知します。
    ```txt:表示文言
    OPT＋の本文に不適切な文言が含まれている可能性があります。内容をご確認下さい。
    ※一例として、金銭授受やそれに関与するような文言が含まれている場合は通知対象となります。
    ※詳細はコンプライアンスの関係上記載ができませんのでご留意ください。
    ```

## 処理について
### 通知条件
#### 実行元OPT+のIP
- OPT+のIPが、「**config\database.php**」の「`connections.filterX.顧客コード.wan_ip`」に登録されているかチェックします。
- OPT+のIPを登録している顧客に対して、通知を行います。
- どの顧客にも登録されていないIPの場合、通知は行われません。

#### 通知設定
- 以下2つの条件を両方とも満たす場合、通知が行われます。
    1. 通知設定が「ON」の場合
        - 「`M_Client.opt_ng_word_check_flag`」 = 1
    2. 通知可能時刻である場合
        - 条件式：現在時刻 > 「`M_Client.opt_ng_word_check_term_day`」 + 「`D_ClientNotificationStatus.opt_ng_word_check_date`」
        - 一度も通知されていない場合も、条件を満たします。
        - 各カラムについて
            - 「`M_Client.opt_ng_word_check_term_day`」 = 1回通知してから通知可能になるまでの日数
            - 「`D_ClientNotificationStatus.opt_ng_word_check_date`」 = 前回通知を行った日時


### 通知
- 「`D_EmergencyAnnouncement`」テーブルにレコードを追加します。
    - 通知文言には、「`config('const.OPT_NG_WORD_CHECK_NOTICE_MESSAGE')`」を登録します。
- 「`D_ClientNotificationStatus`」テーブルを更新します。
    - 「`opt_ng_word_check_date`」を現在日時に更新します。
