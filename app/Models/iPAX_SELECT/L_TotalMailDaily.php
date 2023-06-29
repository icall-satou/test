<?php

namespace App\Models\iPAX_SELECT;

use App\Models\iPAX_SELECT\Base;

class L_TotalMailDaily extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    protected $fillable = [
        "ID"
        , "carrier"
        , "client_id"
        , "total_send"
        , "total_receive"
        , "send_success_rate"
        , "tally_date"
        , "day_period"
        , "from_domain"
        , "client_code"
        , "total_receive_without_spam"
        , "send_success_rate_without_spam"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        
        $this->table      = 'L_TotalMailDaily';
        $this->primaryKey = 'ID';
    }
}
