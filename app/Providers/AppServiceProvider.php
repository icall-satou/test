<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\CheckComposer;
use App\Http\View\Composers\OptComposer;
use App\Http\View\Composers\CleanComposer;
use App\Http\View\Composers\OtherComposer;
use JeroenNoten\LaravelAdminLte\AdminLte; // AdminLTEのクラスをインポート

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Announcement\D_AnnouncementRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Announcement\D_AnnouncementRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Announcement\D_EmergencyAnnouncementRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Announcement\D_EmergencyAnnouncementRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Announcement\D_ClientAnnouncementRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Announcement\D_ClientAnnouncementRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\M_ClientRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_OTHER\D_OptPlusRepositoryInterface::class,
            \App\Repositories\iPAX_OTHER\D_OptPlusRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_SettingRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_SettingRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_SettingMailRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_SettingMailRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountAddMailAddressRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountAddMailAddressRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface::class,
            \App\Repositories\iPAX_SELECT\L_ReplaceDomainRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_SELECT\L_CheckmailSendRepositoryInterface::class,
            \App\Repositories\iPAX_SELECT\L_CheckmailSendRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepositoryInterface::class,
            \App\Repositories\iPAX_SELECT\L_TotalMailByTimeRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_SELECT\L_TotalMailDailyRepositoryInterface::class,
            \App\Repositories\iPAX_SELECT\L_TotalMailDailyRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\UsersRepositoryInterface::class,
            \App\Repositories\filter\UsersRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\NormalSendCountRepositoryInterface::class,
            \App\Repositories\filter\NormalSendCountRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\SesSendCountRepositoryInterface::class,
            \App\Repositories\filter\SesSendCountRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\SesCarrierPermanentBouncesRepositoryInterface::class,
            \App\Repositories\filter\SesCarrierPermanentBouncesRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\SendCountRepositoryInterface::class,
            \App\Repositories\filter\SendCountRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\BounceUsersRepositoryInterface::class,
            \App\Repositories\filter\BounceUsersRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\ComplaintUsersRepositoryInterface::class,
            \App\Repositories\filter\ComplaintUsersRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\OptSettingRepositoryInterface::class,
            \App\Repositories\filter\OptSettingRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\TransferSendSettingRepositoryInterface::class,
            \App\Repositories\filter\TransferSendSettingRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\OptSettingSesDomainRepositoryInterface::class,
            \App\Repositories\filter\OptSettingSesDomainRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\OptSettingSesDomainListRepositoryInterface::class,
            \App\Repositories\filter\OptSettingSesDomainListRepository::class
        );
        $this->app->bind(
            \App\Repositories\opt_Api\OptSpoolRepositoryInterface::class,
            \App\Repositories\opt_Api\OptSpoolRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\WarmupQueueRepositoryInterface::class,
            \App\Repositories\filter\WarmupQueueRepository::class
        );
        $this->app->bind(
            \App\Repositories\filter\WarmupSettingRepositoryInterface::class,
            \App\Repositories\filter\WarmupSettingRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_DBReference\D_UploadCsvFileRepositoryInterface::class,
            \App\Repositories\iPAX_DBReference\D_UploadCsvFileRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_DBReference\DBReference_M_ClientCodeRepositoryInterface::class,
            \App\Repositories\iPAX_DBReference\DBReference_M_ClientCodeRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\FromDomainGroup\D_FromDomainGroupRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\FromDomainGroup\D_FromDomainGroupRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientRoleRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientRoleRepository::class,
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepository::class,
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientPageCheckRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientPageCheckRepository::class,
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_AccountPageRoleRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_AccountPageRoleRepository::class,
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientAllowIPRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientAllowIPRepository::class,
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientNotificationStatusRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_ClientNotificationStatusRepository::class,
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Client\D_VariousDocumentRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\D_VariousDocumentRepository::class,
        );
        $this->app->bind(
            \App\Repositories\filter\SesStatisticsRepositoryInterface::class,
            \App\Repositories\filter\SesStatisticsRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupAddressGroupRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupAddressGroupRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupAddressRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupAddressRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupMailContentGroupRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupMailContentGroupRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupScheduleGroupRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupScheduleGroupRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupScheduleDetailRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupScheduleDetailRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupSettingRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupSettingRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(AdminLte $adminlte)
    {
        // ページネーションのデフォルト設定をbootstrapに変更
        Paginator::useBootstrap();

        // ビューのコンポーザーを登録
        // bladeに渡す変数をコンポーザーで設定
        View::composer(['receive_check.index', 'from_domain_group_manage.index'], CheckComposer::class);
        View::composer(['receive_opt.index', 'search_bounce.index', 'search_complaint.index'], OptComposer::class);
        View::composer(['csv_cleaning.index'], CleanComposer::class);
        //View::composer([], OtherComposer::class);

        // adminlteのオリジナルのビューをカスタムビューに差し替え
        View::composer('adminlte::partials.navbar.navbar', function ($view) use ($adminlte) {
            $view->setPath(resource_path('views/custom_adminlte/navbar.blade.php'));
            $view->with('adminlte', $adminlte); // 必要なデータを注入
        });
        View::composer('adminlte::partials.navbar.menu-item-dropdown-user-menu', function ($view) use ($adminlte) {
            $view->setPath(resource_path('views/custom_adminlte/menu-item-dropdown-user-menu.blade.php'));
            $view->with('adminlte', $adminlte); // 必要なデータを注入
        });
    }
}
