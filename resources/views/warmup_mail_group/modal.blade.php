@extends('adminlte::page')

@section('title', 'メール内容')

@section('content_header')
    <h1>メール内容</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center">
            <h5>メール内容</h5>
        </div>
        <div class="mb-4 text-center">
            <h6>グループ名：{{ $group_name ?? '' }}</h6>
        </div>
        <textarea class="form-control" rows="20" readonly>{{ $mail_content_text ?? '' }}</textarea>
    </div>
@stop
