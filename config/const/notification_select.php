<?php

return [

    // 通知選択画面に表示するお知らせの種類
    "ANNOUNCE_TYPE" => [
        1 => 'emergency',       // 緊急連絡
        3 => 'announcement',    // お知らせ
    ],

    // 緊急連絡の件名
    "EMERGENCY_TITLE" => '【重要】プラス管理画面のご利用内容について',

    // 返信想定の文言
    "REPLY_EXPECTED_MESSAGE" => "※本メールは送信専用アドレスから配信されています。<br>ご返信いただきましても、内容を確認することができませんのでご注意ください。",

    // 契約商材のソート順
    "CLIENT_PRODUCT_SORT_ORDER" => [
        'CHECK+',
        'OPT+',
        'MAIL+',
        'CLEAN',
        'CLEAN+',
        'none'
    ],
];
