@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', 'ウォームアップ配信履歴')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('plugins.Datatables', true)
@section('content')
    {{-- コンポーネントの確認ダイアログを表示する --}}
    <x-check-dialog-button id="check_stop_data" title_text="" text="中止してよろしいですか？" />

    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    {{ Form::open(['route' => 'warmup_setting_history.index', 'id' => 'warmup_setting_history_form']) }}
    <div class="container col-12 col-xl-10 mx-0 pt-3">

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
                ウォームアップ配信履歴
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
            {{-- 顧客名 --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('client_id', '顧客名', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('client_id', $opt_mail_client_list ?? [], old('client_id', $client_id), ['class' => 'form-control select2', 'id' => 'client_list']) }}
                    </div>
                </div>
            </div>

            {{-- ステータス --}}
            <div class="col-6 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('status', 'ステータス', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('status', $status_list ?? [], old('status', $status), ['id' => 'status', 'class' => 'form-control']) }}
                    </div>
                </div>
            </div>

            {{-- ローカルパート --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('local_part', 'ローカルパート', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::text('local_part', old('local_part') ?? $local_part, ['id' => 'local_part', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                    </div>
                </div>
            </div>

            {{-- Fromドメイン --}}
            <div class="col-6 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('from_domain', 'Fromドメイン', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::text('from_domain', old('from_domain') ?? $from_domain, ['id' => 'from_domain', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                    </div>
                </div>
            </div>

            {{-- 宛先アドレスグループ --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('address_group_name', '宛先アドレスグループ', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('address_group_name', $item_address_group ?? [], old('address_group_name', $address_group_name), ['class' => 'form-control', 'id' => 'address_group_list']) }}
                    </div>
                </div>
            </div>

            {{-- メール内容グループ --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('mail_content_group_name', 'メール内容グループ', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('mail_content_group_name', $item_mail_group ?? [], old('mail_content_group_name', $mail_content_group_name), ['class' => 'form-control', 'id' => 'mail_content_group_list']) }}
                    </div>
                </div>
            </div>

            {{-- スケジュールグループ --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('schedule_group_name', 'スケジュールグループ', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('schedule_group_name', $item_schedule_group ?? [], old('schedule_group_name', $schedule_group_name), ['class' => 'form-control', 'id' => 'schedule_group_list']) }}
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-6 form-group">
            </div>

            {{-- 登録日 --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('send_date', '登録日', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-8 col-xl-9">
                        <div class="d-flex">
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="ins_date[from]" id="ins_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$ins_date['from']" />
                            <div class="align-self-center p-1">
                                &nbsp;～&nbsp;
                            </div>
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="ins_date[to]" id="ins_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$ins_date['to']" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- 開始日 --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('start_date', '開始日', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-8 col-xl-9">
                        <div class="d-flex">
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="start_date[from]" id="start_date_from" :calendar_type="config('const.CALENDAR_TYPE.DAY')" :post_data="$start_date['from']" />
                            <div class="align-self-center p-1">
                                &nbsp;～&nbsp;
                            </div>
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="start_date[to]" id="start_date_to" :calendar_type="config('const.CALENDAR_TYPE.DAY')" :post_data="$start_date['to']" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            @if (session()->has('fatal_error'))
                {{ Form::button('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2', 'disabled']) }}
            @else
                {{ Form::button('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2', 'id' => 'search-button']) }}
            @endif
        </div>
    </div>
    </div>
    </div>

    {{ Form::close() }}




    {{-- 検索結果 --}}
    <div class="mt-4">
        <table id="warmup_setting_history_data_list" class="table table-bordered table-striped dataTable mb-0">
            <thead>
                @foreach (config('const.warmup_history.VIEW_ITEM') as $item)
                    <th class="bg-white font-weight-normal">{{ $item }}</th>
                @endforeach
            </thead>
            <tbody>
                {{-- DataTableで動的に生成されるため、静的なforeachループは削除 --}}
            </tbody>
        </table>
    </div>
@stop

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
                toastr.success('{{ session('message') }}');
            @endif

            $("#ins_date_from").on("change.datetimepicker", function(e) {
                $('#ins_date_to').datetimepicker('minDate', e.date);
            });
            $("#ins_date_to").on("change.datetimepicker", function(e) {
                $('#ins_date_from').datetimepicker('maxDate', e.date);
            });
            $("#start_date_from").on("change.datetimepicker", function(e) {
                $('#start_date_to').datetimepicker('minDate', e.date);
            });
            $("#start_date_to").on("change.datetimepicker", function(e) {
                $('#start_date_from').datetimepicker('maxDate', e.date);
            });

            // DataTableのオプション設定
            const tableOptions = {
                // 必須設定
                ajaxUrl: "{{ route('warmup_setting_history.data') }}",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'client_name', name: 'client_name'},
                    {data: 'status', name: 'status'},
                    {data: 'local_part', name: 'local_part'},
                    {data: 'from_domain', name: 'from_domain'},
                    {data: 'address_group_name', name: 'address_group_name'},
                    {data: 'mail_content_group_name', name: 'mail_content_group_name'},
                    {data: 'schedule_group_name', name: 'schedule_group_name'},
                    {data: 'ins_date', name: 'ins_date'},
                    {data: 'start_date', name: 'start_date'},
                    {data: 'end_date', name: 'end_date'},
                    {data: 'action', name: 'action', orderable: false}
                ],

                // オプション設定
                searchFormId: 'warmup_setting_history_form',
                searchButtonId: 'search-button',
                order: [ // デフォルトでID列を指定
                    [{{ session()->get('sort_column_warmup_setting_history_' . config('const.CURRENT_CLIENT_CODE') , config('const.warmup_history.WARMUP_HISTORY_DATA_VIEW_ITEM_SORT.id')) }},
                        '{{ session()->get('sort_order_warmup_setting_history_' . config('const.CURRENT_CLIENT_CODE') , 'desc') }}'
                    ]
                ],
                pageLength: {{ session()->get('warmup_setting_history_display_count_' . config('const.CURRENT_CLIENT_CODE'), config('const.DISPLAY_RESULT_COUNT.1')) }},
                // セッションに保存されたページ番号があれば、その値を指定
                displayStart: {{ session()->get('warmup_setting_history_page_num_' . config('const.CURRENT_CLIENT_CODE'), 1) - 1 }} *
                    {{ session()->get('warmup_setting_history_display_count_' . config('const.CURRENT_CLIENT_CODE'), config('const.DISPLAY_RESULT_COUNT.1')) }},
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
                },

                // カスタムイベント
                customEvents: (table) => {
                    // 各種ボタンのイベント設定
                    table.on('draw.dt', function() {
                        // 再セットボタン押下時の非同期チェック
                        $('.reset_button').off('click.resetEvent').on('click.resetEvent', function() {
                            const resetId = $(this).data('id');
                            const $btn = $(this);

                            // ボタンを無効化
                            $btn.prop('disabled', true).text('チェック中...');

                            // 非同期チェック
                            $.ajax({
                                url: "{{ route('warmup_setting_history.reset', ':id') }}".replace(':id', resetId),
                                method: 'GET',
                                success: function(response) {
                                    $btn.prop('disabled', false).text('再セット');
                                    if (response.success) {
                                        // チェック成功時は遷移
                                        window.location.href = response.redirect_url;
                                    } else {
                                        // チェック失敗時はエラー表示
                                        toastr.error(response.message);
                                    }
                                },
                                error: function() {
                                    toastr.error('エラーが発生しました。');
                                    $btn.prop('disabled', false).text('再セット');
                                }
                            });
                        });

                        // 中止ボタン押下時の確認ポップアップ
                        let stopUrl;
                        $('.stop_button').off('click.stopEvent').on('click.stopEvent', function(e) {
                            e.preventDefault();
                            stopUrl = $(this).attr('href');
                            // タイトルを動的に変更
                            $('#check_stop_data .modal-title').text('「ID : ' + $(this).data('id') +
                                '」 のウォームアップを中止しようとしています。');
                            $('#check_stop_data').modal('show');
                        });
                        // 確認ダイアログで「はい」をクリックしたときの遷移
                        $('#check_stop_data').off('dialog.confirm').on('dialog.confirm', function() {
                            window.location.href = stopUrl;
                        });
                    });
                }
            };

            // カスタムDataTableの初期化
            new CustomDataTable('warmup_setting_history_data_list', tableOptions);
        });
    </script>
@stop
