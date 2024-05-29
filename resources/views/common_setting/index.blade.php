@extends('adminlte::page')

@section('title', '共通設定')

@section('content_header')
    <h1>共通設定</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="overflow-auto mw-100">
        {{-- エラー --}}
        @if (count($errors) > 0)
            <div class="alert alert-danger" role="alert">
                @foreach (array_unique($errors->all()) as $error)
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
        <div class="card">
            <div class="card-header bg-success">
                <div class="card-title
                    col-form-label">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    共通設定
                </div>
            </div>
            <div class="card-body">
                <table id="client_code_data" class="table table-bordered table-striped" style="word-break: keep-all;">
                    <thead>
                        <th>管理コード</th>
                        <th>名前</th>
                    </thead>
                    <tbody>
                        @foreach ($client_code_data as $key => $value)
                            <tr>
                                <td>
                                    {{ $value->client_code }}
                                    {{ Form::hidden('client_code[]', $value->client_code, ['id' => 'client_code']) }}
                                </td>
                                <td>
                                    {{ Form::text("client_code_name[$value->client_code]", old("client_code_name[$value->client_code_name]", count($errors) > 0 ? '' : $value->client_code_name), ['id' => 'client_code_name', 'class' => 'form-control', 'placeholder' => '顧客コード（名前）で表示されます']) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <th colspan="2" style="text-align:center;">
                    @can('auth_additional_update', 'OTHER')
                        {{ Form::submit('設定', ['class' => 'btn btn-success']) }}
                    @else
                        {{ Form::button('設定', ['class' => 'btn btn-success', 'disabled']) }}
                    @endcan
                </th>
            </div>
        </div>
        {{ Form::close() }}
    </div>
@stop
