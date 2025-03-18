<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

use Illuminate\Http\Request;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // ここは全てのコントローラーで継承するコントローラーなため、
    // ここにメソッドを追加すると全てのコントローラーで使用できる

    /**
     * tab_idを含むリダイレクトを行うメソッド
     * リダイレクトを行う際は、redirect()->route()ではなく、
     * redirectWithTabId()を使用する
     *
     * @param string $route リダイレクト先のルート名
     * @param array $parameters ルートパラメータ
     * @param int $status HTTPステータスコード
     * @param array $headers HTTPヘッダー
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function redirectWithTabId($route, $parameters = [], $status = 302, $headers = [])
    {
        $request = request();
        $tabId = $request->header('X-Tab-ID') ?? $request->input('tab_id');

        // tab_idが存在し、かつ、リダイレクト先のルートにtab_idが指定されていない場合、
        // リダイレクト先のルートにtab_idを指定する
        if ($tabId && !isset($parameters['tab_id'])) {
            $parameters['tab_id'] = $tabId;
        }

        return redirect()->route($route, $parameters, $status, $headers);
    }
}
