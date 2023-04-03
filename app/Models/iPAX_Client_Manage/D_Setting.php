<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class D_Setting extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    const CREATED_AT = null;
    const UPDATED_AT = null;

    protected $fillable = [
        "ID"
        , "client_id"
        , "email_notification"
        , "docomo_rate"
        , "au_rate"
        , "softbank_rate"
        , "i_softbank_rate"
        , "gmail_rate"
        , "yahoo_rate"
        , "other_rate"
        , "upd_date"
        , "email_notification_threshold"
        , "client_code"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_Setting';
        $this->primaryKey = 'ID';
    }
}
