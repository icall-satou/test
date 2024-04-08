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

    public function __construct(
        D_EmergencyAnnouncementRepositoryInterface $emergency_announcement_repository
    ) {
        $this->emergency_announcement_repository = $emergency_announcement_repository;
    }

    // モーダルウィンドウ表示時の処理
    public function index(Request $request)
    {
        $id = $request->id; // 緊急お知らせID storeの場合は新規登録

        // 登録フォームの表示
        if ($id === 'store') {
            return view('dashboard.modal_emergency_announcement');
        } else {
            // 更新フォームの表示
            // モーダルウィンドウに表示するデータを取得
            $emergency_data = $this->emergency_announcement_repository->find($id);
            return view('dashboard.modal_emergency_announcement', compact('emergency_data'));
        }
    }

    // 登録時の処理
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

    // 更新時の処理
    public function update(EmergencyRequest $request, $id)
    {
        $emergency_data = $this->emergency_announcement_repository->find($id);
        if (empty($emergency_data)) {
            return response()->json(['message' => '緊急連絡の更新に失敗しました'], 404);
        }

        $update_data = $request->emergency_message;

        $this->emergency_announcement_repository->update($id, $update_data);
        return response()->json(['message' => '緊急連絡を更新しました']);
    }

    // 削除時の処理
    public function delete($id)
    {
        $emergency_data = $this->emergency_announcement_repository->find($id);
        if (empty($emergency_data)) {
            return response()->json(['message' => '緊急連絡の削除に失敗しました'], 404);
        }

        $this->emergency_announcement_repository->delete($id);
        return response()->json(['message' => '緊急連絡を削除しました']);
    }
}
