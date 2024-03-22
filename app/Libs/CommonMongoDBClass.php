<?php
// ------------------------------------------------------
// MongoDBで使用する共通クラス
// ------------------------------------------------------

namespace App\Libs;

use Illuminate\Support\Facades\Auth;
use App\Models\iPAX_Client_Manage\M_Client;
use App\Models\iPAX_Client_Manage\M_ClientCode;

class MongoDBProductsClass
{

    /**
     * DBの接続チェック処理
     *
     * @param   string $db_connection_name  接続するDB接続設定
     * @return  void
     */
    public static function checkDbConnectionSetting($db_connection_name)
    {
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        if (empty(config('database.connections.' . $db_connection_name))) {
            // 接続設定が無い場合はエラー画面にリダイレクト
            abort(403);
        }
    }
}
