<?php

return [
    // 閲覧設定画面の項目
    // カラム名をキー、true:管理コードごと false:顧客ごと
    'VIEW_SETTING' => [
        'admin_ip_limit' => [
            'label' => 'IP閲覧制限',
            'is_client_code' => false
        ],
        'use_checkmail_admin' => [
            'label' => 'CHECK+閲覧',
            'is_client_code' => false
        ],
        'change_mailplus' => [
            'label' => 'MAIL+表示',
            'is_client_code' => false
        ],
        'use_optplus_admin' => [
            'label' => 'OPT+ / MAIL+閲覧',
            'is_client_code' => true
        ],
        'use_cleanplus_admin' => [
            'label' => 'CLEAN閲覧',
            'is_client_code' => true
        ],
        'use_awscleaning' => [
            'label' => 'CLEAN+利用',
            'is_client_code' => true
        ],
    ],
];
