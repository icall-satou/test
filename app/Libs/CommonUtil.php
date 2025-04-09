<?php
// ------------------------------------------------------
// 全体で使用する汎用的な関数をまとめたクラス
// ------------------------------------------------------

namespace App\Libs;

use Illuminate\Support\Facades\Cookie;
use App\Models\iPAX_Client_Manage\M_Client;
use Illuminate\Support\Facades\View;

/**
 * 管理コードのチェックユーティリティクラス
 */
class CommonUtil
{
    const DEFAULT_TAB_ID = 'default'; // タブIDのデフォルト値
    const DEFAULT_KEEP_SCREEN_CLIENT_CODE = '1'; // 画面遷移時に管理コードをクリアするかどうかのデフォルト値

    private static $client_code_count = 0; // 顧客コードの数
    private static $keep_screen_client_code = self::DEFAULT_KEEP_SCREEN_CLIENT_CODE; // 画面遷移時に管理コードをクリアするかどうか

    /**
     * 管理コードのチェック処理
     *
     * @param   string $client_code  管理コード
     * @param   array $client_code_data_sel  使用できる管理コード一覧
     * @param   int $client_id  顧客ID
     * @param   Request $request  リクエスト
     * @return  string $client_code  管理コード
     */
    public static function checkClientCode($client_code, $client_code_data_sel, $client_id, $request)
    {
        // 使用できる管理コード一覧が空の場合は致命的なエラー
        if (empty($client_code_data_sel) || empty($client_id)) {
            throw new \Exception('情報の取得に失敗しました。');
        }

        // 顧客データを設定
        self::setClientData($client_id);

        // 顧客コードの数が1の場合は、管理コードを保持せず、タブ別処理も不要
        // if (self::$client_code_count === 1) {
        //     // フロントでタブ別処理を行わないため、フラグを渡す
        //     View::share('is_single_client_code', true);
        //     return self::getDefaultClientCode($client_code_data_sel);
        // }

        // タブIDを取得
        // リクエストパラメータ > セッション(ログイン時のセッション) > ヘッダー
        $tab_id = $request->input('tab_id') ?? session('tab_id') ?? $request->header('X-Tab-ID') ??  self::DEFAULT_TAB_ID;
        // ページ名を取得
        $page_name = $request->route()->getAction('page_name') ?? '';
        // タブ用のクッキー取得
        $tab_cookie_name = config('const.TAB_COOKIE_NAME');
        $tabs = json_decode(Cookie::get($tab_cookie_name), true) ?? [];

        // 現在のタブのデータを取得
        $cookie_data = $tabs[$tab_id] ?? [];
        $page_name_cookie_value = $cookie_data['page_name'] ?? '';
        $client_code_cookie_value = $cookie_data['client_code'] ?? '';


        /*
         * 新規タブを増やして、管理コードを選択した場合
         */
        if (!empty($client_code) && empty($page_name_cookie_value) && empty($client_code_cookie_value)) {
            // 管理コードが選択肢に存在しない場合、デフォルトを設定
            $client_code = self::ensureValidClientCode($client_code, $client_code_data_sel);
            // タブのデータを更新
            $tabs[$tab_id] = ['page_name' => $page_name, 'client_code' => $client_code];
            // 全タブのデータをクッキーに保存
            Cookie::queue($tab_cookie_name, json_encode($tabs));

            return $client_code;
        }


        // 画面を遷移した場合は、管理コード関係なくクッキーを更新
        if ($page_name_cookie_value !== $page_name) {
            // ページ名をクッキーに保存
            $cookie_data['page_name'] = $page_name;
            $keep_screen_client_code = self::$keep_screen_client_code; // 画面遷移時に管理コードをクリアするかどうかを取得

            if ($keep_screen_client_code !== self::DEFAULT_KEEP_SCREEN_CLIENT_CODE) {
                // 画面遷移時に管理コードを先頭に設定
                $client_code = self::getDefaultClientCode($client_code_data_sel);
            } else {
                // 画面遷移時でも管理コードを保持する場合
                $client_code = $client_code_cookie_value;
            }
        } elseif (empty($client_code)) {
            // 同じ画面での操作で、管理コードを変更していない
            $client_code = $client_code_cookie_value;
        }

        // 管理コードが選択肢に存在しない場合、デフォルトを設定
        $client_code = self::ensureValidClientCode($client_code, $client_code_data_sel);

        // 管理コードのクッキー値が異なる場合に更新
        if ($client_code_cookie_value !== $client_code) {
            $cookie_data['client_code'] = $client_code;
        }

        // 更新したタブのデータを保存
        $tabs[$tab_id] = $cookie_data;
        $tabs[self::DEFAULT_TAB_ID] = $cookie_data;

        // 全タブのデータをクッキーに保存
        Cookie::queue($tab_cookie_name, json_encode($tabs));

        return $client_code;
    }

    /**
     * 顧客データを設定
     *
     * @param int $client_id
     * @return void
     */
    private static function setClientData($client_id)
    {
        try {
            // M_Clientモデルからインスタンスを取得し、リレーションは動的プロパティとして利用
            $client = M_Client::find($client_id);
            if ($client) {
                self::$client_code_count = $client->client_code->count();
                self::$keep_screen_client_code = $client->keep_screen_client_code;
            }
        } catch (\Exception $e) {
            throw new \Exception('情報の取得に失敗しました。');
        }
    }

    /**
     * デフォルトの管理コードを取得する
     *
     * @param array $client_code_data_sel
     * @return string
     * @throws \Exception
     */
    private static function getDefaultClientCode($client_code_data_sel)
    {
        reset($client_code_data_sel);
        $default_code = key($client_code_data_sel);
        if (!empty($default_code)) {
            return $default_code;
        }
        throw new \Exception('他顧客のデータを閲覧しようとしています。');
    }

    /**
     * クライアントコードの有効性を確認し、必要に応じてデフォルトコードを設定
     *
     * @param string $client_code          管理コード
     * @param array  $client_code_data_sel 使用できる管理コード一覧
     *
     * @return string 有効な管理コード
     */
    private static function ensureValidClientCode($client_code, $client_code_data_sel)
    {
        if (!array_key_exists($client_code, $client_code_data_sel)) {
            return self::getDefaultClientCode($client_code_data_sel);
        }

        return $client_code;
    }
}
