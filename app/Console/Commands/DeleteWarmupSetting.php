<?php

namespace App\Console\Commands;

use App\Repositories\iPAX_OTHER\D_OptPlusRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupSettingRepositoryInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DeleteWarmupSetting extends Command
{
    // コマンドの名前
    protected $signature = 'command:DeleteWarmupSetting';
    // コマンドの説明
    protected $description = '全ての管理コードの中で、[iPAX_Other].[dbo].[D_OptPlus] の ServerName に含まれないウォームアップ設定を削除する';

    protected $client_code_repository;
    protected $warmup_setting_repository;
    protected $opt_plus_repository;

    const DEV_CLIENT_CODE = 'ic';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(
        M_ClientCodeRepositoryInterface $client_code_repository,
        D_WarmupSettingRepositoryInterface $warmup_setting_repository,
        D_OptPlusRepositoryInterface $opt_plus_repository
    ) {
        try {
            // 全クライアントの管理コードを取得
            $client_codes = $client_code_repository->getAllClientCodes();

            foreach ($client_codes as $client_code_data) {
                $client_id = $client_code_data->client_id;
                $client_code = $client_code_data->client_code;

                // 開発用管理コードの場合はスキップ
                if ($client_code === self::DEV_CLIENT_CODE) {
                    continue;
                }

                // ServerNameが指定した管理コードで始まるレコードが存在するかチェック
                $exists = $opt_plus_repository->existsWithClientCodePrefix($client_code);

                // ServerNameに管理コードが含まれない場合、該当のウォームアップ設定を削除
                if (!$exists) {
                    try {
                        // client_idとclient_codeに一致するウォームアップ設定を検索
                        $warmup_settings = $warmup_setting_repository->getWarmupSettingDataBySearchFormForDataTable(
                            0,
                            [
                                'client_id' => $client_id,
                                'client_code' => $client_code,
                            ]
                        );

                        // ページネーションオブジェクトの場合はitems()でコレクションを取得
                        if (method_exists($warmup_settings, 'items')) {
                            $warmup_settings = $warmup_settings->items();
                        }

                        foreach ($warmup_settings as $setting) {
                            // ウォームアップ設定を削除
                            $warmup_setting_repository->delete($setting->id);
                            Log::info("deleted: " . $setting->id . " client_id: " . $setting->client_id . " client_code: " . $setting->client_code);
                        }
                    } catch (\Exception $e) {
                        Log::error("ウォームアップ設定削除エラー: " . $e->getMessage());
                    }
                }
            }

            return 0;
        } catch (\Exception $e) {
            $this->error('処理中にエラーが発生しました: ' . $e->getMessage());
            Log::error('DeleteWarmupSetting エラー: ' . $e->getMessage());
            return 1;
        }
    }
}
