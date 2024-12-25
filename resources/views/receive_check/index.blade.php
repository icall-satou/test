@extends('adminlte::page')
@inject('request', 'Illuminate\Http\Request')

@section('title', '着弾メール確認')

@section('content_header')
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    {{ Form::open(['route' => 'receive_check.index', 'class' => 'mb-0' , 'id' => 'receive_check_form']) }}
        <div class="container col-12 col-xl-9 mx-0 px-0 pt-3">

        {{-- 管理コード（クライアントコード） --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-building mr-1"></i>
                    管理コード
                </div>
                <div class="card-tools">
                    {{-- 最小化ボタン --}}
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus">
                        </i>
                    </button>
                </div>
            </div>

            <div class="card-body" style="display: block;">
                <div class="col-4">
                    {{-- クライアントコードのプルダウン --}}
                    {{ Form::select('client_code', $client_code_data_sel, $client_code, ['class' => 'form-control ', 'id' => 'client_code']) }}
                </div>
            </div>
        </div>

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
                    {{ Form::submit('検索', ['class' => 'btn bg-gradient-info col-3']) }}
                </div>
            </div>
        </div>
    </div>

    {{ Form::close() }}

    <div class="d-flex justify-content-between align-items-center mt-5">
        <!-- 左側のコンテンツ -->
        <div class="d-flex align-items-center">
            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50 mr-2">
                    表示件数
                </span>
                <div>
                    {{ Form::select('display_count', $display_count_list, old('display_count', $display_count_id), ['class' => 'form-control display_count' , 'form' => 'receive_check_form']) }}
                </div>
            </div>

            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50">
                    検索結果
                </span>
                <span class="font-weight-bold mx-1">
                    {{ number_format($mail_log_list->total()) }}
                </span>
                <span class="text-black-50">
                    件
                </span>
            </div>
        </div>

        @if ($mail_log_list->hasPages())
            <!-- 右側のページネーション -->
            <div class="mt-3">
                {{ $mail_log_list->links() }}
            </div>
        @endif
    </div>

    {{-- 検索結果 --}}
    <div class="overflow-auto mw-100 @if (!$mail_log_list->hasPages()) mt-3 @endif">
        <table id="mail_log_list" class="table table-bordered table-striped @if ($mail_log_list->hasPages()) mb-0 @endif" style="word-break: keep-all;">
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
                @foreach ($mail_log_list as $mail_log)
                    <tr>
                        <td>{{ $mail_log->send_date }}</td>
                        <td>{{ $mail_log->received_date }}</td>
                        <td>{{ $mail_log->carrier }}</td>
                        <td>{{ $mail_log->domain }}</td>
                        <td>
                            @php
                                $match_flag = false;
                            @endphp
                            @foreach (config('const.SEND_TYPE_LIST.condition') as $key => $value)
                                @if ($value['regexp'] !== '' && preg_match($value['regexp'], $mail_log->serv_name))
                                    {{ config('const.SEND_TYPE_LIST.name.' . $key) }}
                                    @php
                                        $match_flag = true;
                                        break;
                                    @endphp
                                @endif
                            @endforeach
                            @if (!$match_flag)
                                {{ config('const.SEND_TYPE_LIST.name.ipax_select') }}
                            @endif
                        </td>
                        <td>{{ config('const.SPAM_LIST.' . $mail_log->spam) }}</td>
                        <td>
                            @if ($mail_log->msg_date)
                                <button class="btn btn-block bg-gradient-info btn-xs"
                                    onclick="getDetail({{ $mail_log->mail_log_id }}, 'receive')">
                                    確認
                                </button>
                            @elseif ($mail_log->send_log_id)
                                <button class="btn btn-block bg-gradient-info btn-xs"
                                    onclick="getDetail({{ $mail_log->send_log_id }}, 'send')">
                                    確認
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center">
            <!-- 左側のコンテンツ -->
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center mr-4">
                    <span class="text-black-50 mr-2">
                        表示件数
                    </span>
                    <div>
                        {{ Form::select(null, $display_count_list, old('display_count', $display_count_id), ['class' => 'form-control display_count' , 'form' => 'receive_check_form']) }}
                    </div>
                </div>

                <div class="d-flex align-items-center mr-4">
                    <span class="text-black-50">
                        検索結果
                    </span>
                    <span class="font-weight-bold mx-1">
                        {{ number_format($mail_log_list->total()) }}
                    </span>
                    <span class="text-black-50">
                        件
                    </span>
                </div>
            </div>

            @if ($mail_log_list->hasPages())
                <!-- 右側のページネーション -->
                <div class="mt-3">
                    {{ $mail_log_list->links() }}
                </div>
            @endif
        </div>

    </div>
@stop

{{-- モーダルウィンドウ表示用HTML読込み --}}
@include('util.modal')

@section('js')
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

            // 顧客コードのselect要素を取得
            var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
            // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
            oClientCodeSelectElement.addEventListener('change', function() {
                var sClientCode = oClientCodeSelectElement.value;
                var sUrl = `/receive_check/${sClientCode}/?clientCodeSelector=1`;
                window.location.href = sUrl;
            });

            // display_countのセレクト変更時にフォームを送信
            $('.display_count').on('change', function() {
                var selectedValue = $(this).val();
                $('.display_count').not(this).val(selectedValue);
                $('#receive_check_form').submit();
            });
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
