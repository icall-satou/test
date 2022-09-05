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
}
