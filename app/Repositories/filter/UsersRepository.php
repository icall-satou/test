<?php

namespace App\Repositories\filter;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientRoleRepositoryInterface;
use App\Libs\CommonStringClass;

class UsersRepository implements UsersRepositoryInterface
{
    protected $client_role_repository;

    public function __construct(D_ClientRoleRepositoryInterface $client_role_repository)
    {
        $this->client_role_repository = $client_role_repository;
    }

    /**
     * 指定されたオプトデータを検索フォームの条件で取得する
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  array    $where_param        検索条件（顧客コードは必須）
     * @param  int      $page_number        ページ番号（カスタムする場合は指定）
     * @return object                       usersコレクションの検索結果
     */
    public function getOptDataBySearchForm($limit_cnt, $where_param, $page_number = null)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $wildcard_symbol = config('const.OPT_SYMBOL_MASK')[$client_id] ?? config('const.DEFAULT_WILDCARD_SYMBOL'); // OPTのマスク記号
        $can_opt_view = Gate::allows('auth_view', 'OPT');
        $wildcard_flag = false;

        // ロールデータの、wildcard_countを取得
        $role_data = $this->client_role_repository->getClientRole($user->id);
        $wildcard_flag = $role_data->wildcard_flag ?? false;
        $wildcard_count = $role_data->wildcard_count ?? 0;
        $db_connection_name = config('database.filter') . $client_id . "." . $where_param["client_code"];

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table('users');

        // 検索条件：メールアドレス
        if (!empty($where_param['mail_address'])) {
            $search_term = $where_param['mail_address'];

            $is_not_opt_auth = !$can_opt_view;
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

        // デフォルトでオプトステータスがアウトのユーザーのみ表示
        $query->where('opt_out_flag', '=', true);

        // 検索条件：オプトアウト時間
        if (isset($where_param['opt_out_date']['from']) && !empty($where_param['opt_out_date']['from'])) {
            $query->where('opt_out_date', '>=', $where_param['opt_out_date']['from']);
        }
        if (isset($where_param['opt_out_date']['to']) && !empty($where_param['opt_out_date']['to'])) {
            $query->where('opt_out_date', '<=', $where_param['opt_out_date']['to']);
        }

        // ソート
        if (!empty($where_param['sort_column']) && !empty($where_param['sort_order'])) {
            $is_mask_mail_sort = $where_param['sort_column'] === 'mail_address' && $wildcard_flag && !$can_opt_view;

            if (!$is_mask_mail_sort) {
                // マスク化条件を満たさない場合、DB側でソート(mail_addressカラムも含む)
                $query->orderBy($where_param['sort_column'], $where_param['sort_order']);
            }
        }

        // 取得するレコード数の指定がある場合
        if ($limit_cnt) {
            if ($page_number) {
                // ページ番号が指定されている場合
                $result = $query->paginate($limit_cnt, ['*'], 'page', $page_number);
            } else {
                $result = $query->paginate($limit_cnt);
            }
        } else {
            // 取得するレコード数の指定が無い(0)の場合は全て取得
            $result = $query->get();
        }

        // * のマスク処理
        // mail_addressカラムにreplaceStringToAsterisk関数を適用
        if (!$can_opt_view && $wildcard_flag) {
            // 情報表示権限が無効 かつ wildcard_flagがtrueの場合
            $result->transform(function ($item) use ($wildcard_count, $wildcard_symbol) {
                if (isset($item['mail_address'])) {
                    $item['mail_address'] = CommonStringClass::replaceStringToAsterisk($item['mail_address'], $wildcard_count, $wildcard_symbol);
                } else {
                    $item['mail_address'] = ''; // または適切なデフォルト値を設定
                }
                return $item;
            });

            // マスク化が有効で、情報表示権限が無効で、mail_addressカラムのソートの場合、マスク化した後でソートし直す
            if (!empty($where_param['sort_column']) && $where_param['sort_column'] === 'mail_address') {
                $sort_order = $where_param['sort_order'] === 'desc';
                // ページネーションのため、コレクションだけをソートして再設定
                // SORT_REGULAR: 通常の比較 bool値でソート true: 降順 false: 昇順
                $sorted_items = $result->getCollection()->sortBy('mail_address', SORT_REGULAR, $sort_order);
                $result->setCollection($sorted_items);
            }
        }

        // 念のための小文字変換
        $result->transform(function ($item) {
            if (isset($item['mail_address'])) {
                $item['mail_address'] = CommonStringClass::normalizeMailAddress($item['mail_address']);
            }
            return $item;
        });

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

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table('users');

        // 検索条件を指定
        $query->where('_id', '=', $user_id);

        // 念のための小文字変換
        $result = $query->first();
        if ($result && isset($result['mail_address'])) {
            $result['mail_address'] = CommonStringClass::normalizeMailAddress($result['mail_address']);
        }

        return $result;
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

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table('users');

        // 対象のオプトデータを削除
        $query->where('_id', "=", $user_id);
        $query->delete();
    }
}
