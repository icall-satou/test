<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

/**
 * メール内容グループマスターモデル
 */
class M_WarmupMailContentGroup extends Base
{
    /** テーブル名 */
    protected $table = 'M_WarmupMailContentGroup';
    /** 主キー */
    protected $primaryKey = 'id';
    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    protected $fillable = [
        "group_name",
        "mail_content",
        "ins_date",
        "upd_date",
        "is_updated",
        "is_deleted"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
