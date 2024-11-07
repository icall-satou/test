<?php
// ------------------------------------------------------------
// モーダル表示用のボタンコンポーネントクラス
// ------------------------------------------------------------

namespace App\View\Components;

use Illuminate\View\Component;

class CheckDialogButton extends Component
{
    public $id;                 // id属性名（必須）
    public $title_text;         // モーダルに表示するタイトル
    public $text;               // モーダルに表示する本文
    public $client_id;          // 顧客ID
    public $client_code;        // 顧客コード
    public $use_check_box;      // 今後表示しないか選択できるチェックボックスを使用するか


    public function __construct($id, $titleText = null, $text = null, $clientId = null, $clientCode = null, $useCheckBox = null)
    {
        $this->id = $id;
        $this->title_text = $titleText ?? null;
        $this->text = $text ?? null;
        $this->client_id = $clientId ?? null;
        $this->client_code = $clientCode ?? null;
        $this->use_check_box = $useCheckBox ?? false;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.check-dialog-button');
    }
}