<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class D_ClientNotificationStatus extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー

    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        "ID",
        "client_id",
        'opt_ng_word_check_date'
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_ClientNotificationStatus';
        $this->primaryKey = 'ID';
    }
}
