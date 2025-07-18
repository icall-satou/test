<?php

namespace App\Repositories\iPAX_Client_Manage\Warmup;

use App\Models\iPAX_Client_Manage\D_WarmupSetting;
use Illuminate\Support\Facades\DB;

/**
 * ウォームアップ設定データリポジトリ
 */
class D_WarmupSettingRepository implements D_WarmupSettingRepositoryInterface
{
    /**
     * 検索条件に合致するウォームアップ設定情報を取得する
     * （withを利用して紐づく各グループの詳細データを取得）
     * @param  int $display_count 表示件数
     * @param  array $where_param 検索条件
     * @param  int $page_number ページ番号（オプション）
     * @return App\Models\iPAX_Client_Manage\D_WarmupSetting ウォームアップ設定情報
     */
    public function getWarmupSettingDataBySearchFormForDataTable($display_count, $where_param, $page_number = null)
    {
        $query = D_WarmupSetting::with([
            'client',
            'addressGroup',
            'mailContentGroup',
            'scheduleGroup.scheduleDetails',
        ]);

        // 検索条件：顧客id
        if (!empty($where_param['client_id'])) {
            $query->where('client_id', $where_param['client_id']);
        }

        // 検索条件：顧客コード
        if (!empty($where_param['client_code'])) {
            $query->where('client_code', $where_param['client_code']);
        }

        // 検索条件：ステータス
        if (!empty($where_param['status'])) {
            $query->where('status', $where_param['status']);
        }

        // 検索条件：ローカルパート
        if (!empty($where_param['local_part'])) {
            $query->where('local_part', 'like', '%' . $where_param['local_part'] . '%');
        }

        // 検索条件：Fromドメイン
        if (!empty($where_param['from_domain'])) {
            $query->where('from_domain', 'like', '%' . $where_param['from_domain'] . '%');
        }
        // 検索条件：宛先アドレスグループ
        if (!empty($where_param['address_group_name'])) {
            // リレーションデータを検索
            $query->whereHas('addressGroup', function ($q) use ($where_param) {
                $q->where('group_name', $where_param['address_group_name']);
            });
        }

        // 検索条件：メールグループ
        if (!empty($where_param['mail_content_group_name'])) {
            // リレーションデータを検索
            $query->whereHas('mailContentGroup', function ($q) use ($where_param) {
                $q->where('group_name', $where_param['mail_content_group_name']);
            });
        }

        // 検索条件：スケジュールグループ
        if (!empty($where_param['schedule_group_name'])) {
            // リレーションデータを検索
            $query->whereHas('scheduleGroup', function ($q) use ($where_param) {
                $q->where('group_name', $where_param['schedule_group_name']);
            });
        }

        // 検索条件：登録日時
        if (!empty($where_param['ins_date']['from'])) {
            $query->where('ins_date', '>=', $where_param['ins_date']['from']);
        }
        if (!empty($where_param['ins_date']['to'])) {
            $query->where('ins_date', '<=', $where_param['ins_date']['to']);
        }

        // 検索条件：開始日時
        if (!empty($where_param['start_date']['from'])) {
            $query->where('start_date', '>=', $where_param['start_date']['from']);
        }
        if (!empty($where_param['start_date']['to'])) {
            $query->where('start_date', '<=', $where_param['start_date']['to']);
        }

        // ソート処理：ハイブリッドアプローチ
        // リレーション先でのソートが必要な場合のみJOINを使用、それ以外はEloquent標準
        if (!empty($where_param['sort_column']) && !empty($where_param['sort_order'])) {
            $sort_column = $where_param['sort_column'];
            $sort_order = $where_param['sort_order'];

            switch ($sort_column) {
                case 'address_group_name':
                    // リレーション先でのソート：LEFT JOINを使用してNULL値も考慮
                    $query->leftJoin('M_WarmupAddressGroup as wag', 'D_WarmupSetting.address_group_id', '=', 'wag.id')
                        ->orderBy('wag.group_name', $sort_order)
                        ->orderBy('wag.is_deleted', 'asc')
                        ->orderBy('wag.is_updated', 'asc')
                        ->select('D_WarmupSetting.*');
                    break;
                case 'mail_content_group_name':
                    $query->leftJoin('M_WarmupMailContentGroup as wmcg', 'D_WarmupSetting.mail_content_group_id', '=', 'wmcg.id')
                        ->orderBy('wmcg.group_name', $sort_order)
                        ->orderBy('wmcg.is_deleted', 'asc')
                        ->orderBy('wmcg.is_updated', 'asc')
                        ->select('D_WarmupSetting.*');
                    break;
                case 'schedule_group_name':
                    $query->leftJoin('M_WarmupScheduleGroup as wsg', 'D_WarmupSetting.schedule_group_id', '=', 'wsg.id')
                        ->orderBy('wsg.group_name', $sort_order)
                        ->orderBy('wsg.is_deleted', 'asc')
                        ->orderBy('wsg.is_updated', 'asc')
                        ->select('D_WarmupSetting.*');
                    break;
                case 'client_name':
                    $query->leftJoin('M_Client as mc', 'D_WarmupSetting.client_id', '=', 'mc.client_id')
                        ->orderBy('mc.client_name', $sort_order)
                        ->select('D_WarmupSetting.*');
                    break;
                case 'end_date':
                    // 完了予定日のソートはPHP側で行うため、ここではデフォルトソートを適用
                    $query->orderBy('ins_date', 'desc');
                    break;
                default:
                    // その他のカラム：Eloquent標準のorderByを使用
                    if (in_array($sort_column, ['id', 'status', 'local_part', 'from_domain', 'ins_date', 'start_date'])) {
                        $query->orderBy($sort_column, $sort_order);
                    } else {
                        // デフォルトソート
                        $query->orderBy('ins_date', 'desc');
                    }
                    break;
            }
        } else {
            // デフォルトソート：登録日時の新しい順
            $query->orderBy('ins_date', 'desc');
        }

        // ページネーション
        if ($display_count > 0) {
            if ($page_number) {
                // ページ番号が指定されている場合
                $result = $query->paginate($display_count, ['*'], 'page', $page_number);
            } else {
                $result = $query->paginate($display_count);
            }
        } else {
            // 取得するレコード数の指定が無い(0)の場合は全て取得
            $result = $query->get();
        }

        return $result;
    }

