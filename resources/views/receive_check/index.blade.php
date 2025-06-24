@extends('adminlte::page')
@inject('request', 'Illuminate\Http\Request')

@section('title', '着弾メール確認')

@section('content_header')
@stop
@section('plugins.Datatables', true)
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    {{ Form::open(['route' => 'receive_check.index', 'class' => 'mb-0' , 'id' => 'receive_check_form']) }}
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
                    <i class="fas fa-lg fa-search mr-1"></i>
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
                            {{-- 送信日時 --}}
                            {{ Form::label('msg_send_date', '送信日時', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9 d-flex align-items-center">
                                {{-- コンポーネントのカレンダーを表示する --}}
                                <x-calendar name="msg_send_date[from]" id="msg_send_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$msg_send_date['from']" />
                                <div class="p-1">
                                    ～
                                </div>
                                {{-- コンポーネントのカレンダーを表示する --}}
                                <x-calendar name="msg_send_date[to]" id="msg_send_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$msg_send_date['to']" />
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pl-xl-2">
                            {{-- 受信日時 --}}
                            {{ Form::label('msg_date', '受信日時', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9 d-flex align-items-center">
                                {{-- コンポーネントのカレンダーを表示する --}}
                                <x-calendar name="msg_date[from]" id="msg_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$msg_date['from']" />
                                <div class="p-1">
                                    ～
                                </div>
                                {{-- コンポーネントのカレンダーを表示する --}}
                                <x-calendar name="msg_date[to]" id="msg_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$msg_date['to']" />
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pr-xl-2">
                            {{-- キャリア --}}
                            {{ Form::label('carrier', 'キャリア', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9">
                                {{ Form::select('carrier', $carrier_list, $carrier, ['class' => 'form-control']) }}
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pl-xl-2">
                            {{-- SPAM判定 --}}
                            {{ Form::label('spam', 'SPAM判定', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9">
                                {{ Form::select('spam', $spam_list, $spam, ['class' => 'form-control']) }}
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pr-xl-2">
                            {{-- 送信種別 --}}
                            {{ Form::label('send_type', '送信種別', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9">
                                {{ Form::select('send_type', config('const.SEND_TYPE_LIST.name'), $send_type, ['class' => 'form-control']) }}
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pl-xl-2">
                            {{-- 着弾状況 --}}
                            {{ Form::label('mail_status', '着弾状況', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9">
                                {{ Form::select('mail_status', config('const.MAIL_STATUS_LIST'), $mail_status, ['class' => 'form-control']) }}
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pr-xl-2">
                            {{-- FROMドメイングループ --}}
                            <label for="from_domain_group" class="col-form-label col-2 col-xl-3 font-weight-normal">FROMドメイン<br>グループ</label>
                            <div class="col-10 col-xl-9">
                                {{ Form::select('from_domain_group[]', $from_domain_group_list, old('from_domain_group', $from_domain_group), ['class' => 'form-control', 'multiple' => 'multiple', 'size' => 5]) }}
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pl-xl-2">
                            {{-- FROMドメイン --}}
                            {{ Form::label('from_domain', 'FROMドメイン', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9">
                                {{ Form::textarea('from_domain', $from_domain, ['id' => 'from_domain', 'class' => 'form-control', 'rows' => 5]) }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 検索ボタン --}}
                <div class="text-center">
                    {{ Form::button('検索', ['class' => 'btn bg-gradient-info col-3', 'id' => 'search-button']) }}
                </div>
            </div>
        </div>
    </div>

    {{ Form::close() }}

    {{-- 検索結果 --}}
    <div class="mt-4 mw-100">
        <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
            <thead>
                <th class="bg-white font-weight-normal">送信日時</th>
                <th class="bg-white font-weight-normal">受信日時</th>
                <th class="bg-white font-weight-normal">キャリア</th>
                <th class="bg-white font-weight-normal">FROMドメイン</th>
                <th class="bg-white font-weight-normal">送信種別</th>
                <th class="bg-white font-weight-normal">SPAM判定</th>
                <th class="bg-white font-weight-normal">メール詳細</th>
            </thead>
            <tbody>
                {{-- DataTableが動的にデータを生成 --}}
            </tbody>
        </table>
    </div>
@stop

{{-- モーダルウィンドウ表示用HTML読込み --}}
@include('util.modal')

@section('js')
    <script src="{{ asset('js/dataTable.js') }}"></script>
    <script>
        $(function() {
            // エラーメッセージ表示
            @if (count($errors) > 0)
                @foreach (array_unique($errors->all()) as $error)
                    toastr.error('{{ $error }}');
                @endforeach
            @endif

            // カレンダー
            $("#msg_date_from").on("change.datetimepicker", function(e) {
                $('#msg_date_to').datetimepicker('minDate', e.date);
            });
            $("#msg_date_to").on("change.datetimepicker", function(e) {
                $('#msg_date_from').datetimepicker('maxDate', e.date);
            });
            $("#msg_send_date_from").on("change.datetimepicker", function(e) {
                $('#msg_send_date_to').datetimepicker('minDate', e.date);
            });
            $("#msg_send_date_to").on("change.datetimepicker", function(e) {
                $('#msg_send_date_from').datetimepicker('maxDate', e.date);
            });

            //modal
            $('.js-modal-close').on('click', function() {
                closeModal();
            });

            // DataTableのオプション設定
            const tableOptions = {
                // 必須設定
                ajaxUrl: "{{ route('receive_check.data') }}",
                columns: [
                    {data: 'send_date', name: 'send_date'},
                    {data: 'received_date', name: 'received_date'},
                    {data: 'carrier', name: 'carrier'},
                    {data: 'domain', name: 'domain'},
                    {data: 'send_type', name: 'send_type'},
                    {data: 'spam', name: 'spam'},
                    {data: 'action', name: 'action', orderable: false}
                ],

                // オプション設定
                searchFormId: 'receive_check_form',
                searchButtonId: 'search-button',
                order: [ // デフォルトで送信日時列を指定
                    [{{ session()->get('sort_column_receive_check_' . $client_code, config('const.receive_check.RECEIVE_CHECK_DATA_VIEW_ITEM_SORT.send_date')) }},
                        '{{ session()->get('sort_order_receive_check_' . $client_code, 'desc') }}'
                    ]
                ],
                pageLength: {{ session()->get('receive_check_display_count_' . $client_code, config('const.DISPLAY_RESULT_COUNT.1')) }},
                lengthMenu: [
                    [
                        // 表示件数の実際の値の配列
                        @foreach (config('const.DISPLAY_RESULT_COUNT') as $key => $value)
                            {{ $value }},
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
                }
            };

            // カスタムDataTableの初期化
            const dataTable = new CustomDataTable('mail_log_list', tableOptions);
        });

        // modal用処理
        function openModal() {
            $('#modalWrap').css('display', 'block');
            // 背面を固定
            const scrollbarWidth = window.innerWidth - document.body.clientWidth;
            $('body').css({
                'overflow': 'hidden',
                'padding-right': scrollbarWidth + 'px'
            });
        }

        function closeModal() {
            $('#modalWrap').css('display', 'none');
            $('body').css({
                'overflow': '',
                'padding-right': ''
            });
        }

        function setModalContents(data, id, type) {
            $('#modalTarget').html('');
            $('#modalTarget').append(data);
        }

        function getDetailPageLink(id, type) {
            return '<div class="pt-4 px-4 pb-0"><a href="/receive_check/detail/' + id + '/' + type +
                '" class="btn bg-gradient-dark btn-xs px-2" target="_blank">ページで表示</a></div>';
        }

        //detailを取る通信
        async function getDetail(id, type) {
            // modalを開く
            $('#modalTarget').html('');
            $('#modalTarget').append('<div class="w-100 h-100 d-flex align-items-center justify-content-center">取得中: ' + id + '</div>');
            openModal();

            // データ取得
            await fetch('/receive_check/detail/' + id + '/' + type, {
                    method: 'GET'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network error');
                    }
                    return response.text();
                })
                .then(data => {
                    // データセット
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(data, "text/html");
                    if (doc.getElementById("mail_detail")) {
                        const message = doc.getElementById("mail_detail").outerHTML;
                        setModalContents($(getDetailPageLink(id, type) + '<div class="p-4">' + message + '</div>'), id, type);
                    } else {
                        setModalContents($('<div class="w-100 h-100 d-flex align-items-center justify-content-center">取得に失敗しました</div>'), id, type);
                    }
                })
                .catch(error => {
                    setModalContents($('<div class="w-100 h-100 d-flex align-items-center justify-content-center">取得に失敗しました</div>'), id, type);
                });
        }
    </script>
@stop
