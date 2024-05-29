@extends('adminlte::page')

@section('title', 'バウンスメール一括削除画面')

@section('content_header')
    <h1>バウンスメール一括削除画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100" id="mail_detail">
        {{-- エラー --}}
        @if (count($errors) > 0)
            <div class="alert alert-danger" role="alert">
                @foreach (array_unique($errors->all()) as $error)
                    <strong>{{ $error }}</strong><br>
                @endforeach
            </div>
        @endif

        <div class="callout callout-danger">
            下記のデータを対象に削除します。<br>
            よろしければ一括削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['search_bounce.bulk_delete', 'client_code' => $client_code]]) }}
        {{ Form::hidden('_method', 'DELETE') }}
        {{ Form::hidden('where_param', json_encode($bulk_where_data), ['id' => 'where_param']) }}
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped" style="word-break: keep-all;">
                    <tbody>
                        <tr>
                            <th>対象アドレス件数</th>
                            <td>{{ number_format($data_count) }}</td>
                        </tr>
                        <tr>
                            <th>メールアドレス</th>
                            <td>{{ $where_param['mail_address'] }}</td>
                        </tr>
                        <tr>
                            <th>バウンス判定日時</th>
                            @if (isset($where_param['send_date']['from']) || isset($where_param['send_date']['to']))
                                <td>
                                    {{ $where_param['send_date']['from'] ?? '' }}
                                    ～
                                    {{ $where_param['send_date']['to'] ?? '' }}
                                </td>
                            @else
                                <td>{{ $where_param['send_date'] }}</td>
                            @endif
                        </tr>
                        <tr>
                            <th>バウンスタイプ</th>
                            <td>
                                @if (isset(config('const.search_bounce.TYPE_LIST')[$where_param['type']]))
                                    {{ config('const.search_bounce.TYPE_LIST')[$where_param['type']] }}
                                @else
                                    {{ $where_param['type'] }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>ステータス</th>
                            <td>
                                @if (isset(config('const.search_bounce.SUB_TYPE_LIST')[$where_param['sub_type']]))
                                    {{ config('const.search_bounce.SUB_TYPE_LIST')[$where_param['sub_type']] . '(' . $where_param['sub_type'] . ')' }}
                                @else
                                    {{ $where_param['sub_type'] }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>送信管理</th>
                            <td>
                                @if (isset(config('const.search_bounce.SIMPLE_ERROR_LIST')[$where_param['simple_error']]))
                                    {{ config('const.search_bounce.SIMPLE_ERROR_LIST')[$where_param['simple_error'] === true ? config('const.search_bounce.SIMPLE_ERROR_PAUSE') : config('const.search_bounce.SIMPLE_ERROR_BLOCK')] }}
                                @else
                                    {{ $where_param['simple_error'] }}
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <div class="form-group m-0 mb-2" style="text-align:center;">
                    @can('manage_auth')
                        {{-- 顧客の権限が削除権限以上の時 --}}
                        {{ Form::submit('一括削除', ['name' => 'btn_setting', 'class' => 'btn btn-danger button_delete']) }}
                    @elsecan('auth_delete', 'OPT')
                        @can('delete_bounce', $client_code)
                            {{-- opt+の削除権限があり、バウンスデータの削除権限がある場合 --}}
                            {{ Form::submit('一括削除', ['name' => 'btn_setting', 'class' => 'btn btn-danger button_delete']) }}
                        @endcan
                    @else
                        {{ Form::button('一括削除', ['name' => 'btn_setting', 'class' => 'btn btn-danger button_delete', 'disabled']) }}
                    @endcan
                </div>
            </div>
        </div>
        {{ Form::close() }}
    </div>
@stop
