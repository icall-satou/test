<?php

namespace App\Http\Controllers\CsvCleaning;

use App\Http\Controllers\Controller;
use App\Http\Requests\CsvCleaning\CsvCleaning;
use App\Providers\RouteServiceProvider;
use App\Repositories\iPAX_DBReference\D_UploadCsvFileRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\iPAX_DBReference\DBReference_M_ClientCodeRepositoryInterface;
//use App\Providers\SftpServiceProvider;

//use Illuminate\Http\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\iPAX_Client_Manage\D_ClientRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CsvCleaningController extends Controller
{
    // クラス定数
    // 出力データ項目
    const OUTPUTDATA_TYPE_ALL_DATA = 1;             // 出力データ項目(インポート時データあり)
    const OUTPUTDATA_TYPE_ONLY_MAILADDRESS = 2;     // 出力データ項目(メールアドレスのみ)
    // CSV重複データ削除
    const CSVDATA_DUPLICATION_ALLOW = 1;            // CSV重複データ削除(許可する)
    const CSVDATA_DUPLICATION_NOTALLOW = 2;         // CSV重複データ削除(許可しない)

    // [CSV一覧]ボタン押下動作
    const ACTION_TYPE_DLKEYRESEND = 1;              // ボタン押下動作(DL key再配送)
    const ACTION_TYPE_CSVDOWNLOAD = 2;              // ボタン押下動作(CSV DL)
    const ACTION_TYPE_OTHERCSVDOWNLOAD = 3;         // ボタン押下動作(その他CSV DL)
    const ACTION_TYPE_CANCEL = 4;                   // ボタン押下動作(キャンセル)

    // CSVクリーニング画面の一覧の「結果CSV DL」の出力内容を指定させるラジオボタンの選択肢
    const CSV_DOWNLOAD_TYPE_NORMALDATA = 1;         // RCPT 250（DB照合時：エラーデータ登録なし）
    const CSV_DOWNLOAD_TYPE_ALLDATA = 2;            // 全データの結果CSV
    const CSV_DOWNLOAD_TYPE_RCPT = 3;               // RCPT550 CSV
    const CSV_DOWNLOAD_TYPE_ERRORDATA = 4;          // DATA550 CSV

    // クリーニング方法
    const CLEANING_PROCESSTYPE_DBONLY = 1;          // クリーニング方法(DB照合のみ)
    const CLEANING_PROCESSTYPE_AWSONLY = 2;         // クリーニング方法(ステルスのみ)
    const CLEANING_PROCESSTYPE_FULL = 3;            // クリーニング方法(両方)

    protected $M_ClientCodeRepository;
    protected $M_ClientRepository;
    protected $D_UploadCsvFileRepository;
    protected $DBReference_M_ClientCodeRepository;

    public $sfp_copy_str = "";                       // SFPコピー文字列

    public $paginate = [];                            // ページネーション

    public function __construct(
        D_UploadCsvFileRepositoryInterface $D_UploadCsvFileRepository,
        M_ClientRepositoryInterface $M_ClientRepository,
        M_ClientCodeRepositoryInterface $M_ClientCodeRepository,
        DBReference_M_ClientCodeRepositoryInterface $DBReference_M_ClientCodeRepository
    ) {
        $this->D_UploadCsvFileRepository = $D_UploadCsvFileRepository;
        $this->M_ClientRepository = $M_ClientRepository;
        $this->M_ClientCodeRepository = $M_ClientCodeRepository;
        $this->DBReference_M_ClientCodeRepository = $DBReference_M_ClientCodeRepository;
        $this->sfp_copy_str = config('const.csv_cleaning.SPF_START') . ' ' . implode(' ', array_map(function ($item) {
            return 'include:' . $item;
        }, config('const.csv_cleaning.SPF_INCLUDE'))) . ' ' . config('const.csv_cleaning.SPF_END');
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

        // 入力フォームのデフォルト値
        $input_data = [
            'mailaddress_column' => $request->mailaddress_column ?? '' // メールアドレス記載列
            , 'resultnotice_address' => $request->resultnotice_address ?? '' // 結果通知先アドレス
            , 'outputdata_item_type' => $request->outputdata_item_type ?? self::OUTPUTDATA_TYPE_ALL_DATA // 出力データ項目
            , 'csvdata_duplication_allowtype' => $request->csvdata_duplication_allowtype ?? self::CSVDATA_DUPLICATION_ALLOW // CSV重複データ削除
            , 'cleaning_processtype' => $request->cleaning_processtype ?? self::CLEANING_PROCESSTYPE_FULL // クリーニング方法
            , 'dlkey_input_type' => $request->dlkey_input_type ?? config('const.csv_cleaning.DLKEY_INPUT_TYPE_ON') // DLKey入力
            , 'from_address' => $request->from_address ?? '' // Fromアドレス
            , 'is_claim_excluded' => $request->is_claim_excluded ?? config('const.csv_cleaning.IS_CLAIM_EXCLUDED_OFF') // クレームアドレス疑惑を除外
        ];
        // CSVクリーニング画面の一覧の「その他CSV出力」の出力内容を指定させるラジオボタンの選択肢(デフォルト値)
        $csv_download_type_value = self::CSV_DOWNLOAD_TYPE_NORMALDATA;
        $client_code = $request->client_code;   // 顧客コード

        //var_dump(readlink(storage_path().config('const.csv_cleaning.CLEANING_CSV_STORAGE_DIRECTRY').config('const.csv_cleaning.CLEANING_CSV_SYMBOLICLINK_DIRECTRY')."/20230111201848_20221207_test2.csv"));

        // ミドルウェアでエラーが発生した場合
        if (session()->has('fatal_error')) {
            // 一時的な対応
            abort(403);
        }

        // セッションキー
        $search_key = 'csv_cleaning_search';
        $page_num_key = 'csv_cleaning_page_num_' . $client_code; // 現状削除等の操作がないため使用していない
        $sort_column_key = 'sort_column_csv_cleaning_' . $client_code;
        $sort_order_key = 'sort_order_csv_cleaning_' . $client_code;

        if (empty($request->change_client_code)) {
            // アクセス時にセッションを削除
            $request->session()->forget($search_key);
            $request->session()->forget($page_num_key);
            $request->session()->forget($sort_column_key);
            $request->session()->forget($sort_order_key);
        }

        // 顧客コードからM_CinentCodeの情報を取得
        $clientcode_info = $this->M_ClientCodeRepository->getClientCode($client_id, $client_code);
        // AWSクリーニングを使用するかどうかのフラグを取得する
        $use_awscleaning = intval($clientcode_info->use_awscleaning);
        // 利用するクリーニングサーバーIDを取得する
        $cleaning_server_id = $clientcode_info->cleaning_server_id;
        // 「クレームアドレス疑惑を除外」項目の表示フラグを取得する
        $use_claim_list = $this->getUseClaimList($client_code);

        $request->session()->forget('csv_cleaning');

        $set_sfp_copy_str = $this->sfp_copy_str;
        $upload_flag = false;

        return view('csv_cleaning.index', compact(
            'input_data',
            'csv_download_type_value',
            'client_code',
            'use_awscleaning',
            'set_sfp_copy_str',
            'upload_flag',
            'use_claim_list'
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

        // 入力フォームのデフォルト値
        $input_data = [
            'mailaddress_column' => $request->mailaddress_column ?? '' // メールアドレス記載列
            , 'resultnotice_address' => $request->resultnotice_address ?? '' // 結果通知先アドレス
            , 'outputdata_item_type' => $request->outputdata_item_type ?? self::OUTPUTDATA_TYPE_ALL_DATA // 出力データ項目
            , 'csvdata_duplication_allowtype' => $request->csvdata_duplication_allowtype ?? self::CSVDATA_DUPLICATION_ALLOW // CSV重複データ削除
            , 'cleaning_processtype' => $request->cleaning_processtype ?? self::CLEANING_PROCESSTYPE_FULL // クリーニング方法
            , 'dlkey_input_type' => $request->dlkey_input_type ?? config('const.csv_cleaning.DLKEY_INPUT_TYPE_ON') // DLKey入力
            , 'from_address' => $request->from_address ?? '' // Fromアドレス
            , 'is_claim_excluded' => $request->is_claim_excluded ?? config('const.csv_cleaning.IS_CLAIM_EXCLUDED_OFF') // クレームアドレス疑惑を除外
        ];

        // ミドルウェアでエラーが発生した場合
        if (session()->has('fatal_error')) {
            return redirect()->back()->withErrors(['errors' => 'アップロードに失敗しました']);
        }

        // CSVクリーニング画面の一覧の「その他CSV出力」の出力内容を指定させるラジオボタンの選択肢(デフォルト値)
        $csv_download_type_value = self::CSV_DOWNLOAD_TYPE_NORMALDATA;

        // [CSV一覧]ボタン押下動作
        $action_no = intval($request->action_no);
        $filepath = config('const.csv_cleaning.CLEANING_CSV_STORAGE_DIRECTRY');
        // 顧客コード
        $client_code = $request->client_code;

        // 顧客コードからM_CinentCodeの情報を取得
        $clientcode_info = $this->M_ClientCodeRepository->getClientCode($client_id, $client_code);
        // AWSクリーニングを使用するかどうかのフラグを取得する
        $use_awscleaning = intval($clientcode_info->use_awscleaning);
        // 利用するクリーニングサーバーIDを取得する
        $cleaning_server_id = $clientcode_info->cleaning_server_id;
        // AWSクリーニングサーバーに送信する対象のドメインリストを取得する
        $sendmail_domain_list = $clientcode_info->sendmail_domain_list;

        // 一覧CSVの何らかのボタンを押下された場合
        // [結果CSV DL]ボタンを押下された場合
        if ($action_no == config('const.csv_cleaning.ACTION_TYPE_CSVDOWNLOAD')) {
            // CSVファイル名を取得
            $upload_csv_data = $this->D_UploadCsvFileRepository->getTargetUploadCsvCleaning($request->log_id, $cleaning_server_id);
            $filename = $upload_csv_data['csvfile_savename'];
            // 選択された結果CSVダウンロード種別
            $csv_download_type_selvalue = intval($request->set_csv_download_type);
            // DL初回日時
            $first_dl_date =  $upload_csv_data['first_dl_date'];

            // 結果CSVダウンロードの種別に応じてファイルパスを変更
            switch ($csv_download_type_selvalue) {
                case self::CSV_DOWNLOAD_TYPE_NORMALDATA:
                    // 「RCPT 250（DB照合時：エラーデータ登録なし)」のDLを選択した場合
                    $filename = config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_ORIGINAL_DIRECTRY') . "_" . $filename;
                    $filepath = $filepath . "/" . config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_ORIGINAL_DIRECTRY');
                    break;
                case self::CSV_DOWNLOAD_TYPE_ALLDATA:
                    // 「全データの結果CSV」のDLを選択した場合
                    $filepath = $filepath . "/" . config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_BASE_DIRECTRY');
                    break;
                case self::CSV_DOWNLOAD_TYPE_RCPT:
                    // 「RCPT550 CSV」のDLを選択した場合
                    $filepath = $filepath . "/" . config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_RCPTERROR_DIRECTRY');
                    $filename = config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_RCPTERROR_DIRECTRY') . "_" . $filename;
                    break;
                default:
                    // 「DATA550 CSV」のDLを選択した場合
                    $filepath = $filepath . "/" . config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_DATAERROR_DIRECTRY');
                    $filename = config('const.csv_cleaning.CLEANING_CSV_DOWNLOAD_DATAERROR_DIRECTRY') . "_" . $filename;
                    break;
            }

            $mimetype = Storage::disk('public')->mimeType($filepath . "/" . $filename);
            $headers = [['Content-Type' => $mimetype]];

            // 初回ダウンロードの場合、その日時を登録
            if (!$first_dl_date) {
                $this->D_UploadCsvFileRepository->updateDlComplete($request->log_id, $cleaning_server_id);
            }

            // ダウンロード
            return Storage::disk('public')->download($filepath . "/" . $filename, $filename, $headers);
        } else {
            //$cleaning_csv_strage_path = config('const.csv_cleaning.CLEANING_CSV_STORAGE_DIRECTRY').'/'.config('const.csv_cleaning.CLEANING_CSV_UPLOAD_DIRECTRY');
            $session = $request->session()->get('csv_cleaning');

            // CSVをアップロードする顧客の利用するクリーニングサーバーIDをセット
            $cleaning_server_name = 'cleaning_sftp' . $cleaning_server_id;

            $session_filename = "";
            $session_filename_list = array();
            if (!empty($session)) {
                $session_filename = $session['csvfilename'];
                $session_filename_list = explode("/", $session_filename);
            }
            $session_insert_filename = "";
            $upload_files = $request->file("csvfile_upload");
            foreach ($upload_files as $file) {
                // アップロードされたファイル名を取得し、重複にならないように年月日を頭に付加
                $file_name = $file->getClientOriginalName();
                $file_savename = $client_code . "_" . Carbon::now()->format('YmdHis') . "_" . $file_name;

                $filename_match_flg = false;
                foreach ($session_filename_list as $chk_session_filename) {
                    if ($chk_session_filename === $file_name) {
                        $filename_match_flg = true;
                        break;
                    }
                }
                //$file->storeAs($cleaning_csv_strage_path, $file_name);

                //CSVクリーニングファイルのアップロード
                $path = Storage::disk($cleaning_server_name)->putFileAs(config('const.csv_cleaning.CLEANING_CSV_UPLOAD_DIRECTRY') . "/" . $client_code, $file, $file_savename);
                // DBクリーニング実行可否(デフォルトは実行する)
                $use_dbcleaning = config('const.csv_cleaning.CSVCLEANING_DBCHECK_YES');
                $use_insertawscleaning = $use_awscleaning;
                // CLEAN+の顧客の場合、クリーニング方法で「ステルスのみ」が選択された場合はDBクリーニング実行可否を「実行しない」に変更、「DB照合のみ」が選択された場合AWSクリーニング可否を「実行しない」に変更
                if ($use_awscleaning === config('const.csv_cleaning.CSVCLEANING_AWSCHECK_YES')) {
                    if (intval($request->cleaning_processtype) === self::CLEANING_PROCESSTYPE_AWSONLY) {
                        $use_dbcleaning = config('const.csv_cleaning.CSVCLEANING_DBCHECK_NO');
                    } elseif (intval($request->cleaning_processtype) === self::CLEANING_PROCESSTYPE_DBONLY) {
                        $use_insertawscleaning = config('const.csv_cleaning.CSVCLEANING_AWSCHECK_NO');
                    }
                }
                //CSVクリーニングファイルのデータ登録
                $csv_insertdata['client_id'] = $client_id;
                $csv_insertdata['client_code'] = $client_code;
                $csv_insertdata['csvfile_name'] = $file_name;
                $csv_insertdata['csvfile_savename'] = $file_savename;
                $csv_insertdata['fromaddress'] = str_replace("\n", ",", $request->from_address);
                $csv_insertdata['mailaddress_column'] = $request->mailaddress_column;
                $csv_insertdata['resultnotice_address'] = str_replace("\n", ",", $request->resultnotice_address);
                $csv_insertdata['outputdata_item_type'] = $request->outputdata_item_type;
                $csv_insertdata['csvdata_duplication_allowtype'] = $request->csvdata_duplication_allowtype;
                $csv_insertdata['use_awscleaning'] = $use_insertawscleaning;
                $csv_insertdata['sendmail_domain_list'] = $sendmail_domain_list;
                $csv_insertdata['use_dbcleaning'] = $use_dbcleaning;
                $csv_insertdata['dlkey_input_type'] = intval($request->dlkey_input_type);
                $csv_insertdata['is_claim_excluded'] = intval($request->is_claim_excluded);

                $this->D_UploadCsvFileRepository->insertUploadCsvCleaning($csv_insertdata, $cleaning_server_id);

                if ($session_insert_filename !== "") {
                    $session_insert_filename .= "/";
                }
                $session_insert_filename .= $file_name;
            }
            $request->session()->put('csv_cleaning', [
                'csvfilename' => $session_insert_filename
            ]);

            // アップロード完了フラグ
            $upload_flag = true;
        }

        // 「クレームアドレス疑惑を除外」項目の表示フラグを取得する
        $use_claim_list = $this->getUseClaimList($client_code);

        $set_sfp_copy_str = $this->sfp_copy_str;

        return view('csv_cleaning.index', compact(
            'input_data',
            'csv_download_type_value',
            'client_code',
            'use_awscleaning',
            'set_sfp_copy_str',
            'upload_flag',
            'use_claim_list'
        ));
    }

    /**
     * CSVクリーニング一覧データの取得
     *
     * @param   string  $client_code            顧客コード
     * @param   int     $cleaning_server_id     クリーニングサーバーID
     * @return          $upload_csv_show_data   CSVクリーニング一覧データ
     */
    public function getUploadCsvShowData($client_code, $cleaning_server_id)
    {
        $where_param = [];
        $upload_csv_data = $this->D_UploadCsvFileRepository->getLatestUploadCsvCleaningSearchForm($client_code, config('const.csv_cleaning.LIST_LIMIT_CNT'), $where_param, $cleaning_server_id);
        $this->paginate = $upload_csv_data;

        $upload_csv_show_data = [];
        $cnt = 0;
        foreach ($upload_csv_data as $value) {
            // 「処理状況」項目の文言設定
            $status_name = $this->setStatusDisplay(intval($value['cancel']), intval($value['pause']), intval($value['status']));

            // 「DL状況」項目の文言設定
            $dl_status_name = $value['first_dl_date'] ? config("const.csv_cleaning.DL_STATUS_YES_NAME") : config("const.csv_cleaning.DL_STATUS_NO_NAME");

            $upload_csv_show_data[$cnt]["log_id"] = $value['log_id'];
            $upload_csv_show_data[$cnt]["client_id"] = $value['client_id'];
            $upload_csv_show_data[$cnt]["csvfile_name"] = $value['csvfile_name'];
            $upload_csv_show_data[$cnt]["data_count"] = $value['data_count'];
            $upload_csv_show_data[$cnt]["complate_count"] = $value['complate_count'];
            $upload_csv_show_data[$cnt]["status"] = $status_name;
            $upload_csv_show_data[$cnt]["status_value"] = $value['status'];
            $upload_csv_show_data[$cnt]["cancel"] = $value['cancel'];
            $upload_csv_show_data[$cnt]["pause"] = $value['pause'];
            $upload_csv_show_data[$cnt]["resultnotice_address"] = explode(',', $value['resultnotice_address']);
            $upload_csv_show_data[$cnt]["created_at"] = $value['created_at'];
            $upload_csv_show_data[$cnt]["complate_date"] = $value['complate_date'];
            $upload_csv_show_data[$cnt]["dlkey_input_type"] = $value['dlkey_input_type'];
            $upload_csv_show_data[$cnt]["dl_status"] = $dl_status_name;
            $cnt++;
        }
        return $upload_csv_show_data;
    }

    /**
     * 「処理状況」項目に表示する文言の設定
     *
     * @param  int      $cancel         : キャンセル状況
     * @param  int      $pause          : 一時停止状況
     * @param  int      $status         : ステータス
     * @return string   $status_display : 表示文言
     */
    public function setStatusDisplay(int $cancel, int $pause, int $status): string
    {
        $status_display = config("const.csv_cleaning.STATUS_LIST." . $status);

        if ($cancel === config("const.csv_cleaning.CANCEL_YES")) {
            // キャンセル済の場合
            $status_display = config("const.csv_cleaning.CANCEL_STATUS_NAME");
        } elseif ($pause === config("const.csv_cleaning.PAUSE_YES")) {
            // 一時停止中の場合
            $status_display = config("const.csv_cleaning.PAUSE_STATUS_NAME");
        }

        return $status_display;
    }

    /**
     * SPF情報コピー完了通知 モーダルで表示
     *
     * @param CsvCleaning $request URLパラメータ
     * @return \Illuminate\View\View
     */
    public function modalSpfCopy(CsvCleaning $request)
    {
        $spf_info = urldecode($request->spf_info);
        return view('csv_cleaning.modal_spf_copy', compact('spf_info'));
    }

    /**
     * クレームアドレスリストを照合するフラグを取得する
     *
     * @param  string $client_code  : 管理コード
     * @return int                  : クレームアドレスリストを照合するフラグ
     */
    public function getUseClaimList($client_code)
    {
        $db_client_code_data = $this->DBReference_M_ClientCodeRepository->getClientCodeData($client_code);
        $use_claim_list = config('const.csv_cleaning.USE_CLAIM_LIST_DEFAULT');
        if (isset($db_client_code_data->use_claim_list)) {
            $use_claim_list = intval($db_client_code_data->use_claim_list);
        }

        return $use_claim_list;
    }

    /**
     * ajaxでデータを取得
     * 画面内のページング・ソートに対応
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function data(Request $request)
    {
        if (session()->has('fatal_error') || !$request->ajax()) {
            // エラーが発生している場合はエラー
            return response()->json([]);
        }

        $user = Auth::user();
        $client_id = $user->client_id;
        $client_code = $request->client_code;

        // DataTablesパラメータを取得
        $draw = $request->input('draw', 1);
        $order = $request->input('order', []);
        $order = $order[0] ?? []; // 整形
        $page = (int)$request->input('page', 1); // start/lengthから計算されたページ番号

        // 権限チェック（サーバーサイドで毎回実行）
        $can_clean_view = Gate::allows('auth_view', 'CLEAN');
        $can_clean_additional_update = Gate::allows('auth_additional_update', 'CLEAN');

        // セッションキー
        $sort_column_key = 'sort_column_csv_cleaning_' . $client_code;
        $sort_order_key = 'sort_order_csv_cleaning_' . $client_code;
        $display_count_key = 'csv_cleaning_display_count_' . $client_code;
        $page_num_key = 'csv_cleaning_page_num_' . $client_code; // 現状削除等の操作がないため使用していない

        /**
         * ソート条件
         */
        $sort_column_id = config('const.csv_cleaning.CSV_CLEANING_DATA_VIEW_ITEM_SORT.log_id'); // デフォルト
        if (isset($order['column'])) {
            $sort_column_id = (int)$order['column'];
        }
        $sort_column_mapping = array_flip(config('const.csv_cleaning.CSV_CLEANING_DATA_VIEW_ITEM_SORT'));

        // カラムIDから項目名を取得
        $sort_column_name = $sort_column_mapping[$sort_column_id] ?? 'log_id';
        $sort_order = $order['dir'] ?? 'desc';

        // ソート条件をwhere_paramに追加
        $where_param['sort_column'] = $sort_column_name;
        $where_param['sort_order'] = $sort_order;

        /**
         * 表示件数
         */
        $display_count = $request->input('length', config('const.csv_cleaning.LIST_LIMIT_CNT')); // デフォルト100件

        /**
         * セッションに保存
         */
        session()->put($sort_column_key, $sort_column_id); // このソートをbladeで初期値として設定
        session()->put($sort_order_key, $sort_order);
        session()->put($display_count_key, $display_count);
        session()->put($page_num_key, $page);

        // 顧客コードからM_ClientCodeの情報を取得
        $clientcode_info = $this->M_ClientCodeRepository->getClientCode($client_id, $client_code);
        // 利用するクリーニングサーバーIDを取得する
        $cleaning_server_id = $clientcode_info->cleaning_server_id;

        /**
         * データ取得
         */
        $upload_csv_data = $this->D_UploadCsvFileRepository->getLatestUploadCsvCleaningSearchForm(
            $client_code,
            $display_count,
            $where_param,
            $cleaning_server_id,
            $page
        );

        // Ajaxリクエストの場合はJSON形式で返す
        $formatted_data = [];

        foreach ($upload_csv_data as $value) {
            // 「処理状況」項目の文言設定
            $status_name = $this->setStatusDisplay(intval($value['cancel']), intval($value['pause']), intval($value['status']));

            // 「DL状況」項目の文言設定
            $dl_status_name = $value['first_dl_date'] ? config("const.csv_cleaning.DL_STATUS_YES_NAME") : config("const.csv_cleaning.DL_STATUS_NO_NAME");

            // 処理完了データカラムの内容生成
            $process_data_html = $this->generateProcessDataHtml($value, $client_code, $can_clean_view);

            // 操作カラムの内容生成
            $action_html = $this->generateActionHtml($value, $client_code, $can_clean_additional_update);

            $formatted_data[] = [
                'log_id' => $value['log_id'],
                'created_at' => Carbon::parse($value['created_at'])->format('Y-m-d H:i:s'),
                'csvfile_name' => $value['csvfile_name'],
                'complete_count' => $value['complate_count'] . '/' . $value['data_count'],
                'status' => $status_name,
                'dl_status' => $dl_status_name,
                'complate_date' => $value['complate_date'],
                'resultnotice_address' => implode('<br>', explode(',', $value['resultnotice_address'])),
                'process_data' => $process_data_html,
                'action' => $action_html
            ];
        }

        // DataTablesのサーバーサイド処理が期待するJSON形式で返す
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $upload_csv_data->total(),
            'recordsFiltered' => $upload_csv_data->total(),
            'data' => $formatted_data,
            'current_page' => $upload_csv_data->currentPage(),
            'last_page' => $upload_csv_data->lastPage()
        ]);
    }

    /**
     * 処理完了データカラムのHTML生成
     *
     * @param array $data データ配列
     * @param string $client_code 顧客コード
     * @param bool $can_clean_view 表示権限
     * @return string HTML文字列
     */
    private function generateProcessDataHtml($data, $client_code, $can_clean_view)
    {
        // 処理完了フラグ
        $disabled = $data['status'] !== config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE') ? 'disabled' : '';

        // AWSクリーニングの設定を取得
        $is_aws_check = config('const.csv_cleaning.USE_CSVCLEANING_AWSCHECK') === true;
        $is_clean_plus = $this->M_ClientCodeRepository
            ->getClientCode(Auth::user()->client_id, $client_code)
            ->use_awscleaning === config('const.csv_cleaning.CLEANING_TYPE_CLEAN_PLUS');

        if ($is_aws_check && $is_clean_plus) {
            // AWSクリーニングの設定がある場合はAWSクリーニングの設定を取得
            $download_options = config('const.csv_cleaning.CSV_USEAWS_DOWNLOAD_TYPE_RADIO_LIST');
        } else {
            // AWSクリーニングの設定がない場合はAWSクリーニングの設定を取得
            $download_options = config('const.csv_cleaning.CSV_NOUSEAWS_DOWNLOAD_TYPE_RADIO_LIST');
        }

        // ダウンロードオプションのHTML生成
        $select_html = '<select class="form-control flex-fill" id="csv_download_type' . $data['log_id'] . '">';
        foreach ($download_options as $key => $value) {
            $select_html .= '<option value="' . $key . '">' . $value . '</option>';
        }
        $select_html .= '</select>';

        // ダウンロードボタンの無効化フラグ
        $button_disabled = $can_clean_view && !$disabled ? '' : 'disabled';

        // ダウンロードボタンのHTML生成
        return '<div class="d-flex">' . $select_html .
            '<button class="btn btn-block bg-gradient-dark btn-xs col-4 ml-2" type="button" ' .
            'onclick="csvDownload(' . $data['log_id'] . ', \'' . $client_code . '\', ' . $data['dlkey_input_type'] . ')" ' .
            $button_disabled . '>結果CSV DL</button></div>';
    }

    /**
     * 操作カラムのHTML生成
     *
     * @param array $data データ配列
     * @param string $client_code 顧客コード
     * @param bool $can_clean_additional_update 更新権限
     * @return string HTML文字列
     */
    private function generateActionHtml($data, $client_code, $can_clean_additional_update)
    {
        $dlkey_disabled = ($data['status'] !== config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE') ||
            $data['dlkey_input_type'] === config('const.csv_cleaning.DLKEY_INPUT_TYPE_OFF')) ? 'disabled' : '';

        $pause_cancel_disabled = ($data['status'] === config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE') ||
            $data['cancel'] === config('const.csv_cleaning.CANCEL_YES')) ? 'disabled' : '';

        $dlkey_button_disabled = $can_clean_additional_update && !$dlkey_disabled ? '' : 'disabled';
        $pause_button_disabled = $can_clean_additional_update && !$pause_cancel_disabled ? '' : 'disabled';
        $cancel_button_disabled = $can_clean_additional_update && !$pause_cancel_disabled ? '' : 'disabled';

        $pause_text = $data['pause'] === config('const.csv_cleaning.PAUSE_NO') ? '一時停止' : '再開';
        $pause_type = $data['pause'] === config('const.csv_cleaning.PAUSE_NO') ? '0' : '1';

        $html = '<button class="btn btn-block bg-gradient-dark btn-xs mb-2" type="button" ' .
            'onclick="dlkeyDelivery(' . $data['log_id'] . ', \'' . $client_code . '\')" ' .
            $dlkey_button_disabled . '>DLkey再送</button>';

        $html .= '<button class="btn btn-block bg-gradient-dark btn-xs mb-2" id="btn_pause' . $data['log_id'] . '" type="button" ' .
            'onclick="cleaningPause(' . $data['log_id'] . ', \'' . $client_code . '\')" ' .
            $pause_button_disabled . '>' . $pause_text . '</button>';

        $html .= '<input type="hidden" id="pause_type' . $data['log_id'] . '" value="' . $pause_type . '">';

        $html .= '<button class="btn btn-block bg-gradient-danger btn-xs" id="btn_cancel' . $data['log_id'] . '" type="button" ' .
            'onclick="cleaningCancel(' . $data['log_id'] . ', \'' . $client_code . '\')" ' .
            $cancel_button_disabled . '>キャンセル</button>';

        $html .= '<input type="hidden" id="status_value' . $data['log_id'] . '" value="' . $data['status'] . '">';

        return $html;
    }
}
