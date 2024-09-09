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
     * 入力された文字列を、先頭から指定数分 * に変換する関数
     *
     * @param   string  $string         変換したい文字列
     * @param   int     $count          変換したい文字数
     * @return  string  $new_string     変換後の文字列
     */
    public static function replaceStringToAsterisk($string, $count)
    {
        if ($count <= 0) {
            // 指定数が0以下の場合は、入力された文字列をそのまま返す
            return $string;
        }

        // 入力された文字列の長さを取得
        $string_length = mb_strlen($string);
        // 入力された文字列の長さと指定数の小さい方を取得
        $asterisk_count = min($count, $string_length);

        // 先頭から指定数分の*を作成
        $asterisks = str_repeat('*', $asterisk_count);
        // 残りの文字列を取得
        $remaining = mb_substr($string, $asterisk_count);

        return $asterisks . $remaining;
    }

    /**
     * 検索フォームで入力される ワイルドカード込みメールアドレス を正規表現に変換する関数
     * 前方一致検索用
     *
     * @param   string  $search_mail_address  ワイルドカード込みメールアドレス
     * @param   int     $wildcard_count       ワイルドカード数
     * @return  string  $regex_pattern        正規表現
     */
    public static function replaceWildcardToRegex($search_mail_address, $wildcard_count)
    {
        $wildcard_part = substr($search_mail_address, 0, $wildcard_count);  // 先頭から$wildcard_count分の文字を切り取る
        $literal_part = substr($search_mail_address, $wildcard_count);      // $wildcard_count以降の文字を切り取る

        // 「*」以外の特殊文字をリテラルな文字列に置換
        $wildcard_part = str_replace(config('const.SEARCH_CHAR'), config('const.REPLACE_CHAR'), $wildcard_part);

        // 切り取った部分の「*」を「.」に置換
        $wildcard_part = str_replace('*', '.', $wildcard_part);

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
        return strtolower($domain); // 小文字に変換
    }
}
