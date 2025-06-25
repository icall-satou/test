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
        , "icloud_rate"
        , "gmail_rate"
        , "yahoo_rate"
        , "other_rate"
        , "upd_date"
        , "email_notification_threshold"
        , "client_code"
        , "docomo_without_spam_flag"
        , "icloud_without_spam_flag"
        , "gmail_without_spam_flag"
        , "yahoo_without_spam_flag"
        , "other_without_spam_flag"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_Setting';
        $this->primaryKey = 'ID';
    }
}
