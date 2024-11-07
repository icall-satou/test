<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_ClientNotificationStatusRepositoryInterface
{
    /**
    * OPT+からの禁止ワードチェック通知を受け取るかどうかの判定
    *
    * @param  int      $client_id  : 顧客ID
    * @return boolean              : 通知を受け取る場合はtrue、受け取らない場合はfalse
    */
    public function isOptNgWordNotification(int $client_id);

    /**
     * 禁止ワードチェック通知を受け取った日時を更新する
     *
     * @param  int      $client_id  : 顧客ID
     * @return void
     */
    public function updateOptNgWordNotification(int $client_id);
}