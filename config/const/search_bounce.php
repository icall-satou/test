<?php

return [

    // バウンスデータ検索画面(/search_bounce)で1ページに表示するデータ件数
    'GET_LIST_LIMIT_CNT' => 100,

    // 「バウンスタイプ」項目の選択肢
    'TYPE_LIST' => [
        'Permanent' => '恒久的エラー',
        'Transient' => '一時的エラー',
        'Undetermined' => '不明'
    ],

    // 「ステータス」項目の選択肢
    'SUB_TYPE_LIST' => [
        'NoEmail' => '宛先不明',
        'General' => 'その他',
        'Suppressed' => 'その他',
        'OnAccountSuppressionList' => 'その他',
        'MailboxFull' => 'メールボックス容量超過',
        'MessageTooLarge' => '本文サイズ超過',
        'ContentRejected' => 'メール形式エラー',
        'AttachmentRejected' => '添付ファイル受信拒否',
        'Undetermined' => '不明',
    ],

    // バウンスタイプ項目で「恒久的エラー」選択時のステータス項目の選択肢
    'SUB_TYPE_PERMANENT_LIST' => [
        '8' => '全て',
        '1' => '宛先不明',
        '2' => 'その他',
    ],

    // バウンスタイプ項目で「一時的エラー」選択時のステータス項目の選択肢
    'SUB_TYPE_TRANSIENT_LIST' => [
        '8' => '全て',
        '3' => 'メールボックス容量超過',
        '4' => '本文サイズ超過',
        '5' => 'メール形式エラー',
        '6' => '添付ファイル受信拒否',
        '2' => 'その他',
    ],

    // バウンス項目が「不明」選択時のステータス項目の選択肢
    'SUB_TYPE_UNDETERMINED_LIST' => [
        '7' => '不明',
    ],

    // 「ステータス」項目の各選択肢の値
    'SUB_TYPE_VALUE_LIST' => [
        '1' => 'NoEmail',
        '2' => [
            'Permanent' => [
                'General',
                'Suppressed',
                'OnAccountSuppressionList',
            ],
            'Transient' => [
                'General',
            ],
        ],
        '3' => 'MailboxFull',
        '4' => 'MessageTooLarge',
        '5' => 'ContentRejected',
        '6' => 'AttachmentRejected',
        '7' => 'Undetermined',
        '8' => [
            'Permanent' => [
                'NoEmail',
                'General',
                'Suppressed',
                'OnAccountSuppressionList',
            ],
            'Transient' => [
                'General',
                'MailboxFull',
                'MessageTooLarge',
                'AttachmentRejected',
                'Undetermined',
            ],
        ],
    ],

    // 検索結果のヘッダー
    'BOUNCE_SEARCH_DATA_VIEW_ITEM' => [
        "メールアドレス",
        "バウンス判定日時",
        "バウンスタイプ",
        "ステータス",
        "送信管理",
    ],

    // バウンス率の境界値 %単位
    'BOUNCE_RATE_WARNING' => 5,
    'BOUNCE_RATE_DANGER' => 10,

    // 「送信管理」定数
    'SIMPLE_ERROR_BLOCK' => '1',
    'SIMPLE_ERROR_PAUSE' => '2',

    // 「送信管理」項目の選択肢
    'SIMPLE_ERROR_LIST' => [
        '' => '全て',
        '1' => '拒否',
        '2' => '一時停止',
    ],

    //「bounce_bulk_deletion」の失敗回数「failure_count」の上限値
    'FAILURE_COUNT_LIMIT' => 3,

    //sesサプレッションリストの削除apiの、リトライをするエラーコード
    'RETRY_ERROR_CODE_LIST' => [
        //404,
        429,
        500,
        503,
    ],

    // DataTablesのソート項目
    'BOUNCE_SEARCH_DATA_VIEW_ITEM_SORT' => [
        'mail_address' => 0,
        'send_date' => 1,
        'type' => 2,
        'sub_type' => 3,
        'simple_error_flag' => 4
    ],
];
