----------------------------------------------------------------------
-- 追加宛先アドレステーブル作成
----------------------------------------------------------------------
CREATE TABLE [iPAX_Client_Manage].[dbo].[D_ClientAccountAddMailAddress] (
    [id] INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    [account_id] INT NOT NULL,
    [mail_address] VARCHAR(255) NOT NULL DEFAULT '',
    [ins_date] DATETIME NOT NULL DEFAULT GETDATE(),
    [upd_date] DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT [UQ_D_ClientAccountAddMailAddress_account_mail] UNIQUE ([account_id], [mail_address])
);

-- メールアドレス検索用インデックス（推奨）
CREATE INDEX IX_D_ClientAccountAddMailAddress_mail_address
ON [iPAX_Client_Manage].[dbo].[D_ClientAccountAddMailAddress] ([mail_address]);

-- 更新日時検索用インデックス（必要に応じて）
CREATE INDEX IX_D_ClientAccountAddMailAddress_upd_date
ON [iPAX_Client_Manage].[dbo].[D_ClientAccountAddMailAddress] ([upd_date]);
