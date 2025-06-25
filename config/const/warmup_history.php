<?php

return [
    // 表示項目
    'VIEW_ITEM' => [
        'ID',
        '顧客名',
        'ステータス',
        'ローカルパート',
        'FROMドメイン',
        '宛先アドレスグループ',
        'メール内容グループ',
        'スケジュールグループ',
        '登録日',
        '開始日',
        '完了予定日',
        '操作',
    ],

    // ステータス
    'WARMUP_STATUS' => [
        1 => '開始前',
        2 => '実施中',
        3 => '中止済み',
        4 => '完了',
    ],

    // 検索結果のヘッダーとソート用カラム名のマッピング（DataTable用）
    'WARMUP_HISTORY_DATA_VIEW_ITEM_SORT' => [
        "id" => 0,
        "client_name" => 1,
        "status" => 2,
        "local_part" => 3,
        "from_domain" => 4,
        "address_group_name" => 5,
        "mail_content_group_name" => 6,
        "schedule_group_name" => 7,
        "ins_date" => 8,
        "start_date" => 9,
        "end_date" => 10,
    ],
];
