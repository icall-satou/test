<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class D_ClientAccountAddMailAddress extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    protected $fillable = [
        "id",
        "account_id",
        "mail_address",
        "ins_date",
        "upd_date"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_ClientAccountAddMailAddress';
        $this->primaryKey = 'id';
    }
}
