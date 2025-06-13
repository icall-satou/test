<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\M_ClientCode;
use App\Models\iPAX_Client_Manage\M_Client;
use Illuminate\Support\Facades\DB;

class M_ClientCodeRepository implements M_ClientCodeRepositoryInterface
{
    const USE_FLAG = 1;     // 各商材を利用中のフラグ

    /**
     * 全ての管理コードとそのクライアントIDを取得する
     *
     * @return  array   クライアントIDと管理コードのデータ
     */
    public function getAllClientCodes()
    {
        return M_ClientCode::select('client_id', 'client_code')->get();
    }

    /**
     * 顧客IDを指定して管理コードとその名前を取得する
     *
     * @param   int     $client_id      顧客ID
     * @return  array                   管理コードと名前のデータ
     */
    public function getClientCodeData($client_id)
    {
        $query = M_ClientCode::where('client_id', '=', $client_id)
            ->orderBy('sort_order', 'asc')
            ->orderBy('client_code', 'asc');

        return $query->get();
    }

    /**
     * 第二引数に指定した商材を利用中の管理コードとその名前のみを取得する
     * $product_column_name に指定したM_ClientCodeテーブルのカラムの値が1のものだけ取得
     *
     * @param   int     $client_id          顧客ID
     * @param   string  $product_column     M_ClientCodeの商材利用状況データを格納しているカラム名
     * @return  array                       管理コードと名前のデータ
     */
    public function getClientCodeDataOnToContractStatus($client_id, $product_column)
    {
        $query = M_ClientCode::where('client_id', '=', $client_id)
            ->where($product_column, '=', self::USE_FLAG)
            ->orderBy('sort_order', 'asc')
            ->orderBy('client_code', 'asc');

        return $query->get();
    }

    /**
     * 顧客IDを指定して管理コードプルダウンデータを生成する
     *
     * @param   int     $client_id          顧客ID
     * @param   string  $product_column     管理コード毎に商材の契約を管理している場合は指定してください。
     *                                      M_ClientCodeの各商材契約フラグを管理しているカラム名を入れてください。
     * @return  array                       管理コードプルダウンデータ
     */
    public static function makeClientCodeSel($client_id, $product_column = null)
    {
        $instance = new self(); // staticメソッド内でインスタンスメソッドを使用するため

        if ($product_column) {
            $client_code_data = $instance->getClientCodeDataOnToContractStatus($client_id, $product_column);
        } else {
            $client_code_data = $instance->getClientCodeData($client_id);
        }

        $client_code_data_sel = [];     // 管理コードのプルダウンデータ格納用配列
        foreach ($client_code_data as $value) {
            $client_code_data_sel[$value["client_code"]] = $value["client_code"] . "(" . $value["client_code_name"] . ")";
        }

        return $client_code_data_sel;
    }

    /**
     * 管理コードのデータを一括更新 & 顧客の画面遷移時の管理コード維持フラグを更新する
     *
     * @param   int     $client_id          顧客ID
     * @param   array   $data               管理コード名の配列
     * @param   bool    $keep_screen_client_code 画面遷移時の管理コード維持フラグ
     * @return  bool                       更新に成功したかどうか
     */
    public function updateClientCode($client_id, $data, $keep_screen_client_code)
    {
        if (empty($data)) {
            return false;
        }

        try {
            DB::beginTransaction();

            foreach ($data as $value) {
                $query = M_ClientCode::where('client_id', $client_id)
                    ->where('client_code', $value["client_code"]);

                $query->update(['client_code_name' => $value["client_code_name"]]);
                $query->update(['sort_order' => $value["sort_order"]]);
            }

            $client = M_Client::where('client_id', $client_id);
            $client->update(['keep_screen_client_code' => $keep_screen_client_code ?? false]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }

        return true;
    }

    /**
     * 管理コードを指定してAWSクリーニングを使用するかどうかのフラグを取得する
     *
     * @param   string     $cclient_code      管理コード
     * @return  string     AWSクリーニングを使用するかどうかのフラグ
     */
    public function getClientCodeUseAwsCleaning($client_code)
    {
        return M_ClientCode::select('use_awscleaning')->where('client_code', '=', $client_code)->first()->use_awscleaning;
    }

    /**
     * 指定された管理コードの顧客情報を取得する
     * @param  int     $client_id      顧客ID
     * @param  string     $client_code      管理コード
     * @return object     M_ClientCodeのCollection
     */
    public function getClientCode($client_id, $client_code)
    {
        $query = M_ClientCode::where('client_code', '=', $client_code)->where('client_id', '=', $client_id);

        return $query->first();
    }

    /**
     * 管理コードを指定して、「バウンスデータ検索」画面の削除権限を取得する
     * AuthServiceProviderで使用
     * @param int $client_id 顧客ID
     * @param string $client_code 管理コード
     * @return bool バウンスデータ検索画面の削除権限
     */
    public static function getDeletePermission($client_id, $client_code)
    {
        // 初期設定として削除権限をfalseにセット
        $delete_permission = false;

        $use_delete_bounce = M_ClientCode::where('client_code', $client_code)
            ->where('client_id', $client_id)
            ->first();

        $delete_permission = (bool) $use_delete_bounce->use_delete_bounce;

        // 最終的な削除権限を返却
        return $delete_permission;
    }
}
