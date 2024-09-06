<?php

namespace App\Http\Controllers\CommonSetting;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommonSetting\CommonSettingRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommonSettingController extends Controller
{
    protected $M_ClientCode_repository;

    public function __construct(M_ClientCodeRepositoryInterface $M_ClientCode_repository)
    {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
    }

    /**
     * アクセス時の処理
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        // client_idに紐づく顧客コードデータを取得
        $client_code_data = $this->M_ClientCode_repository->getClientCodeData($client_id);

        // sort_orderの重複をチェック
        $sort_orders = $client_code_data->pluck('sort_order')->toArray();
        $unique_sort_orders = array_unique($sort_orders);

        if (count($sort_orders) !== count($unique_sort_orders)) {
            // 重複がある場合、sort_orderを再設定
            $max_order = 0;
            foreach ($client_code_data as $data) {
                if ($data->sort_order <= $max_order) {
                    // 重複または不正な値の場合、新しい値を設定
                    $data->sort_order = $max_order + 1;
                }
                $max_order = $data->sort_order;
            }
        }

        return view('common_setting.index', compact('client_code_data'));
    }

    /**
     * 「設定」ボタン押下時に、顧客コード名を更新する処理
     */
    public function update(CommonSettingRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $client_code_array = [];                // 顧客コード格納用配列
        $client_code_name_array = [];           // 顧客コード名格納用配列
        $update_data = [];                      // 更新データ格納用配列
        $message = "設定が完了しました。";        // 更新時メッセージ
        $error_message = "設定に失敗しました。";  // 更新失敗時メッセージ

        // フォームに入力した値を取得
        $client_code_array = $request->client_code;             // 顧客コード
        $client_code_name_array = $request->client_code_name;   // 顧客コード名

        // 更新データを整理
        foreach ($client_code_array as $order => $client_code) {
            if (!isset($client_code_name_array[$client_code])) {
                // client_code_name_arrayにclient_codeがない場合はエラー
                return redirect()->back()->withErrors(['errors' => $error_message]);
            }

            $client_code_name = $client_code_name_array[$client_code];

            $update_data[] = [
                "client_code" => $client_code,
                "client_code_name" => $client_code_name,
                "sort_order" => $order + 1, // 順序は1から始まるようにする
            ];
        }

        // フォームに入力された内容でデータを更新
        $result = $this->M_ClientCode_repository->updateClientCode($client_id, $update_data);
        if (!$result) {
            return redirect()->route('common_setting.index')->withErrors(['errors' => $error_message]);
        }

        return redirect()->route('common_setting.index')->with('message', $message);
    }
}
