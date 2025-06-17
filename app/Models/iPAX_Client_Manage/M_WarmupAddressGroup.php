<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

/**
 * 宛先アドレスグループマスターモデル
 */
class M_WarmupAddressGroup extends Base
{
    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    protected $fillable = [
        "group_name",
        "ins_date",
        "upd_date",
        "is_updated",
        "is_deleted"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'M_WarmupAddressGroup';
        $this->primaryKey = 'id';
    }

    /**
     * 宛先アドレステーブルとのリレーション
     */
    public function warmupAddresses()
    {
        return $this->hasMany(D_WarmupAddress::class, 'address_group_id');
    }
}
