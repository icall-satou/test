----------------------------------------------------------------------
-- 【L_TotalMailByTime(時間別集計テーブル)】の新規作成
----------------------------------------------------------------------
CREATE TABLE [iPAX_SELECT].[dbo].[L_TotalMailByTime](
	ID int IDENTITY(1,1) NOT NULL
	, carrier varchar(50) NOT NULL              --- キャリア
    , client_id int NOT NULL            		--- 顧客ID
	, total_send int          					--- 送信数合計
	, total_receive int    						--- 着弾数合計
	, send_success_rate decimal(4,1)   			--- 送信成功率
	, tally_date date NOT NULL              	--- 集計した日付
    , time_period int NOT NULL           		--- 集計した時間帯
    , CONSTRAINT PK_L_TotalMailByTime PRIMARY KEY CLUSTERED (ID)
);


----------------------------------------------------------------------
-- 【L_TotalMailDaily(日別集計テーブル)】の新規作成
----------------------------------------------------------------------
CREATE TABLE [iPAX_SELECT].[dbo].[L_TotalMailDaily](
	ID int IDENTITY(1,1) NOT NULL
	, carrier varchar(50) NOT NULL				--- キャリア
    , client_id int NOT NULL					--- 顧客ID
	, total_send int							--- 送信数合計
	, total_receive int							--- 着弾数合計
	, send_success_rate decimal(4,1)			--- 送信成功率
	, tally_date date NOT NULL					--- 集計した日付
	, day_period int NOT NULL           		--- 集計した日
    , CONSTRAINT PK_L_TotalMailDaily PRIMARY KEY CLUSTERED (ID)
);