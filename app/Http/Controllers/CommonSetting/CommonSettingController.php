<?php

namespace App\Http\Controllers\CommonSetting;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommonSetting\CommonSettingRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommonSettingController extends Controller
{
    protected $M_ClientCode_repository;
    protected $M_Client_repository;

    public function __construct(M_ClientCodeRepositoryInterface $M_ClientCode_repository, M_ClientRepositoryInterface $M_Client_repository)
    {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->M_Client_repository = $M_Client_repository;
    }

    /**
     * アクセス時の処理
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        // client_idに紐づく顧客コードデータを取得
        $client_data = $this->M_Client_repository->getClientCodeList($client_id);
        $keep_screen_client_code = $client_data->keep_screen_client_code ?? false;
        $client_code_data = $client_data->client_code ?? [];

        return view('common_setting.index', compact('client_code_data', 'keep_screen_client_code'));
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
        $keep_screen_client_code = $request->keep_screen_client_code ?? false;   // 画面遷移時の管理コード維持フラグ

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
        $result = $this->M_ClientCode_repository->updateClientCode($client_id, $update_data, $keep_screen_client_code);
        if (!$result) {
            return redirect()->route('common_setting.index')->withErrors(['errors' => $error_message]);
        }

        return redirect()->route('common_setting.index')->with('message', $message);
    }
}
