<?php

return [

    // オプトデータ検索画面(/receive_opt)で1ページに表示するデータ件数
    'GET_LIST_LIMIT_CNT' => 100,

    // オプトステータスの選択肢
    'OPT_STATUS_LIST' => [
        '0' => '全て',
        '1' => 'イン',
        '2' => 'アウト',
        '3' => '初期'
    ],

    // オプトステータスを示す各番号
    'OPT_STATUS_IN' => '1',             // オプトイン
    'OPT_STATUS_OUT' => '2',            // オプトアウト
    'OPT_STATUS_EITHER_NO' => '3',      // 初期

    // 検索結果のヘッダー
    'OPT_SEARCH_DATA_VIEW_ITEM' => [
        "メールアドレス",
        "FROMアドレス",
        "オプトステータス",
        "オプト変更日時",
        "オプトイン時間",
        "オプトアウト時間"
    ],
];
