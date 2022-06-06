@extends('adminlte::page')

@section('title', '着弾メール詳細')

@section('content_header')
<h1>着弾メール詳細</h1>
@stop

@section('content')
<div>
    {{$mail_log}}
</div>
@stop

@section('css')
<link rel=”stylesheet” href=”/css/admin_custom.css”>
@stop

@section('js')
<script>
</script>
@stop
