@extends('adminlte::page')

@section('title', '着弾集計')

@section('content_header')
<h1>着弾集計</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4',true)
@section('content')
<div class="container ml-lg-0">
    <x-adminlte-card title="検索フォーム" theme="primary" icon="fas fa-lg fa-search" collapsible>
        {{-- エラー --}}
        @if (count($errors) > 0)
            <div class="alert alert-danger" role="alert">
                    @foreach($errors->all() as $error)
                        <strong>{{ $error }}</strong><br>
                    @endforeach
            </div>
        @endif

        {{ Form::open(['route' => 'receive_total.index']) }}
        <div class="row row-cols-1 row-cols-sm-2">
            {{ Form::label('search_type','検索日', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
            <div class="col form-group">
                    <label class="radio-button">
                        {{ Form::radio('search_type', 'by_time', old('search_type', $search_type=="" ? true : old('search_type', $search_type=="by_time"?true:false)), ['class' => 'radio-button__input']) }}
                        <span class="radio-button__icon">時間帯</span>
                    </label>
                    <label class="radio-button">
                        {{ Form::radio('search_type', 'daily', old('search_type', $search_type=="daily" ? true : false), ['class' => 'radio-button__input']) }}
                        <span class="radio-button__icon">日別</span>
                    </label>
            </div>

            <div class="col col-sm-12 col-md-6 form-group">
                <div class="row pr-md-2">
                    {{ Form::label('search_date','送信日時', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                    <div class="col-12 col-xl-9">
                        <div class="d-flex">
                            <div class="input-group date" id="search_date" data-target-input="nearest">
                                {{ Form::text('search_date', old('search_date', !empty($search_date) ? $search_date : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#search_date', 'autocomplete' => "off"]) }}
                                <div class="input-group-append">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col form-group">
                <div class="row pr-sm-2">
                    {{Form::label('carrier','キャリア', ['class'=> 'col-form-label col-6 col-sm-4 col-md-5 col-xl-3 px-xl-0']) }}
                    <div class="col-6 col-sm-8 col-md-7 col-xl-9">
                        {{ Form::select('carrier', $carrier_list, $carrier, ['class' => 'form-control']) }}
                    </div>
                </div>
            </div>

        </div>
        <div class="row">
            {{ Form::submit('検索', ['class' => 'btn btn-primary col-6 mx-auto']) }}
        </div>
        {{ Form::close() }}
    </x-adminlte-card>
</div>

<p>
    {{$date}}の配信

</p>

<div>
    @if($search_type ==="by_time" || $search_type === "")
        <a href={{route('receive_total.index', ['search_type'=>'by_time', 'search_date'=>date('Y-m-d', strtotime($search_date.' -1 day'))])}} type="button" class="btn btn-info">1日前</button></a>
        <a href={{route('receive_total.index', ['search_type'=>'by_time', 'search_date'=>date("Y-m-d")])}} type="button" class="btn btn-info">今日</button></a>
        <a href={{route('receive_total.index', ['search_type'=>'by_time', 'search_date'=>date('Y-m-d', strtotime($search_date.' +1 day'))])}} type="button" class="btn btn-info">1日後</button></a>
    @elseif($search_type==="daily")
        <a href={{route('receive_total.index', ['search_type'=>'daily', 'search_date'=>date('Y-m', strtotime($search_date.' -1 month'))])}} type="button" class="btn btn-info">先月</button></a>
        <a href={{route('receive_total.index', ['search_type'=>'daily', 'search_date'=>date("Y-m")])}} type="button" class="btn btn-info">今月</button></a>
        <a href={{route('receive_total.index', ['search_type'=>'daily', 'search_date'=>date('Y-m', strtotime($search_date.' +1 month'))])}} type="button" class="btn btn-info">来月</button></a>
    @endif
</div>
<br>

<div class="overflow-auto mw-100">
    <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
    <thead>
    @if($search_type ==="by_time" || $search_type === "")
        <th rowspan="2">時間(時)</th>
    @elseif($search_type==="daily")
        <th rowspan="2">日付(日)</th>
    @endif
    @foreach($carrier_list as $value)
        <th>{{$value}}</th>
    @endforeach
    <tr>
        @foreach($carrier_list as $value)
            <th>集計</th>
        @endforeach
    </tr>
    </thead>
    <tfoot>
        <th>合計</th>
        @foreach($carrier_list as $carrier)
        <td>
            @if(!empty($result_carrier_total_data[$carrier]))
                {{$result_carrier_total_data[$carrier]['total_receive']}} / {{$result_carrier_total_data[$carrier]['total_send']}} ({{$result_carrier_total_data[$carrier]['send_success_rate']}}%)
            @else
                未集計
            @endif
        </td>
        @endforeach
    </tfoot>
    <tbody>
        @foreach($result_total_data as $key=>$value)
        <tr>
            <th>{{$key}}</th>
                @foreach($carrier_list as $carrier)
                    <td>
                        @if(!empty($value[$carrier]))
                            {{$value[$carrier]['total_receive']}} / {{$value[$carrier]['total_send']}} ({{$value[$carrier]['send_success_rate']}}%)
                        @else
                            未集計
                        @endif

                    </td>
                @endforeach
            @endforeach
        </tr>
    </tbody>
    </table>
</div>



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
    <style><!--
        .pagination{
            flex-wrap: wrap;
        }
    --></style>
@stop

@section('js')
<script>
    $(function(){
        $('#msg_date_from').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
            format: 'YYYY-MM-DD HH:mm',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });
        $('#msg_date_to').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
            format: 'YYYY-MM-DD HH:mm',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });
        $("#msg_date_from").on("change.datetimepicker", function (e) {
            $('#msg_date_to').datetimepicker('minDate', e.date);
        });
        $("#msg_date_to").on("change.datetimepicker", function (e) {
            $('#msg_date_from').datetimepicker('maxDate', e.date);
        });
        $('#search_date').datetimepicker({ /*現在採用中*/
            dayViewHeaderFormat: 'YYYY-MM-DD',
            format: 'YYYY-MM-DD',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });

        window.onload = switchSearchDateDisplay("{{$search_type}}");

        $("#msg_date_from").on("change.datetimepicker", function (e) {
            $('#msg_date_to').datetimepicker('minDate', e.date);
        });

        // 検索日の指定方法の変更によって、検索日選択の表示を切り替える
        $('input[name="search_type"]:radio').on('change', function(){
            var search_type = $(this).val();
            switchSearchDateDisplay(search_type);
        });


        $('#msg_send_date_to').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
            format: 'YYYY-MM-DD HH:mm',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });
        $("#msg_send_date_from").on("change.datetimepicker", function (e) {
            $('#msg_send_date_to').datetimepicker('minDate', e.date);
        });
        $("#msg_send_date_to").on("change.datetimepicker", function (e) {
            $('#msg_send_date_from').datetimepicker('maxDate', e.date);
        });

        //modal
        $('.js-modal-close').on('click', function() {
            closeModal();
        });
    });

    // 時間別・日別によって検索日選択の表示を切り替える
    function switchSearchDateDisplay(p_sSearch_type){
        console.log(p_sSearch_type);
        switch (p_sSearch_type) {
            case "by_time":
                // 時間別 日別から戻った時に、月選択→日付選択～みたいな感じになっているので、直したいかも
                $('#search_date').datetimepicker('dayViewHeaderFormat', 'YYYY-MM-DD');
                $('#search_date').datetimepicker('format', 'YYYY-MM-DD');
                break;
            case "daily":
                // 日別
                $('#search_date').datetimepicker('dayViewHeaderFormat', 'YYYY-MM');
                $('#search_date').datetimepicker('format', 'YYYY-MM');
                break;
        }
    }

    // modal用処理
    function openModal(){
        $('#modalWrap').css('display', 'block');
        // 背面を固定
        const scrollbarWidth = window.innerWidth - document.body.clientWidth;
        $('body').css({'overflow' : 'hidden', 'padding-right': scrollbarWidth + 'px'});
    }
    function closeModal(){
        $('#modalWrap').css('display', 'none');
        $('body').css({'overflow' : '', 'padding-right': ''});
    }
    function setModalContents(data, id){
        $('#modalTarget').html('');

        $('#modalTarget').append(getDetailPageLink(id));
        $('#modalTarget').append(data);
    }

    function getDetailPageLink(id){
        return '<p><a href="receive_check/detail/'+ id +'" class="btn btn-info btn-xs" target="_blank">ページで表示</a></p>';
    }
    //detailを取る通信
    async function getDetail(id){
        // modalを開く
        $('#modalTarget').html('');
        $('#modalTarget').append(getDetailPageLink(id));
        $('#modalTarget').append("取得中" + id);
        openModal();

        // データ取得
        await fetch('receive_check/detail/' + id, {method: 'GET'})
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
                setModalContents(message, id);
            }else{
                setModalContents($('<p>取得に失敗しました</p>'), id);
            }
        })
        .catch(error => {
            setModalContents($('<p>取得に失敗しました</p>'), id);
        });
    }

</script>
@stop
