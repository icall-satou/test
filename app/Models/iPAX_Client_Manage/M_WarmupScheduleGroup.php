<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;
use App\Models\iPAX_Client_Manage\D_WarmupScheduleDetail;

/**
 * スケジュールグループマスターモデル
 */
class M_WarmupScheduleGroup extends Base
{
    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    /** テーブル名 */
    protected $table = 'M_WarmupScheduleGroup';
    /** 主キー */
    protected $primaryKey = 'id';

    /** テーブル名、主キーはBaseクラスで設定 */
    protected $fillable = [
        'group_name',
        'ins_date',
        'upd_date',
        'is_updated',
        'is_deleted',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

    /**
     * スケジュール詳細テーブルとのリレーション
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function scheduleDetails()
    {
        return $this->hasMany(D_WarmupScheduleDetail::class, 'schedule_group_id');
    }
}
