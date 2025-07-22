<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_ClientAccountAddMailAddress;
use Carbon\Carbon;

class D_ClientAccountAddMailAddressRepository implements D_ClientAccountAddMailAddressRepositoryInterface
{
    /**
     * 指定アカウントIDの追加通知先メールアドレス一覧を取得
     *
     * @param   int     $account_id     アカウントID
     * @return  \Illuminate\Database\Eloquent\Collection   メールアドレス一覧データ
     */
    public function getAddMailAddressByAccountId($account_id)
    {
        return D_ClientAccountAddMailAddress::where('account_id', $account_id)
            ->orderBy('id', 'asc')
            ->get();
    }

    /**
     * 複数アカウントIDの追加通知先メールアドレス一覧を取得
     * アカウントIDをキーとした連想配列で返す
     *
     * @param   array   $account_ids    アカウントID配列
     * @return  array                   アカウントIDごとのメールアドレス一覧データ
     */
    public function getAddMailAddressByAccountIds($account_ids)
    {
        if (empty($account_ids)) {
            return [];
        }

        $results = D_ClientAccountAddMailAddress::whereIn('account_id', $account_ids)
            ->orderBy('account_id', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // アカウントIDごとにグループ化して返す
        $grouped = [];
        foreach ($results as $result) {
            $grouped[$result->account_id][] = $result->mail_address;
        }

        return $grouped;
    }

    /**
     * 追加通知先メールアドレスの一括保存
     * 既存データを削除してから新規登録
     *
     * @param   int     $account_id     アカウントID
     * @param   array   $mail_addresses メールアドレス配列
     * @return  void
     */
    public function saveAddMailAddresses($account_id, $mail_addresses)
    {
        // 該当アカウントIDの登録済メールアドレスを一旦削除する
        $this->deleteAllAddMailAddresses($account_id);

        // 空でないメールアドレスのみを処理
        $insert_data = [];
        $now = Carbon::now();

        foreach ($mail_addresses as $mail_address) {
            if (!empty(trim($mail_address))) {
                $insert_data[] = [
                    'account_id' => $account_id,
                    'mail_address' => trim($mail_address),
                    'ins_date' => $now,
                    'upd_date' => $now,
                ];
            }
        }

        // データがある場合のみ挿入
        if (!empty($insert_data)) {
            D_ClientAccountAddMailAddress::insert($insert_data);
        }
    }

    /**
     * 単一の追加通知先メールアドレスを登録
     *
     * @param   int     $account_id     アカウントID
     * @param   string  $mail_address   メールアドレス
     * @return  bool                    登録成功の可否
     */
    public function insertAddMailAddress($account_id, $mail_address)
    {
        // 重複チェック
        if ($this->isDuplicateMailAddress($account_id, $mail_address)) {
            return false;
        }

        $result = D_ClientAccountAddMailAddress::create([
            'account_id' => $account_id,
            'mail_address' => trim($mail_address),
        ]);

        return $result ? true : false;
    }

    /**
     * 指定されたメールアドレスを更新
     *
     * @param   int     $id             レコードID
     * @param   string  $mail_address   新しいメールアドレス
     * @return  bool                    更新成功の可否
     */
    public function updateAddMailAddress($id, $mail_address)
    {
        $model = D_ClientAccountAddMailAddress::find($id);
        if (!$model) {
            return false;
        }

        // 重複チェック（自分以外）
        if ($this->isDuplicateMailAddress($model->account_id, $mail_address, $id)) {
            return false;
        }

        $model->mail_address = trim($mail_address);
        return $model->save();
    }

    /**
     * 指定されたレコードを削除
     *
     * @param   int     $id     レコードID
     * @return  bool            削除成功の可否
     */
    public function deleteAddMailAddress($id)
    {
        $model = D_ClientAccountAddMailAddress::find($id);
        if (!$model) {
            return false;
        }

        return $model->delete();
    }

    /**
     * 指定アカウントIDの全追加通知先メールアドレスを削除
     *
     * @param   int     $account_id     アカウントID
     * @return  void
     */
    public function deleteAllAddMailAddresses($account_id)
    {
        D_ClientAccountAddMailAddress::where('account_id', $account_id)->delete();
    }

    /**
     * メールアドレスの重複チェック（同一アカウント内）
     *
     * @param   int     $account_id     アカウントID
     * @param   string  $mail_address   メールアドレス
     * @param   int     $exclude_id     除外するレコードID（更新時用）
     * @return  bool                    重複の有無（true: 重複あり）
     */
    public function isDuplicateMailAddress($account_id, $mail_address, $exclude_id = null)
    {
        $query = D_ClientAccountAddMailAddress::where('account_id', $account_id)
            ->where('mail_address', trim($mail_address));

        // 更新時は自分のレコードを除外
        if ($exclude_id !== null) {
            $query->where('id', '!=', $exclude_id);
        }

        return $query->exists();
    }
}
