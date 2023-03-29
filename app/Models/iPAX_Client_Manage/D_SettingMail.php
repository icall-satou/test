<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class D_SettingMail extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    const CREATED_AT = null;
    const UPDATED_AT = null;

    protected $fillable = [
        "ID"
        , "client_id"
        , "mail_address"
        , "upd_date"
        , "client_code"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_SettingMail';
        $this->primaryKey = 'ID';
    }
}
