<?php

namespace App\Http\Middleware;

use Closure;

use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class IpPermission
{
    protected $M_Client_repository;
    protected $user;

    public function __construct(
        M_ClientRepositoryInterface $M_Client_repository
    )
    {
        $this->M_Client_repository = $M_Client_repository;
    }

    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $user->ip = $request->ip();

        // ログイン情報から顧客情報を取得し、閲覧IP制限がONになっているか確認
        if ($request->ip() !== config('const.SYSTEMADMIN_IP') && $this->M_Client_repository->getClient($client_id)->admin_ip_limit) {
            // アクセスIPがDBに登録されているかチェック
            $registered_ip_list = $this->M_Client_repository->getAllowIp($client_id);
            if ($registered_ip_list->whereIn('ip_address',$request->ip())->isEmpty()) {
                // 登録されていなかった場合はログイン画面にリダイレクト
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors(['ログインできませんでした。']);
            }
        }

        // 閲覧IP制限がOFF、もしくはアクセスIPがDBに登録されていた場合はルーティングの続きへ
        return $next($request);
    }
}
