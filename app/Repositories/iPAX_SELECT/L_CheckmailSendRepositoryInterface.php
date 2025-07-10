<?php

namespace App\Repositories\iPAX_SELECT;

interface L_CheckmailSendRepositoryInterface
{
    /**
     * 指定されたログIDのデータを取得する
     * @param  int      $log_id         ログID
     * @return object                   L_CheckmailSendのModel
     */
    public function getDataByLogId($log_id);
}
