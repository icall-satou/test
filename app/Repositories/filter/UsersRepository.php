<?php

namespace App\Repositories\filter;

use App\Models\filter\users;
use Carbon\Carbon;

class UsersRepository implements UsersRepositoryInterface
{
    //クラス定数
    const OPT_STATUS_IN = "1";            // オプトステータス：オプトイン
    const OPT_STATUS_OUT = "2";           // オプトステータス：オプトアウト
    const OPT_STATUS_EITHER_NO = "3";     // オプトステータス：初期

    /**
     * 指定されたオプトデータを検索フォームの条件で取得する
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  array    $where_param        検索条件
     * @return object                       usersコレクションの検索結果
     */
    public function getOptDataBySearchForm($limit_cnt, $where_param)
    {
        $query = users::select('mail_address', 'from_domain', 'ins_date', 'opt_in_flag', 'opt_out_flag', 'opt_in_date', 'opt_out_date', 'opt_status_change_date');

        // 検索条件：メールアドレス
        if (!empty($where_param['mail_address'])) {
            // 部分一致検索を行う
            $query->where('mail_address', 'like', '%'.$where_param['mail_address'].'%');
        }

        // 検索条件：FORMドメイン
        if (!empty($where_param['from_domain'])) {
            // 部分一致検索を行う
            $query->where('from_domain', 'like', '%'.$where_param['from_domain'].'%');
        }

        // 検索条件：オプトステータス
        if (isset($where_param['opt_status'])) {
            if ($where_param['opt_status'] === self::OPT_STATUS_IN) {
                // オプトインの場合
                $query->where('opt_in_flag', '=', true);
            } elseif ($where_param['opt_status'] === self::OPT_STATUS_OUT) {
                // オプトアウトの場合
                $query->where('opt_out_flag', '=', true);
            } elseif ($where_param['opt_status'] === self::OPT_STATUS_EITHER_NO) {
                // オプトイン、オプトアウトどちらでもない場合
                $query->where('opt_in_flag', '=', false);
                $query->where('opt_out_flag', '=', false);
            }
        }

        // 検索条件：オプト変更日時
        if (!empty($where_param['opt_status_change_date']['from'])) {
            $query->where('opt_status_change_date', '>=', $where_param['opt_status_change_date']['from']);
        }
        if (!empty($where_param['opt_status_change_date']['to'])) {
            $query->where('opt_status_change_date', '<=', $where_param['opt_status_change_date']['to']);
        }

        // 検索条件：オプトイン時間
        if (!empty($where_param['opt_in_date']['from'])) {
            $query->where('opt_in_date ', '>=', $where_param['opt_in_date']['from']);
        }
        if (!empty($where_param['opt_in_date']['to'])) {
            $query->where('opt_in_date ', '<=', $where_param['opt_in_date']['to']);
        }

        // 検索条件：オプトアウト時間
        if (!empty($where_param['opt_out_date']['from'])) {
            $query->where('opt_out_date', '>=', $where_param['opt_out_date']['from']);
        }
        if (!empty($where_param['opt_out_date']['to'])) {
            $query->where('opt_out_date', '<=', $where_param['opt_out_date']['to']);
        }

        // 登録日時の新しい順でソート
        $query->orderBy('ins_date', 'desc');

        if ($limit_cnt) {
            // 取得するレコード数に指定がある場合
            return $query->paginate($limit_cnt);
        } else {
            // 取得するレコード数の指定が無い(0)の場合は全て取得
            return $query->get();
        }
    }
}
