<?php
// ------------------------------------------------------
// 全体で使用する汎用的な関数をまとめたクラス
// ------------------------------------------------------

namespace App\Libs;

use Illuminate\Support\Facades\Cookie;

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

        // 管理コードがない場合 別商材画面への遷移等
        if (!$client_code) {
            if (Cookie::has('client_code')) {
                $client_code = Cookie::get('client_code');
            } else {
                // アクセス時で管理コードのプルダウンの選択がされていない場合、初めの選択肢を管理コードの値として使用
                reset($client_code_data_sel);
                $client_code = key($client_code_data_sel);
            }
        }

        // 管理コードが選択肢に存在しない場合
        if (!in_array($client_code, array_keys($client_code_data_sel))) {
            reset($client_code_data_sel);

            if (!empty(key($client_code_data_sel))) {
                // 商材ごとに管理コードが異なる場合は、初めの選択肢を管理コードの値として使用
                $client_code = key($client_code_data_sel);
            } else {
                // 他顧客のデータを閲覧しようとしている場合は例外
                throw new \Exception('他顧客のデータを閲覧しようとしています。');
            }
        }

        // 全画面で共通した管理コードを返す
        if (Cookie::get('client_code') !== $client_code) {
            // 初回・管理コードが変更されている場合はcookieに保存
            Cookie::queue('client_code', $client_code);

            // 商材以外の画面(その他等)で管理コードを表示する用にcookieに保存
            Cookie::queue('client_code_label', $client_code_data_sel[$client_code]);
        }
        return $client_code;
    }
}
