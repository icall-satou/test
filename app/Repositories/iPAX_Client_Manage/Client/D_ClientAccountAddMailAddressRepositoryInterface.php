<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_ClientAccountAddMailAddressRepositoryInterface
{
    /**
     * 指定アカウントIDの追加通知先メールアドレス一覧を取得
     *
     * @param   int     $account_id     アカウントID
     * @return  \Illuminate\Database\Eloquent\Collection   メールアドレス一覧データ
     */
    public function getAddMailAddressByAccountId($account_id);

    /**
     * 複数アカウントIDの追加通知先メールアドレス一覧を取得
     * アカウントIDをキーとした連想配列で返す
     *
     * @param   array   $account_ids    アカウントID配列
     * @return  array                   アカウントIDごとのメールアドレス一覧データ
     */
    public function getAddMailAddressByAccountIds($account_ids);

    /**
     * 追加通知先メールアドレスの一括保存
     * 既存データを削除してから新規登録
     *
     * @param   int     $account_id     アカウントID
     * @param   array   $mail_addresses メールアドレス配列
     * @return  void
     */
    public function saveAddMailAddresses($account_id, $mail_addresses);

    /**
     * 単一の追加通知先メールアドレスを登録
     *
     * @param   int     $account_id     アカウントID
     * @param   string  $mail_address   メールアドレス
     * @return  bool                    登録成功の可否
     */
    public function insertAddMailAddress($account_id, $mail_address);

    /**
     * 指定されたメールアドレスを更新
     *
     * @param   int     $id             レコードID
     * @param   string  $mail_address   新しいメールアドレス
     * @return  bool                    更新成功の可否
     */
    public function updateAddMailAddress($id, $mail_address);

    /**
     * 指定されたレコードを削除
     *
     * @param   int     $id     レコードID
     * @return  bool            削除成功の可否
     */
    public function deleteAddMailAddress($id);

    /**
     * 指定アカウントIDの全追加通知先メールアドレスを削除
     *
     * @param   int     $account_id     アカウントID
     * @return  void
     */
    public function deleteAllAddMailAddresses($account_id);

    /**
     * メールアドレスの重複チェック（同一アカウント内）
     *
     * @param   int     $account_id     アカウントID
     * @param   string  $mail_address   メールアドレス
     * @param   int     $exclude_id     除外するレコードID（更新時用）
     * @return  bool                    重複の有無（true: 重複あり）
     */
    public function isDuplicateMailAddress($account_id, $mail_address, $exclude_id = null);
}
