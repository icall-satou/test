<?php

namespace App\Http\Controllers\IpAddressManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\IpAddressManagement\IpAddressManagementRequest;
use App\Http\Requests\IpAddressManagement\IpAddressManagementUpdateRequest;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientAllowIPRepositoryInterface;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

class IpAddressManagementController extends Controller
{
    protected $D_ClientAllowIP_repository;

    // 処理メッセージの表示タイプ
    const MESSAGE_TYPE_SUCCESS = "success"; // 成功時の表示（緑）
    const MESSAGE_TYPE_DANGER = "danger";   // 失敗時の表示（赤）

    // 権限を確認する対象商材
    const CHECK_AUTH_PRODUCT = "OTHER";

    public function __construct(D_ClientAllowIPRepositoryInterface $D_ClientAllowIP_repository)
    {
        $this->D_ClientAllowIP_repository = $D_ClientAllowIP_repository;
    }

    /**
     * アクセス時の処理
     */
    public function index()
    {
        $user = Auth::user();
        $client_id = $user->client_id;  // 顧客ID

        // client_idに紐づIPアドレス管理データを取得
        $ip_address_management_data = $this->D_ClientAllowIP_repository->getSetting($client_id);

        return view('ip_address_management.index', compact(
            'ip_address_management_data'
        ));
    }

    /**
     * データ登録時の処理
     *
     * @return void
     */
    public function insert(IpAddressManagementRequest $request)
    {
        $message = "設定を登録しました。";  // 処理メッセージ
        $message_type = self::MESSAGE_TYPE_SUCCESS; // メッセージの表示タイプ

        // 更新権限があるかどうかのチェック
        if (Gate::denies('auth_additional_update', self::CHECK_AUTH_PRODUCT)) {
            $message = "更新権限がありません。";
            $message_type = self::MESSAGE_TYPE_DANGER;
            return redirect()->route('ip_address_management.index')->with(['message' => $message, 'message_type' => $message_type]);
        }

        $user = Auth::user();
        $client_id = $user->client_id;  // 顧客ID

        // フォームに入力した値を取得
        $form_allow_ip_address = $request->txt_AllowIpAddress;  // IPアドレス
        $form_comment = $request->txt_Comment;                  // メモ

        $insert_data = [
            'client_id' => $client_id
            , 'ip_address'=> $form_allow_ip_address
            , 'comment' => $form_comment
        ];

        try {
            // データを保存
            $this->D_ClientAllowIP_repository->insertSetting($insert_data);
        } catch (\Exception $e) {
            $message = "設定の登録に失敗しました。";
            $message_type = self::MESSAGE_TYPE_DANGER;
        }

        return redirect()->route('ip_address_management.index')->with(['message' => $message, 'message_type' => $message_type]);
    }

    /**
     * データ更新時の処理
     *
     * @return void
     */
    public function update(IpAddressManagementUpdateRequest $request)
    {
        $message = "設定を更新しました。";  // 処理メッセージ
        $message_type = self::MESSAGE_TYPE_SUCCESS; // メッセージの表示タイプ

        // 更新権限があるかどうかのチェック
        if (Gate::denies('auth_additional_update', self::CHECK_AUTH_PRODUCT)) {
            $message = "更新権限がありません。";
            $message_type = self::MESSAGE_TYPE_DANGER;
            return redirect()->route('ip_address_management.index')->with(['message' => $message, 'message_type' => $message_type]);
        }

        $user = Auth::user();
        $client_id = $user->client_id;  // 顧客ID

        // フォームに入力した値を取得
        $form_edit_setting_id = $request->hdn_EditSettingId;    // 更新予定の設定ID
        $form_allow_ip_address = $request->hdn_AllowIpAddress;  // 更新するIPアドレスの値
        $form_comment = $request->hdn_Comment;                  // 更新するメモの値

        // 閲覧中の顧客IDのデータかどうか判定
        if ($this->D_ClientAllowIP_repository->checkInvalid($client_id, $form_edit_setting_id)) {
            $message = "不正な更新のため、処理を中止しました。";
            $message_type = self::MESSAGE_TYPE_DANGER;
            return redirect()->route('ip_address_management.index')->with(['message' => $message, 'message_type' => $message_type]);
        }

        // 更新するデータ
        $update_data = [
            'ip_address'=> $form_allow_ip_address
            , 'comment' => $form_comment
        ];

        try {
            // データを保存
            $this->D_ClientAllowIP_repository->updateSetting($form_edit_setting_id, $update_data);
        } catch (\Exception $e) {
            $message = "設定の更新に失敗しました。";
            $message_type = self::MESSAGE_TYPE_DANGER;
        }

        return redirect()->route('ip_address_management.index')->with(['message' => $message, 'message_type' => $message_type]);
    }

    /**
     * データ削除時の処理
     *
     * @return void
     */
    public function delete(Request $request)
    {
        $message = "設定を削除しました。";  // 処理メッセージ
        $message_type = self::MESSAGE_TYPE_SUCCESS; // メッセージの表示タイプ

        // 更新権限があるかどうかのチェック
        if (Gate::denies('auth_delete', self::CHECK_AUTH_PRODUCT)) {
            $message = "削除権限がありません。";
            $message_type = self::MESSAGE_TYPE_DANGER;
            return redirect()->route('ip_address_management.index')->with(['message' => $message, 'message_type' => $message_type]);
        }

        $user = Auth::user();
        $client_id = $user->client_id;  // 顧客ID

         // 削除予定の設定ID
        $form_edit_setting_id = $request->hdn_EditSettingId;

        // 閲覧中の顧客IDのデータかどうか判定
        if ($this->D_ClientAllowIP_repository->checkInvalid($client_id, $form_edit_setting_id)) {
            $message = "不正な更新のため、処理を中止しました。";
            $message_type = self::MESSAGE_TYPE_DANGER;
            return redirect()->route('ip_address_management.index')->with(['message' => $message, 'message_type' => $message_type]);
        }

        try {
            // データを削除
            $this->D_ClientAllowIP_repository->deleteSetting($form_edit_setting_id);
        } catch (\Exception $e) {
            $message = "設定の削除に失敗しました。";
            $message_type = self::MESSAGE_TYPE_DANGER;
        }

        return redirect()->route('ip_address_management.index')->with(['message' => $message, 'message_type' => $message_type]);
    }
}
