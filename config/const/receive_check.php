<?php

return [

    // 着弾メール確認画面(/receive_check)で1ページに表示するデータ件数
    'GET_LIST_LIMIT_CNT' => 100,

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
    ]
];
