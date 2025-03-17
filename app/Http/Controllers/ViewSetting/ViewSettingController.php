<?php

namespace App\Http\Controllers\ViewSetting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Models\iPAX_Client_Manage\M_Client;
use App\Models\iPAX_Client_Manage\M_ClientCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ViewSetting\ViewSettingRequest;
use App\Services\OptMailplusReplaceService;

class ViewSettingController extends Controller
{
    protected $M_Client_repository;

    public function __construct(M_ClientRepositoryInterface $M_Client)
    {
        $this->M_Client_repository = $M_Client;
    }

    /**
     * 閲覧設定画面
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $client_id = Auth::user()->client_id;

        $client_data = (object)[]; // 空のオブジェクトを作成
        $client_data = $this->M_Client_repository->getClientInfo($client_id);

        return view(
            'view_setting.index',
            compact(
                'client_data',
            )
        );
    }

    /**
     * 閲覧設定画面の更新
     * @param ViewSettingRequest $request
     * @return \Illuminate\View\View
     */
    public function update(ViewSettingRequest $request)
    {
        $client_id = Auth::user()->client_id;

        // 顧客ごとの設定
        $client_data = $request->input('client_data', []);

        // 管理コードごとの設定
        $client_code_data = $request->input('client_code_data', []);

        // 顧客情報を更新
        // 管理コード情報を更新
        $result = $this->updateClientAndCodes($client_id, $client_data, $client_code_data);

        if (!$result) {
            return redirect()->route('view_setting.index')->withErrors(['errors' => '更新に失敗しました。']);
        }

        app(OptMailplusReplaceService::class)->replace();

        return redirect()->route('view_setting.index')->with('message', '閲覧設定を更新しました。');
    }

    /**
     * 顧客情報と管理コード情報を更新する
     *
     * @param  int      $client_id        顧客ID
     * @param  array    $client_data       顧客情報の更新データ
     * @param  array    $client_code_data   管理コード情報の更新データ
     * @return bool                       更新が成功したかどうか
     */
    public function updateClientAndCodes($client_id, $client_data, $client_code_data)
    {
        try {
            if (empty($client_data) || empty($client_code_data)) {
                // 空の場合は更新失敗
                throw new \Exception();
            }

            DB::beginTransaction();

            // 顧客情報の更新
            // boolean型に変換
            $client_format = array_map(function ($value) {
                return (bool)$value;
            }, $client_data);

            M_Client::where('client_id', $client_id)->update($client_format);

            // 管理コード情報の更新
            foreach ($client_code_data as $client_code => $values) {
                // boolean型に変換
                $client_code_format = array_map(function ($value) {
                    return (bool)$value;
                }, $values);

                M_ClientCode::where('client_id', $client_id)->where('client_code', $client_code)->update($client_code_format);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }
}
