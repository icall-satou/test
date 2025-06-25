<?php

namespace App\Http\Controllers\CsvCleaning;

use App\Http\Controllers\Controller;
use App\Http\Requests\CsvCleaning\CsvCleaning;
use App\Providers\RouteServiceProvider;
use App\Repositories\iPAX_DBReference\D_UploadCsvFileRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
//use App\Providers\SftpServiceProvider;
use Illuminate\Http\Request;

//use Illuminate\Http\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

use Illuminate\Support\Facades\Log;

class CsvCleaningProcessController extends Controller
{
    // クラス定数
    // 出力データ項目
    const OUTPUTDATA_TYPE_ALL_DATA = 1;             // 出力データ項目(インポート時データあり)
    const OUTPUTDATA_TYPE_ONLY_MAILADDRESS = 2;     // 出力データ項目(メールアドレスのみ)

    // ボタン押下動作
    const ACTION_TYPE_DLKEYRESEND = 1;              // ボタン押下動作(DL key再配送)

    protected $D_UploadCsvFileRepository;
    protected $M_ClientCodeRepository;

    public function __construct(
        D_UploadCsvFileRepositoryInterface $D_UploadCsvFileRepository
        , M_ClientCodeRepositoryInterface $M_ClientCodeRepository
    )
    {
        $this->D_UploadCsvFileRepository = $D_UploadCsvFileRepository;
        $this->M_ClientCodeRepository = $M_ClientCodeRepository;
    }

    /**
     * GETの処理（アクセス時、一覧CSVの何らかのボタンを押下時）
     *
     * @param CsvCleaning $request   CSVクリーニングフォームの入力値
     * @return void
     */
    public function index(Request $request)
    {
        $check_flg = false;
        $user = Auth::user();
        //Log::debug($request);

        $client_id = $user->client_id;

        // 顧客コードからM_CinentCodeの情報を取得
        $clientcode_info = $this->M_ClientCodeRepository->getClientCode($client_id, $request->client_code);
        // 利用するクリーニングサーバーIDを取得する
        $cleaning_server_id = $clientcode_info->cleaning_server_id;

        //var_dump($request);
        // 【DLKey再配送】ボタンを押下された場合
        if ($request->action_no == config('const.csv_cleaning.ACTION_TYPE_DLKEYRESEND')) {
            try{
                $this->resendDeliveryKey($request, $cleaning_server_id);
                $check_flg = true;
            } catch (\Exception $e) {
            }
            $returnArr = [
                'check_flg' => $check_flg
            ];
        // 【CSV DL】ボタンもしくは【その他CSV DL】ボタンを押下された場合
        } elseif (intval($request->action_no) === config('const.csv_cleaning.ACTION_TYPE_CSVDOWNLOAD')) {
            $upload_csv_data = $this->D_UploadCsvFileRepository->getTargetUploadCsvCleaning($request->log_id, $cleaning_server_id);
            if ($request->input_dlkey === $upload_csv_data['dl_key']) {
                $check_flg = true;
            }
            //Log::debug($check_flg);
            $returnArr = [
                'check_flg' => $check_flg
                ,'log_id' => $request->log_id
                ,'client_code' => $request->client_code
            ];
        // 【キャンセル】ボタンを押下された場合
        } elseif (intval($request->action_no) === config('const.csv_cleaning.ACTION_TYPE_CANCEL')) {
            $update_data['cancel'] = config('const.csv_cleaning.CANCEL_YES');
            try {
                $this->D_UploadCsvFileRepository->updateUploadCsvCleaning($request->log_id, $update_data, $cleaning_server_id);
                $check_flg = true;
            } catch (\Exception $e) {
            }
            $returnArr = [
                'check_flg' => $check_flg
                ,'log_id' => $request->log_id
            ];
        // 【一時停止】ボタンが押下された場合
        } elseif (intval($request->action_no) === config('const.csv_cleaning.ACTION_TYPE_PAUSE')) {
            // 一時停止タイプを取得(0:一時停止から再開 1:再開から一時停止)
            $update_data['pause'] = intval($request->pause_type);
            try {
                $this->D_UploadCsvFileRepository->updateUploadCsvCleaning($request->log_id, $update_data, $cleaning_server_id);
                $check_flg = true;
            } catch (\Exception $e) {
            }
            $returnArr = [
                'check_flg' => $check_flg
                ,'log_id' => $request->log_id
                ,'pause_type' => $update_data['pause']
            ];
        } else {
            $returnArr = [
                'check_flg' => $check_flg
                ,'log_id' => $request->log_id
            ];
        }
        return response()->json($returnArr);
    }

    /**
     * DLKeyの再送信
     *
     * @param   object  $request                リクエストデータ
     * @param   int     $cleaning_server_id     クリーニングサーバーID
     * @return
     */
    public function resendDeliveryKey($request, $cleaning_server_id)
    {
        $dl_key = '';                                                           // DLキー
        $result_send_address = [];                                              // 再配送先アドレス
        $upload_csv_data = [];                                                  // CSVデータ

        $headers = 'From: '.config('mail.from.address')."\r\n";                 // ヘッダー
        $body = '';                                                             // 本文
        $subject = config('const.csv_cleaning.RESEND_DELIVERY_KEY_SUBJECT');    // 件名
        $envelope_from = "-f ".config('mail.from.address');                     // エンベローブFrom

        // CSVデータを取得
        $upload_csv_data = $this->D_UploadCsvFileRepository->getTargetUploadCsvCleaning($request->log_id, $cleaning_server_id);
        if (!empty($upload_csv_data)) {
            // 本文と再配送先を設定
            $dl_key = $upload_csv_data['dl_key'];
            $body = "処理ID:".$upload_csv_data['log_id']."の";
            $body .= config('const.csv_cleaning.RESEND_DELIVERY_KEY_BODY').$dl_key;
            $result_send_address = explode(',', $upload_csv_data['resultnotice_address']);
        } else {
            return;
        }

        foreach ($result_send_address as $address) {
            // 登録している結果通知先アドレス分メールを送信
            $address = str_replace(array("\r\n", "\r", "\n"), "", $address);
            mb_send_mail($address, $subject, $body, $headers, $envelope_from);
        }
    }
}
