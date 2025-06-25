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

    // ステータス変更画面のオプトステータスの選択肢
    'OPT_STATUS_LIST_VIP_SEND' => [     // OPT+サーバ側が「直配信」の場合
        '1' => 'イン',
        '2' => 'アウト'
    ],

    'OPT_STATUS_LIST_OPT_SEND' => [     // OPT+サーバ側が「OPT+配信」の場合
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
        "オプトステータス",
        "オプトアウト時間",
        "操作"
    ],
    'OPT_SEARCH_DATA_VIEW_ITEM_SORT' => [
        "mail_address" => 0,
        "opt_status" => 1,
        "opt_out_date" => 2,
        "action" => 3
    ],

    // オプトデータの表示順（複数指定可能）
    // 1つ目の値にソートしたいカラム名、2つ目の値に「asc」（昇順）又は「desc」（降順）を設定してください。
    // 'OPT_DATA_SORT_SETTING' => [
    //     [
    //         "sort_column_name" => 'ins_date'
    //         , "sort_order" => 'asc'
    //     ]
    // ],
];
