@extends('adminlte::page')

@section('title', '着弾メール詳細')

@section('content_header')
<h1>着弾メール詳細</h1>
@stop

@section('content')
    @if (!empty($mail_contents))
        <div style="word-wrap: break-word; white-space: pre-wrap;">{{$mail_contents}}</div>
    @else
        該当のメールデータがありませんでした。
    @endif
@stop

@section('css')
<link rel=”stylesheet” href=”/css/admin_custom.css”>
@stop

@section('js')
<script>
</script>
@stop
