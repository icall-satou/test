@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', '閲覧設定')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- tableが常にcontainerの幅一杯になるのをd-flexで防止 --}}
    <div class="container mx-0 px-0 pt-3 d-flex flex-column align-items-start">
        {{ Form::open(['route' => 'view_setting.update']) }}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    閲覧設定（顧客名：{{ $client_data->client_name ?? '' }}）
                </div>
            </div>
            <div class="card-body">
                <table id="client_code_data" class="table table-bordered table-striped text-nowrap table-responsive mb-3"
                    style="word-break: keep-all;text-align:center;">
                    <thead>
                        <th>&nbsp;</th>
                        @foreach ($client_data->client_code ?? [] as $client_code)
                            <th style="width:150px">{{ $client_code->client_code }}</th>
                        @endforeach
                    </thead>

                    <tbody>
                        @foreach (config('const.view_setting.VIEW_SETTING') as $column_name => $detail)
                            <tr>
                                <td style="width:150px;">
                                    {{ $detail['label'] }}
                                </td>

                                @if ($detail['is_client_code'])
                                    {{-- 管理コードごとのチェック --}}
                                    @foreach ($client_data->client_code ?? [] as $client_code)
                                        <td>
                                            <div class="form-check-inline custom-switch"
                                                style="margin-left: 15px; display: flex; justify-content: center; align-items: center;">
                                                {{ Form::hidden('client_code_data' . "[$client_code->client_code][$column_name]", false) }}
                                                {{ Form::checkbox(
                                                    'client_code_data' . "[$client_code->client_code][$column_name]",
                                                    true,
                                                    $client_code->$column_name ?? false,
                                                    [
                                                        'id' => $column_name . $client_code->client_code,
                                                        'class' => 'custom-control-input',
                                                    ],
                                                ) }}
                                                {{ Form::label($column_name . $client_code->client_code, ' ', [
                                                    'class' => 'custom-control-label',
                                                ]) }}
                                            </div>
                                        </td>
                                    @endforeach
                                @else
                                    {{-- 顧客ごとのチェック --}}
                                    <td colspan="{{ count($client_data->client_code ?? []) }}">
                                        <div class="form-check-inline custom-switch"
                                            style="margin-left: 15px; display: flex; justify-content: center; align-items: center;">
                                            {{ Form::hidden("client_data[$column_name]", false) }}
                                            {{ Form::checkbox("client_data[$column_name]", true, $client_data->$column_name ?? false, [
                                                'id' => $column_name,
                                                'class' => 'custom-control-input',
                                            ]) }}
                                            {{ Form::label($column_name, ' ', [
                                                'class' => 'custom-control-label',
                                            ]) }}
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="text-center">
                    <input type="submit" class="btn bg-gradient-info col-3" id ="editSet" value ="設定">
                </div>
            </div>
        </div>
        {{ Form::close() }}
    </div>
@stop

@section('js')
    <script>
        $(function() {
            // 成功・エラーメッセージ表示
            @if (count($errors) > 0)
                @foreach ($errors->all() as $error)
                    toastr.error({!! json_encode($error) !!});
                @endforeach
            @elseif (session('message'))
                // toastr.options = {
                //     "timeOut": "5000",      // 通知の表示時間（ミリ秒）
                // }
                toastr.success('{{ session('message') }}');
            @endif
        });
    </script>

@stop
