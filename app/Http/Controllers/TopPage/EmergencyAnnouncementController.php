<?php

namespace App\Http\Controllers\TopPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Dashboard\EmergencyRequest;
use Illuminate\Support\Facades\Auth;
use App\Repositories\iPAX_Client_Manage\Announcement\D_EmergencyAnnouncementRepositoryInterface;

class EmergencyAnnouncementController extends Controller
{
    private $emergency_announcement_repository;
    const MODAL_STORE = 'store'; // 非同期通信時、登録する場合のID 更新の場合は数値

    public function __construct(
        D_EmergencyAnnouncementRepositoryInterface $emergency_announcement_repository
    ) {
        $this->emergency_announcement_repository = $emergency_announcement_repository;
    }

    /**
     * 緊急お知らせのモーダルウィンドウ表示時の処理
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $id = $request->id; // 緊急お知らせID storeの場合は新規登録

        // 登録フォームの表示
        if ($id === self::MODAL_STORE) {
            return view('dashboard.modal_emergency_announcement');
        } else {
            // 更新フォームの表示
            // モーダルウィンドウに表示するデータを取得
            $emergency_data = $this->emergency_announcement_repository->find($id);
            return view('dashboard.modal_emergency_announcement', compact('emergency_data'));
        }
    }

    /**
     * 緊急お知らせ登録時の処理
     * @param EmergencyRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(EmergencyRequest $request)
    {
        $client_id = Auth::user()->client_id;

        $request_data = $request->safe()->merge(['client_id' => $client_id])
            ->only(
                ['client_id', 'emergency_message']
            );

        $create_id = $this->emergency_announcement_repository->store($request_data);

        return response()->json(['message' => '緊急連絡を登録しました', 'id' => $create_id]);
    }

    /**
     * 緊急お知らせ更新時の処理
     * @param EmergencyRequest $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(EmergencyRequest $request, $id)
    {
        $emergency_data = $this->emergency_announcement_repository->find($id);
        if (empty($emergency_data)) {
            return response()->json(['errors' => ['緊急連絡の更新に失敗しました']], 404);
        }

        $update_data = $request->emergency_message;

        $this->emergency_announcement_repository->update($id, $update_data);
        return response()->json(['message' => '緊急連絡を更新しました']);
    }

    /**
     * 緊急お知らせ削除時の処理
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($id)
    {
        $emergency_data = $this->emergency_announcement_repository->find($id);
        if (empty($emergency_data)) {
            return response()->json(['errors' => ['緊急連絡の削除に失敗しました']], 404);
        }

        $this->emergency_announcement_repository->delete($id);
        return response()->json(['message' => '緊急連絡を削除しました']);
    }
}
