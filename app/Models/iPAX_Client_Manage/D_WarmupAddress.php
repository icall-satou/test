<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

/**
 * 宛先アドレスデータモデル
 */
class D_WarmupAddress extends Base
{
    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    protected $fillable = [
        "address_group_id",
        "mail_address",
        "ins_date",
        "upd_date"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_WarmupAddress';
        $this->primaryKey = 'id';
    }

    /**
     * 宛先アドレスグループマスターとのリレーション
     */
    public function warmupAddressGroup()
    {
        return $this->belongsTo(M_WarmupAddressGroup::class, 'address_group_id');
    }
}
