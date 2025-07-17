<?php

namespace App\Http\Controllers\NotificationSelect;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Announcement\D_EmergencyAnnouncementRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Announcement\D_AnnouncementRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAccountAddMailAddressRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationSelectController extends Controller
{
    private $clientAccountRepository;
    private $emergencyRepository;
    private $announcementRepository;
    private $addMailRepository;

    /**
     * カテゴリID定数
     *  config/const/notification_select.php と同期すること
     */
    public const CATEGORY_EMERGENCY    = 1; // 緊急連絡
    public const CATEGORY_ANNOUNCEMENT = 3; // お知らせ

    public function __construct(
        D_ClientAccountRepositoryInterface $clientAccountRepository,
        D_EmergencyAnnouncementRepositoryInterface $emergencyRepository,
        D_AnnouncementRepositoryInterface $announcementRepository,
        D_ClientAccountAddMailAddressRepositoryInterface $addMailRepository,
    ) {
        $this->clientAccountRepository       = $clientAccountRepository;
        $this->emergencyRepository           = $emergencyRepository;
        $this->announcementRepository        = $announcementRepository;
        $this->addMailRepository             = $addMailRepository;
    }

    /**
     * 通知選択画面
     *
     * @param string $category
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function index(string $category, int $id)
    {
        // 受け取った文字列からカテゴリーIDを取得
        $category_id = array_search($category, config('const.notification_select.ANNOUNCE_TYPE'), true);

        // 不正なカテゴリの場合はダッシュボードへリダイレクト
        if ($category_id === false) {
            return redirect()->route('dashboard.index')->with('error', '不正なカテゴリです。');
        }

        // お知らせデータ取得（ID で分岐）
        $notification = match ((int) $category_id) {
            self::CATEGORY_EMERGENCY    => $this->emergencyRepository->find($id),
            self::CATEGORY_ANNOUNCEMENT => $this->announcementRepository->find($id),
            default => null,
        };

        if (empty($notification)) {
            return redirect()->route('dashboard.index')->with('error', '該当データがありません。');
        }

        // カテゴリーの種別用フラグ
        $is_emergency = $category_id === self::CATEGORY_EMERGENCY;
        $is_announcement = $category_id === self::CATEGORY_ANNOUNCEMENT;

        // 緊急連絡の場合、タイトルが未設定なら設定ファイルのデフォルト値を使用
        if ($is_emergency && empty($notification->title)) {
            $notification->title = config('const.notification_select.EMERGENCY_TITLE');
        }

        // 改行を<br>タグに変換 & スクリプトタグを削除
        $notification->title = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $notification->title);
        $notification->message = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $notification->message);

        // 顧客一覧取得（顧客管理画面と同じロジック）
        $client_manage_data  = $this->clientAccountRepository->getClientManage();
        $client_manage_array = $client_manage_data->toArray();

        $clients       = array_column($client_manage_array, 'client');
        $usage_status  = [];
        $client_list   = [
            'CHECK+',
            'OPT+',
            'MAIL+',
            'CLEAN',
            'CLEAN+',
        ];

        // 顧客単位の商材利用状況を算出
        foreach ($clients as $client) {
            if (!is_array($client)) {
                continue;
            }

            $client_id = $client['client_id'];

            // 初期化
            foreach ($client_list as $client_name) {
                $usage_status[$client_id][$client_name] = false;
            }

            // CHECK+
            if (!empty($client[config('const.USE_CHECKMAIL_ADMIN_COLUMN_NAME')])) {
                $usage_status[$client_id]['CHECK+'] = true;
            }

            // アカウントに紐づく管理コードごとに判定
            if (is_array($client['client_code'])) {
                foreach ($client['client_code'] as $client_code) {
                    // OPT+ / MAIL+
                    if (!empty($client_code[config('const.USE_OPTPLUS_COLUMN_NAME')])) {
                        if (!$usage_status[$client_id]['OPT+'] && !$client['change_mailplus']) {
                            $usage_status[$client_id]['OPT+'] = true;
                        } elseif (!$usage_status[$client_id]['MAIL+'] && $client['change_mailplus']) {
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

        // アカウントID一覧を取得し追加メールアドレスを一括取得
        $account_ids = $client_manage_data->pluck('id')->all();
        $add_mail_address_group = $this->addMailRepository->getAddMailAddressByAccountIds($account_ids);

        $client_manage_show_data = [];
        foreach ($client_manage_data as $key => $value) {
            $client_manage_show_data[$key]['account_id']   = $value['id'];
            $client_manage_show_data[$key]['client_id']    = $value['client_id'];
            $client_manage_show_data[$key]['client_name']  = $value['client']['client_name'] ?? '';
            $client_manage_show_data[$key]['account_name'] = $value['name'];
            $client_manage_show_data[$key]['email']        = $value['email'];
            $client_manage_show_data[$key]['additional_emails'] = $add_mail_address_group[$value['id']] ?? [];

            $client_id = $value['client_id'];

            $client_manage_show_data[$key]['usage_status']['CHECK+'] = $usage_status[$client_id]['CHECK+'] ?? false;

            $client_change_mailplus = $value['client']['change_mailplus'] ?? false;
            if ($client_change_mailplus) {
                $client_manage_show_data[$key]['usage_status']['MAIL+'] = $usage_status[$client_id]['MAIL+'] ?? false;
                $client_manage_show_data[$key]['usage_status']['OPT+']  = false;
            } else {
                $client_manage_show_data[$key]['usage_status']['OPT+']  = $usage_status[$client_id]['OPT+'] ?? false;
                $client_manage_show_data[$key]['usage_status']['MAIL+'] = false;
            }

            $client_manage_show_data[$key]['usage_status']['CLEAN+'] = $usage_status[$client_id]['CLEAN+'] ?? false;
            $client_manage_show_data[$key]['usage_status']['CLEAN']  = $usage_status[$client_id]['CLEAN'] ?? false;
            // JavaScript用の商材リスト文字列
            $client_manage_show_data[$key]['product_types'] = implode(',', array_keys(array_filter($client_manage_show_data[$key]['usage_status'])));
        }

        // 表示用ラベル類
        $ins_date      = !empty($notification->ins_date) ? Carbon::parse($notification->ins_date)->format('Y/m/d') : '';
        $card_label    = $is_announcement ? 'お知らせ' : '緊急連絡';
        // 緊急連絡の場合もタイトルを表示（デフォルト値または設定済みタイトル）
        $display_title = $notification->title ?? '';

        // メッセージの改行文字を<br>タグに変換（表示用）
        // 送信用に元のメッセージを保持
        $notification_plain_message = $notification->message;
        // 表示用に改行文字を<br>タグに変換
        if (!empty($notification_plain_message)) {
            $notification->message = nl2br($notification_plain_message);
        }

        // 返信想定メッセージを内容の先頭に追加
        $reply_expected_message = config('const.notification_select.REPLY_EXPECTED_MESSAGE');
        if (!empty($reply_expected_message)) {
            $notification->message = $reply_expected_message . '<br><br>' . $notification->message;
            $notification_plain_message = $reply_expected_message . "\n\n" . $notification_plain_message;
        }

        // 編集用URL（モーダル表示用）
        $edit_url = match ((int) $category_id) {
            self::CATEGORY_EMERGENCY    => route('emergency_announcement.index', ['id' => $id]),
            self::CATEGORY_ANNOUNCEMENT => route('announcement.index', ['id' => $id]),
            default                     => '',
        };

        return view('notification_select.index', compact(
            'category',
            'notification',
            'notification_plain_message',
            'client_manage_show_data',
            'edit_url',
            'ins_date',
            'card_label',
            'display_title',
            'is_emergency',
            'is_announcement'
        ));
    }

    /**
     * 内容編集モーダル
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalContentEdit(Request $request)
    {
        $category = $request->input('category');
        $title    = $request->input('title', '');      // HTMLそのまま
        $message  = $request->input('message', '');

        // textarea での表示用に <br> を改行へ（余計な改行を防ぐため、<br>タグの直後に続く改行文字も含めて変換）
        $message = preg_replace(
            ["/<br\s*\/?>(\n)?/i"],
            ["\n"],
            $message
        );

        return view('notification_select.modal_content_edit', [
            'category'             => $category,
            'title'                => $title,
            'message' => $message,
        ]);
    }
}
