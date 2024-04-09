<?php

namespace App\Repositories\iPAX_Client_Manage\Announcement;

use App\Models\iPAX_Client_Manage\D_ClientAnnouncement;

class D_ClientAnnouncementRepository implements D_ClientAnnouncementRepositoryInterface
{

    /**
     * 緊急お知らせを登録する
     * @param array $data
     * @return int
     */
    public function store($data)
    {
        // D_Announcementテーブルにデータを登録
        $create =
            D_ClientAnnouncement::create([
                'client_account_id' => $data['client_id'],
                'message' => $data['client_message'],
            ]);

        return $create->id;
    }

    /**
     * 緊急お知らせをgetで取得する
     * @param int $client_account_id
     * @return array
     */
    public function get($client_account_id)
    {
        // D_Announcementテーブルからデータを取得
        $announcement = D_ClientAnnouncement::where('client_account_id', $client_account_id)
            ->orderBy('id', 'desc')
            ->get();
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
        $announcement = D_ClientAnnouncement::find($id);
        return $announcement;
    }

    /**
     * 緊急お知らせをupdateする
     * @param int $id
     * @param string $message
     */
    public function update($id, $message)
    {
        // D_Announcementテーブルのデータを更新
        D_ClientAnnouncement::where('id', $id)->update([
            'message' => $message,
        ]);
    }

    /**
     * 緊急お知らせをdeleteする
     * @param int $id
     */
    public function delete($id)
    {
        // D_Announcementテーブルのデータを削除
        D_ClientAnnouncement::where('id', $id)->delete();
    }
}
