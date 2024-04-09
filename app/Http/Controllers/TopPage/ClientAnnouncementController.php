<?php

namespace App\Http\Controllers\TopPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Dashboard\ClientAnnouncementRequest;
use Illuminate\Support\Facades\Auth;
use App\Repositories\iPAX_Client_Manage\Announcement\D_ClientAnnouncementRepositoryInterface;

class ClientAnnouncementController extends Controller
{
    private $client_announcement_repository;
    const MODAL_STORE = 'store'; // 非同期通信時、登録する場合のID 更新の場合は数値

    public function __construct(
        D_ClientAnnouncementRepositoryInterface $client_announcement_repository
    ) {
        $this->client_announcement_repository = $client_announcement_repository;
    }

    /**
     * 管理者通知のモーダルウィンドウ表示時の処理
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $id = $request->id; // 管理者通知お知らせID storeの場合は新規登録

        // 登録フォームの表示
        if ($id === self::MODAL_STORE) {
            return view('dashboard.modal_client_announcement');
        } else {
            // 更新フォームの表示
            // モーダルウィンドウに表示するデータを取得
            $client_data = $this->client_announcement_repository->find($id);
            return view('dashboard.modal_client_announcement', compact('client_data'));
        }
    }

    /**
     * 管理者通知登録時の処理
     * @param ClientAnnouncementRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(ClientAnnouncementRequest $request)
    {
        $client_id = Auth::user()->client_id;

        $request_data = $request->safe()->merge(['client_id' => $client_id])
            ->only(
                ['client_id', 'client_message']
            );

        $create_id = $this->client_announcement_repository->store($request_data);

        return response()->json(['message' => '管理者通知を登録しました', 'id' => $create_id]);
    }

    /**
     * 管理者通知更新時の処理
     * @param ClientAnnouncementRequest $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(ClientAnnouncementRequest $request, $id)
    {
        $client_data = $this->client_announcement_repository->find($id);
        if (empty($client_data)) {
            return response()->json(['errors' => ['管理者通知の更新に失敗しました']], 404);
        }

        $update_data = $request->client_message;

        $this->client_announcement_repository->update($id, $update_data);
        return response()->json(['message' => '管理者通知を更新しました']);
    }

    /**
     * 管理者通知削除時の処理
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($id)
    {
        $client_data = $this->client_announcement_repository->find($id);
        if (empty($client_data)) {
            return response()->json(['errors' => ['管理者通知の削除に失敗しました']], 404);
        }

        $this->client_announcement_repository->delete($id);
        return response()->json(['message' => '管理者通知を削除しました']);
    }
}
