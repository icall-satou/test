<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Libs\CommonCheckUseProductsClass;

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

    const USE_PRODUCTS_FLAG = 1;        // 該当の商材を利用している場合のフラグ
    const NOT_USE_PRODUCTS_FLAG = 0;    // 該当の商材を利用していない場合のフラグ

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
            $usage_status = CommonCheckUseProductsClass::checkProductsUsage($client_id, config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME'));
            return $usage_status == self::USE_PRODUCTS_FLAG;
        });

        // Opt+の利用状況
        Gate::define("usage_opt", function ($user) {
            $client_id = $user->client_id;
            $usage_status = CommonCheckUseProductsClass::checkProductUsageByClientCode($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));
            return $usage_status == self::USE_PRODUCTS_FLAG;
        });

        // CLEAN+の利用状況
        Gate::define("usage_cleanplus", function ($user) {
            $client_id = $user->client_id;
            $usage_status = CommonCheckUseProductsClass::checkProductUsageByClientCode($client_id, config('const.USE_CLEANPLUS_COLUMN_NAME'));
            return $usage_status == self::USE_PRODUCTS_FLAG;
        });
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
