<?php

namespace App\Http\Controllers\SpoolCheck;

use App\Http\Controllers\Controller;

use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\opt_Api\OptSpoolRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpoolCheckController extends Controller
{

    private $M_ClientCode_repository;
    private $OptSpool_repository;

    public function __construct(
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        OptSpoolRepositoryInterface $OptSpool_repository
    ) {
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->OptSpool_repository = $OptSpool_repository;
    }

    /**
     * スプール確認画面
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $client_id = Auth::user()->client_id; // 顧客ID
        $client_code = $request->client_code; // 顧客コード
        $carrier_list = config('const.CARRIER_LIST'); // キャリア一覧

        // 管理コード一覧データを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id, config('const.USE_OPTPLUS_COLUMN_NAME'));

        // ミドルウェアでエラーが発生した場合
        // 管理コードチェック・MongoDB接続設定のエラー
        if (session()->has('fatal_error')) {
            return view('spool_check.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('display_data', $carrier_list)
                ->with('all_total_data', 0)
                ->with('lock_carrier', '')
                ->with('client_code', $client_code)
                ->with('client_code_data_sel', $client_code_data_sel);
        }

        // 送信メールコマンドカウント
        $spool_data = $this->OptSpool_repository->getSendmailcmdCarrierCount($client_code);
        if (!is_array($spool_data)) {
            // apiリクエストに失敗した場合
            return view('spool_check.index')
                ->withErrors(['errors' => '情報の取得に失敗しました。'])
                ->with('display_data', $carrier_list)
                ->with('all_total_data', 0)
                ->with('lock_carrier', '')
                ->with('client_code', $client_code)
                ->with('client_code_data_sel', $client_code_data_sel);
        }

        // 削除中ロックファイル存在チェック
        $delete_lock_file_carrier = $this->OptSpool_repository->checkDeleteLockFile($client_code);

        if (!isset($delete_lock_file_carrier)) {
            // 削除中ロックファイルが取得できない場合は、削除中のトーストを表示しない
            $lock_carrier = '';
        } elseif (in_array($delete_lock_file_carrier, array_merge($carrier_list, ['all']))) {
            // 削除中ロックファイルが存在する場合は、削除中のトーストを表示
            $lock_carrier = $delete_lock_file_carrier;
        } else {
            // 削除中ロックファイルが存在しない場合は、削除中のトーストを表示しない
            $lock_carrier = '';

            if (session('lock_file_created_' . $client_code)) {
                // ロックファイルが作成された場合は、メッセージを表示
                session()->forget('lock_file_created_' . $client_code);
                session()->flash('message', '削除が完了しました。');
            }
        }

        // 合計の項目を追加
        $display_data = $carrier_list;
        $all_total_data = array_sum($spool_data) ?? 0; //件数の合計

        if ($request->ajax()) {
            // jsからのリクエストの場合は、スプールデータを返す
            return response()->json([
                'spool_data' => $spool_data,
                'all_total_data' => $all_total_data
            ]);
        }

        return view('spool_check.index', compact(
            'client_code',
            'client_code_data_sel',
            'spool_data',
            'lock_carrier',
            'display_data',
            'all_total_data'
        ));
    }

    /**
     * スプール削除モーダル表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalDelete(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $client_code = $request->client_code;
        $carrier = $request->carrier;
        $spool_count = $request->spool_count;

        return view('spool_check.modal_delete', compact(
            'client_code',
            'carrier',
            'spool_count'
        ));
    }

    /**
     * OPT+のsendmailcmdとspoolから、指定のキャリアのデータを削除するロックファイルを作成
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(Request $request)
    {
        $client_code = $request->client_code ?? '';
        $carrier = $request->carrier ?? '';

        $carrier_list = config('const.CARRIER_LIST');
        $carrier_list[] = 'all';

        if (!in_array($carrier, $carrier_list)) {
            // キャリアがリストにない場合はエラー
            return redirect()->route('spool_check.index', ['client_code' => $client_code])->withErrors(['errors' => '削除に失敗しました']);
        }

        // スプール削除ロックファイル作成
        $delete_result = $this->OptSpool_repository->deleteSendmailcmdSpool($client_code, $carrier);

        if ($delete_result) {
            // セッションにロックファイルが作成されたことを保存
            session(['lock_file_created_' . $client_code => true]);
            return redirect()->route('spool_check.index', ['client_code' => $client_code]);
        } else {
            return redirect()->route('spool_check.index', ['client_code' => $client_code])->withErrors(['errors' => '削除に失敗しました']);
        }
    }

    /**
     * jsからのロックファイル存在チェック
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function lockCheck(Request $request)
    {
        $client_code = $request->client_code ?? '';
        $lock_carrier = $this->OptSpool_repository->checkDeleteLockFile($client_code);

        // ロックファイルが存在するかどうかを返す
        return response()->json(['lock_exists' => $lock_carrier !== null && $lock_carrier !== '']);
    }
}
