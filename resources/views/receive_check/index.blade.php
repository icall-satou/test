@extends('adminlte::page')

@section('title', '着弾メール確認')

@section('content_header')
<h1>着弾メール確認</h1>
@stop

@section('content')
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
<link rel=”stylesheet” href=”/css/admin_custom.css”>
@stop

@section('js')
<script>
</script>
@stop
