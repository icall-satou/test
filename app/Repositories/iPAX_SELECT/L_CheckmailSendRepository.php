<?php

namespace App\Repositories\iPAX_SELECT;

use App\Models\iPAX_SELECT\L_CheckmailSend;
use Carbon\Carbon;

class L_CheckmailSendRepository implements L_CheckmailSendRepositoryInterface
{
    /**
     * 指定されたログIDのデータを取得する
     * @param  int      $log_id         ログID
     * @return object                   L_CheckmailSendのModel
     */
    public function getDataByLogId($log_id) {
        return L_CheckmailSend::where('log_id', $log_id)->first();
    }
}
