<?php

namespace App\Repositories\filter;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Repositories\iPAX_Client_Manage\Client\D_ClientRoleRepositoryInterface;
use App\Libs\CommonStringClass;
use Aws\SesV2\SesV2Client;
use Aws\Exception\AwsException;
use Illuminate\Http\Client\RequestException;

class BounceUsersRepository implements BounceUsersRepositoryInterface
{
    // 接続するコレクション名
    const BOUNCE_USERS_CONNECTION = "bounce_users";
    const BOUNCE_USERS_CONNECTION_DETAIL = "bounce_users_detail";
    const OPT_SETTING_AWS = "opt_setting_aws";
    const BOUNCE_BULK_DELETION = "bounce_bulk_deletion";

    const TYPE_PERMANENT = "Permanent";         // バウンスタイプ：「恒久的エラー」
    const SUB_TYPE_GENERAL_VALUE = "2";         // ステータス：「その他」の値
    const SUB_TYPE_ALL_VALUE = "8";             // ステータス：「全て」の値
    const DEFAULT_INSTANCE_NAME = "postfix-1";   // postfixのインスタンス名

    // 「ステータス」項目で複数条件を追加する必要のある選択肢
    const SUB_TYPE_SET_MULTI_CONDITIONS = [
        self::SUB_TYPE_GENERAL_VALUE,
        self::SUB_TYPE_ALL_VALUE
    ];

    protected $client_role_repository;

    public function __construct(D_ClientRoleRepositoryInterface $client_role_repository)
    {
        $this->client_role_repository = $client_role_repository;
    }

    /**
     * 指定されたバウンスデータを検索フォームの条件で取得する（bounce_users）
     * @param  int      $limit_cnt          取得するレコード数（0を指定すると全て取得）
     * @param  string   $client_code        顧客コード
     * @param  array    $where_param        検索条件
     * @param  int      $page_number        ページ番号（カスタムする場合は指定）
     * @return object                       bounce_usersコレクションの検索結果
     */
    public function getOptBounceDataBySearchForm($limit_cnt, $client_code, $where_param, $page_number = null)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $wildcard_symbol = config('const.OPT_SYMBOL_MASK')[$client_id] ?? config('const.DEFAULT_WILDCARD_SYMBOL'); // OPTのマスク記号
        $can_opt_view = Gate::allows('auth_view', 'OPT');

        // ロールデータの、wildcard_countを取得
        $role_data = $this->client_role_repository->getClientRole($user->id);
        $wildcard_flag = $role_data->wildcard_flag ?? false;
        $wildcard_count = $role_data->wildcard_count ?? 0;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        // 顧客ID、顧客コードに合わせて新規DB接続
        $query = DB::connection($db_connection_name)->table(self::BOUNCE_USERS_CONNECTION);

        // 検索条件：ID
        if (isset($where_param['id'])) {
            $query->where('_id', $where_param['id']);
        }

