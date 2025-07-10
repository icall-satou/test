<?php

return [
    // 着弾メールファイル取得先のベースURL
    'GET_MAIL_FILE_BASE_URL' => 'http://mail.ipaxcore.net:59630/mail_data/',

    // 未着弾の場合のメールファイル取得先のベースURL
    'GET_SEND_MAIL_FILE_BASE_URL' => 'http://mail.ipaxcore.net:59630/sent_data/',

    // 着弾メール詳細画面に表示するヘッダー
    'DISPLAY_MAIL_HEADER_LIST' => [
        'return-path'   =>  'リターンパス',
        'from'          =>  '送信者',
        'subject'       =>  '件名',
        'date'          =>  '送信日時',
    ],

    // DataTablesのソート項目
    'RECEIVE_CHECK_DATA_VIEW_ITEM_SORT' => [
        'send_date' => 0,
        'received_date' => 1,
        'carrier' => 2,
        'domain' => 3,
        'send_type' => 4,
        'spam' => 5,
    ],
];
