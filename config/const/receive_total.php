<?php

return [
    // 着弾集計画面で検索方法を指定させるラジオボタンの選択肢
    'SEARCH_TYPE_RADIO_LIST' => [
        'by_time' => '時間別',
        'daily' => '日別'
    ],

    // 迷惑メール判定項目の選択肢値定義
    'SPAM_FLAG_CONTAIN_ID' => 0,   // 含む
    'SPAM_FLAG_WITHOUT_ID' => 1,   // 含まない

    // 迷惑メール判定項目の選択肢
    'SPAM_FLAG_RADIO_LIST' => [
        0 => '全て',
        1 => '受信BOXのみ'
    ],

    // 迷惑メール判定項目の初期値 (0：含む, 1：含まない)
    'SPAM_FLAG_DEFAULT_VALUE' => 0,
];
