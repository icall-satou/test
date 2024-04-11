<?php

namespace App\Repositories\iPAX_Client_Manage\Announcement;

use App\Repositories\iPAX_Client_Manage\Announcement\D_AnnouncementRepositoryInterface;
use App\Models\iPAX_Client_Manage\D_Announcement;

class D_AnnouncementRepository implements D_AnnouncementRepositoryInterface
{

    /**
     * お知らせを登録する
     * @param array $data
     * @return int
     */
    public function store($data)
    {
        // D_Announcementテーブルにデータを登録
        $create = D_Announcement::create([
            'title' => $data['announcement_title'],
            'message' => $data['announcement_message'],
        ]);

        return $create->id;
    }

    /**
     * お知らせを全て取得する
     * @return array
     */
    public function all()
    {
        // D_Announcementテーブルからデータを取得
        $announcement = D_Announcement::orderBy('id', 'desc')->get();
        return $announcement;
    }

    /**
     * 緊急お知らせをfindで取得する
     * @param int $id
     * @return array
     */
    public function find($id)
    {
        // D_Announcementテーブルからデータを取得
        $announcement = D_Announcement::find($id);
        return $announcement;
    }

    /**
     * 緊急お知らせをupdateする
     * @param int $id
     * @param array $data
     */
    public function update($id, $data)
    {
        // D_Announcementテーブルのデータを更新
        D_Announcement::where('id', $id)->update([
            'title' => $data['announcement_title'],
            'message' => $data['announcement_message'],
        ]);
    }

    /**
     * 緊急お知らせをdeleteする
     * @param int $id
     */
    public function delete($id)
    {
        // D_Announcementテーブルのデータを削除
        D_Announcement::where('id', $id)->delete();
    }
}
