<?php

namespace App\Models\iPAX_Client_Manage;

use App\Models\iPAX_Client_Manage\Base;

class M_Client extends Base
{
    protected $table;       //テーブル名
    protected $primaryKey;  //PRIMARYキー
    protected $fillable = [
        "client_id",
        "client_name",
        'client_name_short',
        'ce_name',
        'sales_name',
        'product_used',
        'client_contact_info',
        'client_memo',
        'client_status',
        'use_select',
        'use_next',
        'use_sonic',
        'use_sms',
        'use_central',
        'use_balancer',
        'use_redirect',
        'use_boost',
        'use_optout',
        'admin_ip_limit',
        'use_cleanplus',
        'opt_ng_word_check_flag',
        'opt_ng_word_check_term_day',
        'change_mailplus',
        'keep_screen_client_code'
    ];

    // 自動設定されるタイムスタンプカラムの有無
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'M_Client';
        $this->primaryKey = 'client_id';
    }

    /**
     * 閲覧IP情報を取得
     * @return 閲覧IP
     */
    public function allow_ip()
    {
        //[client_id]を条件にリレーション
        return $this->hasMany("App\Models\iPAX_Client_Manage\D_ClientAllowIP", "client_id");
    }

    /**
     * 顧客コードを取得
     * @return 顧客コード
     */
    public function client_code()
    {
        //[client_id]を条件にリレーション
        return $this->hasMany("App\Models\iPAX_Client_Manage\M_ClientCode", "client_id");
    }

    // D_ClientAccountとのリレーション (1対多)
    public function clientAccount()
    {
        return $this->hasMany(
            "App\Models\iPAX_Client_Manage\D_ClientAccount",
            "client_id"
        );
    }

    // D_ClientPageCheckとのリレーション (1対多)
    public function clientPageCheck()
    {
        return $this->hasMany(
            "App\Models\iPAX_Client_Manage\D_ClientPageCheck",
            "client_id",
            "client_id"
        );
    }
}
