<?php

namespace App\Models\iPAX_OTHER;

use App\Models\iPAX_OTHER\Base;

class D_OptPlus extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    protected $fillable = [
        "OptPlusID"
        , "ServerName"
        , "ServerStatus"
        , "client_id"
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table      = 'D_OptPlus';
        $this->primaryKey = 'OptPlusID';
    }
}
