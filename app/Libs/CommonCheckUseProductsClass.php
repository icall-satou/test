<?php
// ------------------------------------------------------
// 商材契約状況確認クラス
// ------------------------------------------------------

namespace App\Libs;

use Illuminate\Support\Facades\Auth;
use App\Models\iPAX_Client_Manage\M_Client;
use App\Models\iPAX_Client_Manage\M_ClientCode;

class CommonCheckUseProductsClass
{
    const USE_PRODUCTS_FLAG = 1;        // 該当の商材を利用している場合のフラグ
    const NOT_USE_PRODUCTS_FLAG = 0;    // 該当の商材を利用していない場合のフラグ


    /**
     * 特定の商材の利用状況を取得する処理
     * 「顧客ID」ごとに利用状況を管理している商材の場合に使用してください
     *
     * @param   [int]       $client_id              顧客ID
     * @param   [string]    $products_column        利用状況を確認したい商材カラム名
     * @return  [int]       $usage_status           利用状況（0:利用していない、1:利用中）
     */
    public static function checkProductsUsage($client_id, $products_column)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $usage_status = self::NOT_USE_PRODUCTS_FLAG;  // 商材利用状況(0:利用していない、1:利用中)
        $query = M_Client::select($products_column);
        $query->where('client_id', '=', $client_id);
        $result = $query->first();

        if ($result) {
            $usage_status = $result->$products_column;
        }
        return (int) $usage_status;
    }


    /**
     * 特定の商材の利用状況を取得する処理
     * 「顧客コード」ごとに利用状況を管理している商材の場合に使用してください
     *
     * @param   [int]       $client_id          顧客ID
     * @param   [string]    $products_column    利用状況を確認したい商材カラム名
     * @return  [int]       $usage_status       利用状況（0:利用していない、1:利用中）
     */
    public static function checkProductUsageByClientCode($client_id, $products_column)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $usage_status = self::NOT_USE_PRODUCTS_FLAG;  // 商材利用状況(0:利用していない、1:利用中)
        $query = M_ClientCode::select('client_code');
        $query->where('client_id', '=', $client_id);
        $query->where($products_column, '=', self::USE_PRODUCTS_FLAG);
        $result = $query->first();

        if ($result) {
            // 指定した商材を利用中の顧客コードが1つでも存在していれば利用中に設定
            $usage_status = self::USE_PRODUCTS_FLAG;
        }
        return $usage_status;
    }


    /**
     * 「顧客コード」ごとに利用できる商材を確認する処理
     * 引数に入れた顧客コードが指定の商材を利用できるかを確認する
     *
     * @param   int          $client_id          顧客ID
     * @param   string       $client_code        確認する顧客コード
     * @param   string       $products_column    利用状況を確認したい商材カラム名
     * @return  bool         $usage_status       利用状況（true:利用できる、false:利用できない）
     */
    public static function checkUseProductsByClientCode($client_id, $client_code, $products_column): bool
    {
        if (empty($client_code)) {
            return false; // client_codeが空の場合は、falseを返す
        }

        $query = M_ClientCode::where('client_id', $client_id)
            ->where('client_code', $client_code)
            ->first([$products_column]);

        return $query ? (bool) $query->$products_column : false;
    }
}
