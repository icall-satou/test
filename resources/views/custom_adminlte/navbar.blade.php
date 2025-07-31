<nav
    class="main-header navbar
    {{ config('adminlte.classes_topnav_nav', 'navbar-expand') }}
    {{ config('adminlte.classes_topnav', 'navbar-white navbar-light') }}">

    {{-- Navbar left links --}}
    <ul class="navbar-nav">
        {{-- Left sidebar toggler link --}}
        @include('adminlte::partials.navbar.menu-item-left-sidebar-toggler')

        {{-- Configured left links --}}
        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-left'), 'item')

        {{-- Custom left links --}}
        @yield('content_top_nav_left')
    </ul>

    {{-- Navbar right links --}}
    <ul class="navbar-nav ml-auto">

        {{-- 管理コード --}}
        @if (isset($client_code_data_sel) && isset($client_code) && !View::hasSection('disabled_client_code'))
            @include('util.client_code')
        @endif

        {{-- Custom right links --}}
        @yield('content_top_nav_right')

        {{-- Configured right links --}}
        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-right'), 'item')

        {{-- User menu link --}}
        @if (Auth::user())
            @if (config('adminlte.usermenu_enabled'))
                @include('adminlte::partials.navbar.menu-item-dropdown-user-menu')
            @else
                @include('adminlte::partials.navbar.menu-item-logout-link')
            @endif
        @endif

        {{-- Right sidebar toggler link --}}
        @if (config('adminlte.right_sidebar'))
            @include('adminlte::partials.navbar.menu-item-right-sidebar-toggler')
        @endif
    </ul>

</nav>

@push('js')
    <script>
        // tab_idを含めるページ名のリスト
        let pagesRequiringTabId = [
            'home',
            'receive_check',
            'receive_total',
            'setting',
            'receive_opt',
            'receive_total_opt',
            'search_bounce',
            'search_complaint',
            'bounce_rate_total',
            'spool_check',
            'setting_opt',
            'csv_cleaning',
            'warmup_setting',
        ];
    </script>
    <script>
        $(function() {
            // ページ読み込み時にtab_idを削除
            let url = new URL(window.location.href);
            url.searchParams.delete('tab_id');
            window.history.replaceState(null, document.title, url.pathname + url.search);

            // // 管理コードが1つならタブ別管理処理を無視
            // let single_client_code= {{ isset($is_single_client_code) ? $is_single_client_code : false }}
            // if (!single_client_code) {

            // tab_idの生成と保存（ページ読み込み時に1回だけ実行）
            let tabId = sessionStorage.getItem('tab_id');
            if (!tabId) {
                tabId = Date.now();
                sessionStorage.setItem('tab_id', tabId);
            }

            // aタグのクリックをインターセプト（内部リンクの場合のみ、かつリンク先にrequiredページが含まれている場合）
            $(document).on('click', 'a', function(e) {
                let href = $(this).attr('href');
                // 対象が存在しない、#やjavascript:の場合は何もしない
                if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
                    return;
                }
                // 内部リンクかチェック（絶対URLまたは'/'で始まる相対URL）
                let isInternal = href.startsWith(window.location.origin) || href.startsWith('/');
                if (isInternal) {
                    let urlObj = new URL(href, window.location.origin);
                    // ページ名リストに含まれる文字列が、リンク先のパスに存在するかチェック
                    let shouldAddTabId = pagesRequiringTabId.some(function(page) {
                        return urlObj.pathname === `/${page}` || urlObj.pathname.startsWith(
                            `/${page}/`);
                    });
                    if (shouldAddTabId && !urlObj.searchParams.has('tab_id')) {
                        urlObj.searchParams.set('tab_id', tabId);
                    }
                    // 遷移先URLを再構築する場合、遷移前にpreventDefault
                    if (urlObj.toString() !== href) {
                        e.preventDefault();
                        window.location.href = urlObj.toString();
                    }
                }
            });

            // フォーム送信のインターセプト（内部フォームの場合、actionまたはform属性に対象ページが含まれるなら隠し入力としてtab_idを追加）
            $(document).on('submit', 'form', function(e) {
                let form = $(this);
                let action = form.attr('action') || "";
                let formAttr = form.attr('form') || "";
                // 'action' が絶対URLでも相対URLでもパスを正しく解析
                let urlObj = new URL(action || formAttr, window.location.origin);
                let pathname = urlObj.pathname;

                let shouldAddTabId = pagesRequiringTabId.some(function(page) {
                    return pathname === `/${page}` || pathname.startsWith(`/${page}/`);
                });

                if (shouldAddTabId && !form.find('input[name="tab_id"]').length) {
                    form.append(`<input type="hidden" name="tab_id" value="${tabId}">`);
                }
                // そのまま通常のフォーム送信を実行
            });

            //Ajaxリクエストへのヘッダー追加
            $.ajaxSetup({
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('X-Tab-ID', tabId);
                }
            });
        });
    </script>
@endpush
