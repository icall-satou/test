<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;
use App\Models\iPAX_Client_Manage\D_ClientAccount;

class D_ClientAnnouncement extends Base
{
    // 自動設定されるタイムスタンプカラムの有無
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = null;

    protected $fillable = [
        "id",
        "client_account_id",
        "message",
        "ins_date",
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_ClientAnnouncement';
        $this->primaryKey = 'id';
    }

    // D_ClientAccountテーブルとのリレーション
    public function clientAccount()
    {
        return $this->belongsTo(D_ClientAccount::class);
    }
}
