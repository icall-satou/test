@php
use App\Libs\CommonStringClass;
@endphp

@extends('adminlte::page')

@section('title', 'OPT+設定')

@section('content_header')
<h1>OPT+設定</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4',true)
@section('content')

<div class="container ml-lg-0">
    <div class="card">
        {{ Form::open(['route' => 'setting_opt.index']) }}
        <div class="card-header bg-primary">
            <div class="card-title col-form-label">
                OPT+設定
            </div>
            <div class="row pl-sm-1">
                <div class="col-12">
                    {{ Form::select('client_code', $client_code_data_sel, $client_code, ['class' => 'form-control', 'id' => 'client_code']) }}
                </div>
            </div>
        </div>
        <div class="card-body">
            {{ Form::close() }}
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    $(function(){
        var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
		// 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
		oClientCodeSelectElement.addEventListener('change',function(){
			var sClientCode = oClientCodeSelectElement.value;
            var sUrl = "/setting_opt/"+sClientCode
            window.location.href = sUrl;
        });
    });
</script>
@stop
