<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

/**
 * スケジュール詳細データモデル
 */
class D_WarmupScheduleDetail extends Base
{
    /** @var string テーブル名 */
    protected $table = 'D_WarmupScheduleDetail';
    /** @var string 主キー */
    protected $primaryKey = 'id';
    /** タイムスタンプ無効 */
    public $timestamps = false;

    protected $fillable = [
        'schedule_group_id',
        'day',
        'times',
        'wait_time',
        'send_limit',
        'hourly_limit',
    ];

    /**
     * グループマスターとのリレーション
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function scheduleGroup()
    {
        return $this->belongsTo(M_WarmupScheduleGroup::class, 'schedule_group_id');
    }
}
