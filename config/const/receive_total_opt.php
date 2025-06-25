<?php

return [
    // 「配信集計」画面で検索方法を指定させるラジオボタンの選択肢
    'SEARCH_TYPE_RADIO_LIST' => [
        'by_time' => '時間別',
        'daily' => '日別'
    ],

    // 配信タイプの定数
    'VIP_SEND_TYPE' => [
        'NORMAL' => 0,
        'VIP' => 1,
    ],

    // 配信タイプの定数
    'SEND_TYPE_ALL' => 0,
    'SEND_TYPE_NORMAL' => 1,
    'SEND_TYPE_VIP' => 2,

    // 配信種別のプルダウンメニューの選択肢
    'SEND_TYPE_SELECT_LIST' => [
        0 => '全て',
        1 => '通常回線',
        2 => '専用回線'
    ],
];
