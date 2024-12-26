<?php

const ROLE_TYPE_VIEW = 'auth_view';
const ROLE_TYPE_VIEW_NAME = '情報表示';
const ROLE_TYPE_ADD_UPDATE = 'auth_add_update';
const ROLE_TYPE_ADD_UPDATE_NAME = '追加/更新';
const ROLE_TYPE_DELETE = 'auth_delete';
const ROLE_TYPE_DELETE_NAME = '削除';

return [
    // 各商材定数
    // ※ 契約商材リストと一致している必要があり、要素はproduct_idとして管理する
    'CHECK+' => 1,
    'OPT+' => 2,
    'CLEAN' => 3,
    'CLEAN+' => 4,

    // 契約商材リスト
    // キーはproduct_id
    'CLIENT_LIST' => [
        1 => 'CHECK+',
        2 => 'OPT+',
        3 => 'CLEAN',
        4 => 'CLEAN+',
    ],

    // 商材アイコンの要素リスト
    'CLIENT_ICON_LIST' => [
        'CHECK+' => 'fas fa-check-circle fa-lg',
        'OPT+' => 'fas fa-envelope-open-text fa-lg',
        'CLEAN' => 'far fa-calendar-plus fa-lg',
        'CLEAN+' => 'fas fa-calendar-plus fa-lg',
    ],

    // ページリスト
    // receive_check 等は一意の文字列で、page_nameとして管理する
    // 利用テーブル D_AccountPageRole
    'PAGE_LIST' => [
        // 'CHECK+' => [
        //     'receive_check' => '着弾メール確認',
        //     'receive_total' => '着弾集計',
        //     'setting' => 'CHECK+設定',
        // ],
        'OPT+' => [
            // 'receive_opt' => 'オプトデータ管理',
            // 'receive_total_opt' => '配信集計',
            // 'search_bounce' => 'バウンスデータ検索',
            'setting_opt' => 'OPT+設定',
        ],
        // 'CLEAN' => [
        //     'csv_cleaning' => 'CSVクリーニング',
        // ],
        // 'other' => [
        //     'common_setting' => '共通設定',
        //     'role_manage' => 'ロール管理',
        //     'ip_address_management' => 'IPアドレス管理',
        // ],
        // 'icall' => [
        //     'client_manage' => '顧客管理',
        //     'view_setting' => '閲覧設定',
        // ],
    ],

    // 権限リスト
    // キーは一意の文字列で、role_typeとして管理する
    // 利用テーブル D_AccountPageRole
    'ROLE_TYPE_LIST' => [
        // 'CHECK+' => [
        //     'receive_check' => [
        //         ROLE_TYPE_VIEW => ROLE_TYPE_VIEW_NAME,
        //         ROLE_TYPE_ADD_UPDATE => ROLE_TYPE_ADD_UPDATE_NAME,
        //         ROLE_TYPE_DELETE => ROLE_TYPE_DELETE_NAME,
        //     ],
        //     'receive_total_check' => [
        //         ROLE_TYPE_VIEW => ROLE_TYPE_VIEW_NAME,
        //         ROLE_TYPE_ADD_UPDATE => ROLE_TYPE_ADD_UPDATE_NAME,
        //         ROLE_TYPE_DELETE => ROLE_TYPE_DELETE_NAME,
        //     ],
        //     'setting_check' => [
        //         ROLE_TYPE_VIEW => ROLE_TYPE_VIEW_NAME,
        //         ROLE_TYPE_ADD_UPDATE => ROLE_TYPE_ADD_UPDATE_NAME,
        //         ROLE_TYPE_DELETE => ROLE_TYPE_DELETE_NAME,
        //     ],
        // ],
        'OPT+' => [
            // 'receive_opt' => [
            //     ROLE_TYPE_VIEW => ROLE_TYPE_VIEW_NAME,
            //     ROLE_TYPE_ADD_UPDATE => ROLE_TYPE_ADD_UPDATE_NAME,
            //     ROLE_TYPE_DELETE => ROLE_TYPE_DELETE_NAME,
            // ],
            // 'receive_total_opt' => [
            //     ROLE_TYPE_VIEW => ROLE_TYPE_VIEW_NAME,
            //     ROLE_TYPE_ADD_UPDATE => ROLE_TYPE_ADD_UPDATE_NAME,
            // ],
            // 'search_bounce' => [
            //     ROLE_TYPE_VIEW => ROLE_TYPE_VIEW_NAME,
            //     ROLE_TYPE_ADD_UPDATE => ROLE_TYPE_ADD_UPDATE_NAME,
            //     ROLE_TYPE_DELETE => ROLE_TYPE_DELETE_NAME,
            // ],
            'setting_opt' => [
                //ROLE_TYPE_VIEW => ROLE_TYPE_VIEW_NAME,
                ROLE_TYPE_ADD_UPDATE => ROLE_TYPE_ADD_UPDATE_NAME,
                //ROLE_TYPE_DELETE => ROLE_TYPE_DELETE_NAME,
            ],
        ],
        // 'CLEAN' => [
        //     'csv_cleaning' => [
        //         ROLE_TYPE_VIEW => ROLE_TYPE_VIEW_NAME,
        //         ROLE_TYPE_ADD_UPDATE => ROLE_TYPE_ADD_UPDATE_NAME,
        //         ROLE_TYPE_DELETE => ROLE_TYPE_DELETE_NAME,
        //     ],
        // ],
    ],

    // 顧客ごとにページロールを適用するかのフラグカラムリスト
    // キーはproduct_id  利用テーブル D_ClientPageCheck
    'CLIENT_PAGE_CHECK_FLAG_COLUMN_LIST' => [
        1 => 'checkplus_flag',
        2 => 'optplus_flag',
        3 => 'clean_flag',
    ],

    // アイコール権限(root権限)を持たせる顧客ID
    'ROOT_CLIENT_LIST' => [3],

    // デフォルトのロール
    'DEFAULT_ROLE' => 3,

    // アカウントの権限一覧
    'ROLE_LIST' => [
        // 管理者
        'ROLE_ADMIN' => 1,
        // 一般ユーザー
        'ROLE_USER' => 10,
    ],

    // アカウント権限プルダウンリスト
    'ROLE_SELECT_LIST' => [
        1 => '管理者',
        10 => '一般ユーザー',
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

    // 集計に加算するキャリアの設定
    'INCLUDE_AGGREGATE_CARRIER_LIST' => [
        // auの集計へ「ezweb」分を加算させる
        'ezweb' => 'au'
    ],

    // キャリアカラー
    'CARRIER_COLOR_LIST' => [
        'docomo' => '#dc143c',
        'au' => '#ff4500',
        'softbank' => '#808080',
        'i_softbank' => 'b0c4de',
        'gmail' => '#228b22',
        'yahoo' => '#ff0000',
        'other' => '#7b68ee',
    ],

    // 送信種別 （nameとconditionのキーは、送信種別ごとに一致させてください）
    // name : プルダウンや一覧表に表示される送信種別名
    // search_condition : 送信種別を判定する条件
    // regexp : [L_CheckmailSend]の「serv_name」から送信種別を判定する正規表現
    'SEND_TYPE_LIST' => [
        'name' => [
            'all' => '全て',
            'ipax_next' => 'iPAX-Next',
            'ipax_select' => 'iPAX-Select',
            'check+' => 'CHECK+',
            'opt+' => 'OPT+',
        ],
        'condition' => [
            'ipax_next' => ['search_condition' => '.pax-', 'regexp' => '/.*\.pax\-.*/'],
            'ipax_select' => ['search_condition' => '', 'regexp' => ''],
            'check+' => ['search_condition' => '.chk-', 'regexp' => '/.*\.chk\-.*/'],
            'opt+' => ['search_condition' => '.opt-', 'regexp' => '/.*\.opt\-.*/'],
        ],
    ],

    // 着弾状況
    'MAIL_STATUS_LIST' => [
        'all' => '全て',
        'unreceived' => '未受信',
        'received' => '受信済',
    ],

    // SPAM判定
    'SPAM_LIST' => [
        0 => '受信',
        1 => '迷惑'
    ],

    // SPAM判定ID
    'SPAM_WITHOUT_ID' => 0, // 受信
    'SPAM_CONTAIN_ID' => 1, // 迷惑

    // 「ソースを表示する」の中のメールヘッダーのToヘッダーを検索する正規表現
    'REGEXP_MAIL_KEYWORD_TO' => '/To: .*\n/u',

    // キャリア別の宛先アドレスのマスク化対応（各キャリアごとにマスクを掛けたいメールアドレスを登録してください。）
    'REGEXP_MAIL_MASK' => [
        'docomo' => [
            'jduc7si3kc@docomo.ne.jp',
            'p3vf3hcr1ymfwfbq6zib@docomo.ne.jp',
            'q6e0tdgidjg0nb8n7zgn@docomo.ne.jp',
            'sh02j-droid-40@docomo.ne.jp',
            'so01j-droid-30@docomo.ne.jp',
            'xsgs2wfg0gvz7mazi2mb@docomo.ne.jp',
            'zjk360hvcdhmf1y1xrye@docomo.ne.jp',
        ],
        'au' => [
            '0pf32907055552a@au.com',
            '0uy699282w3107j@au.com',
            '0zj455073294x4x@au.com',
            'relay-777@au.com',
            'sandwichman@au.com',
        ],
        'softbank' => [
            'amtamtamt328@softbank.ne.jp',
            'c8847c8c722z2W23YW@softbank.ne.jp',
            'gmlenxavgkuq@softbank.ne.jp',
            'shougayaki@softbank.ne.jp',
            'x63d9223a7v2cW23YW@softbank.ne.jp',
            'strongsetting@softbank.ne.jp',
        ],
        'i.softbank' => [
            'dhqclyp3a875pl@i.softbank.jp',
            'm6yb4wm6qd8p5j3@i.softbank.jp',
            'tx2si7lyx4kf2i6@i.softbank.jp',
        ],
        'gmail' => [
            'aavqj20en@gmail.com',
            'bnfnsc6wyaf@gmail.com',
            'dondocotarou@gmail.com',
            'dopinnkutyann1125@gmail.com',
            'fisfvtkf2f0c@gmail.com',
            'free.wa.ve7373@gmail.com',
            'gkngfv8sjnykhv@gmail.com',
            'heopdukgj@gmail.com',
            'hz597929@gmail.com',
            'i4rujgcqy57rumi@gmail.com',
            'icall.android.22@gmail.com',
            'kangerxiaochi@gmail.com',
            'kirara.star7707@gmail.com',
            'koeryu966@gmail.com',
            'ktiandao541@gmail.com',
            'm.ohasi.test02@gmail.com',
            'mountain.t3mine@gmail.com',
            'muryounodeaitalk@gmail.com',
            'naox5620@gmail.com',
            'qianchuanziwei30@gmail.com',
            'shanxiazhengjun710@gmail.com',
            'srede4wcq@gmail.com',
            'tatuki000987@gmail.com',
            'tgyhuipool1187@gmail.com',
            'ujhpkpxaesy3a@gmail.com',
            'votc5bmny@gmail.com',
            'yuantiankouichi2@gmail.com',
            'yw453584@gmail.com',
        ],
        'yahoo' => [
            'copy_0203@yahoo.co.jp',
            'hfahj98@yahoo.co.jp',
            'oioosa21@yahoo.co.jp',
            'pasdh21@yahoo.co.jp',
            'rspki82199@yahoo.co.jp',
            'xapi_paxi@yahoo.co.jp',
        ],
        'biglobe' => [
            'kfdafoiufasdfa@kde.biglobe.ne.jp',
        ],
        'hotmail' => [
            'xsender-typex@hotmail.com',
        ],
        'ocn' => [
            'bamiyan@snow.ocn.ne.jp',
        ],
        'rakuten' => [
            'milliongod@rakuten.jp',
        ],
        'other' => [
            'iphone6s_silver_call@icloud.com',
        ],
    ],

    // 宛先アドレスのマスク化で変換する文字列
    'MAIL_MASK' => '****',

    // 着弾データの再集計を行う時間
    // 0～9までの数字を指定するようにしてください
    'RECOUNT_TIME' => 2,

    // アイコールのIP
    'SYSTEMADMIN_IP' => "221.117.53.242",

    // 「Check+」の契約状況管理カラム（M_Client）
    'USE_CHECKMAIL_ADMIN_COLUMN_NAME' => "use_checkmail_admin",

    // 「オプト＋」の契約状況管理カラム（M_ClientCode）
    'USE_OPTPLUS_COLUMN_NAME' => "use_optplus_admin",

    // 「clean」「clean+」の契約状況管理カラム（M_ClientCode）
    'USE_CLEANPLUS_COLUMN_NAME' => "use_cleanplus_admin",

    // 「clean+」の契約状況管理カラム（M_ClientCode）
    'USE_AWSCLEANING_COLUMN_NAME' => "use_awscleaning",

    // 各商材のTOP画面
    // 左メニューの表示順（上から下）に記載するようにしてください
    // Key部分  ：商材の契約状況を管理するカラム名
    // Value部分：各商材のTOPページ
    'TOP_PAGE' => [
        'use_checkmail_admin' => 'receive_check',   // CHECK+商材ページTOP
        'use_optplus_admin' => 'receive_opt',       // OPT+商材ページTOP
        'use_cleanplus_admin' => 'csv_cleaning',    // CLEAN商材ページTOP
    ],

    // メールアドレスの正規表現
    'REGEXP_MAIL_ADDRESS' => '/^[0-9a-z_.\/?-]+@([0-9a-z-]+\.)+[0-9a-z-]+$/',

    // ロール種別
    'ROLE_FLAG_LIST' => [
        'ROLE_OFF_FLAG' => 0,
        'ROLE_ON_FLAG' => 1,
        'ROLE_VIEW_FLAG' => 1,
        'ROLE_ADD_UPDATE_FLAG' => 2,
        'ROLE_DELETE_FLAG' => 3,
    ],

    // OPT+ メールアドレス任意の記号でマスク化
    // 顧客IDをキーとして管理 ※必ず記号1文字にしてください
    'OPT_SYMBOL_MASK' => [
        '3' => '#',
        //'4' => '=',
    ],

    // 任意記号のデフォルト値
    'DEFAULT_WILDCARD_SYMBOL' => '*',

    // OPT+配信タイプ
    'OPT_MAIL_SEND_TYPE' => [
        'IN'  => 0,    //オプトインURL付きメール送信
        'OUT' => 1,    //オプトアウトURL付きメール送信
        'NONE'  => 2,  //未送信
        'VIP' => 10,   //VIP配信
    ],

    // オプトアウトURLメール送信の管理日数
    'OPT_OUT_MAIL_KEEP_DAY_DEFAULT' => 30,
    'OPT_OUT_MAIL_KEEP_DAY' => [
        'ic' => 30,
    ],

    // アップロードするファイルの最大サイズ
    'MAX_FILE_SIZE_SINGLE' => 200, // 200MB
    'MAX_FILE_SIZE_TOTAL' => 500, // 500MB

    // カレンダーの種別
    'CALENDAR_TYPE' => [
        'MONTH' => 0,
        'DAY' => 1,
        'MINUTE' => 2,
    ],
    // カレンダーのプレースホルダー
    'CALENDAR_PLACEHOLDER' => [
        'MONTH' => '2000-01',
        'DAY' => '2000-01-01',
        'MINUTE' => '2000-01-01 00:00',
    ],
    // カレンダー（インプットマスク）のプレースホルダー
    'CALENDAR_INPUT_MASK_PLACEHOLDER' => [
        'MONTH' => '____-__',
        'DAY' => '____-__-__',
        'MINUTE' => '____-__-__ __:__',
    ],

    // opt_setting_ses_domainコレクションで、同様の内容で更新するキャリア
    'OPT_SETTING_SES_DOMAIN_UPDATE' => [
        // auのドメインを変更する場合は、下記キャリアも同様の内容で変更
        'au' => [
            'au',
            'ezweb'
        ],
        // otherのドメインを変更する場合は、下記キャリアも同様の内容で変更
        'other' => [
            'icloud',
            'rakuten',
            'hotmail',
            'ocn',
            'biglobe',
            'ymobile',
            'other'
        ],
    ],

    // OPT+から禁止ワードチェック通知を受けた時、「緊急連絡事項」に表示するメッセージ
    'OPT_NG_WORD_CHECK_NOTICE_MESSAGE' => 'OPT＋の本文に不適切な文言が含まれている可能性があります。内容をご確認下さい。
    ※一例として、金銭授受やそれに関与するような文言が含まれている場合は通知対象となります。
    ※詳細はコンプライアンスの関係上記載ができませんのでご留意ください。',

    // 管理コードごとの表示件数 キーのIDは「M_ClientCode.display_count_id」
    'DISPLAY_RESULT_COUNT' => [
        1 => 100, // デフォルト
        2 => 500,
        3 => 1000,
    ],
];
