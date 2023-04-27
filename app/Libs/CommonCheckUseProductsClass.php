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
        return $usage_status;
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
     * 顧客の商材契約状況に応じて、表示するTOP画面を返す処理
     * 契約中の商材で、左メニューの一番上に表示されている商材ページがTOPになります
     *
     * @param   [int]       $client_id          顧客ID
     * @return  [string]    $set_top_page_name  TOPページ名
     */
    public static function setTopPageProduct($client_id)
    {
        // 各商材の契約状況（true：契約中, false：未契約（デフォルト値））
        // iPAX管理画面で扱う商材が増えた場合、configに設定した商材契約管理カラムを追加してください
        // 左メニューの並び順通りに、商材契約カラムを下記配列にセットしてください
        $check_use_products = [
            config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME') => false,
            config('const.USE_OPTPLUS_COLUMN_NAME') => false,
            config('const.USE_CLEANPLUS_COLUMN_NAME') => false
        ];

        $set_top_page_product = "";     // TOP画面に表示する商材名
        $set_top_page_name = "";        // TOP画面に表示する商材ページ

        $user = Auth::user();
        if ($user->ipchk() == config('const.SYSTEMADMIN_IP')) {
            // アイコールIPの場合、CHECK+の画面をTOPに表示
            $set_top_page_product = config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME');
        } else {
            // 顧客の商材契約状況データを取得
            $query = M_Client::select();
            $query->leftJoin('M_ClientCode', function ($join) {
                $join->on('M_Client.client_id', '=', 'M_ClientCode.client_id');
            });
            $query->where('M_Client.client_id', '=', $client_id);
            $result = $query->get();

            // 各商材の契約状況を確認
            foreach ($result as $value) {
                foreach ($check_use_products as $product_column_name => $use_flag) {
                    if ($value[$product_column_name] == self::USE_PRODUCTS_FLAG) {
                        // 契約中のフラグを立てる
                        $check_use_products[$product_column_name] = true;
                    }
                }
            }

            // 左メニューの表示順に商材の契約状況を確認
            foreach ($check_use_products as $product_column_name => $use_flag) {
                if ($use_flag === true) {
                    // 契約中の商材が見つかったら、その商材ページをTOP画面に表示する
                    $set_top_page_product = $product_column_name;
                    break;
                }
            }
        }

        // ページ名に変換
        $set_top_page_name = config('const.TOP_PAGE')[$set_top_page_product];

        return $set_top_page_name;
    }
}
