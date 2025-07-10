```
【手順】
[1]顧客から変更後メールアドレスを取得。
[2]SQLサーバー内[iPAX_Client_Manage.D_ClientAccount]を以下手順でバックアップ

①iPAX_Client_Manageを右クリック
②[タスク ⇒ スクリプトの生成]を選択
③[オブジェクトの選択 ⇒ 特定のデータベース オブジェクトを選択]を選択し、テーブル項目から対象テーブルのみ(今回は[D_ClientAccount])をチェック
④[スクリプト作成オプションの設定 ⇒ スクリプトファイルとして保存]を選択。
また、「詳細設定」から「スクリプトを作成するデータの種類：データのみ」を選択。
⑤「スクリプトの保存」から実行をして完了。


[3]以下、SQL文を実行してデータ更新

UPDATE [iPAX_Client_Manage].[dbo].[D_ClientAccount]
SET D_ClientAccount.email = "新規メールアドレス"
WHERE D_ClientAccount.email = "既存メールアドレス"
AND D_ClientAccount.client_id = {対象顧客のM_Client.id};
```