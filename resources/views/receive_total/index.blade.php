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
                <div class="col form-group">
                    <div class="row pr-sm-2">
                        {{Form::label('from_domain_group','FROMドメイングループ', ['class'=> 'col-form-label col-6 col-sm-4 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-6 col-sm-8 col-md-7 col-xl-9">
                            {{ Form::select('from_domain_group', $from_domain_group_list, old('from_domain_group', $from_domain_group), ['class' => 'form-control']) }}
                        </div>
                    </div>
                </div>
                <div class="col form-group">
                    <div class="row pl-sm-2">
                        {{Form::label('from_domain','FROMドメイン', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-6 col-md-7 col-xl-9">
                            {{Form::text('from_domain', old('from_domain', $from_domain), ['id' => 'from_domain', 'class' => 'form-control'])}}
                        </div>
                    </div>
                </div>
                <div class="col col-sm-12 col-md-6 form-group">
                    <div class="row pr-md-2">
                        {{ Form::label('search_type','検索日', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-12 col-xl-9">
                            <div class="input-group date" id="search_date" data-target-input="nearest">
                                {{ Form::text('search_date', old('search_date', !empty($search_date) ? $search_date : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#search_date', 'autocomplete' => "off"]) }}
                                <div class="input-group-append">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-12 col-md-6 form-group">
                    <div class="row pl-md-2">
                        {{ Form::label('search_type','検索結果種別', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-12 col-xl-9">
                            @foreach (config("const.receive_total.SEARCH_TYPE_RADIO_LIST") as $key => $value)
                            <label class="radio-button">
                                @if ($key === "by_time")
                                {{ Form::radio('search_type', $key, old('search_type', $search_type === "" ? true : old('search_type', $search_type === $key ? true:false)), ['class' => 'radio-button__input']) }}
                                @else
                                {{ Form::radio('search_type', $key, old('search_type', $search_type === $key ? true : false), ['class' => 'radio-button__input']) }}
                                @endif
                                <span class="radio-button__icon">{{$value}}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center">
                {{ Form::submit('検索する', ['class' => 'btn btn-primary col-3 mr-3']) }}
                {{ Form::button('クリア', ['class' => 'btn btn-primary clear-button col-3']) }}
            </div>
        {{ Form::close() }}
    </x-adminlte-card>
</div>

<p>
    {{$display_date}}の配信
</p>

<div>
    @if($search_type === "by_time" || $search_type === "")
        <a href={{route('receive_total.index', ['search_type'=>'by_time', 'search_date'=>$previous_result_date, 'from_domain_group' => $from_domain_group, 'from_domain' => $from_domain])}} type="button" class="btn btn-info">1日前</button></a>
        <a href={{route('receive_total.index', ['search_type'=>'by_time', 'search_date'=>$now_date, 'from_domain_group' => $from_domain_group, 'from_domain' => $from_domain])}} type="button" class="btn btn-info">今日</button></a>
        <a href={{route('receive_total.index', ['search_type'=>'by_time', 'search_date'=>$next_result_date, 'from_domain_group' => $from_domain_group, 'from_domain' => $from_domain])}} type="button" class="btn btn-info">1日後</button></a>
    @elseif($search_type === "daily")
        <a href={{route('receive_total.index', ['search_type'=>'daily', 'search_date'=>$previous_result_date, 'from_domain_group' => $from_domain_group, 'from_domain' => $from_domain])}} type="button" class="btn btn-info">先月</button></a>
        <a href={{route('receive_total.index', ['search_type'=>'daily', 'search_date'=>$now_date, 'from_domain_group' => $from_domain_group, 'from_domain' => $from_domain])}} type="button" class="btn btn-info">今月</button></a>
        <a href={{route('receive_total.index', ['search_type'=>'daily', 'search_date'=>$next_result_date, 'from_domain_group' => $from_domain_group, 'from_domain' => $from_domain])}} type="button" class="btn btn-info">来月</button></a>
    @endif
</div>
<br>

<div class="overflow-auto mw-100">
    <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
        <thead>
            @if($search_type === "by_time" || $search_type === "")
                <th rowspan="2">時間(時)</th>
            @elseif($search_type === "daily")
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
                    {{$result_carrier_total_data[$carrier]['total_receive']}} / {{$result_carrier_total_data[$carrier]['total_send']}} ({{number_format($result_carrier_total_data[$carrier]['send_success_rate'], 1)}}%)
                </td>
            @endforeach
        </tfoot>
        <tbody>
            @if($search_type === "by_time" || $search_type === "")
                @for($time = $start_of_heading; $time <= $end_of_heading; $time++)
                    <tr>
                        <th>{{$time}}</th>
                        @foreach($carrier_list as $carrier)
                            <td>
                                {{$result_total_data[$time][$carrier]['total_receive']}} / {{$result_total_data[$time][$carrier]['total_send']}} ({{number_format($result_total_data[$time][$carrier]['send_success_rate'], 1)}}%)
                            </td>
                        @endforeach
                    </tr>
                @endfor
            @elseif($search_type === "daily")
                @for($day = $start_of_heading; $day <= $end_of_heading; $day++)
                    <tr>
                        <th>{{$day}}</th>
                        @foreach($carrier_list as $carrier)
                            <td>
                                {{$result_total_data[$day][$carrier]['total_receive']}} / {{$result_total_data[$day][$carrier]['total_send']}} ({{number_format($result_total_data[$day][$carrier]['send_success_rate'], 1)}}%)
                            </td>
                        @endforeach
                    </tr>
                @endfor
            @endif
        </tbody>
    </table>
</div>

@stop
@section('js')
<script>
    $(function(){
        // 検索日指定の時に表示するカレンダー
        $('#search_date').datetimepicker({
            dayViewHeaderFormat: 'YYYY-MM-DD',
            format: 'YYYY-MM-DD',
            locale: 'ja',
            sideBySide: true,
            stepping: 5,
            useCurrent: false,
        });

        // 検索日の指定方法の変更によって、検索日選択の表示を切り替える
        $('input[name="search_type"]:radio').on('change', function(){
            var search_type = $(this).val();
            switchSearchDateDisplay(search_type);
        });

        // 画面アクセス時や切替時に、年月日か年月かの表示を切り替える
        window.onload = switchSearchDateDisplay("{{$search_type}}");

        // クリアボタン押下時の処理
        $(".clear-button").on("click", function () {
            clearForm(this.form);
        });
    });

    // 時間別・日別によって検索日選択の表示を切り替える
    function switchSearchDateDisplay(p_sSearch_type){
        switch (p_sSearch_type) {
            case "by_time":
                // 時間別（年月日の表示）
                $('#search_date').datetimepicker('dayViewHeaderFormat', 'YYYY-MM-DD');
                $('#search_date').datetimepicker('format', 'YYYY-MM-DD');
                break;
            case "daily":
                // 日別（年月の表示）
                $('#search_date').datetimepicker('dayViewHeaderFormat', 'YYYY-MM');
                $('#search_date').datetimepicker('format', 'YYYY-MM');
                break;
        }
    }

    // 「クリア」ボタン押下時の処理、検索日に入力した値を削除
    function clearForm (oform) {
        $(oform)
            .find("input")
            .not(":button, :submit, :hidden, :radio")
            .val("")
        ;
    }

</script>
@stop
