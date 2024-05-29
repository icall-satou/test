@extends('adminlte::page')

@section('title', 'バウンスメール削除画面')

@section('content_header')
    <h1>バウンスメール削除画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100" id="mail_detail">
        <div class="callout callout-danger">
            下記のデータを削除します。<br>
            よろしければ削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['search_bounce.delete', 'client_code' => $client_code]]) }}
        {{ Form::hidden('_method', 'DELETE') }}
        {{ Form::hidden('mail_address', $data['mail_address'], ['id' => 'data']) }}
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped" style="word-break: keep-all;">
                    <tbody>
                        <tr>
                            <th>メールアドレス</th>
                            <td>{{ $data['mail_address'] }}</td>
                        </tr>
                        <tr>
                            <th>バウンス判定日時</th>
                            <td>{{ $data['send_date'] }}</td>
                        </tr>
                        <tr>
                            <th>バウンスタイプ</th>
                            <td>
                                @if (isset(config('const.search_bounce.TYPE_LIST')[$data['type']]))
                                    {{ config('const.search_bounce.TYPE_LIST')[$data['type']] }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>ステータス</th>
                            <td>
                                {{ config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']] . '(' . $data['sub_type'] . ')' }}
                            </td>
                        </tr>
                        <tr>
                            <th>送信管理</th>
                            <td>
                                {{ config('const.search_bounce.SIMPLE_ERROR_LIST')[$data['simple_error_flag'] === true ? config('const.search_bounce.SIMPLE_ERROR_PAUSE') : config('const.search_bounce.SIMPLE_ERROR_BLOCK')] }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <div class="form-group m-0 mb-2" style="text-align:center;">
                    @can('manage_auth')
                        {{-- アイコールIPの場合 --}}
                        {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn btn-danger button_delete']) }}
                    @elsecan('auth_delete', 'OPT')
                        @can('delete_bounce', $client_code)
                            {{-- opt+の削除権限があり、バウンスデータの削除権限がある場合 --}}
                            {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn btn-danger button_delete']) }}
                        @endcan
                    @else
                        {{ Form::button('削除', ['name' => 'btn_setting', 'class' => 'btn btn-danger button_delete', 'disabled']) }}
                    @endcan
                </div>
            </div>
        </div>
        {{ Form::close() }}
    </div>
@stop
