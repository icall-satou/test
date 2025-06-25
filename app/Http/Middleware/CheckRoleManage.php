<?php
namespace App\http\Middleware;

use Closure;

use Illuminate\Support\Facades\Auth;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepository;

class CheckRoleManage
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $id = $user->id;
        $role = D_ClientAccountRepository::getClientRole($id);

        // ログイン中の顧客の権限があるか確認
        if($role != config('const.ROLE_LIST.ROLE_ADMIN')){
            //一般ユーザーの場合、エラー画面にリダイレクト
            return abort(403);
        }
        // 管理者だった場合は、ルーティングの続きへ
        return $next($request);
    }
}