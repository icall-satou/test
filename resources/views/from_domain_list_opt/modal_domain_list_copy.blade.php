@extends('adminlte::page')

@section('title', 'コピー完了')

@section('content_header')
    <h1>
        コピー完了
    </h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 h-100 p-4 text-center" id="mail_detail">
        <p class="mb-3">
            下記の内容でコピーしました。
        </p>
        <p class="mb-5 font-weight-bold text-break mx-auto" style="white-space: pre-line; text-align: left; width: fit-content;">
            {{ $all_domain }}
        </p>
        <button type="button" class="btn bg-gradient-dark btn-block col-3 mx-auto" onclick="closeModal();">
            OK
        </button>
    </div>
@stop
