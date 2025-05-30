<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
    */

    'default' => env('DB_CONNECTION', 'ipax_client_manage'),

    'ipax_select' => env('DB_CONNECTION_iPAX_SELECT', 'ipax_select'),
    'ipax_client_manage' => env('DB_CONNECTION', 'ipax_client_manage'),
    'filter' => env('OPTPLUS_CONNECTION', 'filter'),
    //'dbReference' => env('DB_CONNECTION_DBREFERENCE', 'dbReference'),
    // DBクリーニングサーバー1台の場合は下記のみで、2台以上増える場合は[dbReference2][dbReference3]と増やしていってください。
    // DBクリーニングサーバー2台目の場合は'dbReference2' => env('DB_CONNECTION_DBREFERENCE', 'dbReference2'),
    //'dbReference' => env('DB_CONNECTION_DBREFERENCE1', 'dbReference'),
    'dbReference1' => env('DB_CONNECTION_DBREFERENCE1', 'dbReference1'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the database connections setup for your application.
    | Of course, examples of configuring each database platform that is
    | supported by Laravel is shown below to make development simple.
    |
    |
    | All database work in Laravel is done through the PHP PDO facilities
    | so make sure you have the driver for your particular database of
    | choice installed on your machine before you begin development.
    |
    */

    'connections' => [

        'ipax_select' => [
            'driver' => 'sqlsrv',
            #            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE_iPAX_SELECT', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            // 'encrypt' => env('DB_ENCRYPT', 'yes'),
            // 'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],

        'ipax_client_manage' => [
            'driver' => 'sqlsrv',
            #            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            // 'encrypt' => env('DB_ENCRYPT', 'yes'),
            // 'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],

        // 以下、opt+のMongoDB接続設定
        // 各顧客の接続設定名は「filter顧客ID」という名前の配列にまとめてください。この配列の中に顧客コードごとの接続設定を登録してください。
        // 例）顧客IDが「3」で、顧客コードが「ic」の接続設定は、「filter3.ic」に設定します。
        'filter3' => [
            // OPT+002:STG
            'ic' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.83',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Wy6TPdCeZfzhQE4',
                'wan_ip' => '163.43.113.22',
            ],
            // OPT+100:STG（ubuntu）
            'ic2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.134',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Tt6EaZFutRXgeDC',
                'wan_ip' => '163.43.103.168',
            ],
            // OPT+130:荒川検証用（ubuntu）
            'ic6' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.119',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'hjfPptuPj2aTscT',
                'wan_ip' => '153.125.225.80',
            ],
        ],
        'filter124' => [
            // OPT+006:LanTech①
            'la2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.34',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'hwXvr5Eqxhhqhcq',
                'wan_ip' => '163.43.195.65',
            ],
            // OPT+007:LanTech①
            'la4' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.35',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'xGZz4cvieFpkyEe',
                'wan_ip' => '59.106.210.14',
            ],
            // OPT+010:LanTech①
            'la6' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.39',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'B6xgpabxPX5VHtD',
                'wan_ip' => '59.106.223.127',
            ],
            // OPT+014:LanTech①
            'la8' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.58',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '6YsTWpTDMjDRGVR',
                'wan_ip' => '59.106.213.144',
            ],
        ],
        'filter181' => [
            // OPT+004:LIVIE
            'liv' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.32',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'gNfr5wPEpikRfGD',
                'wan_ip' => '59.106.220.80',
            ],
        ],
        'filter191' => [
            // OPT+015:SUN
            'isu' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.70',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'UzpkKSJwr2Gx7df',
                'wan_ip' => '163.43.103.152',
            ],
        ],

        'filter199' => [
            // OPT+003:日本投資機構
            'ntk' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.30',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'ltEAOFNzGDbuusL',
                'wan_ip' => '163.43.194.30',
            ],
        ],
        //'filter194' => [
        //    'la4' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.35',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'xGZz4cvieFpkyEe',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter91' => [
        //    'thi' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.38',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'gdSQBW5Cx3tjaw9',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter100' => [
        //    'wi1' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.62',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'GMxuzRA8JXikhnB',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //    'w3i' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.94',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'mVLW49gF4uSpuZ7',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        'filter54' => [
            // OPT+020:Hansa
            'han' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.65',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '2aHqmAUU6ZJVDHwb',
                'wan_ip' => '27.133.152.61',
            ],
            // OPT+118:Hansa
            'ha2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.103',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'D03G6eZKnzuMPNQ',
                'wan_ip' => '27.133.128.134',
            ],
        ],
        'filter89' => [
            // OPT+030:LUCKY（Delta）
            'dml' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.77',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'sd4N2xiGGtSG9zQ',
                'wan_ip' => '59.106.215.43',
            ],
            // OPT+084:LUCKY（Delta）
            'dm3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.117',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'uTsYZwMx6aotwed',
                'wan_ip' => '59.106.212.183',
            ],
        ],
        //'filter81' => [
        //    'acl' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.78',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => '57wLZ3hJVkudM57',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter19' => [
        //    'tr3' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.79',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'Uy4xGYHr',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter15' => [
        //    'fut' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.81',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'DFK458U7mBDLThA',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        'filter78' => [
            // OPT+008:S-NINE
            'es0' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.132',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Kgic9Gyw2lSWOIz',
                'wan_ip' => '163.43.195.90',
            ],
            // OPT+120:S-NINE
            'es1' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.104',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'IuZlEqFpvcK3pbl',
                'wan_ip' => '163.43.193.245',
            ],
            // OPT+119:S-NINE
            'es2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.99',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'sOAHrHkQHwn4PPR',
                'wan_ip' => '59.106.209.115',
            ],
            // OPT+124:S-NINE
            'es3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.112',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'ep8STvtRfGGygHH',
                'wan_ip' => '163.43.29.184',
            ],
            // OPT+104:S-NINE
            'es4' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.89',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'bq1Q98pedJHinNu',
                'wan_ip' => '163.43.28.42',
            ],
            // OPT+123:S-NINE
            'es5' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.111',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'qQBlZsu65LQIc9k',
                'wan_ip' => '163.43.116.165',
            ],
            // OPT+125:S-NINE
            'es6' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.113',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'qeZDKZ2do6mz85J',
                'wan_ip' => '59.106.221.156',
            ],
            // OPT+126:S-NINE
            'es7' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.114',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'kZpCtq3nzcYK71k',
                'wan_ip' => '163.43.193.115',
            ],
            // OPT+121:S-NINE
            'es8' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.106',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'iUKRfzd1HEM0AJH',
                'wan_ip' => '27.133.132.69',
            ],
            // OPT+122:S-NINE
            'es9' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.109',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '1rL5KOJ5n67Z37B',
                'wan_ip' => '163.43.106.252',
            ],
        ],
        //'filter207' => [
        //    'hob' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.30',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'L4MMj3JP9HEkg5X',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter128' => [
        //    'tnt' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.114',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'EKJBC6Z2LAoWNgI',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter262' => [
        //    'mtt' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.85',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => '7a47ymNxzQwf3Ax',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        'filter265' => [
            // OPT+039:Air
            'air' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.86',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'ex7qDfcCkGcG2hn',
                'wan_ip' => '163.43.105.65',
            ],
        ],
        //'filter224' => [
        //    'ro3' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.95',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'zzozyGp9EaO6uA3',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //    'ro4' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.92',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'zPUqOhJrtU8nnP9',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //    'ro5' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.131',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'Mmmmmks6HFgoMiw',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        'filter200' => [
            // OPT+041:TMG
            'tmg' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.88',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'l8adRLf33HvnPId',
                'wan_ip' => '59.106.220.94',
            ],
        ],
        'filter222' => [
            // OPT+092:G&D
            'gad' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.125',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'AEIGMGbycBeiifT',
                'wan_ip' => '163.43.113.51',
            ],
        ],
        //'filter241' => [
        //    'tru' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.126',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'WFac4JUSS5Y1MH7',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter264' => [
        //    'zqt' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.74',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => '2LxlMy0Oa7J94yn',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        'filter291' => [
            // OPT+060:UNIVERSE（SUN,LIVIE系）
            'uni' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.93',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'LSydpZZPNTDZ3hn',
                'wan_ip' => '27.133.154.163',
            ],
        ],
        //'filter294' => [
        //    'ben' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.97',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'Epx3YbjhMoijrS9',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter5' => [
        //    'dc3' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.98',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'pX6SldAtW5K5xrP',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        'filter297' => [
            // OPT+067:ガラパゴス
            'gal' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.100',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'QYPa5w7DI4x4OI3',
                'wan_ip' => '163.43.117.247',
            ],
            // OPT+107:ガラパゴス
            'ga2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.92',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '8heBhd7ZR4KHaaD',
                'wan_ip' => '27.133.152.97',
            ],
        ],
        'filter24' => [
            // OPT+068:THREAD HARF
            'tdh' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.101',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'whxTLeZm7KV2n5Z',
                'wan_ip' => '59.106.217.137',
            ],
        ],
        //'filter21' => [
        //    'uno' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.128',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'DRaUzIyNk0nK10y',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        'filter196' => [
            // OPT+069:ティーバレー
            'tva' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.102',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'DYyYGPrIqKpgZU3',
                'wan_ip' => '59.106.218.121',
            ],
        ],
        'filter143' => [
            // OPT+072：クラウドリンク
            'clo' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.105',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'h9Uz9HqIYOZGbQL',
                'wan_ip' => '59.106.214.215',
            ],
        ],
        'filter94' => [
            // OPT+074:OTK
            'otk' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.107',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'yi29yY6bWZfFHF5',
                'wan_ip' => '163.43.192.147',
            ],
        ],
        'filter211' => [
            // OPT+075:LSING
            'lsn' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.108',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'J1p70Q4QFycmogC',
                'wan_ip' => '59.106.215.160',
            ],
        ],
        'filter300' => [
            // OPT+077:ネクストステージ
            'nes' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.110',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'FH7aIx1RjohJMwl',
                'wan_ip' => '27.133.132.245',
            ],
        ],
        //'filter163' => [
        //    'all' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.118',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'gQ5zZ2Iy3aYodgx',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter310' => [
        //    'rea' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.127',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'VcKeDrCbo7zU181',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        //'filter312' => [
        //    'gra' => [
        //        'driver' => 'mongodb',
        //        'host' => '172.17.4.129',
        //        'port' => '27017',
        //        'database' => 'filter',
        //        'username' => 'worker',
        //        'password' => 'BWAir9U5IyexSNW',
        //        'wan_ip' => '163.43.29.184',
        //    ],
        //],
        'filter247' => [
            // OPT+097:クロスリテイリング
            'crs' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.130',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'lSfWt4igxxZknPm',
                'wan_ip' => '163.43.114.248',
            ],
        ],
        'filter316' => [
            // OPT+101:株式会社グランデ
            'grn' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.62',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Fi2MgTDlII1GBEz',
                'wan_ip' => '163.43.116.113',
            ],
            'gr1' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.91',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'wY21KOZPHQAOH9n',
                'wan_ip' => '27.133.129.220',
            ],
        ],
        'filter322' => [
            // OPT+102:オールライト
            'art' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.85',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Sl9VU4krwEP4TTu',
                'wan_ip' => '27.133.154.190',
            ],
            'ar1' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.95',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'wIW9GR0us6jbSbK',
                'wan_ip' => '27.133.152.70',
            ],
            'ar2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.96',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'x78avaSbEv42xAp',
                'wan_ip' => '153.125.224.44',
            ],
            'ar3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.97',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'FQhjATZhQVzPLvL',
                'wan_ip' => '27.133.155.220',
            ],
            'ar4' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.98',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'DH9OyWWemlGTM6C',
                'wan_ip' => '163.43.106.179',
            ],
        ],
        'filter327' => [
            // OPT+103:株式会社MOTT
            'mot' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.87',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '6OMqyBwUTRVOtJB',
                'wan_ip' => '59.106.209.222',
            ],
        ],
        'filter339' => [
            // OPT+108:合同会社ＫＹ
            'kyt' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.81',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'WR1dGEC5Itc3mD0',
                'wan_ip' => '59.106.216.84',
            ],
        ],
        'filter148' => [
            // OPT+109:Rich Perpetual Co.,Limited
            'rpc' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.82',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'KR0RWx52giyZbfZ',
                'wan_ip' => '163.43.108.36',
            ],
            // OPT+110:CONG TY TNHH THUONG MAI CO KHI XUAN ANH
            'xak' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.84',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'qbffehtKDFDP2P9',
                'wan_ip' => '163.43.195.60',
            ],
        ],
        'filter341' => [
            // OPT+111:MYANMAR TRAVEL PATH FINDER TRAVELS&TOURS CO.,LTD.
            'mtp' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.90',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '2QLFSCz0WpD7Ru4',
                'wan_ip' => '59.106.209.174',
            ],
        ],
        'filter342' => [
            // OPT+112:株式会社IWF
            'iwf' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.94',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'JWibWPoi8FlyAt7',
                'wan_ip' => '163.43.107.164',
            ],
        ],
        'filter344' => [
            // OPT+109:Rich Perpetual Co.,Limited
            'rpc' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.82',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'KR0RWx52giyZbfZ',
                'wan_ip' => '163.43.108.36',
            ],
        ],
        'filter346' => [
            // OPT＋127:株式会社ニューアシスト
            'nas' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.116',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'FBNDo29r4D9cLZW',
                'wan_ip' => '59.106.214.107',
            ],
        ],
        'filter204' => [
            // OPT＋129：合同会社アシスト
            'ast' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.120',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'lUdY228rvP7r3Po',
                'wan_ip' => '59.106.223.17',
            ],
        ],
        // DBクリーニングサーバー1台の場合は下記のみで、2台以上増える場合は[dbReference2][dbReference3]と増やしていってください。
        // 併せて[.env]ファイルに「DBREFERENCE_HOST2」などを追加して設定してください。
        'dbReference1' => [
            'driver' => 'mysql',
            'host' => env('DBREFERENCE_HOST1'),
            'port' => env('DBREFERENCE_PORT1'),
            'database' => env('DBREFERENCE_DATABASE1'),
            'username' => env('DBREFERENCE_USERNAME1'),
            'password' => env('DBREFERENCE_PASSWORD1'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run in the database.
    |
    */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as APC or Memcached. Laravel makes it easy to dig right in.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_') . '_database_'),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];
