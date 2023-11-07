<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class D_ClientAllowIP extends Base
{
    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    protected $fillable = [
        "id"
        , "client_id"
        , "ip_address"
        , "memo"
        , "ins_date"
        , "upd_date"
        , "comment"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_ClientAllowIP';
        $this->primaryKey = 'id';
    }

}
