{{--
    動的に入力フィールドを+/-ボタンで追加/削除するコンポーネント

    【機能説明】
    - ＋ボタンをクリックすると、新しい入力フィールドが追加される
    - －ボタンをクリックすると、該当の入力フィールドが削除される
    - 最後の1つは削除できない（最低1つは残る）
    - maxItemsで最大登録数を制限可能

    【技術的な仕組み】
    - 非表示のテンプレート要素を複製して新しいフィールドを作成
    - name属性を配列形式（例：mail_addresses[0], mail_addresses[1]）で設定
    - サーバー側でPHPの配列として受け取り可能

    使用例:
    <x-dynamic-input
        fieldName="mail_addresses"
        :values="old('mail_addresses', [''])"
        placeholder="example@domain.com"
        type="email"
        :maxItems="config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT')"
    />
--}}

@props([
    'fieldName' => 'input_field',    // フォームのname属性のベース名
    'values' => [''],                // 初期値の配列
    'placeholder' => '',             // 入力フィールドのプレースホルダー
    'type' => 'text',               // 入力フィールドのタイプ（text, email等）
    'maxItems' => null,             // 最大登録可能数（nullの場合は無制限）
])

@php
    // 【データの前処理】初期値を適切な配列形式に変換

    // 値が配列でない場合、空の配列にする
    // 例：文字列 "test" → 配列 ["test"]
    if (!is_array($values)) {
        $values = $values ? [$values] : [''];
    }

    // 空の場合は1つの空要素を追加（最低1つの入力フィールドを表示するため）
    if (empty($values)) {
        $values = [''];
    }
@endphp

{{-- 【メインコンテナ】全体を囲む要素。data属性でJavaScript側に情報を渡す --}}
<div class="dynamic-input-container" data-field-name="{{ $fieldName }}" data-max-items="{{ $maxItems }}">

    {{-- 【既存の入力フィールド生成】初期値がある分だけループで作成 --}}
    @foreach ($values as $key => $value)
        <div class="d-flex align-items-center mb-2 input-parent" id="{{ $fieldName }}_{{ $key }}">
            {{-- 入力フィールド部分 --}}
            <div class="flex-grow-1 mr-2">
                <input type="{{ $type }}" name="{{ $fieldName }}[{{ $key }}]"
                    value="{{ old($fieldName . '.' . $key, $value) }}" class="form-control"
                    placeholder="{{ $placeholder }}" data-key="{{ $key }}">
            </div>
            {{-- ボタン部分（＋と－） --}}
            <div class="d-flex">
                <button type="button"
                    class="btn rounded-circle btn-xs bg-gradient-dark input-add-btn m-0 mr-2 p-0 text-center"
                    style="width:22px; height:22px; line-height:22px;">＋</button>
                <button type="button"
                    class="btn rounded-circle btn-xs bg-gradient-dark input-remove-btn m-0 mr-2 p-0 text-center"
                    style="width:22px; height:22px; line-height:22px;">－</button>
            </div>
        </div>
    @endforeach

    {{-- 【テンプレート要素】新しいフィールド追加時に複製される雛形（非表示） --}}
    <div class="d-flex align-items-center mb-2 input-parent input-template d-none" style="display: none !important;">
        <div class="flex-grow-1 mr-2">
            <input type="{{ $type }}" name="" value="" class="form-control"
                placeholder="{{ $placeholder }}" data-key="">
        </div>
        <div class="d-flex">
            <button type="button"
                class="btn rounded-circle btn-xs bg-gradient-dark input-add-btn m-0 mr-2 p-0 text-center"
                style="width:22px; height:22px; line-height:22px;">＋</button>
            <button type="button"
                class="btn rounded-circle btn-xs bg-gradient-dark input-remove-btn m-0 mr-2 p-0 text-center"
                style="width:22px; height:22px; line-height:22px;">－</button>
        </div>
    </div>
</div>

@push('css')
    <style>
        /* 【無効化されたプラスボタンのスタイル】最大数に達した時の見た目 */
        .input-add-btn.disabled {
            opacity: 0.5;                           /* 半透明にして無効感を演出 */
            cursor: not-allowed;                    /* カーソルを禁止マークに変更 */
            background-color: #6c757d !important;   /* グレー色に変更 */
        }
    </style>
@endpush

