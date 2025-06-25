@extends('adminlte::page')

@section('title', 'オプトデータ管理')

@section('content_header')

@stop
@section('plugins.Datatables', true)
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    {{ Form::open(['route' => 'receive_opt.index', 'class' => 'pb-3', 'id' => 'receive_opt_form']) }}
    {{-- {{ Form::hidden('sort_column', session()->get('sort_column_receive_opt', 'opt_out_date')) }}
    {{ Form::hidden('sort_order', session()->get('sort_order_receive_opt', 'desc')) }} --}}

    <div class="container col-12 col-xl-9 mx-0 px-0 pt-3">

        {{-- 検索フォーム --}}
        @if ($search_form_close_flag)
            <div class="card collapsed-card">
            @else
                <div class="card">
        @endif
        <div class="card-header">
            <div class="card-title">
                {{-- 見出し --}}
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

        <div class="row row-cols-1 row-cols-xl-2">
            <div class="col form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('mail_address', 'メールアドレス', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-9 col-xl-9">
                        {{ Form::text('mail_address', $mail_address, ['id' => 'mail_address', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                    </div>
                </div>
            </div>
            <div class="col form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('opt_out_date', 'オプトアウト時間', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-9 col-xl-9">
                        <div class="d-flex">
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="opt_out_date[from]" id="opt_out_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')"
                                :post_data="$opt_out_date['from'] ?? ''" />
                            <div class="align-self-center p-1">
                                &nbsp;～&nbsp;
                            </div>
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="opt_out_date[to]" id="opt_out_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$opt_out_date['to'] ?? ''" />
                        </div>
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
                    {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'id' => 'btn_csv']) }}
                @else
                    {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
                @endif
            @endif
        </div>
    </div>
    </div>
    </div>

    {{ Form::close() }}

    {{-- <div class="d-flex justify-content-between align-items-center mt-5">
        <!-- 左側のコンテンツ -->
        <div class="d-flex align-items-center">
            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50 mr-2">
                    表示件数
                </span>
                <div>
                    {{ Form::select('display_count', $display_count_list, old('display_count', $display_count_id), ['class' => 'form-control display_count', 'form' => 'receive_opt_form']) }}
                </div>
            </div>

            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50">
                    検索結果
                </span>
                <span class="font-weight-bold mx-1">
                    @if (session()->has('fatal_error'))
                        0
                    @else
                        {{ number_format($opt_data_list->total()) }}
                    @endif
                </span>
                <span class="text-black-50">
                    件
                </span>
            </div>
        </div>

        @if (!session()->has('fatal_error'))
            @if ($opt_data_list->hasPages())
                <!-- 右側のページネーション -->
                <div class="mt-3">
                    {{ $opt_data_list->links() }}
                </div>
            @endif
        @endif
    </div> --}}

    {{-- 検索結果 --}}

    <div class="mt-4 mw-100">
        <table id="opt_data_list" class="table table-bordered table-striped mb-0" style="word-break: keep-all;">
            <thead>
                @foreach (config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM') as $item)
                    <th class="bg-white font-weight-normal">{{ $item }}</th>
                @endforeach
            </thead>
            <tbody>
                {{-- @foreach ($opt_data_list as $mail_log)
                    <tr>
                        @if ($can_opt_view || (!$can_opt_view && $can_opt_wildcard))

                            <td>{{ $mail_log['mail_address'] }}</td>
                        @else
                            <td>
                                @for ($i = 0, $length = strlen($mail_log['mail_address']); $i < $length; $i++)
                                    *
                                @endfor
                            </td>
                        @endif
                        <td>
                            @if ($mail_log['opt_in_flag'] && !$mail_log['opt_out_flag'])
                                {{ config('const.receive_opt.OPT_STATUS_LIST.1') }}
                            @elseif ($mail_log['opt_in_flag'] && $mail_log['opt_out_flag'])
                                {{ config('const.receive_opt.OPT_STATUS_LIST.2') }}
                            @elseif (!$mail_log['opt_in_flag'] && !$mail_log['opt_out_flag'])
                                {{ config('const.receive_opt.OPT_STATUS_LIST.3') }}
                            @endif
                        </td>
                        <td>
                            @if (isset($mail_log['opt_out_date']))
                                {{ $mail_log['opt_out_date'] }}
                            @endif
                        </td>
                        <td>
                            <div class="row">
                                <div class="col">
                                    @if ($can_opt_delete)

                                        <button class="btn btn-block bg-gradient-danger btn-xs"
                                            onclick='getDetail("/receive_opt/opt_delete/{{ $client_code }}/{{ $mail_log['_id'] }}")'>
                                            削除
                                        </button>
                                    @else
                                        <button class="btn btn-block bg-gradient-danger btn-xs" disabled>
                                            削除
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach --}}
            </tbody>
        </table>

        {{-- <div class="d-flex justify-content-between align-items-center">
            <!-- 左側のコンテンツ -->
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center mr-4">
                    <span class="text-black-50 mr-2">
                        表示件数
                    </span>
                    <div>
                        {{ Form::select(null, $display_count_list, old('display_count', $display_count_id), ['class' => 'form-control display_count' , 'form' => 'receive_opt_form']) }}
                    </div>
                </div>

                <div class="d-flex align-items-center mr-4">
                    <span class="text-black-50">
                        検索結果
                    </span>
                    <span class="font-weight-bold mx-1">
                        @if (session()->has('fatal_error'))
                            0
                        @else
                            {{ number_format($opt_data_list->total()) }}
                        @endif
                    </span>
                    <span class="text-black-50">
                        件
                    </span>
                </div>
            </div>

            @if (!session()->has('fatal_error'))
                @if ($opt_data_list->hasPages())
                    <!-- 右側のページネーション -->
                    <div class="mt-3">
                        {{ $opt_data_list->links() }}
                    </div>
                @endif
            @endif
        </div> --}}
    </div>
@stop

{{-- モーダルウィンドウ表示用HTML読込み --}}
@include('util.modal')

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/dataTable.js') }}"></script>
    <script>
        $(function() {
            // 成功・エラーメッセージ表示
            @if (count($errors) > 0)
                @foreach ($errors->all() as $error)
                    toastr.error({!! json_encode($error) !!});
                @endforeach
            @endif
            @if (session('message'))
                // toastr.options = {
                //     "timeOut": "5000",      // 通知の表示時間（ミリ秒）
                // }
                toastr.success('{{ session('message') }}');
            @endif

            $("#opt_out_date_from").on("change.datetimepicker", function(e) {
                $('#opt_out_date_to').datetimepicker('minDate', e.date);
            });
            $("#opt_out_date_to").on("change.datetimepicker", function(e) {
                $('#opt_out_date_from').datetimepicker('maxDate', e.date);
            });

            // CSV出力ボタン押下時
            $('#btn_csv').on('click', function(e) {
                $(this).prop('disabled', true);
                // hiddenフィールドを追加して、CSVボタンが押されたことを示す
                $('#receive_opt_form').append('<input type="hidden" name="btn_csv" value="true">');
                // フォームのsubmitイベントをキャンセルしないよう、標準のsubmitメソッドを使用
                $('#receive_opt_form').submit();
            });

            // DataTableのオプション設定
            const tableOptions = {
                // 必須設定
                ajaxUrl: "{{ route('receive_opt.data') }}",
                columns: [{
                        data: 'mail_address',
                        name: 'mail_address'
                    },
                    {
                        data: 'opt_out_status',
                        name: 'opt_out_status',
                        orderable: false
                    },
                    {
                        data: 'opt_out_date',
                        name: 'opt_out_date'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false
                    }
                ],

                // オプション設定
                searchFormId: 'receive_opt_form',
                searchButtonId: 'search-button',
                csvButtonId: 'btn_csv',
                order: [ // デフォルトでオプトアウト時間列を指定
                    [{{ session()->get('sort_column_receive_opt_' . $client_code, config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM_SORT.opt_out_date')) }},
                        '{{ session()->get('sort_order_receive_opt_' . $client_code, 'desc') }}'
                    ]
                ],
                pageLength: {{ session()->get('receive_opt_display_count_' . $client_code, config('const.DISPLAY_RESULT_COUNT.1')) }},
                // セッションに保存されたページ番号があれば、その値を指定
                displayStart: {{ session()->get('receive_opt_page_num_' . $client_code, 1) - 1 }} *
                    {{ session()->get('receive_opt_display_count_' . $client_code, config('const.DISPLAY_RESULT_COUNT.1')) }},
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

                // 検索成功時のコールバック
                onSearchSuccess: () => {
                    $('.card-body').slideUp();
                    $('.card').addClass('collapsed-card');
                    $('.fa-minus').removeClass('fa-minus').addClass('fa-plus');
                    //toastr.success('検索条件を更新しました');
                },

                // カスタムイベント
                // customEvents: (table) => {
                //     // 画面固有の追加イベントがあれば設定
                // }
            };

            // カスタムDataTableの初期化
            new CustomDataTable('opt_data_list', tableOptions);
        });
    </script>
@stop
