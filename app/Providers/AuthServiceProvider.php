<?php

namespace App\Providers;

use App\Http\Controllers\CommonSetting\CommonSettingController;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use App\Libs\CommonCheckUseProductsClass;
use App\Models\iPAX_Client_Manage\D_ClientRole;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepository;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientRoleRepository;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepository;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientPageCheckRepository;
use App\Repositories\iPAX_Client_Manage\Client\D_AccountPageRoleRepository;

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

    const TRUE = '1';                   // 該当フラグが立っている場合
    const NOT_USE_PRODUCTS_FLAG = 0;    // 該当の商材を利用していない場合のフラグ
    const ROLE_VIEW_FLAG = 1;           // 情報表示権限以上を持っている場合のフラグ
    const ROLE_ADD_UPDETE_FLAG = 2;     // 追加/更新権限以上を持っている場合のフラグ
    const ROLE_DELETE_FLAG = 3;         // 削除権限を持っている場合のフラグ

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // カスタムユーザープロバイダーを設定
        // ログインのpasswordをチェックするためにオーバーライドしたCustomUserProviderを使用
        Auth::provider('eloquent', function ($app, array $config) {
            return new CustomUserProvider($config['model']);
        });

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
            return $usage_status == self::TRUE;
        });

        // Opt+の利用状況
        Gate::define("usage_opt", function ($user) {
            $client_id = $user->client_id;
            $usage_status = CommonCheckUseProductsClass::checkProductUsageByClientCode($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));
            return $usage_status == self::TRUE;
        });

        // 「バウンスデータ検索」画面の削除権限
        Gate::define("delete_bounce", function ($user, $client_code) {
            $client_id = $user->client_id;
            // Opt+の利用状況を確認
            $opt_delete = Gate::allows('auth_delete', 'OPT');

            if ($opt_delete) {
                // Opt+を利用している場合、削除権限をチェック
                return M_ClientCodeRepository::getDeletePermission($client_id, $client_code);
            }

            // Opt+を利用していない場合、削除権限を否定
            return false;
        });

        // CLEAN+の利用状況
        Gate::define("usage_cleanplus", function ($user) {
            $client_id = $user->client_id;
            $usage_status = CommonCheckUseProductsClass::checkProductUsageByClientCode($client_id, config('const.USE_CLEANPLUS_COLUMN_NAME'));
            return $usage_status == self::TRUE;
        });

        //「ロール管理」メニューの表示制御,管理者に許可
        Gate::define("role_auth", function ($user) {
            $id = $user->id;
            $role = D_ClientAccountRepository::getClientRole($id);
            return $role == config('const.ROLE_LIST.ROLE_ADMIN');
        });

        //一般ユーザー以上に許可
        Gate::define('user_higher', function ($user) {
            $id = $user->id;
            $role = D_ClientRoleRepository::getClientRole($id);
            return $role == config('const.ROLE_LIST.ROLE_USER');
        });

        //利用中の商材が少なくとも一つはある顧客に許可
        Gate::define('usage_product', function ($user) {
            $client_id = $user->client_id;
            $usage_check_status = CommonCheckUseProductsClass::checkProductsUsage($client_id, config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME'));
            $usage_opt_status = CommonCheckUseProductsClass::checkProductUsageByClientCode($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));
            $usage_clean_status = CommonCheckUseProductsClass::checkProductUsageByClientCode($client_id, config('const.USE_CLEANPLUS_COLUMN_NAME'));
            $usage_check = ($usage_check_status == self::TRUE);
            $usage_opt = ($usage_opt_status == self::TRUE);
            $usage_clean = ($usage_clean_status == self::TRUE);
            return $usage_check || $usage_opt || $usage_clean;
        });

        //情報表示、追加/更新、削除権限のある顧客に許可
        Gate::define('auth_view', function ($user, $product) {
            $id = $user->id;
            $role = D_ClientRoleRepository::getClientRole($id);
            if (!$role) {
                // データが存在しなければfalseを返す
                return false;
            }
            if ($product == 'CHECK' && $role->client_role_check != null) {
                // CHECK+のページ表示時かつ、権限があれば許可
                return $role->client_role_check >= self::ROLE_VIEW_FLAG;
            } elseif ($product == 'OPT' && $role->client_role_opt != null) {
                // OPT+のページ表示時かつ、権限があれば許可
                return $role->client_role_opt >= self::ROLE_VIEW_FLAG;
            } elseif ($product == 'CLEAN' && $role->client_role_clean != null) {
                // CLEAN+のページ表示時かつ、権限があれば許可
                return $role->client_role_clean >= self::ROLE_VIEW_FLAG;
            } elseif ($product == 'OTHER' && $role->client_role_other != null) {
                // その他の権限があれば許可
                return $role->client_role_other >= self::ROLE_VIEW_FLAG;
            }
            return false;
        });

        //追加/更新権限と削除権限のある顧客に許可
        Gate::define('auth_additional_update', function ($user, $product, $page_name = null) {
            // @canで呼び出された場合、第3引数が無視されるため注意
            $id = $user->id;
            $client_id = $user->client_id;
            $role = D_ClientRoleRepository::getClientRole($id);

            if ($page_name) {
                // ページ別ロールを利用する場合
                $client_page_check = D_ClientPageCheckRepository::getByClientId($client_id);
                if ($client_page_check) {
                    // 下記`OPT+`の文字列はいずれ定数化する
                    $product_id = config('const.OPT+'); // 商材IDを取得
                    $client_page_check_flag_column = config('const.CLIENT_PAGE_CHECK_FLAG_COLUMN_LIST')[$product_id]; // フラグカラム名を取得

                    if (($client_page_check->$client_page_check_flag_column ?? false) === self::TRUE) {
                        // 顧客別ページロールチェックが有効な場合
                        $account_page_role = D_AccountPageRoleRepository::getAccountPageRole($id, $page_name, 'auth_add_update');
                        if (($account_page_role->role_flag ?? false) === self::TRUE) {
                            return true;
                        } else {
                            // 顧客別ページロールチェックが有効で、ページ別ロールフラグが無効の場合
                            return false;
                        }
                    }
                }
            }

            // 全商材ロール設定
            if (!$role) {
                // データが存在しなければfalseを返す
                return false;
            }
            if ($product == 'CHECK' && $role->client_role_check != null) {
                // CHECK+のページ表示時かつ、追加/更新権限以上があれば許可
                return $role->client_role_check >= self::ROLE_ADD_UPDETE_FLAG;
            } elseif ($product == 'OPT' && $role->client_role_opt != null) {
                // OPT+のページ表示時かつ、追加/更新権限以上があれば許可
                return $role->client_role_opt >= self::ROLE_ADD_UPDETE_FLAG;
            } elseif ($product == 'CLEAN' && $role->client_role_clean != null) {
                // CLEAN+のページ表示時かつ、追加/更新権限以上があれば許可
                return $role->client_role_clean >= self::ROLE_ADD_UPDETE_FLAG;
            } elseif ($product == 'OTHER' && $role->client_role_other != null) {
                // その他の権限が追加/更新権限以上あれば許可
                return $role->client_role_other >= self::ROLE_ADD_UPDETE_FLAG;
            }

            return false;
        });

        //削除権限のある顧客に許可
        Gate::define('auth_delete', function ($user, $product) {
            $id = $user->id;
            $role = D_ClientRoleRepository::getClientRole($id);
            if (!$role) {
                // データが存在しなければfalseを返す
                return false;
            }
            if ($product == 'CHECK' && $role->client_role_check != null) {
                // CHECK+のページ表示時かつ、削除権限があれば許可
                return $role->client_role_check == self::ROLE_DELETE_FLAG;
            } elseif ($product == 'OPT' && $role->client_role_opt != null) {
                // OPT+のページ表示時かつ、削除権限があれば許可
                return $role->client_role_opt == self::ROLE_DELETE_FLAG;
            } elseif ($product == 'CLEAN' && $role->client_role_clean != null) {
                // CLEAN+のページ表示時かつ、削除権限があれば許可
                return $role->client_role_clean == self::ROLE_DELETE_FLAG;
            } elseif ($product == 'OTHER' && $role->client_role_other != null) {
                // その他の権限が削除権限であれば許可
                return $role->client_role_other == self::ROLE_DELETE_FLAG;
            }
            return false;
        });

        //情報表示権限がなく、伏字フラグ「wildcard_flag」が1 「wildcard_count」が1以上の場合
        Gate::define('auth_view_wildcard', function ($user) {
            $id = $user->id;
            $role = D_ClientRoleRepository::getClientRole($id);
            if (!$role) {
                // データが存在しなければfalseを返す
                return false;
            }

            if ($role->wildcard_flag === self::TRUE && $role->wildcard_count > 0) {
                return true;
            }
            return false;
        });

        // MAIL+の利用状況
        Gate::define('usage_mailplus', function ($user) {
            $client_id = $user->client_id;
            $usage_status = CommonCheckUseProductsClass::checkProductsUsage($client_id, config('const.USE_MAILPLUS_COLUMN_NAME'));
            return $usage_status === (int) self::TRUE;
        });

        // ウォームアップ画面表示権限
        Gate::define('usage_warmup', function ($user) {
            // usage_optとmanage_authの両方の権限が必要
            return Gate::allows('usage_opt') && Gate::allows('manage_auth');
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
}
