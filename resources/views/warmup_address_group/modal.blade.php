@extends('adminlte::page')

@section('title', '宛先アドレス')

@section('content_header')
    <h1>宛先アドレス</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center">
            <h5>宛先アドレス</h5>
        </div>
        <div class="mb-4 text-center">
            <h6>グループ名：{{ $warmup_address_group_name ?? '' }}</h6>
        </div>
        <textarea class="form-control" rows="10" readonly>{{ $warmup_address_text ?? '' }}</textarea>
    </div>
@stop