@push('js')
    <script>
        // 【DOMが読み込まれた後に実行】ページの表示準備が完了してから動作開始
        $(document).ready(function() {

            // 【イベントリスナーの設定】
            // $(document).on()を使用することで、後から追加される要素にもイベントが効く
            // 通常の$('.input-add-btn').click()だと、後から追加されたボタンには効かない

            // プラスボタンがクリックされた時の処理
            $(document).on('click', '.input-add-btn', function(e) {
                e.preventDefault();  // フォーム送信を防ぐ（buttonタグのデフォルト動作を停止）
                addInputField(this); // クリックされたボタンを引数として関数呼び出し
            });

            // マイナスボタンがクリックされた時の処理
            $(document).on('click', '.input-remove-btn', function(e) {
                e.preventDefault();     // フォーム送信を防ぐ
                removeInputField(this); // クリックされたボタンを引数として関数呼び出し
            });

            /**
             * 【入力フィールド追加関数】プラスボタンが押された時に新しいフィールドを作成
             * @param {HTMLElement} clickedButton - クリックされたプラスボタンの要素
             */
            function addInputField(clickedButton) {
                // 【DOM要素の取得】クリックされたボタンから関連要素を特定
                const container = $(clickedButton).closest('.dynamic-input-container');  // 一番外側のコンテナ
                const fieldName = container.data('field-name');  // data属性からフィールド名取得
                const maxItems = container.data('max-items');    // data属性から最大数取得
                const template = container.find('.input-template');     // 複製用のテンプレート要素
                const targetParent = $(clickedButton).closest('.input-parent');  // クリックされたボタンの親要素

                // 【制限チェック】現在の入力フィールド数を確認
                // :not(.input-template) = テンプレート以外の要素を数える
                const existingInputs = container.find('.input-parent:not(.input-template)');

                // 最大数に達している場合は処理を停止
                if (maxItems && existingInputs.length >= maxItems) {
                    return;
                }

                // 【新要素の作成】テンプレートを複製して新しい入力フィールドを作成
                const newElement = template.clone();           // jQuery.clone()でテンプレートを複製
                newElement.removeClass('input-template');     // テンプレートクラスを削除（通常の要素にする）
                newElement.show();                             // 非表示状態を解除

                // 【一意のキー生成】配列のインデックスとして使用
                const newKey = existingInputs.length;

                // 【要素のID設定】HTML上で一意になるように設定
                // 例：mail_addresses_0, mail_addresses_1, mail_addresses_2...
                newElement.attr('id', fieldName + '_' + newKey);

                // 【input要素の属性更新】PHPで配列として受け取れるようにname属性を設定
                const inputElement = newElement.find('input');
                inputElement.attr('name', fieldName + '[' + newKey + ']');  // 例：mail_addresses[2]
                inputElement.attr('data-key', newKey);   // データ属性でキーを保存
                inputElement.val('');                    // 初期値は空文字

                // 【DOM挿入】クリックされたボタンの親要素の直後に新要素を挿入
                // .after()メソッドで指定要素の後ろに挿入
                targetParent.after(newElement);

                // 【ユーザビリティ向上】新しく作成された入力フィールドにフォーカスを当てる
                inputElement.focus();

                // 【ボタン状態更新】最大数チェックと無効化処理
                updatePlusButtonState(container);
            }

            /**
             * 【入力フィールド削除関数】マイナスボタンが押された時にフィールドを削除
             * @param {HTMLElement} clickedButton - クリックされたマイナスボタンの要素
             */
            function removeInputField(clickedButton) {
                // 【DOM要素の取得】
                const container = $(clickedButton).closest('.dynamic-input-container');
                const targetParent = $(clickedButton).closest('.input-parent');

                // 【削除制限1】テンプレート要素は削除対象外
                if (targetParent.hasClass('input-template')) {
                    return;
                }

                // 【削除制限2】表示されている入力フィールドの数を確認
                const visibleInputs = container.find('.input-parent:not(.input-template)');

                // 最後の1つは削除不可（最低1つは残す仕様）
                if (visibleInputs.length <= 1) {
                    return;
                }

                // 【要素削除】DOMから該当要素を完全に削除
                targetParent.remove();

                // 【ボタン状態更新】削除後の状態に応じてプラスボタンを更新
                updatePlusButtonState(container);
            }

            /**
             * 【最初の入力フィールド作成関数】初期化時や値設定時に使用
             * @param {jQuery} container - dynamic-inputコンテナ要素
             * @param {string} fieldName - フィールド名
             * @param {string} value - 設定する値
             * @param {number} index - 配列のインデックス
             */
            function createFirstInput(container, fieldName, value, index) {
                // テンプレートを複製
                const template = container.find('.input-template');
                const newElement = template.clone();
                newElement.removeClass('input-template');
                newElement.show();
                newElement.attr('id', fieldName + '_' + index);

                // input要素に値を設定
                const inputElement = newElement.find('input');
                inputElement.attr('name', fieldName + '[' + index + ']');
                inputElement.attr('data-key', index);
                inputElement.val(value);

                // テンプレートの前に挿入（テンプレートは常に最後に配置）
                template.before(newElement);

                // プラスボタンの状態を更新
                updatePlusButtonState(container);
            }

            /**
             * 【プラスボタン状態管理関数】最大数制限に応じてボタンの有効/無効を切り替え
             * @param {jQuery} container - dynamic-inputコンテナ要素
             */
            function updatePlusButtonState(container) {
                // 最大数の設定を取得
                const maxItems = container.data('max-items');

                // 最大数が設定されていない場合は何もしない（無制限）
                if (!maxItems) return;

                // 現在の入力フィールド数を取得
                const existingInputs = container.find('.input-parent:not(.input-template)');
                const isAtMaximum = existingInputs.length >= maxItems;  // 最大数に達しているかチェック

                // 【全プラスボタンの状態を一括更新】
                // コンテナ内のすべてのプラスボタンに対して処理
                container.find('.input-add-btn').each(function() {
                    if (isAtMaximum) {
                        // 【最大数に達した場合】ボタンを無効化
                        $(this).prop('disabled', true);           // HTML属性で無効化
                        $(this).addClass('disabled');             // CSSクラス追加（見た目変更）
                        $(this).attr('title', '最大' + maxItems + '件まで登録可能です');  // ツールチップ表示
                    } else {
                        // 【まだ余裕がある場合】ボタンを有効化
                        $(this).prop('disabled', false);          // 無効化を解除
                        $(this).removeClass('disabled');          // CSSクラス削除
                        $(this).removeAttr('title');              // ツールチップ削除
                    }
                });
            }

            // 【初期化処理】ページ読み込み時に既存のコンテナのボタン状態を設定
            // 複数のdynamic-inputコンポーネントがある場合に対応
            $('.dynamic-input-container').each(function() {
                updatePlusButtonState($(this));
            });
        });
    </script>
@endpush
