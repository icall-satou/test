<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SettingRequest;
use App\Repositories\iPAX_SELECT\L_ReplaceDomainRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_SettingRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_SettingMailRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SettingController extends Controller
{
    protected $L_ReplaceDomain_repository;
    protected $D_Setting_repository;
    protected $D_SettingMail_repository;
    const CARRIER_I_SOFTBANK = ["origin"=>"i.softbank", "change"=>"i_softbank"];     // i.softbank変換

    public function __construct(
        L_ReplaceDomainRepositoryInterface $L_ReplaceDomain_repository,
        D_SettingRepositoryInterface $D_Setting_repository,
        D_SettingMailRepositoryInterface $D_SettingMail_repository
    )
    {
        $this->L_ReplaceDomain_repository = $L_ReplaceDomain_repository;
        $this->D_Setting_repository = $D_Setting_repository;
        $this->D_SettingMail_repository = $D_SettingMail_repository;
    }

    public function index(SettingRequest $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        //検索フォームで入力した条件
        $email_notification = "";   // メール通知
        $mail_address = [];         // 通知先メールアドレス
        $rate = [];                 // 各キャリアの通知成功率

        $mail_address_count = 1;    // 表示するメールアドレス入力欄数

        // 保存済みデータ格納配列
        $saved_data = [];
        $saved_mail_data = [];

        $method = $request->method();
        // 初回アクセス・エラー時
        if ($method == "GET") {
            $request->session()->forget('setting_form');

            // 保存済の設定値を取得
            $saved_data = $this->D_Setting_repository->getSetting($client_id);
            // 保存済の設定がある場合は、「各種設定」画面の各項目に表示
            if (!empty($saved_data)) {
                $email_notification = $saved_data['email_notification'];
                foreach (config('const.CARRIER_LIST') as $value) {
                    $carrier = $value;
                    if ($value === 'i.softbank') {
                        $carrier = 'i_softbank';
                    }
                    $rate[$carrier] = $saved_data[$carrier."_rate"];
                }
            }

            // メールアドレスの表示
            $old_session = session('_old_input');
            if (!empty($old_session["mail_address"])) {
                // 保存時にエラーがあった場合、メールアドレスの入力を保持
                foreach ($old_session["mail_address"] as $mail) {
                    $mail_address[] = $mail;
                }
                $mail_address_count = count($old_session["mail_address"]);
            } else {
                // 保存時にエラーが無い、又はアクセス時、設定済のメールアドレスを取得
                $saved_mail_data = [];
                $saved_mail_data = $this->D_SettingMail_repository->getMailSetting($client_id);
                foreach ($saved_mail_data as $value) {
                    $mail_address[] = $value['mail_address'];
                }
                $mail_address_count = count($mail_address);
            }

            // セッションに設定を保存
            $request ->session()->put('setting_form', [
                'email_notification' => $email_notification,
                'mail_address' => $mail_address,
                'rate' => $rate,
            ]);
        // 設定保存
        } elseif ($method == "POST") {
            // フォームから設定値を取得
            $email_notification = $request->email_notification;
            $mail_address = $request->mail_address;
            $mail_address_count = count($mail_address);
            $rate = $request->rate;

            // セッションに設定を保存
            $request ->session()->put('setting_form', [
                'email_notification' => $email_notification,
                'mail_address' => $mail_address,
                'rate' => $rate
            ]);

            $upd_date = Carbon::today();

            // 送信成功率の閾値とメール通知設定を保存する
            $save_data = [];
            $save_data = [
                'client_id' => $client_id,
                'email_notification' => $email_notification,
                'upd_date' => $upd_date
            ];

            // 通知成功率のデータを整理
            foreach ($rate as $carrier => $value) {
                if ($carrier === self::CARRIER_I_SOFTBANK["origin"]) {
                    $carrier = self::CARRIER_I_SOFTBANK["change"];
                }
                $save_data[$carrier."_rate"] = $value;
            }

            // メールアドレスを入力した分保存する
            $save_mail_data = [];
            foreach ($mail_address as $mail) {
                $save_mail_data[] = [
                    'client_id' => $client_id,
                    'mail_address' => $mail,
                    'upd_date' => $upd_date
                ];
            }

            DB::connection(config('database.ipax_client_manage'))->beginTransaction();
            try {
                $this->D_Setting_repository->saveSetting($save_data);
                $this->D_SettingMail_repository->saveMailSetting($client_id, $save_mail_data);
                DB::connection(config('database.ipax_client_manage'))->commit();
            } catch (\Exception $e) {
                DB::connection(config('database.ipax_client_manage'))->rollback();
            }
        }

        $carrier_list = config('const.CARRIER_LIST');

        return view('setting.index', compact('carrier_list', 'email_notification', 'mail_address', 'mail_address_count', 'rate'));
    }
}
