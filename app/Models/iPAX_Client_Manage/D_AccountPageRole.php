<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class D_AccountPageRole extends Base
{
    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    protected $fillable = [
        "id",
        "client_account_id",
        "product_id",
        "page_name",
        "role_type",
        "role_flag",
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_AccountPageRole';
        $this->primaryKey = 'id';
    }
}
