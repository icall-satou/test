<?php

namespace App\Http\Controllers\NotificationSelect;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountAddMailAddressRepositoryInterface;
use Illuminate\Http\Request;

class CheckNotificationSelectController extends Controller
{
    private $clientAccountRepository;
    private $addMailRepository;

    /**
     * カテゴリID定数
     *  config/const/notification_select.php と同期すること
     */
    public const CATEGORY_EMERGENCY    = 1; // 緊急連絡
    public const CATEGORY_ANNOUNCEMENT = 3; // お知らせ

    public function __construct(
        D_ClientAccountRepositoryInterface $clientAccountRepository,
        D_ClientAccountAddMailAddressRepositoryInterface $addMailRepository,
    ) {
        $this->clientAccountRepository       = $clientAccountRepository;
        $this->addMailRepository             = $addMailRepository;
    }

    /**
     * 最終確認画面
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // カテゴリ、タイトル、内容を取得
        $category = $request->input('category', '');
        $ins_date = $request->input('ins_date', '');
        $title    = $request->input('edited_title', '');
        $message  = $request->input('edited_message', '');

        // 緊急連絡かお知らせかを判定
        $is_emergency    = ($category === 'emergency');
        $is_announcement = ($category === 'announcement');

        // 受け取った文字列からカテゴリーIDを取得
        $category_id = array_search($category, config('const.notification_select.ANNOUNCE_TYPE'), true);

        // 不正なカテゴリの場合はダッシュボードへリダイレクト
        if ($category_id === false) {
            return redirect()->route('dashboard.index')->withErrors(['errors' => '不正なカテゴリです。']);
        }

        // 選択された通知先IDを取得
        $selected_recipients = $request->input('recipient', []);

        // 選択がない場合は前のページに戻る
        if (empty($selected_recipients) && !$is_emergency) {
            return back()->withErrors(['errors' => '通知先を選択してください。']);
        }

        // 選択されたアカウント情報・追加通知先を取得
        $selected_accounts_info = [];
        $add_mail_address_group = [];

        // 顧客アカウント情報を取得
        if ($is_emergency) {
            // 緊急連絡の場合は全アカウントが対象（アイコールIPのみアクセス可能なため、本処理は管理者向け）
            $client_manage_data = $this->clientAccountRepository->getClientManage();
        } elseif ($is_announcement) {
            // お知らせの場合は選択されたアカウントのみ
            $client_manage_data = $this->clientAccountRepository->getAccountsByIds($selected_recipients);
        } else {
            $client_manage_data = collect();
        }

        if ($client_manage_data->isEmpty()) {
            return redirect()->route('dashboard.index')->withErrors(['errors' => '対象のアカウントがありません。']);
        }

        // アカウントID一覧を取得し追加メールアドレスを一括取得
        $account_ids = $client_manage_data->pluck('id')->all();
        $add_mail_address_group = $this->addMailRepository->getAddMailAddressByAccountIds($account_ids);

        // 顧客単位の商材利用状況を計算する
        $usage_status = $this->calculateUsageStatus($client_manage_data);

        // アカウント情報を構築する
        $selected_accounts_info = $this->buildSelectedAccountsInfo($client_manage_data, $add_mail_address_group, $usage_status);

        // --- 送信データをセッションに保持 ---
        // 既存の通知セッションをクリア
        session()->forget('notification_send');

        // メールアドレス => メタ情報 マップ生成 (メール送信処理用)
        $address_meta = $this->createAddressMeta($selected_accounts_info);

        // セッションに保存
        session([
            'notification_send' => [
                'address_meta' => $address_meta,
                'ins_date'     => $ins_date,
                'subject'      => $title,
                'message'      => $message,
            ],
        ]);

        return view('notification_select.check', compact(
            'category',
            'is_emergency',
            'title',
            'message',
            'selected_accounts_info',
        ));
    }


    /**
     * 顧客管理データから各顧客の利用状況を計算します。
     *
     * @param \Illuminate\Support\Collection $client_manage_data
     * @return array 各顧客の利用状況の配列（client_idをキーとする）
     */
    private function calculateUsageStatus($client_manage_data)
    {
        $usage_status = [];
        $client_list = [
            'CHECK+',
            'OPT+',
            'MAIL+',
            'CLEAN',
            'CLEAN+',
        ];

        // 顧客管理データから顧客データを取得
        $clients = $client_manage_data->map(function ($item) {
            return $item->client;
        });

        foreach ($clients as $client) {
            if (!$client) {
                continue;
            }

            $client_id = $client->client_id;

            // 初期化
            foreach ($client_list as $client_name) {
                $usage_status[$client_id][$client_name] = false;
            }

            // CHECK+
            if (!empty($client[config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME')])) {
                $usage_status[$client_id]['CHECK+'] = true;
            }

            // アカウントに紐づく管理コードごとに判定
            if (isset($client->client_code) && is_iterable($client->client_code)) {
                foreach ($client->client_code as $client_code) {
                    // OPT+ / MAIL+
                    if (!empty($client_code[config('const.USE_OPTPLUS_COLUMN_NAME')])) {
                        if (!$usage_status[$client_id]['OPT+'] && !$client->change_mailplus) {
                            $usage_status[$client_id]['OPT+'] = true;
                        } elseif (!$usage_status[$client_id]['MAIL+'] && $client->change_mailplus) {
                            $usage_status[$client_id]['MAIL+'] = true;
                        }
                    }

                    // CLEAN / CLEAN+
                    if (!empty($client_code[config('const.USE_CLEANPLUS_COLUMN_NAME')])) {
                        if (!$usage_status[$client_id]['CLEAN+'] && !empty($client_code[config('const.USE_AWSCLEANING_COLUMN_NAME')])) {
                            $usage_status[$client_id]['CLEAN+'] = true;
                        } elseif (!$usage_status[$client_id]['CLEAN'] && empty($client_code[config('const.USE_AWSCLEANING_COLUMN_NAME')])) {
                            $usage_status[$client_id]['CLEAN'] = true;
                        }
                    }
                }
            }
        }
        return $usage_status;
    }


    /**
     * 顧客管理データと追加メール情報、利用状況から通知用のアカウント情報を構築します。
     *
     * @param \Illuminate\Support\Collection $client_manage_data
     * @param array $add_mail_address_group
     * @param array $usage_status
     * @return array 通知対象のアカウント情報配列
     */
    private function buildSelectedAccountsInfo($client_manage_data, $add_mail_address_group, $usage_status)
    {
        $selected_accounts_info = [];
        foreach ($client_manage_data as $account) {
            $client_id = $account->client_id;
            $account_id = $account->id;

            $info = [
                'account_id'   => $account_id,
                'client_id'    => $client_id,
                'client_name'  => $account->client->client_name ?? '',
                'account_name' => $account->name,
                'email'        => $account->email,
                'additional_emails' => $add_mail_address_group[$account_id] ?? [],
                'usage_status' => [],
            ];

            // 商材利用状況を追加
            $client_change_mailplus = $account->client->change_mailplus ?? false;

            $info['usage_status']['CHECK+'] = $usage_status[$client_id]['CHECK+'] ?? false;

            if ($client_change_mailplus) {
                $info['usage_status']['MAIL+'] = $usage_status[$client_id]['MAIL+'] ?? false;
                $info['usage_status']['OPT+']  = false;
            } else {
                $info['usage_status']['OPT+']  = $usage_status[$client_id]['OPT+'] ?? false;
                $info['usage_status']['MAIL+'] = false;
            }

            $info['usage_status']['CLEAN+'] = $usage_status[$client_id]['CLEAN+'] ?? false;
            $info['usage_status']['CLEAN']  = $usage_status[$client_id]['CLEAN'] ?? false;

            $selected_accounts_info[] = $info;
        }
        return $selected_accounts_info;
    }


    /**
     * 通知用アカウント情報からメールアドレスをキーとしたメタ情報のマップを生成します。
     *
     * @param array $selected_accounts_info
     * @return array メールアドレスをキーとしたメタ情報の配列
     */
    private function createAddressMeta($selected_accounts_info)
    {
        $address_meta = [];
        foreach ($selected_accounts_info as $info) {
            // メインアドレス
            if (!empty($info['email'])) {
                $address_meta[$info['email']] = [
                    'client_id'   => $info['client_id'],
                    'client_name' => $info['client_name'],
                    'account_id'  => $info['account_id'],
                ];
            }

            // 追加通知先
            foreach ($info['additional_emails'] as $extra) {
                if (empty($extra)) {
                    continue;
                }
                // 同一メールが既に登録済みならスキップ
                if (isset($address_meta[$extra])) {
                    continue;
                }
                $address_meta[$extra] = [
                    'client_id'   => $info['client_id'],
                    'client_name' => $info['client_name'],
                    'account_id'  => $info['account_id'],
                ];
            }
        }
        return $address_meta;
    }
}
