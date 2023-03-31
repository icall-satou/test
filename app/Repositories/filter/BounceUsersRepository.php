<?php

namespace App\Repositories\filter;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BounceUsersRepository implements BounceUsersRepositoryInterface
{
    const CONNECTION_NAME = "bounce_users";     //接続するコレクション名
    const TYPE_PERMANENT = "Permanent";         // バウンスタイプ：「恒久的エラー」
    const SUB_TYPE_GENERAL_VALUE = "2";         // ステータス：「その他」の値
    const SUB_TYPE_ALL_VALUE = "8";             // ステータス：「全て」の値

    // 「ステータス」項目で複数条件を追加する必要のある選択肢
    const SUB_TYPE_SET_MULTI_CONDITIONS = [
        self::SUB_TYPE_GENERAL_VALUE,
        self::SUB_TYPE_ALL_VALUE
    ];

    /**
     * 指定されたバウンスデータを検索フォームの条件で取得する
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  string   $client_code        顧客コード
     * @param  array    $where_param        検索条件
     * @return object                       bounce_usersコレクションの検索結果
     */
    public function getOptBounceDataBySearchForm($limit_cnt, $client_code, $where_param)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter').$client_id.".".$client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        if (empty(config('database.connections.'.$db_connection_name))) {
            // 接続設定が無い場合はエラー画面にリダイレクト
            abort(403);
        }

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table(self::CONNECTION_NAME);

        $query->select('mail_address', 'send_date', 'type', 'sub_type');

        // 検索条件：メールアドレス
        if (!empty($where_param['mail_address'])) {
            // 部分一致検索を行う
            $query->where('mail_address', 'like', '%'.$where_param['mail_address'].'%');
        }

        // 検索条件：バウンス変更日時
        if (!empty($where_param['send_date']['from'])) {
            $query->where('send_date', '>=', $where_param['send_date']['from']);
        }
        if (!empty($where_param['send_date']['to'])) {
            $query->where('send_date', '<=', $where_param['send_date']['to']);
        }

        // 検索条件：バウンスタイプ
        if (!empty($where_param['type'])) {
            $query->where('type', '=', $where_param['type']);
        }

        // 検索条件：ステータス
        if (!empty($where_param['sub_type'])) {
            if (in_array($where_param['sub_type'], self::SUB_TYPE_SET_MULTI_CONDITIONS)) {
                $query->whereIn('sub_type', config('const.search_bounce.SUB_TYPE_VALUE_LIST')[$where_param['sub_type']][$where_param['type']]);
            } else {
                $query->where('sub_type', '=', config('const.search_bounce.SUB_TYPE_VALUE_LIST')[$where_param['sub_type']]);
            }
        }

         // バウンス変更日時の新しい順でソート
        $query->orderBy('send_date', 'desc');

        if ($limit_cnt) {
            // 取得するレコード数に指定がある場合
            return $query->paginate($limit_cnt);
        } else {
            // 取得するレコード数の指定が無い(0)の場合は全て取得
            return $query->get();
        }
    }
}
