<?php

namespace App\Models\iPAX_SELECT;

use App\Models\iPAX_SELECT\Base;

class L_ReplaceDomain extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    protected $fillable = [
        "log_id"
        , "domain"
        , "root_domain"
        , "top_domain"
        , "carrier"
        , "serv_name"
        , "spf"
        , "spf_file"
        , "ip"
        , "msg_date"
        , "ins_date"
        , "mail_data_path"
        , "send_log_id"
        , "receive_mail_id"
        , "spam"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        
        $this->table      = 'L_ReplaceDomain';
        $this->primaryKey = 'log_id';
    }
}
