@extends('adminlte::page')

@section('title', '着弾メール確認')

@section('content_header')
<h1>着弾メール確認</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4',true)
@section('content')
<x-adminlte-card title="検索フォーム" theme="primary" icon="fas fa-lg fa-search" collapsible>
    {{ Form::open(['route' => 'receive_check.index']) }}
    @if (count($errors) > 0)
    <div class="alert alert-danger" role="alert">
            @foreach($errors->all() as $error)
            <strong>{{ $error }}</strong><br>
            @endforeach
    </div>
    @endif

    <div class="form-group form-inline m-0 mb-2">
        {{Form::label('carrier','キャリア：'), ['class'=> 'col-form-label col-auto'] }}
        <div class="col-auto p-0">
            {{ Form::select('carrier', $carrier_list, $carrier, ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group form-inline m-0 mb-2">
        {{ Form::label('msg_date','受信日時：'), ['class'=> 'col-form-label col-auto'] }}
        <div class="col-auto p-0 input-group date" id="msg_date_from" data-target-input="nearest">
            {{ Form::text('msg_date[from]', old('msg_date[from]', !empty($msg_date['from']) ? $msg_date['from'] : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#msg_date_from', 'autocomplete' => "off"]) }}
            <div class="input-group-append">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
            </div>
        </div>
        ～
        <div class="col-auto p-0 input-group date" id="msg_date_to" data-target-input="nearest">
            {{ Form::text('msg_date[to]', old('msg_date[to]', !empty($msg_date['to']) ? $msg_date['to'] : ''), ['class' => 'form-control datetimepicker-input', 'data-toggle' => 'datetimepicker', 'data-target' => '#msg_date_to', 'autocomplete' => "off"]) }}
            <div class="input-group-append">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
            </div>
        </div>
    </div>
    {{ Form::submit('検索', ['class' => 'btn btn-primary']) }}
    {{ Form::close() }}
</x-adminlte-card>

<table id="mail_log_list" class="table table-bordered table-striped">
<thead>
    <th>受信日時</th>
    <th>キャリア</th>
    <th>FROMドメイン</th>
    <th>メール詳細</th>
</thead>
<tbody>
    @foreach($mail_log_list as $mail_log)
    <tr>
        <td>{{$mail_log->msg_date}}</td>
        <td>{{$mail_log->carrier}}</td>
        <td>{{$mail_log->domain}}</td>
        <td><a href={{route('receive_check.detail', ['log_id'=>$mail_log->log_id])}} type="button" class="btn btn-block btn-info btn-xs"  target="_blank">確認</button></td>
    </tr>
    @endforeach
</tbody>
</table>
{{ $mail_log_list->links() }}
@stop

@section('css')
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
    });
</script>
@stop
