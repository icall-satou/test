<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ログイン認証
Route::group(['middleware' => 'auth'], function () {
    // 閲覧IPでのアクセス制限
    Route::group(['middleware' => 'ip_permission', 'namespace' => 'App\Http\Controllers'], function () {
        // TOP・HOME画面の表示
        Route::group(['page_name' => 'home'], function () {
            Route::get('/', 'TopPage\TopPageController@index')->name('dashboard.index');
            Route::get('/home', 'TopPage\TopPageController@index')->name('dashboard.index');

            // 緊急お知らせ
            Route::post('/emergency-announcement/store', 'TopPage\EmergencyAnnouncementController@store')->name('emergency_announcement.store');
            Route::get('/emergency-announcement/{id}', 'TopPage\EmergencyAnnouncementController@index')->name('emergency_announcement.index');
            Route::patch('/emergency-announcement/update/{id}', 'TopPage\EmergencyAnnouncementController@update')->name('emergency_announcement.update');
            Route::delete('/emergency-announcement/delete/{id}', 'TopPage\EmergencyAnnouncementController@delete')->name('emergency_announcement.delete');

            // 顧客お知らせ
            Route::post('/client-announcement/store', 'TopPage\ClientAnnouncementController@store')->name('client_announcement.store');
            Route::get('/client-announcement/{id}', 'TopPage\ClientAnnouncementController@index')->name('client_announcement.index');
            Route::patch('/client-announcement/update/{id}', 'TopPage\ClientAnnouncementController@update')->name('client_announcement.update');
            Route::delete('/client-announcement/delete/{id}', 'TopPage\ClientAnnouncementController@delete')->name('client_announcement.delete');

            // 全体お知らせ
            Route::post('/announcement/store', 'TopPage\AnnouncementController@store')->name('announcement.store');
            Route::get('/announcement/{id}', 'TopPage\AnnouncementController@index')->name('announcement.index');
            Route::patch('/announcement/update/{id}', 'TopPage\AnnouncementController@update')->name('announcement.update');
            Route::delete('/announcement/delete/{id}', 'TopPage\AnnouncementController@delete')->name('announcement.delete');
        });

        // 以下、Check+利用中の顧客に表示する画面
        Route::middleware('check_use_checkmail_admin')->group(function () {
            // 「着弾メール確認」画面
            Route::group(['page_name' => 'receive_check'], function () {
                Route::get('/receive_check', 'ReceiveCheck\IndexController@index')->name('receive_check.index');
                Route::post('/receive_check', 'ReceiveCheck\IndexController@index')->name('receive_check.index');
                Route::get('/receive_check/detail/{log_id}/{type}', 'ReceiveCheck\DetailController@index')->name('receive_check.detail');
                // ajaxでデータを取得
                Route::post('/receive_check/data', 'ReceiveCheck\IndexController@data')->name('receive_check.data');
            });

            // 「着弾集計」画面
            Route::group(['page_name' => 'receive_total'], function () {
                Route::get('/receive_total', 'ReceiveTotal\TotalController@index')->name('receive_total.index');
                Route::get('/receive_total/{client_code}/{search_type}/{search_date}', 'ReceiveTotal\TotalController@index')->name('receive_total.index');
                Route::post('/receive_total', 'ReceiveTotal\TotalController@index')->name('receive_total.index');
            });

            // 「Check+設定」画面
            Route::group(['page_name' => 'setting'], function () {
                Route::get('/setting', 'Setting\SettingController@index')->name('setting.index');
                Route::post('/setting', 'Setting\SettingController@saveSetting')->name('setting.index');

                // 「FROMドメイングループ管理」
                Route::get('/from_domain_group_manage', 'FromDomainGroupManage\IndexController@index')->name('from_domain_group_manage.index');
                Route::get('/from_domain_group_manage/edit', 'FromDomainGroupManage\IndexController@index')->name('from_domain_group_manage.edit');
                Route::post('/from_domain_group_manage/regist', 'FromDomainGroupManage\IndexController@regist')->name('from_domain_group_manage.regist');
                Route::post('/from_domain_group_manage/update', 'FromDomainGroupManage\IndexController@update')->name('from_domain_group_manage.update');
                Route::post('/from_domain_group_manage/delete', 'FromDomainGroupManage\IndexController@delete')->name('from_domain_group_manage.delete');
            });
        });


        // 以下、Opt+利用中の顧客に表示する画面
        Route::middleware('check_mongodb_setting')->group(function () {
            // 「オプトデータ管理」画面
            Route::group(['page_name' => 'receive_opt'], function () {
                Route::get('/receive_opt', 'ReceiveOpt\IndexOptController@index')->name('receive_opt.index');
                //Route::get('/receive_opt/{client_code}', 'ReceiveOpt\IndexOptController@index')->name('receive_opt.index');
                Route::post('/receive_opt', 'ReceiveOpt\IndexOptController@index')->name('receive_opt.index');
                Route::get('/receive_opt/opt_delete/{client_code}/{user_id}', 'ReceiveOpt\OptDeleteController@index')->name('receive_opt.opt_delete');
                Route::post('/receive_opt/opt_delete/{client_code}/{user_id}', 'ReceiveOpt\OptDeleteController@index')->name('receive_opt.opt_delete');
                Route::post('/receive_opt/opt_delete/delete/{client_code}/{user_id}', 'ReceiveOpt\OptDeleteController@delete')->name('receive_opt.opt_delete.delete');
                // ajaxでデータを取得
                Route::post('/receive_opt/data', 'ReceiveOpt\IndexOptController@data')->name('receive_opt.data');
            });

            // 「配信集計」画面
            Route::group(['page_name' => 'receive_total_opt'], function () {
                Route::get('/receive_total_opt', 'ReceiveTotalOpt\TotalOptController@index')->name('receive_total_opt.index');
                //Route::get('/receive_total_opt/{client_code}', 'ReceiveTotalOpt\TotalOptController@index')->name('receive_total_opt.index');
                Route::get('/receive_total_opt/{client_code}/{search_type}/{search_date}', 'ReceiveTotalOpt\TotalOptController@index')->name('receive_total_opt.index');
                Route::post('/receive_total_opt', 'ReceiveTotalOpt\TotalOptController@index')->name('receive_total_opt.index');
            });

            // 「エラー登録アドレス検索」画面
            Route::group(['page_name' => 'search_bounce'], function () {
                Route::get('/search_bounce', 'SearchBounce\SearchBounceController@index')->name('search_bounce.index');
                //Route::get('/search_bounce/{client_code}', 'SearchBounce\SearchBounceController@index')->name('search_bounce.show');
                Route::get('/search_bounce/{client_code}/{id}', 'SearchBounce\SearchBounceController@modalDelete')->name('search_bounce.modal.index');
                Route::post('/search_bounce/modal_bulk_delete/{client_code}', 'SearchBounce\SearchBounceController@modalBulkDelete')->name('search_bounce.modal_bulk.index');
                Route::post('/search_bounce', 'SearchBounce\SearchBounceController@index')->name('search_bounce.index');
                Route::delete('/search_bounce/{client_code}', 'SearchBounce\SearchBounceController@delete')->name('search_bounce.delete');
                Route::delete('/search_bounce{client_code}', 'SearchBounce\SearchBounceController@bulkDelete')->name('search_bounce.bulk_delete');
                // ajaxでデータを取得
                Route::post('/search_bounce/data', 'SearchBounce\SearchBounceController@data')->name('search_bounce.data');
            });

            // 「バウンス率集計」画面
            Route::group(['page_name' => 'bounce_rate_total'], function () {
                Route::get('/bounce_rate_total', 'BounceRateTotal\BounceRateTotalController@index')->name('bounce_rate_total.index');
                Route::get('/bounce_rate_total/{client_code}/{search_type}/{search_date}', 'BounceRateTotal\BounceRateTotalController@index')->name('bounce_rate_total.index');
                Route::post('/bounce_rate_total', 'BounceRateTotal\BounceRateTotalController@index')->name('bounce_rate_total.index');
                // アイコールIPのみアクセス可
                Route::middleware('check_adminip')->group(function () {
                    Route::post('/bounce_rate_total/transfer/stop', 'BounceRateTotal\BounceRateTotalController@stopTransfer')->name('bounce_rate_total.stop_transfer');
                });
            });

            // 「苦情アドレス検索」画面
            Route::group(['page_name' => 'search_complaint'], function () {
                Route::get('/search_complaint', 'SearchComplaint\SearchComplaintController@index')->name('search_complaint.index');
                Route::get('/search_complaint/{client_code}/{id}', 'SearchComplaint\SearchComplaintController@modalDelete')->name('search_complaint.modal.index');
                Route::post('/search_complaint/modal_bulk_delete/{client_code}', 'SearchComplaint\SearchComplaintController@modalBulkDelete')->name('search_complaint.modal_bulk.index');
                Route::post('/search_complaint', 'SearchComplaint\SearchComplaintController@index')->name('search_complaint.index');
                Route::delete('/search_complaint/{client_code}', 'SearchComplaint\SearchComplaintController@delete')->name('search_complaint.delete');
                Route::delete('/search_complaint/bulk_delete/{client_code}', 'SearchComplaint\SearchComplaintController@bulkDelete')->name('search_complaint.bulk_delete');
                // ajaxでデータを取得
                Route::post('/search_complaint/data', 'SearchComplaint\SearchComplaintController@data')->name('search_complaint.data');
            });

            // 「spool」画面
            Route::group(['page_name' => 'spool_check'], function () {
                Route::get('/spool_check', 'SpoolCheck\SpoolCheckController@index')->name('spool_check.index');
                Route::get('/spool_check/{client_code}', 'SpoolCheck\SpoolCheckController@index')->name('spool_check.index');
                Route::get('/spool_check/{client_code}/{carrier}/{spool_count}', 'SpoolCheck\SpoolCheckController@modalDelete')->name('spool_check_modal.index');
                Route::delete('/spool_check/{client_code}/{carrier}', 'SpoolCheck\SpoolCheckController@delete')->name('spool_check.delete');
                Route::get('/spool_check/lock_check/{client_code}', 'SpoolCheck\SpoolCheckController@lockCheck')->name('spool_check.lock_check');
            });

            // 「Opt+設定」画面
            Route::group(['page_name' => 'setting_opt'], function () {
                Route::get('/setting_opt', 'SettingOpt\SettingOptController@index')->name('setting_opt.index');
                //Route::get('/setting_opt/{client_code}', 'SettingOpt\SettingOptController@index')->name('setting_opt.index');
                Route::post('/setting_opt', 'SettingOpt\SettingOptController@update')->name('setting_opt.index');

                // FROMドメイン一覧
                Route::get('/setting_opt/domain_list/{instance}', 'FromDomainListOpt\FromDomainListOptController@index')->name('setting_opt.domain_list');
                Route::post('/setting_opt/domain_list_copy', 'FromDomainListOpt\FromDomainListOptController@copyDomain')->name('setting_opt.domain_list_copy');
            });
        });

        // 以下、CLEAN+利用中の顧客に表示する画面
        Route::middleware('check_use_cleanplus_admin')->group(function () {
            // 「CSVクリーニング」画面
            Route::group(['page_name' => 'csv_cleaning'], function () {
                Route::get('/csv_cleaning', 'CsvCleaning\CsvCleaningController@index')->name('csv_cleaning.index');
                Route::get('/csv_cleaning/spf_copy/{spf_info}', 'CsvCleaning\CsvCleaningController@modalSpfCopy')->name('csv_cleaning.modal_spf_copy'); //SPF情報コピー完了通知 モーダルで表示
                Route::post('/csv_cleaning', 'CsvCleaning\CsvCleaningController@upload')->name('csv_cleaning.index');
                Route::post('/csv_cleaning_control', 'CsvCleaning\CsvCleaningProcessController@index');
                // ajaxでデータを取得
                Route::post('/csv_cleaning/data', 'CsvCleaning\CsvCleaningController@data')->name('csv_cleaning.data');
            });
        });

        // 以下、大項目「その他」
        // 「共通設定」画面
        Route::get('/common_setting', 'CommonSetting\CommonSettingController@index')->name('common_setting.index');
        Route::post('/common_setting/update', 'CommonSetting\CommonSettingController@update')->name('common_setting.update');

        // 「各種資料」画面
        Route::get('/various_document', 'VariousDocument\VariousDocumentController@index')->name('various_document.index');
        Route::get('/various_document/view/{file_name}', 'VariousDocument\VariousDocumentController@viewDocument')->name('various_document.view');
        Route::middleware('check_adminip')->group(function () {
            // 全ての操作はアイコールIPからのアクセスのみ
            Route::get('/various_document/modal_store', 'VariousDocument\VariousDocumentController@modalStore')->name('various_document.modal_store');
            Route::get('/various_document/modal_edit/{id}', 'VariousDocument\VariousDocumentController@modalEdit')->name('various_document.modal_edit');
            Route::get('/various_document/modal_delete/{id}', 'VariousDocument\VariousDocumentController@modalDelete')->name('various_document.modal_delete');
            Route::post('/various_document/store', 'VariousDocument\VariousDocumentController@store')->name('various_document.store');
            Route::post('/various_document/sort_update', 'VariousDocument\VariousDocumentController@sortUpdate')->name('various_document.sort_update'); // 並び順の更新
            Route::post('/various_document/edit', 'VariousDocument\VariousDocumentController@edit')->name('various_document.edit');
            Route::delete('/various_document/delete', 'VariousDocument\VariousDocumentController@delete')->name('various_document.delete');
        });

        // 以下、管理者の権限IDを持っている顧客に表示する画面
        Route::middleware('check_role_manage')->group(function () {
            // 「ロール管理」画面
            Route::get('/role_manage', 'RoleManage\RoleManageController@index')->name('role_manage.index');
            Route::post('/role_manage', 'RoleManage\RoleManageController@update')->name('role_manage.index');
            Route::get('/role_manage/page_setting', 'RoleManage\RoleManageController@pageSetting')->name('role_manage.page_setting');
            Route::post('/role_manage/page_setting', 'RoleManage\RoleManageController@pageSettingUpdate')->name('role_manage.page_setting_update');
        });

        // 「IPアドレス管理」画面
        Route::get('/ip_address_management', 'IpAddressManagement\IpAddressManagementController@index')->name('ip_address_management.index');
        Route::post('/ip_address_management', 'IpAddressManagement\IpAddressManagementController@index')->name('ip_address_management.index');
        Route::post('/ip_address_management/insert', 'IpAddressManagement\IpAddressManagementController@insert')->name('ip_address_management.insert'); // 登録
        Route::post('/ip_address_management/update', 'IpAddressManagement\IpAddressManagementController@update')->name('ip_address_management.update'); // 更新
        Route::post('/ip_address_management/delete', 'IpAddressManagement\IpAddressManagementController@delete')->name('ip_address_management.delete'); // 削除

        // アイコール管理
        // アイコールIPのみアクセス可
        Route::middleware('check_adminip')->group(function () {
            // 「顧客管理」画面
            Route::get('/client_manage', 'ClientManage\ClientManageController@index')->name('client_manage.index');
            Route::get('/client_manage/login/{account_id}', 'ClientManage\ClientManageController@login')->name('client_manage.login');
            Route::get('/client_manage/IPlogin/{account_id}', 'ClientManage\ClientManageController@IPlogin')->name('client_manage.IPlogin');
            Route::get('/client_manage/view_Setting/{account_id}', 'ClientManage\ClientManageController@viewSettingLogin')->name('client_manage.view_Setting');

            // 「アカウント管理」画面
            Route::get('/account_manage', 'AccountManage\AccountManageController@index')->name('account_manage.index');
            Route::get('/account_manage/update/{account_id}/{select_client_id}', 'AccountManage\AccountManageController@modalUpdate')->name('account_manage.modal_index');
            Route::post('/account_manage/store', 'AccountManage\AccountManageController@store')->name('account_manage.store');
            Route::post('/account_manage/update', 'AccountManage\AccountManageController@update')->name('account_manage.update');
            Route::get('/account_manage/delete/{account_id}/{select_client_id}', 'AccountManage\AccountManageController@modalDelete')->name('account_manage.modal_delete');
            Route::delete('/account_manage/{account_id}', 'AccountManage\AccountManageController@delete')->name('account_manage.delete');

            // 「閲覧設定」画面
            Route::get('/view_setting', 'ViewSetting\ViewSettingController@index')->name('view_setting.index');
            Route::post('/view_setting/update', 'ViewSetting\ViewSettingController@update')->name('view_setting.update');

            // 「ウォームアップ設定」画面のみ、Opt+のミドルウェアを適用
            Route::middleware('check_mongodb_setting')->group(function () {
                // 「ウォームアップ設定」画面
                Route::group(['page_name' => 'warmup_setting'], function () {
                    Route::get('/warmup_setting', 'WarmupSetting\WarmupSettingController@index')->name('warmup_setting.index');
                    Route::post('/warmup_setting/store', 'WarmupSetting\WarmupSettingController@store')->name('warmup_setting.store');
                    Route::post('/warmup_setting/check_duplicate', 'WarmupSetting\WarmupSettingController@checkDuplicate')->name('warmup_setting.check_duplicate');
                });
            });

            // 「宛先アドレスグループ設定」画面
            Route::get('/warmup_address_group', 'WarmupAddressGroup\WarmupAddressGroupController@index')->name('warmup_address_group.index');
            Route::get('/warmup_address_group/modal/{id}', 'WarmupAddressGroup\WarmupAddressGroupController@modal')->name('warmup_address_group.modal');
            Route::post('/warmup_address_group/store', 'WarmupAddressGroup\WarmupAddressGroupController@store')->name('warmup_address_group.store');
            Route::get('/warmup_address_group/edit/{id}', 'WarmupAddressGroup\WarmupAddressGroupController@index')->name('warmup_address_group.edit');
            Route::post('/warmup_address_group/update/{id}', 'WarmupAddressGroup\WarmupAddressGroupController@update')->name('warmup_address_group.update');
            Route::delete('/warmup_address_group/delete', 'WarmupAddressGroup\WarmupAddressGroupController@delete')->name('warmup_address_group.delete');

            // 「メール内容グループ設定」画面
            Route::get('/warmup_mail_group', 'WarmupMailContentGroup\WarmupMailContentGroupController@index')->name('warmup_mail_group.index');
            Route::get('/warmup_mail_group/modal/{id}', 'WarmupMailContentGroup\WarmupMailContentGroupController@modal')->name('warmup_mail_group.modal');
            Route::post('/warmup_mail_group/store', 'WarmupMailContentGroup\WarmupMailContentGroupController@store')->name('warmup_mail_group.store');
            Route::get('/warmup_mail_group/edit/{id}', 'WarmupMailContentGroup\WarmupMailContentGroupController@index')->name('warmup_mail_group.edit');
            Route::post('/warmup_mail_group/update/{id}', 'WarmupMailContentGroup\WarmupMailContentGroupController@update')->name('warmup_mail_group.update');
            Route::delete('/warmup_mail_group/delete', 'WarmupMailContentGroup\WarmupMailContentGroupController@delete')->name('warmup_mail_group.delete');

            // 「スケジュールグループ設定」画面
            Route::get('/warmup_schedule_group', 'WarmupScheduleGroup\WarmupScheduleGroupController@index')->name('warmup_schedule_group.index');
            Route::get('/warmup_schedule_group/modal/{id}', 'WarmupScheduleGroup\WarmupScheduleGroupController@modal')->name('warmup_schedule_group.modal');
            Route::post('/warmup_schedule_group/store', 'WarmupScheduleGroup\WarmupScheduleGroupController@store')->name('warmup_schedule_group.store');
            Route::get('/warmup_schedule_group/edit/{id}', 'WarmupScheduleGroup\WarmupScheduleGroupController@index')->name('warmup_schedule_group.edit');
            Route::post('/warmup_schedule_group/update/{id}', 'WarmupScheduleGroup\WarmupScheduleGroupController@update')->name('warmup_schedule_group.update');
            Route::delete('/warmup_schedule_group/delete', 'WarmupScheduleGroup\WarmupScheduleGroupController@delete')->name('warmup_schedule_group.delete');

            // 「ウォームアップ履歴」画面
            Route::get('/warmup_setting_history', 'WarmupSettingHistory\WarmupSettingHistoryController@index')->name('warmup_setting_history.index');
            Route::post('/warmup_setting_history', 'WarmupSettingHistory\WarmupSettingHistoryController@index')->name('warmup_setting_history.index');
            Route::get('/warmup_setting_history/stop/{id}', 'WarmupSettingHistory\WarmupSettingHistoryController@stop')->name('warmup_setting_history.stop');
            Route::get('/warmup_setting_history/reset/{id}', 'WarmupSettingHistory\WarmupSettingHistoryController@reset')->name('warmup_setting_history.reset');
            // ajaxでデータを取得
            Route::post('/warmup_setting_history/data', 'WarmupSettingHistory\WarmupSettingHistoryController@data')->name('warmup_setting_history.data');

            // 「通知先選択」画面
            Route::get('/notification_select/{category}/{id}', 'NotificationSelect\NotificationSelectController@index')->name('notification_select.index');
            Route::post('/notification_select/modal/content_edit', 'NotificationSelect\NotificationSelectController@modalContentEdit')->name('notification_select.content_edit_modal');

            // 「最終確認」画面
            Route::post('/notification_select/check', 'NotificationSelect\CheckNotificationSelectController@index')->name('notification_select.check');

            // 「送信処理」
            Route::post('/notification_select/send', 'NotificationSelect\SendNotificationController@send')->name('notification_select.send');

        });

        // 「アカウント情報」画面
        Route::get('/account_info/{account_id?}', 'AccountInfo\AccountInfoController@index')->name('account_info.index');
        Route::post('/account_info/update', 'AccountInfo\AccountInfoController@update')->name('account_info.update');
    });
});

// 存在しないURLは404ページにリダイレクト。
Route::fallback(function () {
    abort(404);
});

require __DIR__ . '/auth.php';
