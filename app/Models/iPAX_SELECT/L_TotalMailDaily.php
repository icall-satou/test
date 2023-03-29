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
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        
        $this->table      = 'L_TotalMailDaily';
        $this->primaryKey = 'ID';
    }
}
