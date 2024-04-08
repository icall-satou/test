<?php

namespace App\Http\Controllers\TopPage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\AnnouncementRequest;
use Illuminate\Http\Request;
use App\Repositories\iPAX_Client_Manage\Announcement\D_AnnouncementRepositoryInterface;

class AnnouncementController extends Controller
{

    protected $announcement_repository;

    public function __construct(
        D_AnnouncementRepositoryInterface $announcement_repository
    ) {
        $this->announcement_repository = $announcement_repository;
    }

    // モーダルウィンドウ表示時の処理
    public function index(Request $request)
    {
        $id = $request->id; // 緊急お知らせID storeの場合は新規登録

        // 登録フォームの表示
        if ($id === 'store') {
            return view('dashboard.modal_announcement');
        } else {
            // 更新フォームの表示
            // モーダルウィンドウに表示するデータを取得
            $announcement_data = $this->announcement_repository->find($id);
            return view('dashboard.modal_announcement', compact('announcement_data'));
        }
    }

    // 登録時の処理
    public function store(AnnouncementRequest $request)
    {
        $request_data = $request->safe(['announcement_title', 'announcement_message']);

        $create_id = $this->announcement_repository->store($request_data);

        return response()->json(['message' => 'お知らせを登録しました', 'id' => $create_id]);
    }

    // 更新時の処理
    public function update(AnnouncementRequest $request, $id)
    {
        $announcement_data = $this->announcement_repository->find($id);
        if (empty($announcement_data)) {
            return response()->json(['message' => 'お知らせの更新に失敗しました'], 404);
        }

        $update_data = $request->safe(['announcement_title', 'announcement_message']);

        $this->announcement_repository->update($id, $update_data);
        return response()->json(['message' => 'お知らせを更新しました']);
    }

    // 削除時の処理
    public function delete($id)
    {
        $announcement_data = $this->announcement_repository->find($id);
        if (empty($announcement_data)) {
            return response()->json(['message' => 'お知らせの削除に失敗しました'], 404);
        }

        $this->announcement_repository->delete($id);
        return response()->json(['message' => 'お知らせを削除しました']);
    }
}
