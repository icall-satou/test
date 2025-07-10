<?php

namespace App\Libs;

class CommonStringClass
{
    /**
     * ピリオド「.」をアンダーバー「_」に変換する関数
     *
     * @param   string  $string         変換したい文字列
     * @return  string  $new_string     変換後の文字列
     */
    public static function replacePeriodToUnderscore($string)
    {
        $new_string = str_replace('.', '_', $string);
        return $new_string;
    }

    /**
     * 入力された文字列を、先頭から指定数分 ワイルドカード記号 に変換する関数
     *
     * @param   string  $string         変換したい文字列
     * @param   int     $count          変換したい文字数
     * @param   string  $wildcard_symbol ワイルドカード記号
     * @return  string  $new_string     変換後の文字列
     */
    public static function replaceStringToAsterisk($string, $count, $wildcard_symbol = null)
    {
        if ($wildcard_symbol === null) {
            // ワイルドカード記号が指定されていない場合は、*を設定
            $wildcard_symbol = config('const.DEFAULT_WILDCARD_SYMBOL');
        }

        if ($count <= 0) {
            // 指定数が0以下の場合は、入力された文字列をそのまま返す
            return $string;
        }

        // 入力された文字列の長さを取得
        $string_length = mb_strlen($string);
        // 入力された文字列の長さと指定数の小さい方を取得
        $asterisk_count = min($count, $string_length);

        // 先頭から指定数分のワイルドカードを作成
        $wildcard_symbol = str_repeat($wildcard_symbol, $asterisk_count);
        // 残りの文字列を取得
        $remaining = mb_substr($string, $asterisk_count);

        return $wildcard_symbol . $remaining;
    }

    /**
     * 検索フォームで入力される ワイルドカード込みメールアドレス を正規表現に変換する関数
     * 前方一致検索用
     *
     * @param   string  $search_mail_address  ワイルドカード込みメールアドレス
     * @param   int     $wildcard_count       ワイルドカード数
     * @param   string  $wildcard_symbol      ワイルドカード記号
     * @return  string  $regex_pattern        正規表現
     */
    public static function replaceWildcardToRegex($search_mail_address, $wildcard_count, $wildcard_symbol = null)
    {
        if ($wildcard_symbol === null) {
            // ワイルドカード記号が指定されていない場合は、*を設定
            $wildcard_symbol = config('const.DEFAULT_WILDCARD_SYMBOL');
        }

        $wildcard_part = substr($search_mail_address, 0, $wildcard_count);  // 先頭から$wildcard_count分の文字を切り取る
        $literal_part = substr($search_mail_address, $wildcard_count);      // $wildcard_count以降の文字を切り取る

        // ワイルドカード部分の処理
        $escaped_wildcard_symbol = preg_quote($wildcard_symbol, '/'); // ワイルドカード記号をエスケープ
        $wildcard_part = preg_quote($wildcard_part, '/'); // 特殊文字をエスケープ
        $wildcard_part = str_replace($escaped_wildcard_symbol, '.', $wildcard_part); // エスケープされたワイルドカード記号を.に置換

        // リテラル部分の全ての文字をエスケープ
        $literal_part = preg_quote($literal_part, '/');

        // 正規表現を構築
        $regex_pattern = '^' . $wildcard_part . $literal_part;

        return $regex_pattern;
    }

    /**
     * ドメインにサブドメインが含まれている場合、サブドメインを省きルートドメインに変換する関数
     *
     * @param   string  $domain  ドメイン
     * @return  string  $domain  ルートドメイン
     */
    public static function replaceSubdomainToRootDomain($domain)
    {
        if (substr_count($domain, '.') > 1) {
            $domain_part = explode('.', $domain);
            $cnt = count($domain_part);
            $domain = $domain_part[$cnt - 2] . "." . $domain_part[$cnt - 1];
            // 例外処理: 特定の日本のドメイン
            if (preg_match('/(tokyo|co|ne)\.jp/i', $domain)) {
                $domain = $domain_part[$cnt - 3] . "." . $domain;
            }
        }
        return $domain;
    }

    /**
     * 第1引数の文字列が、第2引数の文字列に含まれているかどうかをチェックする関数
     * 大文字小文字を区別しない（全角も半角に変換）
     *
     * @param   string  $string  チェックしたい文字列
     * @param   string  $search_string  チェックしたい文字列
     * @return  bool    $result  含まれている場合はtrue、含まれていない場合はfalse
     */
    public static function isContain($string, $search_string)
    {
        // 全ての文字を半角に変換
        $string = mb_convert_kana($string, 'a');
        $search_string = mb_convert_kana($search_string, 'a');

        // 大文字小文字を区別しないで検索
        return stripos($string, $search_string) !== false;
    }

    /**
     * MongoDBからメールアドレスを操作する際の正規化
     *
     * @param   string  $mail_address  メールアドレス
     * @return  string  $mail_address  正規化されたメールアドレス
     */
    public static function normalizeMailAddress($mail_address)
    {
        // 全ての文字を小文字に変換
        $mail_address = strtolower($mail_address);

        return $mail_address;
    }
}
