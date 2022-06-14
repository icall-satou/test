<?php

return [

    // 着弾メール確認画面(/receive_check)で取得するデータの最大件数
    'GET_LIST_LIMIT_CNT' => 10000,

    // 着弾メール確認画面(/receive_check)で取得するデータの期間 ※〇日前までのデータを取得する
    'GET_LIST_LIMIT_DATE'    => 5,

    // 着弾メールファイル取得先のベースURL
    'GET_MAIL_FILE_BASE_URL' => 'http://mail.ipaxcore.net:59630/mail_data/',

    // 着弾メール詳細画面に表示するヘッダー
    'DISPLAY_MAIL_HEADER_LIST' => [
        'return-path'   =>  'リターンパス',
        'from'          =>  '送信者',
        'subject'       =>  '件名',
        'date'          =>  '送信日時',
    ]
];
