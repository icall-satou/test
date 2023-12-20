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
                'host' => '172.17.4.30',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'Wy6TPdCeZfzhQE4',
            ],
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
        'filter187' => [
            'gra' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.37',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'yp79FmPVcqyb5Mb',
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
        'filter112' => [
            'acs' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.42',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'dxCiXJzk5Xccqa3',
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
            'wi2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.63',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'K5pSYfdei2Y6Hubs',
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
        'filter219' => [
            'al2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.67',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'NTFJQQr4WxSBRvxS',
            ],
            'alr' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.69',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'sgjT8eg9HwhAxdC',
            ],
        ],
        'filter8' => [
            'nyn' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.68',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'LtFdwkv7Sht7rjuS',
            ],
        ],
        'filter214' => [
            'glo' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.59',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'ezLWAqTKCpX8mJP',
            ],
            'gl2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.71',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'BVNSwBGJNMVkU5Q',
            ],
            'gl3' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.72',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'JWV9R38TLyvHBQD',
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
            ],
        ],
        'filter89' => [
            'dm2' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.74',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'a84nfCfh9Shs872',
            ],
        ],
        'filter236' => [
            'kim' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.75',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'WnJbCtaUEmm7afP',
            ],
        ],
        'filter238' => [
            'vis' => [
                'driver' => 'mongodb',
                'host' => '172.17.4.76',
                'port' => '27017',
                'database' => 'filter',
                'username' => 'worker',
                'password' => 'vyACExq8ZHjhJMr',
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
