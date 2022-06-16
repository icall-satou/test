<?php

return [

    // アイコール権限(root権限)を持たせる顧客ID
    'ROOT_CLIENT_LIST' => [3],

    // アカウントの権限一覧
    'ROLE_LIST' => [
        // 管理者
        'ROLE_ADMIN' => 1,
        // 一般ユーザー
        'ROLE_USER' => 10,
    ],

    // htmlspecialcharsがサポートする文字セット一覧
    // ※メール送信時に使われそうなものだけ抽出
    'HTMLSPECIALCHARS_SUPPORT_CHAR_SET_LIST' => [
        'utf-8',
        'shift_jis',
        'sjis',
        'sjis-win',
        'euc-jp',
        'eucjp',
        'eucjp-win',
    ],

    // キャリア一覧
    'CARRIER_LIST' => [
        'docomo',
        'au',
        'softbank',
        'i.softbank',
        'gmail',
        'yahoo',
        'other',
    ],

];
