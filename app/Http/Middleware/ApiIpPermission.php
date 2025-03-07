<?php

namespace App\Http\Middleware;

use Closure;

use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Services\OptMailplusReplaceService;

class ApiIpPermission
{
    protected $M_Client_repository;

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository
    ) {
        $this->M_Client_repository = $M_Client_repository;
    }

    public function handle($request, Closure $next)
    {
        if (!isset($_SERVER['REMOTE_ADDR'])) {
            // IPアドレスを取得出来ない場合は処理終了
            return response()->json(['result' => false, 'message' => "リクエストエラー"], 500, ['Content-Type' => 'application/json'], JSON_UNESCAPED_SLASHES);
        }

        // 実行元IPから、顧客IDを取得
        $client_id = $this->getClientId($_SERVER['REMOTE_ADDR']);

        if ($client_id === 0) {
            return response()->json(['result' => false, 'message' => "許可されていないIPからの実行"], 500, ['Content-Type' => 'application/json'], JSON_UNESCAPED_SLASHES);
        }

        // OPT+ 表記を MAIL+ に切り替えるサービスを実行
        app(OptMailplusReplaceService::class)->replace($client_id);

        return $next($request);
    }

    /**
     * WAN IPから顧客IDを取得する
     *
     * @param  string $wan_ip   : WAN IP
     * @return int              : 顧客ID（0:見つからない場合）
     */
    private function getClientId(string $wan_ip): int
    {
        foreach (config('database.connections') as $database_key => $database_value) {
            if (strpos($database_key, 'filter') === false) {
                // "database.connections.filterX" のみを対象にする
                continue;
            }

            // wan_ip が登録されている顧客IDを取得する
            foreach ($database_value as $key => $value) {
                if (!isset($value['wan_ip'])) {
                    // wan_ip が設定されていない場合はスキップ
                    continue;
                }
                if (is_array($value['wan_ip']) && in_array($wan_ip, $value['wan_ip'])) {
                    // wan_ip が配列の場合と文字列の場合を考慮
                    return (int) str_replace('filter', '', $database_key);
                } elseif ($value['wan_ip'] === $wan_ip) {
                    return (int) str_replace('filter', '', $database_key);
                }
            }
        }

        return 0;
    }
}
