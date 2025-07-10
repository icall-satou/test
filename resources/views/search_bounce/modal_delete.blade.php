@extends('adminlte::page')

@section('title', 'バウンスメール削除画面')

@section('content_header')
    <h1>バウンスメール削除画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center text-danger">
            下記のデータを削除します。<br>
            よろしければ削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['search_bounce.delete', 'client_code' => $client_code]]) }}
        {{ Form::hidden('_method', 'DELETE') }}
        {{ Form::hidden('mail_address', $data['mail_address'] ?? '', ['id' => 'data']) }}
        <table class="mb-4 table table-bordered table-striped" style="word-break: keep-all;">
            <tbody>
                <tr>
                    <th>メールアドレス</th>
                    <td>{{ $data['mail_address'] ?? '' }}</td>
                </tr>
                <tr>
                    <th>バウンス判定日時</th>
                    <td>{{ $data['send_date'] ?? '' }}</td>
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
                        @if (isset(config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']]))
                            {{ config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']] }}
                            @can('manage_auth')
                                {{ '(' . $data['sub_type'] . ')' }}
                            @endcan
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>送信管理</th>
                    <td>
                        @if (isset($data['simple_error_flag']))
                            {{ config('const.search_bounce.SIMPLE_ERROR_LIST')[$data['simple_error_flag'] === true ? config('const.search_bounce.SIMPLE_ERROR_PAUSE') : config('const.search_bounce.SIMPLE_ERROR_BLOCK')] }}
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        @if (Gate::allows('manage_auth') || Gate::allows('delete_bounce', $client_code))
            {{-- アイコールIP又は opt+の削除権限がある場合 --}}
            {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete']) }}
        @else
            {{ Form::button('削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete', 'disabled']) }}
        @endif
        {{ Form::close() }}
    </div>
@stop
