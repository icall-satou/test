<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

interface D_VariousDocumentRepositoryInterface
{
    /**
     * 指定されたIDの資料ファイルを情報を取得する
     * @param int      $id    ID
     * @return array          D_VariousDocumentのデータ
     */
    public static function getVariousDocument($id);

    /**
     * 全ての資料ファイルを取得する
     * @return array          D_VariousDocumentのデータ
     */
    public static function getAllVariousDocument();

    /**
     * 資料ファイルの保存
     * @param array $data
     * @return void
     */
    public static function storeVariousDocument($data);

    /**
     * 資料ファイルの並び順の更新
     * @param array $sort_orders 並び順を示すID配列
     * @return void
     */
    public static function sortUpdateVariousDocument($sort_orders);

    /**
     * 資料ファイルの編集
     * @param int $id
     * @param array $data
     * @return void
     */
    public static function editVariousDocument($id, $data);

    /**
     * 資料ファイルの削除
     * @param int $id
     * @return void
     */
    public static function deleteVariousDocument($id);

    /**
     * ファイル名から資料ファイル情報を取得する
     * @param string $file_name ファイル名
     * @return array          D_VariousDocumentのデータ
     */
    public static function getVariousDocumentByFilename($file_name);
}
