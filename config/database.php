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
            'ic' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.83',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Wy6TPdCeZfzhQE4',
            ],
            // OPT+049：STG（ubuntu）
            //'ic' => [
            //    'driver' => 'mongodb',
            //    'host' => '172.17.4.42',
            //    'port' => '27017',
            //    'database' => 'filter',
            //    'username' => 'worker',
            //    'password' => 'Tt6EaZFutRXgeDC',
            //],
        ],
        'filter124' => [
            'la2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.34',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'hwXvr5Eqxhhqhcq',
            ],
            'la4' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.35',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'xGZz4cvieFpkyEe',
            ],
            'la6' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.39',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'B6xgpabxPX5VHtD',
            ],
            'la8' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.58',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '6YsTWpTDMjDRGVR',
            ],
        ],
        'filter181' => [
            'liv' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.32',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'gNfr5wPEpikRfGD',
            ],
        ],
        'filter191' => [
            'isu' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.70',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'UzpkKSJwr2Gx7df',
            ],
        ],
        'filter10' => [
            'gdl' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.33',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '2fSRETmZR23jPXM',
            ],
        ],
        'filter194' => [
            'la4' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.35',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'xGZz4cvieFpkyEe',
            ],
        ],
        'filter91' => [
            'thi' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.38',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'gdSQBW5Cx3tjaw9',
            ],
        ],
        'filter100' => [
            'wi1' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.62',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'GMxuzRA8JXikhnB',
            ],
            'w3i' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.94',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'mVLW49gF4uSpuZ7',
            ],
        ],
        'filter54' => [
            'han' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.65',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '2aHqmAUU6ZJVDHwb',
            ],
        ],
        'filter89' => [
            'dm2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.77',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'sd4N2xiGGtSG9zQ',
            ],
            'dm3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.117',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'uTsYZwMx6aotwed',
            ],
        ],
        'filter81' => [
            'acl' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.78',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '57wLZ3hJVkudM57',
            ],
        ],
        'filter19' => [
            'tr3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.79',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Uy4xGYHr',
            ],
        ],
        'filter248' => [
            'cab' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.80',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'PpqsH0iaWajJDDF',
            ],
        ],
        'filter15' => [
            'fut' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.81',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'DFK458U7mBDLThA',
            ],
        ],
        'filter78' => [
            'es5' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.75',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'jDTlAO4y7PGrzD8',
            ],
            'es1' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.119',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'gZEI0w5igdfQaQm',
            ],
            'es4' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.120',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'tVD9kPyT8yPwdSo',
            ],
            'es7' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.121',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'u8f2gcYsG62u2l0',
            ],
            'es8' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.123',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'dZg24bXF8FeraLe',
            ],
            'es9' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.124',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'eeeXZVYDwaEqKIv',
            ],
            'esa' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.122',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '5cAQEvaffEgEGWe',
            ],
        ],
        'filter207' => [
            'hob' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.30',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'L4MMj3JP9HEkg5X',
            ],
        ],
        'filter128' => [
            'tnt' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.114',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'EKJBC6Z2LAoWNgI',
            ],
        ],
        'filter262' => [
            'mtt' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.85',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '7a47ymNxzQwf3Ax',
            ],
        ],
        'filter265' => [
            'air' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.86',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'ex7qDfcCkGcG2hn',
            ],
        ],
        'filter224' => [
            'ro3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.95',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'zzozyGp9EaO6uA3',
            ],
            'ro4' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.92',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'zPUqOhJrtU8nnP9',
            ],
        ],
        'filter200' => [
            'tmg' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.88',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'l8adRLf33HvnPId',
            ],
        ],
        'filter222' => [
            'gad' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.125',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'AEIGMGbycBeiifT',
            ],
        ],
        'filter241' => [
            'tru' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.126',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'WFac4JUSS5Y1MH7',
            ],
        ],
        'filter157' => [
            'phb' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.113',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'VJTxbwto5BYjac9',
            ],
        ],
        'filter264' => [
            'zqt' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.74',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '2LxlMy0Oa7J94yn',
            ],
        ],
        'filter291' => [
            'uni' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.93',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'LSydpZZPNTDZ3hn',
            ],
        ],
        'filter294' => [
            'ben' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.97',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Epx3YbjhMoijrS9',
            ],
        ],
        'filter5' => [
            'dc3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.98',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'pX6SldAtW5K5xrP',
            ],
        ],
        'filter297' => [
            'gal' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.100',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'QYPa5w7DI4x4OI3',
            ],
        ],
        'filter24' => [
            'tdh' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.101',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'whxTLeZm7KV2n5Z',
            ],
        ],
        'filter21' => [
            'uno' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.128',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'DRaUzIyNk0nK10y',
            ],
        ],
        'filter196' => [
            'tva' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.102',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'DYyYGPrIqKpgZU3',
            ],
        ],
        'filter275' => [
            'atk' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.104',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '2APhbHeA4dzH6Y9',
            ],
        ],
        'filter143' => [
            'clo' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.105',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'h9Uz9HqIYOZGbQL',
            ],
        ],
        'filter94' => [
            'otk' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.107',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'yi29yY6bWZfFHF5',
            ],
        ],
        'filter211' => [
            'lsn' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.108',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'J1p70Q4QFycmogC',
            ],
        ],
        'filter282' => [
            'blv' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.109',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '63YULUEHnbZAGfl',
            ],
        ],
        'filter300' => [
            'nes' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.110',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'FH7aIx1RjohJMwl',
            ],
        ],
        'filter270' => [
            'dan' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.111',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'zW5lFdjffeHKFUe',
            ],
        ],
        'filter299' => [
            'gto' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.115',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '8IW79Fck2cyl4aq',
            ],
            'ral' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.116',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'luFQ1SMOOKNNSHg',
            ],
        ],
        'filter163' => [
            'all' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.118',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'gQ5zZ2Iy3aYodgx',
            ],
        ],
        'filter310' => [
            'rea' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.127',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'VcKeDrCbo7zU181',
            ],
        ],
        // 'filter312' => [
        //     'gra' => [
        //         'driver' => 'mongodb',
        //         'host' => '172.17.4.129',
        //         'port' => '27017',
        //         'database' => 'filter',
        //         'username' => 'worker',
        //         'password' => 'VcKeDrCbo7zU181',
        //     ],
        // ],
        'filter247' => [
            'crs' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.130',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'lSfWt4igxxZknPm',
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
