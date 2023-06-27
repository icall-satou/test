<?php

namespace App\Http\Controllers\CommonSetting;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommonSetting\CommonSettingRequest;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\iPAX_Client_Manage\D_ClientRole;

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

        // 各顧客別権限データを取得
        $client_name = $user->name;
        $client_data = D_ClientRole::where([
            ['client_name','=',$client_name],
            ['product_name','=','OTHER']
        ])->first();

        return view('common_setting.index', compact('client_code_data','client_data'));
    }

    /**
     * 「設定」ボタン押下時に、顧客コード名を更新する処理
     */
    public function update(CommonSettingRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $client_code_array = [];          // 顧客コード格納用配列
        $client_code_name_array = [];     // 顧客コード名格納用配列
        $update_data = [];                // 更新データ格納用配列
        $message = "設定が完了しました。";  // 更新時メッセージ

        // フォームに入力した値を取得
        $client_code_array = $request->client_code;             // 顧客コード
        $client_code_name_array = $request->client_code_name;   // 顧客コード名

        // 更新データを整理
        foreach ($client_code_array as $client_code) {
            if (isset($client_code_name_array[$client_code])) {
                $client_code_name = $client_code_name_array[$client_code];
                $update_data[] = array(
                    "client_id" => $client_id
                    , "client_code" => $client_code
                    , "client_code_name" => $client_code_name
                );
            }
        }

        // フォームに入力された内容でデータを更新
        $db_connection_name = config('database.ipax_client_manage');
        DB::connection($db_connection_name)->beginTransaction();
        try {
            $this->M_ClientCode_repository->updateClientCodeName($update_data);
            DB::connection($db_connection_name)->commit();
        } catch (\Exception $e) {
            DB::connection($db_connection_name)->rollback();
        }

        return redirect()->route('common_setting.index')->with('message', $message);
    }
}