    /**
     * ウォームアップ設定情報の登録
     * @param   array   $data   登録データ
     * @return  int             登録ID
     */
    public function store($data)
    {
        return D_WarmupSetting::create($data);
    }

    /**
     * ウォームアップ設定情報の中止
     * @param   int     $id     中止対象のID
     * @return  int             中止したレコード数
     */
    public function stop($id)
    {
        // ウォームアップ設定のステータスを中止済みに更新
        return D_WarmupSetting::where('id', $id)
            ->update([
                'status' => array_search('中止済み', config('const.warmup_history.WARMUP_STATUS')),
                'stop_date' => date('Y-m-d H:i:s')
            ]);
    }

    /**
     * ウォームアップ設定情報の削除
     * @param   int     $id     削除対象のID
     * @return  int             削除したレコード数
     */
    public function delete($id)
    {
        return D_WarmupSetting::where('id', $id)->delete();
    }

    /**
     * ウォームアップ設定情報の更新
     * @param int   $id     更新対象のID
     * @param array $data   更新データ
     * @return int           更新したレコード数
     */
    public function update($id, $data)
    {
        // 既存レコードを更新
        return D_WarmupSetting::where('id', $id)->update($data);
    }

    /**
     * IDからウォームアップ設定情報を取得
     *
     * @param int $id
     * @return \App\Models\iPAX_Client_Manage\D_WarmupSetting|null
     */
    public function getById($id)
    {
        return D_WarmupSetting::findOrFail($id);
    }

    /**
     * MongoDB IDからウォームアップ設定情報を取得
     *
     * @param string $client_code 顧客コード
     * @param string $mongo_id MongoDB ID
     * @return \App\Models\iPAX_Client_Manage\D_WarmupSetting|null
     */
    public function getByMongoId($client_code, $mongo_id)
    {
        return D_WarmupSetting::where('client_code', $client_code)
            ->where('warmup_mongo_id', $mongo_id)
            ->first();
    }

    /**
     * 複数のウォームアップ設定情報のステータスを一括更新する
     *
     * @param array $mongo_ids MongoDB ID 配列
     * @param array $data 更新データ
     * @return int 更新したレコード数
     */
    public function updateByMongoIds(array $mongo_ids, array $data)
    {
        return D_WarmupSetting::whereIn('warmup_mongo_id', $mongo_ids)
            ->update($data);
    }

    /**
     * 指定されたFROMアドレス（ローカルパート + ドメイン）とステータスに完全一致する設定を取得する
     * @param  string $local_part    ローカルパート（完全一致）
     * @param  string $from_domain   Fromドメイン（完全一致）
     * @param  array  $status_list   ステータスリスト
     * @return \Illuminate\Database\Eloquent\Collection ウォームアップ設定情報
     */
    public function findExactFromAddressAndStatus($local_part, $from_domain, array $status_list = [])
    {
        $query = D_WarmupSetting::with([
            'client',
            'addressGroup',
            'mailContentGroup',
            'scheduleGroup.scheduleDetails' // スケジュール詳細も一緒に取得
        ]);

        // ローカルパートとFromドメインで完全一致検索
        $query->where('local_part', $local_part);
        $query->where('from_domain', $from_domain);

        // ステータスリストが指定されている場合は条件に追加
        if (!empty($status_list)) {
            $query->whereIn('status', $status_list);
        }

        // 登録日時の新しい順でソート
        $query->orderBy('ins_date', 'desc');

        return $query->get();
    }
}
