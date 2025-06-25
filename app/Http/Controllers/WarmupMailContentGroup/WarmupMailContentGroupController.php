<?php

namespace App\Http\Controllers\WarmupMailContentGroup;

use App\Http\Controllers\Controller;
use App\Http\Requests\WarmupMailGroup\MailContentGroupRequest;
use App\Http\Requests\WarmupMailGroup\DeleteMailContentGroupRequest;
use App\Repositories\iPAX_Client_Manage\Warmup\M_WarmupMailContentGroupRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * メール内容グループ管理コントローラー
 */
class WarmupMailContentGroupController extends Controller
{
    protected $M_WarmupMailContentGroup_repository;

    public function __construct(
        M_WarmupMailContentGroupRepositoryInterface $M_WarmupMailContentGroup_repository
    ) {
        $this->M_WarmupMailContentGroup_repository = $M_WarmupMailContentGroup_repository;
    }

    /**
     * 一覧表示（編集画面を兼ねる）
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        $group_name = '';
        $mail_content_text = '';
        $id = $request->id;
        $op_name = '登録';
        $route_name = route('warmup_mail_group.store');

        if (!empty($id)) {
            $edit_target = $this->M_WarmupMailContentGroup_repository->getById($id);
            if (empty($edit_target)) {
                return redirect()->route('warmup_mail_group.index')
                    ->withErrors(['errors' => '編集対象のデータが見つかりません。']);
            }
            $group_name = $edit_target->group_name;
            $mail_content_text = $edit_target->mail_content;
            $op_name = '更新';
            $route_name = route('warmup_mail_group.update', ['id' => $id]);
        }

        $mail_content_group_list = $this->M_WarmupMailContentGroup_repository->getAll();

        return view('warmup_mail_group.index', compact(
            'group_name',
            'mail_content_text',
            'mail_content_group_list',
            'id',
            'op_name',
            'route_name'
        ));
    }

    /**
     * 登録処理
     *
     * @param MailContentGroupRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(MailContentGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = [
                'group_name'   => $request->group_name,
                'mail_content' => $request->mail_content_text,
            ];
            $this->M_WarmupMailContentGroup_repository->store($data);

            DB::commit();

            return redirect()->route('warmup_mail_group.index')
                ->with('message', $request->group_name . ' を登録しました。');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('warmup_mail_group.index')
                ->withErrors(['errors' => '登録に失敗しました。']);
        }
    }

    /**
     * モーダル表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modal(Request $request)
    {
        $data = $this->M_WarmupMailContentGroup_repository->getByIdAll($request->id);
        if (empty($data)) {
            throw new \Exception('データが見つかりません。');
        }

        $group_name = $data->group_name ?? '';
        $mail_content_text = $data->mail_content ?? '';

        return view('warmup_mail_group.modal', compact(
            'mail_content_text',
            'group_name'
        ));
    }

    /**
     * 更新処理
     *
     * @param MailContentGroupRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(MailContentGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            $id = $request->id;
            $target = $this->M_WarmupMailContentGroup_repository->getById($id);
            if (empty($target)) {
                return redirect()->route('warmup_mail_group.index');
            }

            $data = [
                'group_name'   => $request->group_name,
                'mail_content' => $request->mail_content_text,
            ];
            $this->M_WarmupMailContentGroup_repository->upsertByWarmupSetting($id, $data);

            DB::commit();

            return redirect()->route('warmup_mail_group.index')
                ->with('message', $request->group_name . ' を更新しました。');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('warmup_mail_group.index')
                ->withErrors(['errors' => '更新に失敗しました。']);
        }
    }

    /**
     * 削除処理
     *
     * @param DeleteMailContentGroupRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(DeleteMailContentGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            $id = $request->id;
            $target = $this->M_WarmupMailContentGroup_repository->getById($id);
            if (empty($target)) {
                return redirect()->route('warmup_mail_group.index')
                    ->withErrors(['errors' => '削除データが正しくありません。']);
            }

            // ウォームアップ設定で使用されているかチェック
            $in_use = $this->M_WarmupMailContentGroup_repository->isUsedInWarmupSetting($id);

            if ($in_use) {
                // 使用中の場合は論理削除のみ実施（データは残す）
                $this->M_WarmupMailContentGroup_repository->softDelete($id);
            } else {
                // 未使用の場合は物理削除
                $this->M_WarmupMailContentGroup_repository->delete($id);
            }

            DB::commit();

            return redirect()->route('warmup_mail_group.index')
                ->with('message', $target->group_name . ' を削除しました。');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('warmup_mail_group.index')
                ->withErrors(['errors' => '削除に失敗しました。']);
        }
    }
}
