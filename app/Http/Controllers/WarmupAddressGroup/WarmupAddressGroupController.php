<?php

namespace App\Http\Controllers\WarmupAddressGroup;

use App\Http\Controllers\Controller;
use App\Http\Requests\WarmupAddressGroup\AddressGroupRequest;
use App\Http\Requests\WarmupAddressGroup\DeleteAddressGroupRequest;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupAddressGroupRepositoryInterface;
use App\Repositories\iPAX_Client_Manage\Warmup\D_WarmupAddressRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * 宛先アドレスグループ管理コントローラー
 */
class WarmupAddressGroupController extends Controller
{
    protected $M_WarmupAddressGroup_repository;
    protected $D_WarmupAddress_repository;

    public function __construct(
        M_WarmupAddressGroupRepositoryInterface $M_WarmupAddressGroup_repository,
        D_WarmupAddressRepositoryInterface $D_WarmupAddress_repository
    ) {
        $this->M_WarmupAddressGroup_repository = $M_WarmupAddressGroup_repository;
        $this->D_WarmupAddress_repository = $D_WarmupAddress_repository;
    }

    /**
     * TOP画面（編集画面を兼ねる）
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        $group_name = "";
        $mail_address_list_text = "";
        $id = $request->id;
        $op = $request->op;
        $op_name = "登録";
        $route_name = route('warmup_address_group.store');

        if (!empty($id)) {
            // 編集対象のデータを取得
            $edit_target_data = $this->M_WarmupAddressGroup_repository->getById($id);

            // 対象のデータが無かった場合はTOP画面へリダイレクト
            if (empty($edit_target_data)) {
                return redirect()->route('warmup_address_group.index')
                    ->withErrors(['errors' => '編集対象のデータが見つかりません。']);
            }

            $group_name = $edit_target_data->group_name;

            // 宛先アドレス一覧を取得
            $warmup_addresses = $this->D_WarmupAddress_repository->getByGroupId($id);
            $mail_address_list = $warmup_addresses->pluck('mail_address')->toArray();
            $mail_address_list_text = implode("\n", $mail_address_list);

            $op_name = "更新";
            $route_name = route('warmup_address_group.update', ['id' => $id]);
        }

        // 登録済み一覧データを取得
        $warmup_address_group_list = $this->M_WarmupAddressGroup_repository->getAll();

        return view('warmup_address_group.index', compact(
            'group_name',
            'mail_address_list_text',
            'warmup_address_group_list',
            'id',
            'op',
            'op_name',
            'route_name'
        ));
    }

    /**
     * 登録処理
     * @param AddressGroupRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(AddressGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            // グループ情報を登録
            $group_data = [
                'group_name' => $request->group_name, // 挿入日や更新済みフラグ等ははデフォルト値を設定するため省略
            ];
            $group = $this->M_WarmupAddressGroup_repository->store($group_data);
            $group_id = $group->id;

            // 宛先アドレスを一括登録
            $records = array_map(function ($mail) use ($group_id) {
                return ['address_group_id' => $group_id, 'mail_address' => $mail];
            }, $request->mail_address_list);
            if (!empty($records)) {
                $this->D_WarmupAddress_repository->bulkInsert($records);
            }

            DB::commit();

            return redirect()->route('warmup_address_group.index')
                ->with('message', $request->group_name . " を登録しました。");
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('warmup_address_group.index')
                ->withErrors(['errors' => '登録に失敗しました。']);
        }
    }

    /**
     * モーダル表示用のメソッド
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modal(Request $request)
    {
        // 宛先アドレスグループを取得
        $warmup_address_data = $this->M_WarmupAddressGroup_repository->getByIdAll($request->id);
        $warmup_address_group_name = $warmup_address_data->group_name ?? '';

        // warmup_addressesのデータが紐づいていない場合エラー
        if (empty($warmup_address_data->warmupAddresses)) {
            throw new \Exception('宛先アドレスが見つかりません。');
        }

        // 宛先アドレスをテキストに変換
        $warmup_address_text = $warmup_address_data->warmupAddresses->pluck('mail_address')->toArray();
        $warmup_address_text = implode("\n", $warmup_address_text);

        return view('warmup_address_group.modal', compact(
            'warmup_address_text',
            'warmup_address_group_name'
        ));
    }

    /**
     * 更新処理
     * @param AddressGroupRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(AddressGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            $original_group_id = $request->id;

            // 更新対象のデータを取得
            $target_data = $this->M_WarmupAddressGroup_repository->getById($original_group_id);
            // 対象のデータが無かった場合はTOP画面へリダイレクト
            if (empty($target_data)) {
                return redirect()->route('warmup_address_group.index');
            }

            // グループ情報を更新 or 新規登録(D_WarmupSettingで使用中なら新規インサート)
            $group_data = [
                'group_name' => $request->group_name, // 挿入日や更新済みフラグ等ははデフォルト値を設定するため省略
            ];
            // D_WarmupSetting使用状況をチェックしてupsert
            $group = $this->M_WarmupAddressGroup_repository->upsertByWarmupSetting(
                $original_group_id,
                $group_data
            );
            $target_group_id = $group->id;

            // 宛先アドレス：差分更新
            // 既存宛先アドレスを取得
            $existing_addresses = $this->D_WarmupAddress_repository->getByGroupId($target_group_id);
            $existing_emails = $existing_addresses->pluck('mail_address')->toArray();
            $new_emails = $request->mail_address_list;

            // 削除対象 = 既存にあり新規にない
            $to_delete = array_diff($existing_emails, $new_emails);
            // 追加対象 = 新規にあり既存にない
            $to_add = array_diff($new_emails, $existing_emails);

            // 不要アドレス一括削除
            $to_delete_ids = [];
            foreach ($existing_addresses as $addr) {
                if (in_array($addr->mail_address, $to_delete)) {
                    $to_delete_ids[] = $addr->id;
                }
            }
            if (!empty($to_delete_ids)) {
                $this->D_WarmupAddress_repository->bulkDelete($to_delete_ids);
            }

            // 新規宛先アドレス一括登録
            $add_records = array_map(function ($mail) use ($target_group_id) {
                return ['address_group_id' => $target_group_id, 'mail_address' => $mail];
            }, $to_add);
            if (!empty($add_records)) {
                $this->D_WarmupAddress_repository->bulkInsert($add_records);
            }

            DB::commit();

            return redirect()->route('warmup_address_group.index')
                ->with('message', $request->group_name . ' を更新しました。');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('warmup_address_group.index')
                ->withErrors(['errors' => '更新に失敗しました。']);
        }
    }

    /**
     * 削除処理
     * @param DeleteAddressGroupRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(DeleteAddressGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            $address_group_id = $request->id;

            // 削除対象のデータを取得
            $target_data = $this->M_WarmupAddressGroup_repository->getById($address_group_id);
            // 対象のデータが無かった場合はTOP画面へリダイレクト
            if (empty($target_data)) {
                return redirect()->route('warmup_address_group.index')
                    ->withErrors(['errors' => '削除データが正しくありません。']);
            }

            // ウォームアップ設定で使用されているかチェック
            $in_use = $this->M_WarmupAddressGroup_repository->isUsedInWarmupSetting($address_group_id);

            if ($in_use) {
                // 使用中の場合は論理削除のみ実施（データは残す）
                $this->M_WarmupAddressGroup_repository->softDelete($address_group_id);
            } else {
                // 未使用の場合は物理削除
                // 関連する宛先アドレスを先に削除
                $this->D_WarmupAddress_repository->deleteByGroupId($address_group_id);
                // グループを物理削除
                $this->M_WarmupAddressGroup_repository->delete($address_group_id);
            }

            DB::commit();

            return redirect()->route('warmup_address_group.index')
                ->with('message', $target_data->group_name . " を削除しました。");
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('warmup_address_group.index')
                ->withErrors(['errors' => '削除に失敗しました。']);
        }
    }
}
