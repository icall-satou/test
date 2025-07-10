<div class="custom-client-code rounded-container d-flex align-items-center mr-3 position-relative">
    <label for="client_code" class="label client-code-label col-form-label w-auto mx-2 font-weight-normal text-nowrap">
        管理コード
    </label>
    {{-- 管理コードが無効な画面や、エラーが発生した場合はdisabledにする --}}
    <button type="button" class="client-code-toggle" id="customClientCode">
        {{ $client_code_data_sel[$client_code] ?? '' }}
    </button>

    <ul class="client-code-menu">
        @foreach ($client_code_data_sel as $code => $label)
            <li>
                @if ($code === $client_code)
                    {{-- 選択中の管理コード --}}
                    <a class="client-code-item" href="#" data-value="{{ $code }}" style="font-weight: bold;">
                        {{ $label }}
                    </a>
                @else
                    <a class="client-code-item" href="#" data-value="{{ $code }}">
                        {{ $label }}
                    </a>
                @endif
            </li>
        @endforeach
    </ul>
</div>

@push('js')
    <script>
        $(function() {
            let isTransitioning = false; // 遷移中かどうかのフラグ

            function adjustButtonWidth() {
                let maxWidth = 0;
                const $button = $('.custom-client-code .client-code-toggle');
                const font = $button.css('font');

                // メニューのアイテムの幅を取得
                $('.custom-client-code .client-code-item').each(function() {
                    const text = $(this).text();

                    // spanを考慮した幅を取得
                    const $tempSpan = $('<span>').text(text).css({
                        'visibility': 'hidden',
                        'white-space': 'nowrap',
                        'font': font
                    }).appendTo('body');

                    const textWidth = $tempSpan.width();
                    if (textWidth > maxWidth) {
                        maxWidth = textWidth;
                    }
                    $tempSpan.remove();
                });

                // パディング分を追加してボタンの最小幅を設定
                $button.css('min-width', (maxWidth + 50) + 'px'); // 50pxはパディングやアイコン分
            }

            // ページ読み込み時にボタンの幅を調整
            adjustButtonWidth();

            // ボタンのクリックイベント
            $('.custom-client-code .client-code-toggle').on('click', function(e) {
                e.preventDefault();
                let $menu = $(this).siblings('.client-code-menu');
                let buttonOffset = $(this).position().left;
                // メニューの位置をボタンの位置に合わせる
                $menu.css({
                    'left': buttonOffset
                }).toggle();
            });

            // ラベルのクリックイベントをボタンのクリックイベントと同じにする
            $('.custom-client-code .client-code-label').on('click', function(e) {
                e.preventDefault();
                $(this).siblings('.client-code-toggle').trigger('click');
            });

            // tab_idの生成と保存（ページ読み込み時に1回だけ実行）
            let tabId = sessionStorage.getItem('tab_id');
            if (!tabId) {
                tabId = Date.now();
                sessionStorage.setItem('tab_id', tabId);
            }

            // メニューのアイテムをクリックしたときのイベント
            $('.custom-client-code .client-code-item').on('click', function(e) {
                e.preventDefault();

                if (isTransitioning) {
                    return; // 遷移中は処理を中断
                }
                isTransitioning = true; // 遷移中にする

                let selectedText = $(this).text();
                let selectedValue = $(this).data('value');
                $(this).closest('.custom-client-code').find('.client-code-toggle').text(selectedText);
                $('.client-code-menu').hide();

                // ボタンを無効化して再クリックを防止
                $('.custom-client-code .client-code-toggle').prop('disabled', true);

                // パラメータをリセットしてclient_codeを追加
                let url = new URL(window.location.href);
                url.search = '?client_code=' + encodeURIComponent(selectedValue);
                url.search += '&change_client_code=1'; // 管理コードを変更したことを示すパラメータ
                url.search += '&tab_id=' + tabId; // tab_idを追加

                // // 管理コードが1つの場合は、タブ別処理を行わない
                // if ({{ !isset($is_single_client_code) }}) {
                // }

                window.location.href = url.toString();
            });

            // ドロップダウン外をクリックしたときにメニューを閉じる
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.custom-client-code').length) {
                    $('.client-code-menu').hide();
                }
            });
        });
    </script>
@endpush
