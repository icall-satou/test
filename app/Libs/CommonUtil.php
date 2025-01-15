<?php
// ------------------------------------------------------
// 全体で使用する汎用的な関数をまとめたクラス
// ------------------------------------------------------

namespace App\Libs;

class CommonUtil
{
    /**
     * 管理コードのチェック処理
     *
     * @param   string $client_code  管理コード
     * @param   array $client_code_data_sel  使用できる管理コード一覧
     * @return  string $client_code  管理コード
     */
    public static function checkClientCode($client_code, $client_code_data_sel)
    {
        // 使用できる管理コード一覧が空の場合は致命的なエラー
        if (empty($client_code_data_sel)) {
            throw new \Exception('情報の取得に失敗しました。');
        }

        if (!$client_code) {
            // アクセス時で管理コードのプルダウンの選択がされていない場合、初めの選択肢を管理コードの値として使用
            reset($client_code_data_sel);
            $client_code = key($client_code_data_sel);
            return $client_code;
        } elseif (!in_array($client_code, array_keys($client_code_data_sel))) {
            // 他顧客のデータを閲覧しようとしている場合は例外
            throw new \Exception('他顧客のデータを閲覧しようとしています。');
        }
        return $client_code;
    }
}
