<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class M_ClientCode extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    protected $fillable = [
        "client_id",
        "client_code",
        "use_awscleaning",
        'cleaning_server_id',
        'sendmail_domain_list',
        'cleaning_server_name',
        'use_delete_bounce',
        'sort_order',
    ];

    // 自動設定されるタイムスタンプカラムの有無
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'M_ClientCode';
        $this->primaryKey = 'client_id';
    }
}
