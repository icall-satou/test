<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\iPAX_Client_Manage\M_Client;
use App\Models\iPAX_Client_Manage\M_ClientCode;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    const USE_CHECKMAIL_ADMIN = "use_checkmail_admin";  // 「Check+」の商材利用状況管理カラム
    const USE_OPTPLUS = "use_optplus";                  // 「オプトプラス」の商材利用状況管理カラム
    const USE_CLEANPLUS = "use_cleanplus";              // 「CLEAN+」の商材利用状況管理カラム
    const USE_PRODUCTS_FLAG = 1;                        // 該当の商材を利用している場合のフラグ
    const NOT_USE_PRODUCTS_FLAG = 0;                    // 該当の商材を利用していない場合のフラグ

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // [顧客管理]メニューの表示制御
        Gate::define("manage_auth", function ($user) {
            return $this->checkIp($user);
        });

        // Check+の利用状況
        Gate::define("usage_check", function ($user) {
            if ($this->checkIp($user)) {
                return true;
            }
            $client_id = $user->client_id;
            $usage_status = $this->checkProductsUsage($client_id, self::USE_CHECKMAIL_ADMIN);
            return $usage_status == self::USE_PRODUCTS_FLAG;
        });

        // Opt+の利用状況
        Gate::define("usage_opt", function ($user) {
            $client_id = $user->client_id;
            $usage_status = $this->checkProductUsageByClientCode($client_id, self::USE_OPTPLUS);
            return $usage_status == self::USE_PRODUCTS_FLAG;
        });

        // CLEAN+の利用状況
        Gate::define("usage_cleanplus", function ($user) {
            $client_id = $user->client_id;
            $usage_status = $this->checkProductUsageByClientCode($client_id, self::USE_CLEANPLUS);
            return $usage_status == self::USE_PRODUCTS_FLAG;
        });
    }

    /**
     * 特定の商材の利用状況を取得する処理
     *
     * @param   [int]       $client_id              顧客ID
     * @param   [string]    $products_column        利用状況を確認したい商材カラム名
     * @return  [int]       $usage_status           利用状況（0:利用していない、1:利用中）
     */
    private function checkProductsUsage($client_id, $products_column)
    {
        $usage_status = self::NOT_USE_PRODUCTS_FLAG;  // 商材利用状況(0:利用していない、1:利用中)
        $query = M_Client::select($products_column);
        $query->where('client_id', '=', $client_id);
        $result = $query->first();

        if ($result) {
            $usage_status = $result->$products_column;
        }
        return $usage_status;
    }

    /**
     * 特定の商材の利用状況を取得する処理
     * 顧客コードごとに利用状況を管理している商材の場合に使用してください。
     *
     * @param   [int]       $client_id          顧客ID
     * @param   [string]    $products_column    利用状況を確認したい商材カラム名
     * @return  [int]       $usage_status       利用状況（0:利用していない、1:利用中）
     */
    private function checkProductUsageByClientCode($client_id, $products_column)
    {
        $usage_status = self::NOT_USE_PRODUCTS_FLAG;  // 商材利用状況(0:利用していない、1:利用中)
        $query = M_ClientCode::select('client_code');
        $query->where('client_id', '=', $client_id);
        $query->where($products_column, '=', self::USE_PRODUCTS_FLAG);
        $result = $query->first();

        if ($result) {
            // 指定した商材を利用中の顧客コードが1つでも存在していれば利用中に設定
            $usage_status = self::USE_PRODUCTS_FLAG;
        }
        return $usage_status;
    }

    /**
     * ログイン中のアカウントがアイコールIPかどうか確認する処理
     *
     * @param   object $user    ログイン中のユーザー情報
     * @return  bool            true：アイコールIP、 false：アイコールIP以外
     */
    private function checkIp($user)
    {
        $ip = $user->ipchk();
        return $ip == config('const.SYSTEMADMIN_IP');
    }
}
