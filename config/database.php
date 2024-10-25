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
                'wan_ip' => '59.106.219.68',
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
                'wan_ip' => '163.43.195.65',
            ],
            'la4' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.35',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'xGZz4cvieFpkyEe',
                'wan_ip' => '59.106.210.14',
            ],
            'la6' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.39',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'B6xgpabxPX5VHtD',
                'wan_ip' => '59.106.223.127',
            ],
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
        'filter10' => [
            'gdl' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.33',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '2fSRETmZR23jPXM',
                'wan_ip' => '27.133.128.83',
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
                'wan_ip' => '',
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
                'wan_ip' => '27.133.153.36',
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
                'wan_ip' => '163.43.195.72',
            ],
            'wi3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.73',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '7Bv21G4ikWg0KHk',
                'wan_ip' => '59.106.214.215',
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
                'wan_ip' => '27.133.152.61',
            ],
        ],
        'filter147' => [
            'van' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.66',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'burkXi3TpTLfyi8',
                'wan_ip' => '',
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
                'wan_ip' => '59.106.215.43',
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
                'wan_ip' => '27.133.154.12',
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
                'wan_ip' => '163.43.105.129',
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
                'wan_ip' => '163.43.31.150',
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
                'wan_ip' => '27.133.152.201',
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
                'wan_ip' => '163.43.104.205',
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
                'wan_ip' => '163.43.31.23',
            ],
        ],
        'filter128' => [
            'tnt' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.84',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'ZGLTfX1izShq4FG',
                'wan_ip' => '163.43.103.168',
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
                'wan_ip' => '27.133.130.245',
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
                'wan_ip' => '163.43.105.65',
            ],
        ],
        'filter224' => [
            'rot' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.87',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'fRFT7jGwnppqKln',
                'wan_ip' => '',
            ],
            'ro3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.95',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'zzozyGp9EaO6uA3',
                'wan_ip' => '163.43.114.199',
            ],
            'ro4' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.92',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'zPUqOhJrtU8nnP9',
                'wan_ip' => '59.106.211.184',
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
                'wan_ip' => '59.106.220.94',
            ],
        ],
        'filter260' => [
            'gd2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.89',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'AOlsfENVSi34DrP',
                'wan_ip' => '59.106.215.160',
            ],
        ],
        'filter157' => [
            'phb' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.90',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'eBIB599G0rfpBCT',
                'wan_ip' => '153.125.239.227',
            ],
        ],
        'filter208' => [
            'abb' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.91',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Diijhe4Mo43J3QZ',
                'wan_ip' => '59.106.215.233',
            ],
        ],
        'filter16' => [
            'sap' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.72',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '4dQ0BYPkS8MY8MY',
                'wan_ip' => '',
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
                'wan_ip' => '163.43.113.111',
            ],
        ],
        'filter287' => [
            'tkk' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.76',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '6CNBpKbl2Muxxno',
                'wan_ip' => '27.133.129.163',
            ],
        ],
        'filter289' => [
            'tk2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.82',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => '8D7quyb1tqptLrX',
                'wan_ip' => '27.133.154.173',
            ],
        ],
        'filter290' => [
            'tk3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.2',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'BI7XxAJSi8B3GLY',
                'wan_ip' => '27.133.132.172',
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
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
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
