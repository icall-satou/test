<?php

namespace App\Models\iPAX_DBReference;

use App\Models\iPAX_DBReference\Base;

class M_ClientCode extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    protected $fillable = [
        'id',
        'client_id',
        'client_code',
        'client_code_name',
        'csv_upload_delete_term_day',
        'created_at',
        'updated_at',
    ];

    private $cleaning_server_id;

    public function __construct($cleaning_server_id = 1, array $attributes = [])
    {
        $this->cleaning_server_id = $cleaning_server_id;
        parent::__construct($attributes, $this->cleaning_server_id);

        $this->table      = 'm_client_code';
        $this->primaryKey = 'id';
    }

}
