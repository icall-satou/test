<?php

namespace App\Services;

use App\Models\iPAX_Client_Manage\M_Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;

/**
 * OPT+ の定数を MAIL+ に置き換えるサービスクラス
 * 汎用性を持たないため、Libsフォルダに配置しない
 */
class OptMailplusReplaceService
{
    /**
     * OPT+をMAIL+に置き換えるメイン処理
     * 切り替えフラグがONになっていなければ、置換やキャッシュクリアは発生しない
     * 
     * @param int $client_id 顧客ID ※API実行時に渡す用
     * @return void
     */
    public function replace($client_id = null): void
    {
        try {
            $id = $client_id;

            if (!$id) {
                // ログインしていない場合は、何もしない
                if (!Auth::check()) {
                    return;
                }
                $id = Auth::user()->client_id;
            }

            $client = M_Client::where('client_id', $id)->first();
            if (!$client || !$client->change_mailplus) {
                // 切り替えない場合は、何もしない
                return;
            }

            // 各configファイルの設定を置換
            $this->replaceConstConfig(); // config/const.php の設定値を置換
            $this->replaceAdminLteMenu(); // config/adminlte.php のメニューを置換

            // キャッシュをクリア
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');
        } catch (\Exception $e) {
            // APIリクエストの場合はセッションが存在しない可能性があるため、チェック
            if (request()->hasSession()) {
                // laravelのセッションを破棄
                request()->session()->invalidate();
                request()->session()->regenerateToken();
            }
            abort(500, 'エラーが発生しました。');
        }
    }

    /**
     * config/const.php の設定値を置換
     * 
     * @return void
     */
    private function replaceConstConfig()
    {
        $const_config = config('const');

        // 単純な置換を行うキー
        $simpleReplaceKeys = [
            'CLIENT_LIST',
            'PAGE_LIST',
            'ROLE_TYPE_LIST'
        ];

        // ネストされた配列内のキーを置換するマップ
        $nestedKeysMap = [
            'SEND_TYPE_LIST.name.opt+' => 'SEND_TYPE_LIST.name.mail+',
            'SEND_TYPE_LIST.condition.opt+' => 'SEND_TYPE_LIST.condition.mail+'
        ];

        // 単純な OPT+ というキーや要素を再帰的に置換
        foreach ($simpleReplaceKeys as $key) {
            if (isset($const_config[$key])) {
                $const_config[$key] = $this->replaceOptToMail($const_config[$key]);
            }
        }

        // ネストされたキーの置換
        foreach ($nestedKeysMap as $oldKey => $newKey) {
            $value = Arr::get($const_config, $oldKey);
            if (!is_null($value)) {
                Arr::set($const_config, $newKey, $value === 'OPT+' ? 'MAIL+' : $value);
                Arr::forget($const_config, $oldKey);
            }
        }

        // OPT_NG_WORD_CHECK_NOTICE_MESSAGE の置き換え
        if (isset($const_config['OPT_NG_WORD_CHECK_NOTICE_MESSAGE'])) {
            $const_config['OPT_NG_WORD_CHECK_NOTICE_MESSAGE'] = str_replace(
                ['OPT+', 'OPT＋'],
                ['MAIL+', 'MAIL＋'],
                $const_config['OPT_NG_WORD_CHECK_NOTICE_MESSAGE']
            );
        }

        // 変更を適用
        config(['const' => $const_config]);
    }

    /**
     * config/adminlte.php のメニューを置換
     * 
     * @return void
     */
    private function replaceAdminLteMenu()
    {
        $adminlte_menu = config('adminlte.menu');

        // メニュー項目を再帰的に処理
        $adminlte_menu = $this->replaceMenuItems($adminlte_menu);

        // 変更を適用
        config(['adminlte.menu' => $adminlte_menu]);
    }

    /**
     * メニュー項目を再帰的に処理して置換
     * 
     * @param array $items メニュー項目の配列
     * @return array 置換後のメニュー項目配列
     */
    private function replaceMenuItems($items)
    {
        foreach ($items as $key => $item) {
            // テキストがある場合に置換
            if (isset($item['text'])) {
                $items[$key]['text'] = str_replace('OPT+', 'MAIL+', $item['text']);
            }

            // アイコンの置換
            if (isset($item['icon']) && $item['icon'] === 'fas fa-envelope-open-text') {
                $items[$key]['icon'] = 'fas fa-envelope-open';
            }

            // サブメニューがある場合は再帰的に処理
            if (isset($item['submenu']) && is_array($item['submenu'])) {
                $items[$key]['submenu'] = $this->replaceMenuItems($item['submenu']);
            }
        }

        return $items;
    }

    /**
     * 配列内のOPT+をMAIL+に置換する
     * 
     * @param mixed $data 置換対象のデータ
     * @return mixed 置換後のデータ
     */
    private function replaceOptToMail($data)
    {
        if (is_string($data)) {
            return str_replace('OPT+', 'MAIL+', $data);
        }

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $newKey = is_string($key) ? str_replace('OPT+', 'MAIL+', $key) : $key;
                $data[$newKey] = $this->replaceOptToMail($value);

                if ($newKey !== $key) {
                    unset($data[$key]);
                }
            }
        }

        return $data;
    }
}
