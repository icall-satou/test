<div class="custom-client-code rounded-container d-flex align-items-center mr-3 position-relative">
    <label for="client_code" class="label client-code-label col-form-label w-auto mx-2 font-weight-normal text-nowrap">
        管理コード
    </label>
    @if (isset($client_code_data_sel) && isset($client_code))
        {{-- 管理コードが無効な画面や、エラーが発生した場合はdisabledにする --}}
        <button type="button" class="client-code-toggle" id="customClientCode"
            style="min-width: {{ max(array_map('strlen', $client_code_data_sel)) * 8 }}px;">
            {{ $client_code_data_sel[$client_code] ?? '' }}
        </button>

        <ul class="client-code-menu">
            @foreach ($client_code_data_sel as $code => $label)
                <li>
                    @if ($code === $client_code)
                        {{-- 選択中の管理コード --}}
                        <a class="client-code-item" href="#" data-value="{{ $code }}"
                            style="font-weight: bold;">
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
    @elseif (View::hasSection('disabled_client_code') && Cookie::has('client_code_label'))
        {{-- 管理コードが無効な画面はdisabledにする --}}
        <button type="button" class="client-code-toggle" id="customClientCode" disabled
            style="min-width: {{ strlen(Cookie::get('client_code_label')) * 8 }}px;">
            {{ Cookie::get('client_code_label') }}
        </button>
    @endif
</div>

@push('js')
    <script>
        $(function() {
            let isTransitioning = false; // 遷移中かどうかのフラグ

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

                // パラメータをリセットしてclient_codeのみを追加
                let url = new URL(window.location.href);
                url.search = '?client_code=' + encodeURIComponent(
                    selectedValue); // パラメータをリセットしてclient_codeのみを追加
                window.location.href = url.toString();
            });

            // ドロップダウン外をクリックしたときにメニューを閉じる
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.custom-client-code').length) {
                    $('.custom-client-code .client-code-menu').hide();
                }
            });
        });
    </script>
@endpush
