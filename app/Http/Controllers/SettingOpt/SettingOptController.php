<?php

namespace App\Http\Controllers\SettingOpt;

use App\Http\Controllers\Controller;

class SettingOptController extends Controller
{
    public function __construct()
    {
    }

    /**
     * Opt+設定画面アクセス時処理
     *
     * @return void
     */
    public function index()
    {
        return view('setting_opt.index');
    }
}
