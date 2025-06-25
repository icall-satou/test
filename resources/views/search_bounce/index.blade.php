@extends('adminlte::page')

@section('title', 'バウンスデータ検索')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('plugins.Datatables', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    <div class="container col-12 mx-0 pt-3 pb-3">
        <div class="row align-items-start">
            <div class="col-12 col-xl-8 p-0">
                {{ Form::open(['route' => 'search_bounce.index' , 'id' => 'search_bounce_form'])}}

                {{-- 検索フォーム --}}
                @if ($search_form_close_flag)
                    <div class="card collapsed-card" id="search_bounce_form_card">
                @else
                    <div class="card" id="search_bounce_form_card">
                @endif
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fas fa-lg fa-search mr-1">
                            </i>
                            検索フォーム
                        </div>
                        <div class="card-tools">
                            {{-- 最小化ボタン --}}
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                @if ($search_form_close_flag)
                                    <i class="fas fa-la fa-plus">
                                @else
                                    <i class="fas fa-la fa-minus">
                                @endif
                                </i>
                            </button>
                        </div>
                    </div>

                    @if ($search_form_close_flag)
                        <div class="card-body" style="display: none;">
                    @else
                        <div class="card-body" style="display: block;">
                    @endif
                        <div class="row">
                            <div class="col-12 col-xl-5 form-group">
                                <div class="row">
                                    {{ Form::label('mail_address', 'メールアドレス', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                                    <div class="col-8 col-xl-8">
                                        {{ Form::text('mail_address', old('mail_address') ?? $mail_address, ['id' => 'mail_address', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-7 form-group">
                                <div class="row">
                                    {{ Form::label('send_date', 'バウンス判定日時', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                                    <div class="col-8 col-xl-9">
                                        <div class="d-flex">
                                            {{-- コンポーネントのカレンダーを表示する --}}
                                            <x-calendar name="send_date[from]" id="send_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')"
                                                :post_data="$send_date['from']" />
                                            <div class="align-self-center p-1">
                                                &nbsp;～&nbsp;
                                            </div>
                                            {{-- コンポーネントのカレンダーを表示する --}}
                                            <x-calendar name="send_date[to]" id="send_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')"
                                                :post_data="$send_date['to']" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-5 form-group">
                                <div class="row">
                                    {{ Form::label('type', 'バウンスタイプ', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                                    <div class="col-8 col-xl-8">
                                        {{ Form::select('type', $type_list, $type, ['class' => 'form-control', 'id' => 'type']) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-7 form-group">
                                <div class="row">
                                    {{ Form::label('sub_type', 'ステータス', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                                    <div class="col-8 col-xl-4">
                                        {{ Form::select('sub_type', config('const.search_bounce.SUB_TYPE_PERMANENT_LIST'), $sub_type, ['class' => 'form-control', 'id' => 'sub_type_permanent']) }}
                                        {{ Form::select('sub_type', config('const.search_bounce.SUB_TYPE_TRANSIENT_LIST'), $sub_type, ['class' => 'form-control', 'id' => 'sub_type_transient']) }}
                                        {{ Form::select('sub_type', config('const.search_bounce.SUB_TYPE_UNDETERMINED_LIST'), $sub_type, ['class' => 'form-control', 'id' => 'sub_type_undetermined']) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-5 form-group">
                                <div class="row">
                                    {{ Form::label('type', '送信管理', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                                    <div class="col-8 col-xl-8">
                                        {{ Form::select('simple_error', config('const.search_bounce.SIMPLE_ERROR_LIST'), $simple_error, ['class' => 'form-control', 'id' => 'simple_error']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            @if (session()->has('fatal_error'))
                                {{ Form::button('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2 mr-3', 'disabled']) }}
                                {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
                            @else
                                {{ Form::button('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2 mr-3', 'id' => 'search-button']) }}
                                @if ($can_opt_view)
                                    {{-- 情報表示権限のある顧客に表示 --}}
                                    {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'id' => 'btn_csv']) }}
                                @else
                                    {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                {{ Form::close() }}
            </div>

            <div class="col-12 col-xl-4 p-0 pl-xl-3">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            直近24時間 バウンス率
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-3">
                                <strong>時刻</strong>
                            </div>
                            <div class="col-9">
                                {{ $yesterday->format('Y-m-d H:i:s') }} ～ {{ $now->format('Y-m-d H:i:s') }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <strong>バウンス率</strong>
                            </div>

                            {{-- バウンス率の色を変更 --}}
                            @php
                                $warning =
                                    (float) $bounce_rate > config('const.search_bounce.BOUNCE_RATE_WARNING') &&
                                    (float) $bounce_rate <= config('const.search_bounce.BOUNCE_RATE_DANGER');
                                $danger = (float) $bounce_rate > config('const.search_bounce.BOUNCE_RATE_DANGER');
                            @endphp

                            <div
                                class="col-9 @if ($warning) bg-warning @elseif ($danger) bg-danger @endif">
                                {{ $bounce_rate }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 検索結果 --}}
    @if (!session()->has('fatal_error'))
        {{-- 一括削除ボタン --}}
        <div class="text-right mb-3 mt-3">
            <button type="button" class="btn bg-gradient-danger btn-sm mx-0 px-4" id="bulk-delete-btn"
                {{-- アイコールIPでなく、一括削除フラグもない、または、一括削除データが0件の場合、一括削除ボタンを無効化 --}}
                @if ((!$manage_auth_flag && !$bounce_delete_flag) || $bulk_delete_count !== 0) disabled @endif>
                一括削除
            </button>
        </div>
    @endif

    <div class="mw-100">
        <table id="bounce_data_list" class="table table-bordered table-striped mb-0" style="word-break: keep-all;">
            <thead>
                @foreach (config('const.search_bounce.BOUNCE_SEARCH_DATA_VIEW_ITEM') as $item)
                    <th class="bg-white font-weight-normal">{{ $item }}</th>
                @endforeach
                <th class="bg-white font-weight-normal">操作</th>
            </thead>
            <tbody>
                {{-- DataTableで動的に生成されるため、静的なforeachループは削除 --}}
            </tbody>
        </table>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/search_bounce/search_bounce.js') }}"></script>
    <script src="{{ asset('js/dataTable.js') }}"></script>
    <script>

        $(function() {
            // 一括削除トーストのID保持用変数
            let bulkDeleteToastId = null;
            let bulkDeleteFlag = @json(($manage_auth_flag || $bounce_delete_flag));
            let previousBulkDeleteCount = {{ $bulk_delete_count ?? 0 }};

            // 成功・エラーメッセージ表示
            @if (count($errors) > 0)
                @foreach ($errors->all() as $error)
                    toastr.error({!! json_encode($error) !!});
                @endforeach
            @endif
            @if (session('message'))
                toastr.success('{{ session('message') }}');
            @endif

            // 一括削除トースト表示関数
            function showBulkDeleteToast(count) {
                // 既存のトーストがあれば閉じる
                if (bulkDeleteToastId) {
                    toastr.clear(bulkDeleteToastId);
                }

                toastr.options = {
                    closeButton: true,
                    timeOut: 0,
                    extendedTimeOut: 0,
                    preventDuplicates: false
                };

                if (count > 0) {
                    // 削除中トースト
                    bulkDeleteToastId = toastr.info('<h5>現在、一括削除中です。（残り：' + count.toLocaleString() + '件）</h5>完了するまで次の「一括削除 / 削除」は使用できません。');
                } else if (previousBulkDeleteCount > 0 && count === 0) {
                    // 削除完了トースト（前回カウントが0より大きく、現在のカウントが0の場合のみ表示）
                    toastr.options.timeOut = 3000; // 完了メッセージは3秒後に消える
                    bulkDeleteToastId = toastr.success('一括削除が完了しました。');
                }

                // 現在のカウントを保存
                previousBulkDeleteCount = count;
            }

            // 初回読み込み時に一括削除データがある場合はトースト表示
            if (previousBulkDeleteCount > 0) showBulkDeleteToast(previousBulkDeleteCount);

            // DataTableのオプション設定
            const tableOptions = {
                // 必須設定
                ajaxUrl: "{{ route('search_bounce.data') }}",
                columns: [
                    {data: 'mail_address',name: 'mail_address'},
                    {data: 'send_date',name: 'send_date'},
                    {data: 'type',name: 'type'},
                    {data: 'sub_type',name: 'sub_type'},
                    {data: 'simple_error',name: 'simple_error'},
                    {data: 'action',name: 'action',orderable: false}
                ],

                // 非同期通信時にdisabledにするボタンのID
                searchButtonId: 'search-button',
                csvButtonId: 'btn_csv',
                @if(($manage_auth_flag || $bounce_delete_flag))bulkDeleteButtonId: 'bulk-delete-btn',@endif // 一括削除ボタンの権限がある場合のみ
                // オプション設定
                searchFormId: 'search_bounce_form',
                order: [ // デフォルトでバウンス判定日時列を指定
                    [{{ session()->get('sort_column_search_bounce_' . $client_code, config('const.search_bounce.BOUNCE_SEARCH_DATA_VIEW_ITEM_SORT.send_date')) }},
                        '{{ session()->get('sort_order_search_bounce_' . $client_code, 'desc') }}'
                    ]
                ],
                pageLength: {{ session()->get('search_bounce_display_count_' . $client_code, config('const.DISPLAY_RESULT_COUNT.1')) }},
                // セッションに保存されたページ番号があれば、その値を指定
                displayStart: {{ session()->get('search_bounce_page_num_' . $client_code, 1) - 1 }} *
                    {{ session()->get('search_bounce_display_count_' . $client_code, config('const.DISPLAY_RESULT_COUNT.1')) }},
                lengthMenu: [
                    [
                        // 表示件数の実際の値の配列
                        @foreach (config('const.DISPLAY_RESULT_COUNT') as $key => $count)
                            {{ $count }},
                        @endforeach
                    ],
                    [
                        // 表示用ラベルの配列
                        @foreach (config('const.DISPLAY_RESULT_COUNT') as $key => $count)
                            "{{ number_format($count) }}",
                        @endforeach
                    ]
                ],
                // 一括削除機能の設定
                @if (!session()->has('fatal_error'))
                    bulkDelete: {
                        enabled: @json(($manage_auth_flag || $bounce_delete_flag) && $bulk_delete_count === 0),
                        buttonId: '#bulk-delete-btn',
                        url: '/search_bounce/modal_bulk_delete/{{ $client_code }}',
                        postDetailFunction: postDetail // modal.jsのpostDetail関数を使用
                    },
                @endif
                // 検索成功時のコールバック
                onSearchSuccess: () => {
                    $('#search_bounce_form_card .card-body').slideUp();
                    $('#search_bounce_form_card').addClass('collapsed-card');
                    $('#search_bounce_form_card .fa-minus').removeClass('fa-minus').addClass('fa-plus');
                },

                // 非同期通信完了後のカスタムイベント
                onXhrSuccess: (table, options) => {
                    // 一括削除データ数を確認し、一括削除ボタンのdisabledを切り替える
                    const bulkDeleteCount = table.ajax.json().bulk_delete_count;

                    // 前回と値が変わった場合のみ処理を実行
                    if (previousBulkDeleteCount === bulkDeleteCount) {
                        return; // 値に変化がなければ処理をスキップ
                    }

                    const bulkDeleteBtn = $('#bulk-delete-btn');

                    if (bulkDeleteCount > 0) {
                        bulkDeleteBtn.prop('disabled', true); // 一括削除ボタンを無効化
                        showBulkDeleteToast(bulkDeleteCount); // トースト表示を更新
                    } else {
                        // 0件の場合の処理
                        showBulkDeleteToast(bulkDeleteCount); // トースト表示を更新

                            if (bulkDeleteFlag) {
                                // 一括削除が有効な場合のみ、ボタンと削除イベントを有効化
                                bulkDeleteBtn.prop('disabled', false); // 一括削除ボタンを有効化

                            // bulkDeleteオプションの有効/無効を切り替え
                            if (options.bulkDelete) {
                                options.bulkDelete.enabled = true;
                                bounceTable.setupBulkDeleteButton(); // datatable.jsの関数を実行
                            }
                        }
                    }

                    // 前回の値を更新
                    previousBulkDeleteCount = bulkDeleteCount;
                },
            };

            // カスタムDataTableの初期化
            const bounceTable = new CustomDataTable('bounce_data_list', tableOptions);
        });
    </script>
@stop
