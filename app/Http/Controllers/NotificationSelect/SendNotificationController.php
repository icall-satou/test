<?php

namespace App\Http\Controllers\NotificationSelect;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SendNotificationController extends Controller
{
    /**
     * 通知メール送信処理
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function send()
    {
        // ログファイルの保存ディレクトリ
        $log_dir = config('const.LOG_FILE_DIR_NOTIFICATION_SELECT');

        // ディレクトリが存在しない場合は作成（umaskが優先されてしまうため、0777 に変更）
        if (!File::exists($log_dir)) {
            File::makeDirectory($log_dir, 0777, true);
            chmod($log_dir, 0777);
        }

        $current_date = Carbon::now()->format('Ymd'); // 日付（ファイル名用）
        $log_file     = $log_dir . $current_date . '_sendlog'; // 送信ログ
        $data_file    = $log_dir . $current_date . '_senddata'; // 送信内容

        try {
            // セッションから送信情報を取得
            $send_data = session('notification_send', []);
            $address_meta = $send_data['address_meta'] ?? [];
            $ins_date  = $send_data['ins_date'] ?? ''; // 件名に使用
            $subject   = $send_data['subject'] ?? '';
            $message   = $send_data['message'] ?? '';

            // 送信先が存在しない場合はエラー
            if (empty($address_meta)) {
                return back()->with('error', '送信先メールアドレスがありません。');
            }

            // メール送信
            // UTF-8 でそのまま送る
            mb_language('uni');
            mb_internal_encoding('UTF-8');

            // 送信元アドレス（From / Return-Path）
            $from = config('const.NOTICE_MAIL_ADDRESS');
            // システム確認用アドレス
            $system_check_addresses = config('const.SYSTEM_CHECK_MAIL_ADDRESS');

            // 件名は UTF-8 のまま送信（RFC 6532 対応クライアントを前提）
            $encoded_subject = str_replace('[INS_DATE]', $ins_date, config('const.NOTICE_MAIL_SUBJECT_PREFIX')) . $subject;

            // ヘッダー生成（HTML 専用）※Message-ID 以外は共通部分として保持
            $base_headers  = "From: {$from}\r\n";
            $base_headers .= 'Date: ' . Carbon::now()->format('D, d M Y H:i:s O (T)') . "\r\n";
            $base_headers .= "Reply-To: {$from}\r\n";

            // ヘッダーの最後に追加する用に1つの変数に格納
            $base_headers_last = "MIME-Version: 1.0\r\n";
            $base_headers_last .= "Content-Type: text/plain; charset=UTF-8\r\n";
            $base_headers_last .= "Content-Transfer-Encoding: 8bit\r\n";

            // 本文をプレーンテキストとして送る（HTMLタグを適切に変換）
            $body = $this->convertHtmlToPlainText($message);

            $send_count = 0;
            $log_email  = '';
            $last_message_id = '';

            // 送信先アドレスごとにメール送信処理
            foreach ($address_meta as $email => $meta) {
                $client_name = $meta['client_name'] ?? '';
                $client_id  = $meta['client_id'] ?? '';
                $account_id = $meta['account_id'] ?? '';

                // メッセージ ID を生成
                $domain = substr(strrchr($email, '@'), 1) ?: '';
                $message_id = $this->generateMessageId($domain);

                // 受信者ごとに個別ヘッダーを組み立て
                $headers = $base_headers . "Message-ID: <{$message_id}>\r\n";

                // 最後に送信したアドレス・Message-ID を保持（ログ用）
                $log_email       = $email;
                $last_message_id = $message_id;

                // メール送信
                if (mb_send_mail($email, $encoded_subject, $body, $headers . $base_headers_last, "-f {$from}")) {
                    $send_count++;
                }
                $log_line =  '[' . Carbon::now()->format('Y-m-d H:i:s') . ']' . $client_name . "\t client_id:" . $client_id . "\t account_id:" . $account_id . "\t" . $email;

                // ログ出力
                File::append($log_file, $log_line . PHP_EOL);
            }

            // システム確認用アドレスにも別途送信
            if (!empty($system_check_addresses)) {
                foreach ($system_check_addresses as $system_email) {
                    if (empty($system_email)) {
                        continue;
                    }

                    // メッセージ ID を生成
                    $domain = substr(strrchr($system_email, '@'), 1) ?: '';
                    $message_id = $this->generateMessageId($domain);

                    // 受信者ごとに個別ヘッダーを組み立て
                    $headers = $base_headers . "Message-ID: <{$message_id}>\r\n";

                    // システム確認用メール送信
                    if (mb_send_mail($system_email, $encoded_subject, $body, $headers, "-f {$from}")) {
                        $send_count++;
                    }
                    $log_line = '[' . Carbon::now()->format('Y-m-d H:i:s') . '] システム確認用: ' . $system_email;

                    File::append($log_file, $log_line . PHP_EOL);
                }
            }

            // 送信内容ファイルにメールソース形式で出力 (全ヘッダーを保持)
            // $raw 変数を初期化（未定義エラー回避）
            $raw  = "[" . Carbon::now()->format('Y-m-d H:i:s') . "] 送信内容：\r\n" . $base_headers;
            $raw .= "To: {$log_email}\r\n";
            $raw .= "Subject: {$encoded_subject}\r\n";
            $raw .= "Message-ID: <{$last_message_id}>\r\n";
            $raw .= $base_headers_last;
            $raw .= $body . "\r\n\r\n";

            File::append($data_file, $raw . PHP_EOL);

            // 使用済みセッションを破棄
            session()->forget('notification_send');

            // 送信完了後はダッシュボードへリダイレクト
            return redirect()->route('dashboard.index')->with('message', 'メールを一括送信しました。');
        } catch (\Exception $e) {
            // エラーログ出力
            $error_log_file = $log_dir . $current_date . '_error_sendlog';

            File::append($error_log_file, '[' . Carbon::now()->format('Y-m-d H:i:s') . '] 通知メール送信エラー: ' . $e->getMessage() . PHP_EOL);

            return redirect()->route('dashboard.index')->withErrors(['error' => 'メール送信に失敗しました。']);
        }
    }

    /**
     * HTMLタグを適切なプレーンテキストに変換する
     *
     * @param string $html 変換対象のHTML文字列
     * @return string 変換後のプレーンテキスト
     */
    private function convertHtmlToPlainText(string $html): string
    {
        // HTMLエンティティをデコード &nbsp;等を調整
        $text = html_entity_decode($html, ENT_QUOTES, 'UTF-8');

        // <br>や<br />を改行文字に変換
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text);

        // 改行文字を統一（\r\nに変換）
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = str_replace("\n", "\r\n", $text);

        // 余分な空白を削除（改行文字は保持）
        $text = preg_replace('/[ \t]+/', ' ', $text);

        $result = trim($text);

        return $result;
    }

    /**
     * Message-ID を生成（OPT+の参考）
     *
     * @param string $domain 送信先ドメイン
     * @return string
     */
    private function generateMessageId(string $domain): string
    {
        // 日付部分 (Asia/Tokyo 基準)
        $id = Carbon::now('Asia/Tokyo')->format('YmdHis');

        // 10 桁のランダム数字
        for ($i = 0; $i < 10; $i++) {
            $id .= random_int(0, 9);
        }

        // ランダム英数字 2 文字 + 0|1 + 16 進 2 桁
        $id .= Str::random(2) . random_int(0, 1) . strtoupper(dechex(random_int(0, 15))) . strtoupper(dechex(random_int(0, 15)));

        // @以降
        $id .= '@' . Str::random(2) . random_int(1, 3) . Str::random(6) . random_int(1, 3) . '.' . $domain;

        return $id;
    }
}
