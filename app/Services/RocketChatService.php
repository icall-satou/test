<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

/**
 * RocketChat 通知サービス
 *
 */
class RocketChatService
{
    /**
     * Webhook パス一覧（チャンネル ID => パス）
     * @var array<int,string>
     */
    private array $hook_params = [
        2 => '/hooks/NHMoETPRrAH3APrKP/bAyPZWq3MJqWAc6ecSb9kSpKEPRWYwfz4FjwG9vovo5smNFq',
        3 => '/hooks/hxiGxSLSCsqYLXk5d/vmCTjhJueaG8jNCB2dCKonxusjKHXRR5tGfwsjG8AAnHZhZJ',
        99 => '/hooks/67244ec14e94f61fb08858f9/w2req9XrMGvx7CsQ8PXtLJuRs6coqeX9b6ztMAeZf9bbHv6B', // テスト用
    ];

    /**
     * RocketChat へメッセージを送信
     *
     * @param string $text
     * @param int $channel
     * @return bool 成功した場合 true
     */
    public function sendToChat(string $text, int $channel = 99): bool
    {
        if (!isset($this->hook_params[$channel])) {
            return false;
        }

        $curl = curl_init();

        $message = [
            'username' => 'Bot',
            'text'     => $text,
        ];

        $headers = [
            'Content-Type: application/json',
        ];

        curl_setopt($curl, CURLOPT_URL, 'https://ichat.i-call.co.jp' . $this->hook_params[$channel]);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($message));
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HEADER, true);
        curl_setopt($curl, CURLOPT_FAILONERROR, false);

        $response = curl_exec($curl);

        if ($response === false) {
            return false;
        }

        $header_size = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $body        = substr($response, $header_size);
        $decoded     = json_decode($body, true);

        return $decoded === 'ok';
    }

    /**
     * 一定間隔で RocketChat 通知を行う
     *
     * @param string      $rocketStr 送信メッセージ
     * @param int         $channel    チャンネルID
     * @param int         $hour       インターバル（時間）
     * @return void
     */
    // public function checkTimeSend(string $rocketStr, int $channel = 99, string $cache_key = 'rocket_chat', int $hour = 1): void
    // {
    //     // 9時以降は即送信対象
    //     if (idate('H') < 9) {
    //         return;
    //     }

    //     $interval = $hour * 60 * 60; // インターバルを秒に変換
    //     $cache_key = sprintf('%s:%s', $cache_key, $channel);
    //     $last_sent = Cache::get($cache_key); // デフォルトでstorage/framework/cache/data/ に保存される

    //     if (!$last_sent || (time() - $last_sent) >= $interval) {
    //         // 送信
    //         $this->sendToChat($rocketStr, $channel);
    //         // 送信時間を記録
    //         Cache::put($cache_key, time(), $interval); // 第三引数でキャッシュの有効期限を設定
    //     }
    // }
}
