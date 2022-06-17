<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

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
            \App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface::class,
            \App\Repositories\iPAX_Client_Manage\Client\M_ClientRepository::class
        );
        $this->app->bind(
            \App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface::class,
            \App\Repositories\iPAX_SELECT\L_ReplaceDomainRepository::class
        );

    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // ページネーションのデフォルト設定をbootstrapに変更
        Paginator::useBootstrap();
    }
}
