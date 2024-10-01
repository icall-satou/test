<?php

namespace App\Repositories\filter;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientRoleRepositoryInterface;
use App\Libs\CommonStringClass;
use App\Libs\CommonMongoDBClass;

class UsersRepository implements UsersRepositoryInterface
{
    protected $client_role_repository;
    const DEFAULT_WILDCARD_SYMBOL = '*'; // ワイルドカード記号のデフォルト値

    public function __construct(D_ClientRoleRepositoryInterface $client_role_repository)
    {
        $this->client_role_repository = $client_role_repository;
    }

    /**
     * 指定されたオプトデータを検索フォームの条件で取得する
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  array    $where_param        検索条件（顧客コードは必須）
     *                                      ソート条件（キー：sort）は、ソートするカラムと昇順・降順の指定をセットにした配列を設定してください
     * @return object                       usersコレクションの検索結果
     */
    public function getOptDataBySearchForm($limit_cnt, $where_param)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $wildcard_symbol = config('const.OPT_SYMBOL_MASK')[$client_id] ?? self::DEFAULT_WILDCARD_SYMBOL; // OPTのマスク記号

        // ロールデータの、wildcard_countを取得
        $role_data = $this->client_role_repository->getClientRole($user->id);
        $wildcard_flag = $role_data->wildcard_flag ?? false;
        $wildcard_count = $role_data->wildcard_count ?? 0;

        $db_connection_name = config('database.filter') . $client_id . "." . $where_param["client_code"];
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        CommonMongoDBClass::checkDbConnectionSetting($db_connection_name);

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table('users');

        // 検索条件：メールアドレス
        if (!empty($where_param['mail_address'])) {
            $search_term = $where_param['mail_address'];

            $is_not_opt_auth = !Gate::allows('auth_view', 'OPT');
            $has_wildcard = strpos($search_term, $wildcard_symbol) !== false;
            $is_wildcard_enabled = $wildcard_flag && $wildcard_count > 0;

            if ($is_not_opt_auth && $has_wildcard && $is_wildcard_enabled) {
                // OPT+の情報表示権限が無効、検索内容に「*」が含まれている、マスク化フラグが有効、ワイルドカード数が1以上
                // 上記全てを満たす場合、マスク化有の前方一致検索を行う

                // 正規表現を構築 前方一致検索
                $regex_pattern = CommonStringClass::replaceWildcardToRegex($search_term, $wildcard_count, $wildcard_symbol);

                // mongoDBの正規表現検索
                $query->where('mail_address', 'regexp', new \MongoDB\BSON\Regex($regex_pattern, 'i')); // i: 大文字・小文字を区別しない
            } else {
                // 部分一致検索を行う
                $query->where('mail_address', 'like', '%' . $where_param['mail_address'] . '%');
            }
        }

        // 検索条件：FORMドメイン
        if (!empty($where_param['replace_domain'])) {
            // 部分一致検索を行う
            $query->where('replace_domain', 'like', '%' . $where_param['replace_domain'] . '%');
        }

        // 検索条件：オプトステータス
        // デフォルトでオプトステータスがアウトのユーザーのみ表示
        $query->where('opt_in_flag', '=', true);
        $query->where('opt_out_flag', '=', true);

        // 検索条件：オプト変更日時
        if (isset($where_param['opt_status_change_date']['from']) && !empty($where_param['opt_status_change_date']['from'])) {
            $query->where('opt_status_change_date', '>=', $where_param['opt_status_change_date']['from']);
        }
        if (isset($where_param['opt_status_change_date']['to']) && !empty($where_param['opt_status_change_date']['to'])) {
            $query->where('opt_status_change_date', '<=', $where_param['opt_status_change_date']['to']);
        }

        // 検索条件：オプトイン時間
        if (isset($where_param['opt_in_date']['from']) && !empty($where_param['opt_in_date']['from'])) {
            $query->where('opt_in_date ', '>=', $where_param['opt_in_date']['from']);
        }
        if (isset($where_param['opt_in_date']['to']) && !empty($where_param['opt_in_date']['to'])) {
            $query->where('opt_in_date ', '<=', $where_param['opt_in_date']['to']);
        }

        // 検索条件：オプトアウト時間
        if (isset($where_param['opt_out_date']['from']) && !empty($where_param['opt_out_date']['from'])) {
            $query->where('opt_out_date', '>=', $where_param['opt_out_date']['from']);
        }
        if (isset($where_param['opt_out_date']['to']) && !empty($where_param['opt_out_date']['to'])) {
            $query->where('opt_out_date', '<=', $where_param['opt_out_date']['to']);
        }

        // ソート
        if (isset($where_param['sort']) && !empty($where_param['sort'])) {
            foreach ($where_param['sort'] as $sort_setting) {
                $query->orderBy($sort_setting["sort_column_name"], $sort_setting["sort_order"]);
            }
        }

        if ($limit_cnt) {
            // 取得するレコード数に指定がある場合
            $result = $query->paginate($limit_cnt);
        } else {
            // 取得するレコード数の指定が無い(0)の場合は全て取得
            $result = $query->get();
        }

        // * のマスク処理
        // mail_addressカラムにreplaceStringToAsterisk関数を適用
        if (!Gate::allows('auth_view', 'OPT') && $wildcard_flag) {
            // 情報表示権限が無効 かつ wildcard_flagがtrueの場合
            $result->transform(function ($item) use ($wildcard_count, $wildcard_symbol) {
                if (isset($item['mail_address'])) {
                    $item['mail_address'] = CommonStringClass::replaceStringToAsterisk($item['mail_address'], $wildcard_count, $wildcard_symbol);
                } else {
                    $item['mail_address'] = ''; // または適切なデフォルト値を設定
                }
                return $item;
            });
        }

        return $result;
    }

    /**
     * ユーザーIDからオプトデータを取得する処理
     *
     * @param   string $user_id         オプトユーザーID
     * @param   string $client_code     顧客コード
     * @return  object
     */
    public function getOptDataByUserId($user_id, $client_code)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        if (empty(config('database.connections.' . $db_connection_name))) {
            // 接続設定が無い場合はエラー画面にリダイレクト
            abort(403);
        }
        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table('users');

        // 検索条件を指定
        $query->where('_id', '=', $user_id);

        return $query->first();
    }

    /**
     * オプトステータスを更新する処理
     *
     * @param   array     $update_data      更新するデータ
     * @param   string    $user_id          オプトユーザーID
     * @param   string    $client_code      顧客コード
     * @return  void
     */
    public function updateOptStatus($update_data, $user_id, $client_code)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        if (empty(config('database.connections.' . $db_connection_name))) {
            // 接続設定が無い場合はエラー画面にリダイレクト
            abort(403);
        }
        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table('users');

        $query->where('_id', "=", $user_id);
        $query->update($update_data);
    }

    /**
     * オプトデータを削除する処理
     *
     * @param   string  $user_id        削除対象のオプトユーザーID
     * @param   string  $client_code    顧客コード
     * @return  void
     */
    public function deleteOptData($user_id, $client_code)
    {
        $user = Auth::user();
        $client_id = $user->client_id;

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        // 選択した顧客コードに対してopt+のMongoDBの接続設定があるか確認
        if (empty(config('database.connections.' . $db_connection_name))) {
            // 接続設定が無い場合はエラー画面にリダイレクト
            abort(403);
        }
        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table('users');

        // 対象のオプトデータを削除
        $query->where('_id', "=", $user_id);
        $query->delete();
    }
}
