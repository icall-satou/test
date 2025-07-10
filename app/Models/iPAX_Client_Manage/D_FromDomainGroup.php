<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class D_FromDomainGroup extends Base
{

    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';
    
    protected $fillable = [
        "client_id"
        , "group_name"
        , "from_domain_list"
        , "client_code"
    ];

    protected $appends = ['from_domain_list_ary'];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_FromDomainGroup';
        $this->primaryKey = 'id';
    }

    /**
     * テキスト形式のFROMドメインリストを配列化して取得
     */
    public function getFromDomainListAryAttribute()
    {
        $from_domain_list = str_replace(array("\r\n", "\r", "\n", "\\r\\n", "\\r", "\\n"), "\\n", $this->from_domain_list);
        return explode("\\n", $from_domain_list);
    }

}
