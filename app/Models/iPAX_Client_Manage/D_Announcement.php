<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class D_Announcement extends Base
{
    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = null;

    protected $fillable = [
        "id",
        "title",
        "message",
        "ins_date"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_Announcement';
        $this->primaryKey = 'id';
    }
}
