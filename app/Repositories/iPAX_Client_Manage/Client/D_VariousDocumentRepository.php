<?php

namespace App\Repositories\iPAX_Client_Manage\Client;

use App\Models\iPAX_Client_Manage\D_VariousDocument;
use Illuminate\Support\Facades\DB;

class D_VariousDocumentRepository implements D_VariousDocumentRepositoryInterface
{
    /**
     * 指定されたIDの資料ファイルを情報を取得する
     * @param int      $id    ID
     * @return array          D_VariousDocumentのデータ
     */
    public static function getVariousDocument($id)
    {
        $query = D_VariousDocument::where('id', $id);
        return $query->first();
    }

    /**
     * 全ての資料ファイルを取得する
     * sort_order カラムの昇順を第1、ins_date カラム降順を第2ソートで取得する
     * @return array          D_VariousDocumentのデータ
     */
    public static function getAllVariousDocument()
    {
        $query = D_VariousDocument::orderBy('sort_order', 'asc')
            ->orderBy('ins_date', 'desc');
        return $query->get();
    }

    /**
     * 資料ファイルの保存
     * @param array $data
     * @return void
     */
    public static function storeVariousDocument($data)
    {
        $query = D_VariousDocument::create($data);
        return $query->save();
    }

    /**
     * 資料ファイルの並び順の更新
     *
     * @param array $sort_orders 並び順を示すID配列
     * @return void
     */
    public static function sortUpdateVariousDocument($sort_orders)
    {
        try {
            DB::beginTransaction();
            foreach ($sort_orders as $index => $id) {
                D_VariousDocument::where('id', $id)
                    ->update(['sort_order' => $index + 1]); // インデックスは0から始まるため+1
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * 資料ファイルの編集
     * @param int $id
     * @param array $data
     * @return void
     */
    public static function editVariousDocument($id, $data)
    {
        $query = D_VariousDocument::where('id', $id);
        return $query->update($data);
    }

    /**
     * 資料ファイルの削除
     * @param int $id
     * @return void
     */
    public static function deleteVariousDocument($id)
    {
        $query = D_VariousDocument::where('id', $id);
        return $query->delete();
    }

    /**
     * ファイル名から資料ファイル情報を取得する
     * @param string $file_name ファイル名
     * @return array          D_VariousDocumentのデータ
     */
    public static function getVariousDocumentByFilename($file_name)
    {
        $query = D_VariousDocument::where('file_name', $file_name);
        return $query->first();
    }
}
