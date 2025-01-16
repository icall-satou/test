<?php

namespace App\Models\iPAX_DBReference;

use App\Models\iPAX_DBReference\Base;

class D_UploadCsvFile extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    protected $fillable = [
        "log_id"
        , "client_id"
        , "client_code"
        , "csvfile_name"
        , "data_count"
        , "complate_count"
        , "dl_key"
        , "status"
        , "csvfile_savename"
        , "fromaddress"
        , "mailaddress_column"
        , "resultnotice_address"
        , "outputdata_item_type"
        , "complate_date"
        , "updated_at"
        , "created_at"
        , "csvdetailinsert_flg"
        , "csvdata_duplication_allowtype"
        , "use_awscleaning"
        , "sendmail_domain_list"
        , "use_dbcleaning"
        , "dlkey_input_type"
        , "first_dl_date"
        , "is_claim_excluded"
    ];
    private $cleaning_server_id;

    public function __construct($cleaning_server_id=1, array $attributes = [])
    {
        $this->cleaning_server_id = $cleaning_server_id;
        parent::__construct($attributes, $this->cleaning_server_id);
        
        $this->table      = 'D_UploadCsvFile';
        $this->primaryKey = 'log_id';
    }

    // リレーション
    public function clientCode()
    {
        return $this->belongsTo('App\Models\iPAX_DBReference\M_ClientCode', 'client_code', 'client_code');
    }
}
