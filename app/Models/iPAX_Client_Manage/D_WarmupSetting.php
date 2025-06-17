<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;
use App\Models\iPAX_Client_Manage\M_WarmupAddressGroup;
use App\Models\iPAX_Client_Manage\M_WarmupMailContentGroup;
use App\Models\iPAX_Client_Manage\M_WarmupScheduleGroup;

/**
 * ウォームアップ設定データモデル
 */
class D_WarmupSetting extends Base
{
    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    // 追加: ミリ秒を除いた秒までのタイムスタンプ形式に統一
    protected $dateFormat = 'Y-m-d H:i:s';

    protected $fillable = [
        'client_id',
        'client_code',
        'warmup_mongo_id',
        'address_group_id',
        'mail_content_group_id',
        'schedule_group_id',
        'from_domain',
        'local_part',
        'start_date',
        'ins_date',
        'upd_date',
        'stop_date',
        'status',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_WarmupSetting';
        $this->primaryKey = 'id';
    }

    /**
     * 顧客データとのリレーション
     */
    public function client()
    {
        return $this->belongsTo(M_Client::class, 'client_id');
    }

    /**
     * 宛先アドレスグループとのリレーション
     */
    public function addressGroup()
    {
        return $this->belongsTo(M_WarmupAddressGroup::class, 'address_group_id');
    }

    /**
     * メール内容グループとのリレーション
     */
    public function mailContentGroup()
    {
        return $this->belongsTo(M_WarmupMailContentGroup::class, 'mail_content_group_id');
    }

    /**
     * スケジュールグループとのリレーション
     */
    public function scheduleGroup()
    {
        return $this->belongsTo(M_WarmupScheduleGroup::class, 'schedule_group_id');
    }
}
