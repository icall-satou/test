@extends('adminlte::page')

@section('title', 'オプトデータ管理')

@section('content_header')
<h1>オプトデータ管理</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4',true)
@section('content')

<div class="container ml-lg-0">
    {{ Form::open(['route' => 'receive_opt.index']) }}
    <div class="card card-primary">
        <div class="card-header">
            <div class="card-title col-form-label">
                <i class="fas fa-lg fa-search mr-1">
                </i>
                検索フォーム
            </div>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-la fa-minus">
                    </i>
                </button>
            </div>
            <div class="row pl-sm-1">
                <div class="col-12">
                {{ Form::select('client_code', $client_code_data_sel, $client_code, ['class' => 'form-control ', 'id' => 'client_code']) }}
                </div>
            </div>
        </div>

        <div class="card-body" style="display: block;">
            {{-- エラー --}}
            @if (count($errors) > 0)
                <div class="alert alert-danger" role="alert">
                        @foreach($errors->all() as $error)
                            <strong>{{ $error }}</strong><br>
                        @endforeach
                </div>
            @endif

            <div class="row row-cols-1 row-cols-sm-2">
                <div class="col form-group">
                    <div class="row pr-sm-2">
                        {{Form::label('mail_address','メールアドレス', ['class'=> 'col-form-label col-6 col-sm-4 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-6 col-sm-8 col-md-7 col-xl-9">
                            {{Form::text('mail_address', $mail_address, ['id' => 'mail_address', 'class' => 'form-control'])}}
                        </div>
                    </div>
                </div>
                <div class="col form-group">
                    <div class="row pl-sm-2">
                        {{Form::label('from_domain','FROMドメイン', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-6 col-md-7 col-xl-9">
                            {{Form::text('from_domain', $from_domain, ['id' => 'from_domain', 'class' => 'form-control'])}}
                        </div>
                    </div>
                </div>
                <div class="col col-sm-12 col-md-6 form-group">
                    <div class="row pr-sm-2">
                        {{Form::label('opt_status','オプトステータス', ['class'=> 'col-form-label col-6 col-sm-4 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-6 col-sm-8 col-md-7 col-xl-9">
                            {{ Form::select('opt_status', config('const.receive_opt.OPT_STATUS_LIST'), $opt_status, ['class' => 'form-control']) }}
                        </div>
                    </div>
                </div>
                <div class="col col-sm-12 col-md-6 form-group">
                    <div class="row pl-md-2">
                        {{ Form::label('opt_status_change_date','オプト変更日時', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-12 col-xl-9">
                            <div class="d-flex">
                                <div class="input-group date" id="opt_status_change_date_from" data-target-input="nearest">
                                    {{ Form::text('opt_status_change_date[from]', old('opt_status_change_date[from]', !empty($opt_status_change_date['from']) ? $opt_status_change_date['from'] : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#opt_status_change_date_from', 'autocomplete' => "off"]) }}
                                    <div class="input-group-append">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                                <div class="align-self-center p-1">
                                    &nbsp;～&nbsp;
                                </div>
                                <div class="input-group date" id="opt_status_change_date_to" data-target-input="nearest">
                                    {{ Form::text('opt_status_change_date[to]', old('opt_status_change_date[to]', !empty($opt_status_change_date['to']) ? $opt_status_change_date['to'] : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#opt_status_change_date_to', 'autocomplete' => "off"]) }}
                                    <div class="input-group-append">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-12 col-md-6 form-group">
                    <div class="row pr-md-2">
                        {{ Form::label('opt_in_date','オプトイン時間', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-12 col-xl-9">
                            <div class="d-flex">
                                <div class="input-group date" id="opt_in_date_from" data-target-input="nearest">
                                    {{ Form::text('opt_in_date[from]', old('opt_in_date[from]', !empty($opt_in_date['from']) ? $opt_in_date['from'] : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#opt_in_date_from', 'autocomplete' => "off"]) }}
                                    <div class="input-group-append">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                                <div class="align-self-center p-1">
                                    &nbsp;～&nbsp;
                                </div>
                                <div class="input-group date" id="opt_in_date_to" data-target-input="nearest">
                                    {{ Form::text('opt_in_date[to]', old('opt_in_date[to]', !empty($opt_in_date['to']) ? $opt_in_date['to'] : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#opt_in_date_to', 'autocomplete' => "off"]) }}
                                    <div class="input-group-append">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-12 col-md-6 form-group">
                    <div class="row pl-md-2">
                        {{ Form::label('opt_out_date','オプトアウト時間', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-12 col-xl-9">
                            <div class="d-flex">
                                <div class="input-group date" id="opt_out_date_from" data-target-input="nearest">
                                    {{ Form::text('opt_out_date[from]', old('opt_out_date[from]', !empty($opt_out_date['from']) ? $opt_out_date['from'] : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#opt_out_date_from', 'autocomplete' => "off"]) }}
                                    <div class="input-group-append">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                                <div class="align-self-center p-1">
                                    &nbsp;～&nbsp;
                                </div>
                                <div class="input-group date" id="opt_out_date_to" data-target-input="nearest">
                                    {{ Form::text('opt_out_date[to]', old('opt_out_date[to]', !empty($opt_out_date['to']) ? $opt_out_date['to'] : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#opt_out_date_to', 'autocomplete' => "off"]) }}
                                    <div class="input-group-append">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                {{ Form::submit('検索', ['name' => 'btn_search', 'class' => 'btn btn-primary col-5 mr-3 mx-auto']) }}
                @can('auth_view','OPT')
                    {{ Form::submit('CSV出力', ['name' => 'btn_csv', 'class' => 'btn btn-primary col-5 mr-3 mx-auto']) }}
                @else
                    {{Form::button('CSV出力',['name' => 'btn_csv', 'class' => 'btn btn-primary col-5 mr-3 mx-auto','disabled'])}}
                @endcan
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>

<p>
    検索結果：{{$opt_data_list->total()}}件
</p>

<div class="overflow-auto mw-100">
    <table id="opt_data_list" class="table table-bordered table-striped" style="word-break: keep-all;">
        <thead>
            @foreach (config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM') as $item)
                <th>{{$item}}</th>
            @endforeach
        </thead>
        <tbody>
            @foreach($opt_data_list as $mail_log)
            <tr>
                @can('auth_view','OPT')
                    <td>{{$mail_log["mail_address"]}}</td>
                @else
                    <td>
                        @for($i = 0,$length = strlen($mail_log["mail_address"]); $i < $length; $i++)*@endfor
                    </td>
                @endcan
                <td>{{$mail_log["from_domain"]}}</td>
                <td>
                    @if ($mail_log["opt_in_flag"] && !$mail_log["opt_out_flag"])
                        {{config("const.receive_opt.OPT_STATUS_LIST.1")}}
                    @elseif ($mail_log["opt_in_flag"] && $mail_log["opt_out_flag"])
                        {{config("const.receive_opt.OPT_STATUS_LIST.2")}}
                    @elseif (!$mail_log["opt_in_flag"] && !$mail_log["opt_out_flag"])
                        {{config("const.receive_opt.OPT_STATUS_LIST.3")}}
                    @endif
                </td>
                <td>
                    @if (isset($mail_log["opt_status_change_date"]))
                        {{$mail_log["opt_status_change_date"]}}
                    @endif
                </td>
                <td>
                    @if (isset($mail_log["opt_in_date"]))
                        {{$mail_log["opt_in_date"]}}
                    @endif
                </td>
                <td>
                    @if (isset($mail_log["opt_out_date"]))
                        {{$mail_log["opt_out_date"]}}
                    @endif
                </td>
                <td>
                    @can('auth_additional_update','OPT') {{-- 顧客の権限が追加/更新権限以上の時 --}}
                        <button class="btn btn-block btn-info btn-xs" onclick='getDetail("{{$client_code}}", "{{$mail_log["_id"]}}")'>
                            変更
                        </button>
                    @else
                        <button class="btn btn-block btn-info btn-xs" disabled>
                            変更
                        </button>
                    @endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $opt_data_list->links() }}

{{-- modal --}}
<div id="modalWrap" class="modal-wrap" style="display: none;">
    <div class="modal-bg js-modal-close"></div>
    <div class="modal-frame-wrap">
        <div class="modal-frame">
            <div id="modalTarget" class="modal-contents">
                {{-- コンテンツ --}}
            </div>
        </div>
        <div class="modal-close-button js-modal-close">
            {{-- 閉じるボタン --}}
        </div>
    </div>
</div>
@stop

@section('css')
    {{-- modal用css  --}}
    <link rel="stylesheet" href="{{ asset('css/modal.css') }}">
    <style>
        .pagination{
            flex-wrap: wrap;
        }
    </style>
@stop

@section('js')
<script>
    $(function(){
        $('#opt_out_date_from').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
            format: 'YYYY-MM-DD HH:mm',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });
        $('#opt_out_date_to').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
            format: 'YYYY-MM-DD HH:mm',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });
        $("#opt_out_date_from").on("change.datetimepicker", function (e) {
            $('#opt_out_date_to').datetimepicker('minDate', e.date);
        });
        $("#opt_out_date_to").on("change.datetimepicker", function (e) {
            $('#opt_out_date_from').datetimepicker('maxDate', e.date);
        });

        $('#opt_in_date_from').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
            format: 'YYYY-MM-DD HH:mm',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });
        $('#opt_in_date_to').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
            format: 'YYYY-MM-DD HH:mm',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });
        $("#opt_in_date_from").on("change.datetimepicker", function (e) {
            $('#opt_in_date_to').datetimepicker('minDate', e.date);
        });
        $("#opt_in_date_to").on("change.datetimepicker", function (e) {
            $('#opt_in_date_from').datetimepicker('maxDate', e.date);
        });

        $('#opt_status_change_date_from').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
            format: 'YYYY-MM-DD HH:mm',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });
        $('#opt_status_change_date_to').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
            format: 'YYYY-MM-DD HH:mm',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });
        $("#opt_status_change_date_from").on("change.datetimepicker", function (e) {
            $('#opt_status_change_date_to').datetimepicker('minDate', e.date);
        });
        $("#opt_status_change_date_to").on("change.datetimepicker", function (e) {
            $('#opt_status_change_date_from').datetimepicker('maxDate', e.date);
        });

        // 顧客コードのselect要素を取得
        var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
        // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
        oClientCodeSelectElement.addEventListener('change',function(){
            var sClientCode = oClientCodeSelectElement.value;
            var sUrl = "/receive_opt/"+sClientCode;
            window.location.href = sUrl;
        });

        // modalを閉じる時の処理
        $('.js-modal-close').on('click', function() {
            closeModal();
        });

        // オプトステータスを更新した場合、該当ユーザーのモーダルウィンドウを開く
        @if(session('message'))
            getDetail("{{session('view_client_code')}}", "{{session('view_user_id')}}", "{{session('message')}}");
        @endif
    });

    // モーダルウィンドウを開く
    function openModal(){
        $('#modalWrap').css('display', 'block');
        // 背面を固定
        const scrollbarWidth = window.innerWidth - document.body.clientWidth;
        $('body').css({'overflow' : 'hidden', 'padding-right': scrollbarWidth + 'px'});
    }

    // モーダルウィンドウを閉じる
    function closeModal(){
        $('#modalWrap').css('display', 'none');
        $('body').css({'overflow' : '', 'padding-right': ''});
    }

    // モーダルウィンドウに表示する内容を設定
    function setModalContents(data, client_code, user_id, top_message){
        $('#modalTarget').html('');

        if (top_message !== "") {
            // オプトステータス更新時、画面上部に表示するメッセージを追加
            var sMessage = setModalTopMessage(top_message);
            data = sMessage+data;
        }

        $('#modalTarget').append(data);
    }

    // モーダルウィンドウの画面上部に表示するメッセージを設定
    function setModalTopMessage(p_sTopMessage){
        var sMessageHtml = '<div class="alert alert-success">';
            sMessageHtml += '<strong>'+p_sTopMessage+'</strong>';
            sMessageHtml += '</div>';

        return sMessageHtml;
    }

    //detailを取る通信
    async function getDetail(client_code, user_id, top_message = ''){
        console.log(top_message);
        // modalを開く
        $('#modalTarget').html('');
        $('#modalTarget').append("取得中" + client_code + user_id);
        openModal();

        // データ取得
        await fetch('/receive_opt/opt_status/' + client_code + '/' + user_id, {method: 'GET'})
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
            if(doc.getElementById("mail_detail")){
                const message = doc.getElementById("mail_detail").outerHTML;
                setModalContents(message, client_code, user_id, top_message);
            }else{
                setModalContents($('<p>取得に失敗しました</p>'), client_code, user_id, top_message);
            }
        })
        .catch(error => {
            setModalContents($('<p>取得に失敗しました</p>'), client_code, user_id, top_message);
        });
    }
</script>
@stop
