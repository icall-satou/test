<?php

namespace App\Http\Controllers\CsvCleaning;

use App\Http\Controllers\Controller;
use App\Http\Requests\CsvCleaning\CsvCleaning;
use App\Providers\RouteServiceProvider;
use App\Repositories\iPAX_DBReference\D_UploadCsvFileRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
//use App\Providers\SftpServiceProvider;

//use Illuminate\Http\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CsvCleaningController extends Controller
{
    // クラス定数
    // 出力データ項目
    const OUTPUTDATA_TYPE_ALL_DATA = 1;             // 出力データ項目(インポート時データあり)
    const OUTPUTDATA_TYPE_ONLY_MAILADDRESS = 2;     // 出力データ項目(メールアドレスのみ)

    // [CSV一覧]ボタン押下動作
    const ACTION_TYPE_DLKEYRESEND = 1;              // ボタン押下動作(DL key再配送)
    const ACTION_TYPE_CSVDOWNLOAD = 2;              // ボタン押下動作(CSV DL)
    const ACTION_TYPE_OTHERCSVDOWNLOAD = 3;         // ボタン押下動作(その他CSV DL)
    const ACTION_TYPE_CANCEL = 4;                   // ボタン押下動作(キャンセル)

    // CSVクリーニング画面の一覧の「その他CSV出力」の出力内容を指定させるラジオボタンの選択肢
    const OTHERCSV_DOWNLOAD_TYPE_ALLDATA = 1;       // 全データの結果CSV
    const OTHERCSV_DOWNLOAD_TYPE_RCPT = 2;          // RCPT550 CSV
    const OTHERCSV_DOWNLOAD_TYPE_ERRORDATA = 3;     // DATA550 CSV

    protected $M_ClientCodeRepository;
    protected $M_ClientRepository;
    protected $D_UploadCsvFileRepository;

    public function __construct(
        D_UploadCsvFileRepositoryInterface $D_UploadCsvFileRepository
        , M_ClientRepositoryInterface $M_ClientRepository
        , M_ClientCodeRepositoryInterface $M_ClientCodeRepository
    )
    {
        $this->D_UploadCsvFileRepository = $D_UploadCsvFileRepository;
        $this->M_ClientRepository = $M_ClientRepository;
        $this->M_ClientCodeRepository = $M_ClientCodeRepository;
    }

    /**
     * GETの処理（アクセス時、一覧CSVの何らかのボタンを押下時）
     *
     * @param CsvCleaning $request   CSVクリーニングフォームの入力値
     * @return void
     */
    public function index(CsvCleaning $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        // [CSVインポート時]出力データ項目
        $outputdata_item_type_value = self::OUTPUTDATA_TYPE_ALL_DATA;
        $othercsv_download_type_value = self::OTHERCSV_DOWNLOAD_TYPE_ALLDATA;

        //var_dump(readlink(storage_path().config('const.csv_cleaning.CLEANING_CSV_STORAGE_DIRECTRY').config('const.csv_cleaning.CLEANING_CSV_SYMBOLICLINK_DIRECTRY')."/20230111201848_20221207_test2.csv"));
        $mailaddress_column = $request->mailaddress_column;

        // 表示データを取得
        $upload_csv_show_data = $this->getUploadCsvShowData($client_id);

        return view('csv_cleaning.index', compact(
            'upload_csv_show_data',
            'mailaddress_column',
            'outputdata_item_type_value',
            'othercsv_download_type_value'
        ));
    }

    /**
     * POSTの処理（設定保存時）
     *
     * @param CsvCleaning $request   CSVクリーニングフォームからのリクエスト値
     * @return void
     */
    public function upload(CsvCleaning $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $mailaddress_column = $request->mailaddress_column;
        // [CSVインポート時]出力データ項目
        $outputdata_item_type_value = self::OUTPUTDATA_TYPE_ALL_DATA;
        // CSVクリーニング画面の一覧の「その他CSV出力」の出力内容を指定させるラジオボタンの選択肢
        $othercsv_download_type_value = self::OTHERCSV_DOWNLOAD_TYPE_ALLDATA;
        // [CSV一覧]ボタン押下動作
        $action_no = intval($request->action_no);
        $filepath = config('const.csv_cleaning.CLEANING_CSV_STORAGE_DIRECTRY');

        // 一覧CSVの何らかのボタンを押下された場合
        // [CSV DL]ボタンを押下された場合
        if ($action_no == config('const.csv_cleaning.ACTION_TYPE_CSVDOWNLOAD')) {
            // CSVファイル名を取得
            $upload_csv_data = $this->D_UploadCsvFileRepository->getTargetUploadCsvCleaning($request->log_id);
            //$filename = "original_20230113163711_20221207_test2.csv";
            $filename = $upload_csv_data['csvfile_savename'];
            $filename = config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_ORIGINAL_DIRECTRY')."_".$filename;

            $filepath = $filepath."/".config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_ORIGINAL_DIRECTRY');
            $mimetype = Storage::disk('public')->mimeType($filepath."/".$filename);
            $headers = [['Content-Type' => $mimetype]];
            return Storage::disk('public')->download($filepath."/".$filename, $filename, $headers);
        } elseif ($action_no == config('const.csv_cleaning.ACTION_TYPE_OTHERCSVDOWNLOAD')) {
            // CSVファイル名を取得
            $upload_csv_data = $this->D_UploadCsvFileRepository->getTargetUploadCsvCleaning($request->log_id);
            $filename = $upload_csv_data['csvfile_savename'];
            // 選択された「その他CSV出力」のラジオボタンの値
            $othercsv_download_type_selvalue = intval($request->set_othercsv_download_type);

            // 「全データの結果CSV」のDLを選択した場合
            if ($othercsv_download_type_selvalue === self::OTHERCSV_DOWNLOAD_TYPE_ALLDATA) {
                $filepath = $filepath."/".config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_BASE_DIRECTRY');

                $mimetype = "text/csv";
                $mimetype = Storage::disk('public')->mimeType($filepath."/".$filename);
                $headers = [['Content-Type' => $mimetype]];

                return Storage::disk('public')->download($filepath."/".$filename, $filename, $headers);
            // 「RCPT550 CSV」のDLを選択した場合
            } elseif ($othercsv_download_type_selvalue === self::OTHERCSV_DOWNLOAD_TYPE_RCPT) {
                $filepath = $filepath."/".config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_RCPTERROR_DIRECTRY');
                $filename = config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_RCPTERROR_DIRECTRY')."_".$filename;

                $mimetype = Storage::disk('public')->mimeType($filepath."/".$filename);
                $headers = [['Content-Type' => $mimetype]];

                return Storage::disk('public')->download($filepath."/".$filename, $filename, $headers);
            // 「DATA550 CSV」のDLを選択した場合
            } else {
                $filepath = $filepath."/".config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_DATAERROR_DIRECTRY');
                $filename = config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_DATAERROR_DIRECTRY')."_".$filename;

                $mimetype = Storage::disk('public')->mimeType($filepath."/".$filename);
                $headers = [['Content-Type' => $mimetype]];

                return Storage::disk('public')->download($filepath."/".$filename, $filename, $headers);
            }
        } else {
            //$cleaning_csv_strage_path = config('const.csv_cleaning.CLEANING_CSV_STORAGE_DIRECTRY').'/'.config('const.csv_cleaning.CLEANING_CSV_UPLOAD_DIRECTRY');
            //ファイルチェック
            $request->validate([
                'csvfile_upload' => 'required'
            ]);
            $client_code = $this->M_ClientRepository->getClientCodeList($client_id)->pluck('client_code')->toArray();
            // CSVをアップロードする顧客の利用するクリーニングサーバーIDを取得しサーバー情報をセット
            $client_info = $this->M_ClientRepository->getClient($client_id);
            $cleaning_server_name = 'cleaning_sftp'.$client_info->cleaning_server_id;

            $file = $request->file("csvfile_upload");
            // アップロードされたファイル名を取得し、重複にならないように年月日を頭に付加
            $file_name = $file->getClientOriginalName();
            $file_savename = $client_code[0]."_".Carbon::now()->format('YmdHis')."_".$file_name;
            //$file->storeAs($cleaning_csv_strage_path, $file_name);
            if (!is_null($file_savename)) {
                //CSVクリーニングファイルのアップロード
                $path = Storage::disk($cleaning_server_name)->putFileAs(config('const.csv_cleaning.CLEANING_CSV_UPLOAD_DIRECTRY')."/".$client_code[0], $file, $file_savename);

                //CSVクリーニングファイルのデータ登録
                $csv_insertdata['client_id'] = $client_id;
                $csv_insertdata['client_code'] = $client_code[0];
                $csv_insertdata['csvfile_name'] = $file_name;
                $csv_insertdata['csvfile_savename'] = $file_savename;
                $csv_insertdata['fromaddress'] = str_replace("\n", "," ,$request->from_address);
                $csv_insertdata['mailaddress_column'] = $request->mailaddress_column;
                $csv_insertdata['resultnotice_address'] = str_replace("\n", ",", $request->resultnotice_address);
                $csv_insertdata['outputdata_item_type'] = $request->outputdata_item_type;

                $this->D_UploadCsvFileRepository->insertUploadCsvCleaning($csv_insertdata);
            }
        }
        // 表示データを取得
        $upload_csv_show_data = $this->getUploadCsvShowData($client_id);

        return view('csv_cleaning.index', compact(
            'upload_csv_show_data',
            'mailaddress_column',
            'outputdata_item_type_value',
            'othercsv_download_type_value'
        ));
    }

    /**
     * CSVクリーニング一覧データの取得
     *
     * @param   string  $client_id              顧客ID
     * @return          $upload_csv_show_data   CSVクリーニング一覧データ
     */
    public function getUploadCsvShowData($client_id)
    {
        $where_param = [];

        $upload_csv_data = $this->D_UploadCsvFileRepository->getLatestUploadCsvCleaningSearchForm($client_id, config('const.csv_cleaning.LIST_LIMIT_CNT'), $where_param);

        $upload_csv_show_data = [];
        $cnt = 0;
        foreach ($upload_csv_data as $value) {
            $upload_csv_show_data[$cnt]["log_id"] = $value['log_id'];
            $upload_csv_show_data[$cnt]["client_id"] = $value['client_id'];
            $upload_csv_show_data[$cnt]["csvfile_name"] = $value['csvfile_name'];
            $upload_csv_show_data[$cnt]["data_count"] = $value['data_count'];
            $upload_csv_show_data[$cnt]["complate_count"] = $value['complate_count'];
            $upload_csv_show_data[$cnt]["status"] = config("const.csv_cleaning.STATUS_LIST.".$value['status']);
            $upload_csv_show_data[$cnt]["status_value"] = $value['status'];
            $upload_csv_show_data[$cnt]["cancel"] = $value['cancel'];
            $upload_csv_show_data[$cnt]["created_at"] = $value['created_at'];
            $upload_csv_show_data[$cnt]["complate_date"] = $value['complate_date'];
            $cnt++;
        }
        return $upload_csv_show_data;

    }

}