        // 検索条件：メールアドレス
        if (!empty($where_param['mail_address'])) {
            $search_term = $where_param['mail_address'];

            $has_wildcard = strpos($search_term, $wildcard_symbol) !== false;
            $is_wildcard_enabled = $wildcard_flag && $wildcard_count > 0;

            if (!$can_opt_view && $has_wildcard && $is_wildcard_enabled) {
                // OPT+の情報表示権限が無効、検索内容に 顧客指定のワイルドカード が含まれている、マスク化フラグが有効、ワイルドカード数が1以上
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
        if (!empty($where_param['sub_type']) && !empty($where_param['type'])) {
            if (in_array($where_param['sub_type'], self::SUB_TYPE_SET_MULTI_CONDITIONS)) {
                $query->whereIn('sub_type', config('const.search_bounce.SUB_TYPE_VALUE_LIST')[$where_param['sub_type']][$where_param['type']]);
            } else {
                $query->where('sub_type', '=', config('const.search_bounce.SUB_TYPE_VALUE_LIST')[$where_param['sub_type']]);
            }
        }

        // 検索条件：送信管理
        if (!empty($where_param['simple_error'])) {
            if ($where_param['simple_error'] === config('const.search_bounce.SIMPLE_ERROR_BLOCK')) {
                $query->where('simple_error_flag', false);
            } elseif ($where_param['simple_error'] === config('const.search_bounce.SIMPLE_ERROR_PAUSE')) {
                $query->where('simple_error_flag', true);
            }
        }

        // ソート条件
        if (!empty($where_param['sort_column']) && !empty($where_param['sort_order'])) {
            $is_mask_mail_sort = $where_param['sort_column'] === 'mail_address' && $wildcard_flag && !$can_opt_view;

            if (!$is_mask_mail_sort) {
                // マスク化条件を満たさない場合、DB側でソート(mail_addressカラムも含む)
                $query->orderBy($where_param['sort_column'], $where_param['sort_order']);
            }
        } else {
            // デフォルトソート: バウンス変更日時の新しい順
            $query->orderBy('send_date', 'desc');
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
     * 「bounce_users」「bounce_users_detail」「awsサプレッションリスト」から指定のメールアドレスのデータを削除する
     *  エラーハンドリングは行っていないため、コントローラー側でtry-catchを行う想定
     * @param  string   $client_code        顧客コード
     * @param  string   $mail_address       メールアドレス
     * @param  string   $instance_name      インスタンス名
     * @return void
     */
    public function deleteRelationBounceData($client_code, $mail_address, $instance_name = null): void
    {
        $client_id = Auth::user()->client_id;

        // 小文字変換
        $mail_address = CommonStringClass::normalizeMailAddress($mail_address);

        // インスタンス名が指定されていない場合はデフォルトのインスタンス名を設定
        if (!isset($instance_name)) {
            $instance_name = self::DEFAULT_INSTANCE_NAME;
        }

        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;

        // 「bounce_users」コレクションと「bounce_users_detail」コレクションに対して接続
        $bounce_users_query = DB::connection($db_connection_name)->table(self::BOUNCE_USERS_CONNECTION);
        $bounce_users_detail_query = DB::connection($db_connection_name)->table(self::BOUNCE_USERS_CONNECTION_DETAIL);

        // インスタンス名に対応するAWSのアクセス情報を取得
        $access = DB::connection($db_connection_name)
            ->table(self::OPT_SETTING_AWS)
            ->where('instance_name', $instance_name)->first();

        // サプレッションリストに対して接続
        $ses_v2_client = new SesV2Client(
            [
                'region' => $access['region'],
                'version' => 'latest',
                'credentials' => [
                    'key' => $access['access_key_id'],
                    'secret' => $access['secret_access_key']
                ]
            ]
        );

        // 「bounce_users」コレクションから該当のメールアドレス確認
        $user_exist = $bounce_users_query->where('mail_address', $mail_address)->first();

        // 「bounce_users_detail」コレクションから該当のメールアドレス確認
        $user_detail_exist = $bounce_users_detail_query->where('mail_address', $mail_address)->first();

        // 「awsサプレッションリスト」から該当のメールアドレスのデータを削除
        if (!$user_exist && !$user_detail_exist) {
            // 両方のコレクションに該当のメールアドレスのデータが存在しない場合
            throw new \Exception('該当のメールアドレスが存在しません');
        }

        try {
            // 片方・両方コレクションに該当のメールアドレスのデータが存在する場合
            // サプレッションリストから該当のメールアドレスを削除
            $ses_v2_client->deleteSuppressedDestination(['EmailAddress' => $mail_address]);
        } catch (AwsException $e) {
            if ((int)$e->getStatusCode() === 404) {
                // 404エラーの場合は成功として扱う
            } else {
                throw $e;
            }
        } catch (RequestException $e) {
            if ($e->hasResponse() && (int)$e->getResponse()->getStatusCode() === 404) {
                // 404エラーの場合は成功として扱う
            } else {
                throw $e;
            }
        } catch (\Exception $e) {
            throw $e;
        }

        // 「bounce_users」コレクションから該当のメールアドレスのデータを削除
        if ($user_exist) {
            $bounce_users_query->where('mail_address', $mail_address)->delete();
        }

        // 「bounce_users_detail」コレクションから該当のメールアドレスのデータを削除
        if ($user_detail_exist) {
            $bounce_users_detail_query->where('mail_address', $mail_address)->delete();
        }
    }


    /**
     * 指定のバウンスデータを、一括削除用のデータとして保存する
     * @param  string   $client_code        顧客コード
     * @param  array    $mail_address_list  削除メールアドレスリスト
     * @return void
     */
    public function saveBulkDeleteData($client_code, array $mail_address_list): void
    {
        $client_id = Auth::user()->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        $connection = DB::connection($db_connection_name);

        foreach ($mail_address_list as $mail_address) {
            $insert_data[] = [
                'mail_address' => CommonStringClass::normalizeMailAddress($mail_address),
                'ins_date' => date('Y-m-d H:i:s')
            ];
        }

        try {
            $result = $connection->table(self::BOUNCE_BULK_DELETION)->insert($insert_data);
            if (!$result) {
                throw new \Exception('一括削除用のデータ保存に失敗しました。');
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 11000) {
                throw new \Exception("重複したアドレスがあるため、中止しました。<br>エラー以前のデータは削除されます。");
            } else {
                throw new \Exception('一括削除用のデータ保存に失敗しました。');
            }
        }
    }


    /**
     * 一括削除用のデータ件数を取得する（bounce_bulk_deletion）
     * コレクションが空の場合は0を返す
     * @param  string   $client_code        顧客コード
     * @return int                          一括削除用のデータの件数
     */
    public function getBulkDeleteDataCount($client_code): int
    {
        $client_id = Auth::user()->client_id;
        $db_connection_name = config('database.filter') . $client_id . "." . $client_code;
        $connection = DB::connection($db_connection_name);

        // 失敗回数の上限値を取得
        $failure_count_limit = config('const.search_bounce.FAILURE_COUNT_LIMIT');

        // 「bounce_bulk_deletion」テーブルからデータ件数を取得
        // エラーコードがnull、または特定のエラーコード(429, 500, 503)で失敗回数が設定値未満のレコードをカウント
        $result = $connection->table(self::BOUNCE_BULK_DELETION)
            ->whereNull('error_code')
            ->orWhere(function ($query) use ($failure_count_limit) {
                $query->where('failure_count', '<', $failure_count_limit)
                    ->whereIn('error_code', config('const.search_bounce.RETRY_ERROR_CODE_LIST'));
            })
            ->count();

        return $result;
    }
}
