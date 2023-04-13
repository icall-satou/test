<?php

namespace App\Http\Controllers\TopPage;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Libs\CommonCheckUseProductsClass;

class TopPageController extends Controller
{
    /**
     * iPAX管理画面アクセス時の処理
     * 顧客の商材契約状況に応じてTOP画面を設定します
     * 契約中の商材で、左メニューの一番上に表示されている商材ページがTOPになります
     *
     * @return void
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;  // 顧客ID

        // 顧客の商材契約状況に応じて表示するTOPページを取得
        $top_page = CommonCheckUseProductsClass::setTopPageProduct($client_id);

        // TOPページを表示
        return redirect()->route($top_page.'.index');
    }
}
