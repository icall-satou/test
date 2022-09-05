<?php

namespace App\Models\iPAX_SELECT;

use App\Models\iPAX_SELECT\Base;

class L_CheckmailSend extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    protected $fillable = [
        "log_id"
        , "carrier"
        , "serv_name"
        , "ins_date"
        , "mail_id"
        , "sent_data_path"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        
        $this->table      = 'L_CheckmailSend';
        $this->primaryKey = 'log_id';
    }
}
