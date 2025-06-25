@extends('adminlte::page')

@section('title', '苦情データ検索')

@section('content_header')
@stop

@section('plugins.tempusdominus-bootstrap-4', true)
@section('plugins.Datatables', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    {{ Form::open(['route' => 'search_complaint.index', 'class' => 'pb-3', 'id' => 'search_complaint_form']) }}
    <div class="container col-12 col-xl-9 mx-0 px-0 pt-3">

        {{-- 検索フォーム --}}
        @if ($search_form_close_flag)
            <div class="card collapsed-card">
            @else
                <div class="card">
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
        <div class="row row-cols-1 row-cols-xl-2">
            <div class="col form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('mail_address', 'メールアドレス', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-9 col-xl-9">
                        {{ Form::text('mail_address', old('mail_address') ?? $mail_address, ['id' => 'mail_address', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                    </div>
                </div>
            </div>

            <div class="col form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('ins_date', '苦情判定日時', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-9 col-xl-9">
                        <div class="d-flex">
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="ins_date[from]" id="ins_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$ins_date['from'] ?? ''" />
                            <div class="align-self-center p-1">
                                &nbsp;～&nbsp;
                            </div>
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="ins_date[to]" id="ins_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$ins_date['to'] ?? ''" />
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

    {{-- 検索結果 --}}
    @if (!session()->has('fatal_error') && $manage_auth_flag)
        {{-- 一括削除ボタン DataTableで動的に機能を追加 --}}
        <div class="text-right mb-3">
            <button type="button" class="btn bg-gradient-danger btn-sm mx-0 px-4" id="bulk-delete-btn">
                一括削除
            </button>
        </div>
    @endif

    <div class="mw-100">
        <table id="complaint_data_list" class="table table-bordered table-striped mb-0" style="word-break: keep-all;">
            <thead>
                @foreach (config('const.search_complaint.COMPLAINT_SEARCH_DATA_VIEW_ITEM') as $item)
                    <th class="bg-white font-weight-normal">{{ $item }}</th>
                @endforeach

                @if ($manage_auth_flag)
                    {{-- アイコールIPなら操作列を表示 --}}
                    <th class="bg-white font-weight-normal">操作</th>
                @endif
            </thead>
            <tbody>
                {{-- DataTableで動的に生成されるため、静的なforeachループは削除 --}}
            </tbody>
        </table>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/search_complaint/search_complaint.js') }}"></script>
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
                toastr.success('{{ session('message') }}');
            @endif

            // CSV出力ボタンの連打防止
            $('#btn_csv').on('click', function() {
                $(this).prop('disabled', true);
                // hiddenフィールドを追加して、CSVボタンが押されたことを示す
                $('#search_complaint_form').append('<input type="hidden" name="btn_csv" value="true">');
                // フォームのsubmitイベントをキャンセルしないよう、標準のsubmitメソッドを使用
                $('#search_complaint_form').submit();
            });

            // DataTableのオプション設定
            const tableOptions = {
                // 必須設定
                ajaxUrl: "{{ route('search_complaint.data') }}",
                columns: [{
                        data: 'mail_address',
                        name: 'mail_address'
                    },
                    {
                        data: 'ins_date',
                        name: 'ins_date'
                    }
                    @if ($manage_auth_flag)
                        , {
                            data: 'action',
                            name: 'action',
                            orderable: false
                        }
                    @endif
                ],

                // オプション設定
                searchFormId: 'search_complaint_form',
                searchButtonId: 'search-button',
                csvButtonId: 'btn_csv',
                @if($manage_auth_flag)bulkDeleteButtonId: 'bulk-delete-btn',@endif // 一括削除ボタンの権限がある場合のみ
                order: [ // デフォルトで苦情判定日時列を指定
                    [{{ session()->get('sort_column_search_complaint_' . $client_code, config('const.search_complaint.COMPLAINT_SEARCH_DATA_VIEW_ITEM_SORT.ins_date')) }},
                        '{{ session()->get('sort_order_search_complaint_' . $client_code, 'desc') }}'
                    ]
                ],
                pageLength: {{ session()->get('search_complaint_display_count_' . $client_code, config('const.DISPLAY_RESULT_COUNT.1')) }},
                // セッションに保存されたページ番号があれば、その値を指定
                displayStart: {{ session()->get('search_complaint_page_num_' . $client_code, 1) - 1 }} *
                    {{ session()->get('search_complaint_display_count_' . $client_code, config('const.DISPLAY_RESULT_COUNT.1')) }},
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

                @if ($manage_auth_flag)
                    // 一括削除機能の設定
                    bulkDelete: {
                        enabled: true,
                        buttonId: '#bulk-delete-btn',
                        url: '/search_complaint/modal_bulk_delete/{{ $client_code }}',
                        postDetailFunction: postDetail // modal.jsのpostDetail関数を使用
                    }
                @endif
            };

            // カスタムDataTableの初期化
            new CustomDataTable('complaint_data_list', tableOptions);
        });
    </script>
@stop
