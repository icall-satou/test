<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SettingRequest;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\M_ClientCodeRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_SettingRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_SettingMailRepositoryInterface;
use App\Libs\CommonStringClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\iPAX_Client_Manage\D_ClientRole;
use App\Models\iPAX_Client_Manage\M_Client;

class SettingController extends Controller
{
    protected $L_ReplaceDomain_repository;
    protected $M_ClientCode_repository;
    protected $D_Setting_repository;
    protected $D_SettingMail_repository;

    public function __construct(
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        M_ClientCodeRepositoryInterface $M_ClientCode_repository,
        D_SettingRepositoryInterface $D_Setting_repository,
        D_SettingMailRepositoryInterface $D_SettingMail_repository
    )
    {
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->M_ClientCode_repository = $M_ClientCode_repository;
        $this->D_Setting_repository = $D_Setting_repository;
        $this->D_SettingMail_repository = $D_SettingMail_repository;
    }

    /**
     * GETの処理（アクセス時、エラー時）
     *
     * @return void
     */
    public function index(SettingRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        // 各種設定のフォームに表示するデータ
        $email_notification = "";               // メール通知
        $email_notification_threshold = 0;      // 通知対象送信数
        $mail_address = [];                     // 通知先メールアドレス
        $rate = [];                             // 各キャリアの通知成功率
        $mail_address_count = 1;                // 表示するメールアドレス入力欄数
        $without_spam_flag = [];                // 各キャリアの迷惑メール判定設定
        $client_code = $request->client_code;   // 顧客コード

        // 各種データ格納配列
        $saved_data = [];                       // CHECK+設定
        $saved_mail_data = [];                  // 通知先メールアドレス
        $client_code_data_sel = [];             // 顧客コードプルダウンデータ

        // 顧客ID別の顧客コード一覧プルダウンデータを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id);
        if (!$client_code) {
            // アクセス時で顧客コードのプルダウンの選択がされていない場合、初めの選択肢を顧客コードの値として使用
            reset($client_code_data_sel);
            $client_code = key($client_code_data_sel);
        } elseif (!in_array($client_code, array_keys($client_code_data_sel))) {
            // 他顧客のCHECK+設定を閲覧しようとしている場合は403ページにリダイレクト
            abort(403);
        }

        // 迷惑メール判定設定初期値設定
        foreach (config('const.setting.SPAM_DECISION_CARRIER_LIST') as $carrier) {
            $without_spam_flag[$carrier] = config('const.setting.CONTAIN_SPAM_FLAG_ID');
        }

        // 保存済の設定値を取得
        $saved_data = $this->D_Setting_repository->getSetting($client_code);
        // 保存済の設定がある場合は、「各種設定」画面の各項目に表示
        if (!empty($saved_data)) {
            $email_notification = $saved_data['email_notification'];
            $email_notification_threshold = $saved_data['email_notification_threshold'];

            foreach (config('const.CARRIER_LIST') as $value) {
                // 各キャリア名の「.」を「_」に変更して通知成功率取得（カラム名に「.」の使用ができず「_」で代用しているため変更。例：i.softbankなど）
                $carrier = CommonStringClass::replacePeriodToUnderscore($value);
                $rate[$carrier] = $saved_data[$carrier."_rate"];
            }

            // 迷惑メール判定設定を取得
            foreach (config('const.setting.SPAM_DECISION_CARRIER_LIST') as $carrier) {
                $without_spam_flag[$carrier] = $saved_data[$carrier.'_without_spam_flag'];
            }
        }

        // メールアドレスの取得
        $saved_mail_data = $this->D_SettingMail_repository->getMailSetting($client_code);
        $mail_address = [];
        foreach ($saved_mail_data as $value) {
            $mail_address[] = $value['mail_address'];
        }
        if (empty($mail_address)) {
            $mail_address[] = null;
        }

        return view('setting.index', compact(
            'email_notification',
            'email_notification_threshold',
            'mail_address',
            'mail_address_count',
            'rate',
            'without_spam_flag',
            'client_code_data_sel',
            'client_code'
        ));
    }


    /**
     * POSTの処理（設定保存時）
     *
     * @param SettingRequest $request   設定フォームの入力値
     * @return void
     */
    public function saveSetting(SettingRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        // フォームから設定値を取得
        $email_notification = $request->email_notification;                         // メール通知
        $email_notification_threshold = $request->email_notification_threshold;     // 通知対象送信数
        $mail_address = $request->mail_address;                                     // メールアドレス
        $mail_address_count = count($mail_address);                                 // 登録するメールアドレス数
        $rate = $request->rate;                                                     // 各キャリアの通知成功率の設定
        $without_spam_flag = $request->without_spam_flag;                           // 各キャリアの迷惑メール判定設定
        $client_code = $request->client_code;                                       // 顧客コード
        $message = "設定が完了しました。";                                           // 更新時メッセージ
        $upd_date = Carbon::now();

        // 顧客コードデータを取得
        $client_code_data_sel = $this->M_ClientCode_repository->makeClientCodeSel($client_id);
        if (!in_array($client_code, array_keys($client_code_data_sel))) {
            // 他顧客のCHECK+設定を閲覧しようとしている場合は403ページにリダイレクト
            abort(403);
        }

        // 送信成功率の閾値とメール通知設定を保存する
        $save_data = [];
        $save_data = [
            'client_id' => $client_id,
            'email_notification' => $email_notification,
            'email_notification_threshold' => $email_notification_threshold,
            'upd_date' => $upd_date,
            'client_code' => $client_code
        ];

        // 通知成功率のデータを整理
        foreach ($rate as $carrier => $value) {
            $carrier = CommonStringClass::replacePeriodToUnderscore($carrier);
            $save_data[$carrier."_rate"] = $value;
        }

        // 迷惑メール判定設定データを整理
        foreach ($without_spam_flag as $carrier => $value) {
            $save_data[$carrier."_without_spam_flag"] = $value;
        }

        // メールアドレスを入力した分保存するためにデータ整理
        $save_mail_data = [];
        foreach ($mail_address as $mail) {
            $save_mail_data[] = [
                'client_id' => $client_id,
                'client_code' => $client_code,
                'mail_address' => $mail,
                'upd_date' => $upd_date
            ];
        }

        // 各種設定保存処理
        DB::connection(config('database.ipax_client_manage'))->beginTransaction();
        try {
            $this->D_Setting_repository->saveSetting($save_data);
            $this->D_SettingMail_repository->saveMailSetting($client_code, $save_mail_data);
            DB::connection(config('database.ipax_client_manage'))->commit();
        } catch (\Exception $e) {
            DB::connection(config('database.ipax_client_manage'))->rollback();
        }

        return redirect()->route('setting.index', compact(
            'email_notification',
            'email_notification_threshold',
            'mail_address',
            'mail_address_count',
            'rate',
            'without_spam_flag',
            'client_code',
            'client_code_data_sel'
        ))->with('message', $message);
    }
}
