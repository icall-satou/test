<?php

return [
    // CSVクリーニング画面で1ページに表示するデータ件数
    'LIST_LIMIT_CNT' => 100,

    // 検索結果のヘッダー
    'CSV_CLEANING_DATA_VIEW_ITEM' => [
        "処理ID",
        "CSV登録日時",
        "ファイル名",
        "完了件数",
        "処理状況",
        "DL状況",
        "完了日時",
        "結果通知先アドレス",
        "処理完了データ",
        "操作"
    ],
    'CSV_CLEANING_DATA_VIEW_ITEM_SORT' => [
        "log_id" => 0,
        "created_at" => 1,
        "csvfile_name" => 2,
        "complete_count" => 3,
        "status" => 4,
        "dl_status" => 5,
        "complate_date" => 6,
        "resultnotice_address" => 7,
        "process_data" => 8,
    ],

    // CSVクリーニング画面で出力データ項目を指定させるラジオボタンの選択肢
    'OUTPUTDATA_TYPE_RADIO_LIST' => [
        2 => 'メールアドレスのみ',
        1 => 'すべての項目'
    ],

    // CSVクリーニング画面で[CSV重複データ削除]項目を指定させるラジオボタンの選択肢
    'CSVDATA_DUPLICATION_ALLOWTYPE_RADIO_LIST' => [
        1 => '削除する',
        2 => '削除しない'
    ],

    // CSVクリーニング画面で[DLKey入力]項目を指定させるラジオボタンの選択肢
    'DLKEY_INPUT_TYPE_RADIO_LIST' => [
        1 => 'ON',
        0 => 'OFF'
    ],

    // CSVクリーニング画面で[クレームアドレス疑惑を除外]項目を指定させるラジオボタンの選択肢
    'IS_CLAIM_EXCLUDED_RADIO_LIST' => [
        1 => 'ON',
        0 => 'OFF'
    ],

    // CSVクリーニング画面の一覧のAWSクリーニングありの顧客コードの「その他CSV出力」の出力内容を指定させるラジオボタンの選択肢
    'CSV_USEAWS_DOWNLOAD_TYPE_RADIO_LIST' => [
        1 => 'クリーニングデータ',
        2 => '全結果データ',
        3 => '宛先不明データ',
        4 => 'その他エラーデータ'
    ],

    // CSVクリーニング画面の一覧のAWSクリーニングなしの顧客コードの「その他CSV出力」の出力内容を指定させるラジオボタンの選択肢
    'CSV_NOUSEAWS_DOWNLOAD_TYPE_RADIO_LIST' => [
        1 => 'クリーニングデータ',
        2 => '全結果データ',
        3 => '宛先不明データ'
    ],

    // CSVクリーニング画面でのメールアドレスの入力サイズ(変更時はD_UploadCsvFileのメールアドレス系カラムのサイズも変更)
    'CLEANING_CSV_MAILADDRESS_SIZE' => 500,

    // [Check+管理画面側]クリーニングCSVファイル関連の保存ディレクトリ
    'CLEANING_CSV_STORAGE_DIRECTRY' => 'csv_cleaning',

    // CSVクリーニング画面で表示する処理状況
    'STATUS_LIST' => [
        0 => '実行待ち',
        1 => 'データインポート中',
        2 => 'データインポート中',
        3 => '照合中',
        4 => 'ステルス中',
        5 => 'ステルス中',
        6 => '最終チェック中',
        8 => '最終チェック中',
        9 => '結果CSV生成中',
        10 => '完了',
        99 => 'エラー'
    ],
    // CSVクリーニング画面で表示する処理状況が完了
    'STATUS_LIST_CSVUPLOADCOMPLETE' => 10,

    // 【定数】キャンセル状況
    // 処理状況(キャンセルなし)
    'CANCEL_NO' => 0,
    // 処理状況(キャンセル中)
    'CANCEL_YES' => 1,
    // キャンセル中の場合、処理状況に表示する文言
    'CANCEL_STATUS_NAME' => "キャンセル済",

    // 【定数】一時停止状況
    // 処理状況(一時停止なし)
    'PAUSE_NO' => 0,
    // 処理状況(一時停止中)
    'PAUSE_YES' => 1,
    // 一時停止中の場合、処理状況に表示する文言
    'PAUSE_STATUS_NAME' => "一時停止中",

    // 【定数】処理状況
    // 処理状況(実行待ち)
    'STATUS_TYPE_WAITING' => 0,
    // 処理状況(実行中)
    'STATUS_TYPE_EXECUTION' => 1,
    // 処理状況(完了)
    'STATUS_TYPE_COMPLETE' => 3,
    // 処理状況(キャンセル)
    'STATUS_TYPE_CANCEL' => 90,
    // 処理状況(エラー)
    'STATUS_TYPE_ERROR' => 99,

    // 【定数】ボタン押下動作
    // ボタン押下動作(DL key再配送)
    'ACTION_TYPE_DLKEYRESEND' => 1,
    // ボタン押下動作(結果CSV DL)
    'ACTION_TYPE_CSVDOWNLOAD' => 2,
    // ボタン押下動作(キャンセル)
    'ACTION_TYPE_CANCEL' => 4,
    // ボタン押下時（一時停止）
    'ACTION_TYPE_PAUSE' => 5,

    // CSVクリーニング画面からCSVをダウンロードする際のCSVファイルの保存ディレクトリ
    'CLEANING_CSV_DOWNLOAD_BASE_DIRECTRY' => 'base',            // [DL CSV]用の保存ディレクトリ
    'CLEANING_CSV_DOWNLOAD_ORIGINAL_DIRECTRY' => 'original',    // [その他CSV(全データの結果CSV)]用の保存ディレクトリ
    'CLEANING_CSV_DOWNLOAD_RCPTERROR_DIRECTRY' => 'rcpt',       // [その他CSV(RCPT550 CSV)]用の保存ディレクトリ
    'CLEANING_CSV_DOWNLOAD_DATAERROR_DIRECTRY' => 'dataerror',  // [その他CSV(DATA550 CSV)]用の保存ディレクトリ

    // [クリーニングサーバー側]クリーニングCSVファイル関連のアップロード時用保存ディレクトリ
    'CLEANING_CSV_UPLOAD_DIRECTRY' => 'upload',

    // [クリーニングサーバー側]クリーニングCSVファイル関連のアップロード時一時保存ディレクトリ
    'CLEANING_CSV_TEMP_UPLOAD_DIRECTRY' => 'cleaning',

    // CSVファイルやデータの削除期限
    'DELETE_CSVFILE_TERM_DAY' => 30,                   // CSVファイルの削除期限(●日前以前)

    // [Check+管理画面側] CSVファイル削除期限（日）
    'DELETE_CSV_DOWNLOAD_FILES_TERM_DAY' => 7,

    // [クリーニングサーバー側] CSVファイル及びデータベースのデータ削除期限（日）
    'DELETE_CSV_UPLOAD_FILES_TERM_DAY' => 3,

    // DL Key再配送の送信内容
    // 件名
    'RESEND_DELIVERY_KEY_SUBJECT' => 'クリーニング処理結果通知',
    // 本文（DLキー以外の内容）
    'RESEND_DELIVERY_KEY_BODY' =>   "対象ファイルのクリーニング処理が完了致しました。\n以下のkey情報を利用して結果ファイルの確認をお願い致します。\n\nkey情報\n～～～～～～～～～～～～～～～～～～～～～\n",

    // CSVクリーニングサーバーにてAWSクリーニングを行うかどうかのフラグ(CSVクリーニング側とあわせてください)
    'USE_CSVCLEANING_AWSCHECK' => true,

    // クリーニング種類
    'CLEANING_TYPE_CLEAN' => 0,
    'CLEANING_TYPE_CLEAN_PLUS' => 1,

    // クリーニング種類の名称
    'CLEANING_TYPE_NAME_LIST' => [
        0 => 'CLEAN',
        1 => 'CLEAN+',
    ],

    // [クリーニングサーバー側] のサーバー台数(config/database.php及びconfig/filesystems.phpの設定と併せること)
    'CLEANING_SERVER_SETTING_COUNT' => 1,

    // CSVクリーニング画面でクリーニング方法を指定させるラジオボタンの選択肢
    'CLEANING_PROCESSTYPE_LIST' => [
        1 => 'DB照合のみ',
        2 => 'ステルスのみ',
        3 => '両方'
    ],

    // 【定数】DBクリーニング実行可否
    // DBクリーニング実行しない
    'CSVCLEANING_DBCHECK_NO' => 0,
    // DBクリーニング実行する
    'CSVCLEANING_DBCHECK_YES' => 1,
    // 【定数】AWSステルスリーニング実行可否
    // AWSステルスクリーニング実行しない
    'CSVCLEANING_AWSCHECK_NO' => 0,
    // AWSステルスクリーニング実行する
    'CSVCLEANING_AWSCHECK_YES' => 1,

    // 【定数】クリーニング方法
    // DB照合のみ
    'CLEANING_PROCESSTYPE_LIST_DBONLY' => 1,
    // ステルスのみ
    'CLEANING_PROCESSTYPE_LIST_AWSONLY' => 2,
    // 両方
    'CLEANING_PROCESSTYPE_LIST_ALL' => 3,

    // 【定数】DLKey入力
    // ON
    'DLKEY_INPUT_TYPE_ON' => 1,
    // OFF
    'DLKEY_INPUT_TYPE_OFF' => 0,

    // 【定数】DL状況の表示文言
    'DL_STATUS_YES_NAME' => '完了', // ダウンロード済
    'DL_STATUS_NO_NAME' => '',      // 未ダウンロード

    // 【定数】クレームアドレス疑惑を除外
    // ON
    'IS_CLAIM_EXCLUDED_ON' => 1,
    // OFF
    'IS_CLAIM_EXCLUDED_OFF' => 0,

    // クレームアドレスリストを照合するフラグのデフォルト値
    'USE_CLAIM_LIST_DEFAULT' => 1,

    // SPF情報
    'SPF_START' => 'v=spf1',
    // SPFのInclude:のリスト
    'SPF_INCLUDE' => [
        'auroavis.com',
    ],
    'SPF_END' => '~all',

    // FROMアドレスのTXTチェックを行わないリスト
    // 除外する管理コード
    'TXT_CHECK_EXCLUDE_LIST' => [
        // 除外する管理コード
        // 'ic',
        // 'ic2',
    ],

    // FROMアドレスのwhoisチェックで、有効期限のチェックを行わないリスト
    // 除外する管理コード
    'WHOIS_EXPIRATION_CHECK_EXCLUDE_LIST' => [
        // 除外する管理コード
        // 'ic',
        // 'ic2',
        'fut',
    ],

    // トップレベルドメインに応じた、WHOISサーバー情報・有効期限取得用の正規表現
    'TOP_DOMAIN_INFO' => [
        'biz' => [
            'server' => 'whois.biz',
            'pattern' => '/Registry Expiry Date: (.+)/'
        ],
        'cc' => [
            'server' => 'ccwhois.verisign-grs.com',
            'pattern' => '/Registry Expiry Date: (.+)/'
        ],
        'com' => [
            'server' => 'whois.verisign.com',
            'pattern' => '/Registry Expiry Date: (.+)/'
        ],
        'net' => [
            'server' => 'whois.verisign.com',
            'pattern' => '/Registry Expiry Date: (.+)/'
        ],
        'info' => [
            'server' => 'whois.afilias.net',
            'pattern' => '/Registry Expiry Date: (.+)/'
        ],
        'jp' => [
            'server' => 'whois.jprs.jp',
            'pattern' => '/\[Expires on\]\s+(.+)/'
        ],
        'co.jp' => [
            'server' => 'whois.jprs.jp',
            'pattern' => '/\[State\]\s+Connected\s+\((\d{4}\/\d{2}\/\d{2})\)/'
        ],
        'mobi' => [
            'server' => 'whois.afilias.net',
            'pattern' => '/Registry Expiry Date: (.+)/'
        ],
        'org' => [
            'server' => 'whois.pir.org',
            'pattern' => '/Registry Expiry Date: (.+)/'
        ],
        'tv' => [
            'server' => 'tvwhois.verisign-grs.com',
            'pattern' => '/Registry Expiry Date: (.+)/'
        ],
    ],

    // その他のトップドメインの有効期限取得用の正規表現 (whoisサーバーは設定しない)
    'OTHER_TOP_DOMAIN_INFO' => [
        '/Registry Expiry Date: (.+)/',
    ],
];
