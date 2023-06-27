@extends('adminlte::page')

@section('title', '共通設定')

@section('content_header')
<h1>共通設定</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4',true)
@section('content')

<div class="overflow-auto mw-100">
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
    {{ Form::open(['route' => 'common_setting.index']) }}
    <table id="client_code_data" class="table table-bordered table-striped" style="word-break: keep-all;">
        <thead>
            <th>顧客コード</th>
            <th>名前</th>
        </thead>
        <tfoot>
            <th colspan="2" style="text-align:center;">
                @if(!$client_data) {{-- 顧客情報がないならdisabled化 --}}
                    {{ Form::button('設定', ['class' => 'btn btn-primary col-4 mx-auto','disabled']) }}
                @else
                    @can('auth_additional_update',$client_data)
                        {{ Form::submit('設定', ['class' => 'btn btn-primary col-4 mx-auto']) }}
                    @else
                        {{ Form::button('設定', ['class' => 'btn btn-primary col-4 mx-auto','disabled']) }}
                    @endcan
                @endif
            </th>
        </tfoot>
        <tbody>
            @foreach($client_code_data as $key => $value)
            <tr>
                <td>
                    {{$value->client_code}}
                    {{ Form::hidden('client_code[]', $value->client_code, ['id' => 'client_code'])}}
                </td>
                <td>
                    {{Form::text("client_code_name[$value->client_code]", old("client_code_name[$value->client_code_name]", (count($errors) > 0) ? "" : $value->client_code_name), ['id' => "client_code_name", 'class' => 'form-control'])}}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ Form::close() }}
@stop
