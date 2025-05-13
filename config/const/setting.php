<?php

return [

    // 各種設定画面で通知するかしないか決めるラジオボタンの選択肢
    'MAIL_NOTIFICATION' => [
        1 => 'ON',
        0 => 'OFF'
    ],

    // 迷惑メール判定があるキャリア
    'SPAM_DECISION_CARRIER_LIST' => [
        'docomo',
        'icloud',
        'gmail',
        'yahoo',
        'other'
    ],

    // 迷惑メール判定の各選択ID
    'CONTAIN_SPAM_FLAG_ID' => 0,    // 含む
    'WITHOUT_SPAM_FLAG_ID' => 1,    // 含まない

    // 迷惑メール判定設定文言
    'SPAM_DECISION_TEXT' => [
        0 => '含む',
        1 => '含まない',
    ]
];
