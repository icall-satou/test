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
            <div class="row">
                {{-- エラー --}}
                @if (count($errors) > 0)
                <div class="alert alert-danger" role="alert">
                    @foreach(array_unique($errors->all()) as $error)
                        <strong>{{ $error }}</strong><br>
                    @endforeach
                </div>
                @endif
                {{-- 成功 --}}
                @if (session('message'))
                    <div class="alert alert-success">
                        <strong>{{ session('message') }}</strong>
                    </div>
                @endif

                <div class="callout callout-info">
                    ワンクリック解除時、ユーザーがオプトアウトURLへアクセスした瞬間にオプトアウトユーザーになります。<br>
                    2段階アクセス時、ユーザーがオプトアウトURLへアクセスし、<br>
                    その画面内の配信停止ボタンを押下する事で、オプトアウトユーザーになります。
                </div>

                {{ Form::label('opt_out_method','オプトアウト形式', ['class'=> 'col-form-label col-md-4']) }}
                <div class="col-auto p-0">
                    @foreach (config('const.setting_opt.OPT_OUT_METHOD') as $key => $value)
                        <label class="radio-button">
                            {{ Form::radio('opt_out_method', $key, old('opt_out_method', $opt_out_method === "$key" ? true : false)) }}
                            {{$value}}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="row">
                @can('auth_additional_update','OPT') {{-- 顧客の権限が追加/更新権限以上の時 --}}
                    {{ Form::submit('設定', ['class' => 'btn btn-primary col-6 mx-auto'])}}
                @else
                    {{ Form::button('設定', ['class' => 'btn btn-primary col-6 mx-auto','disabled'])}}
                @endcan
            </div>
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
