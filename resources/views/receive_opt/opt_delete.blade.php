@extends('adminlte::page')

@section('title', 'オプトデータ削除画面')

@section('content_header')
    <h1>オプトデータ削除画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center text-danger">
            下記のデータを削除します。<br>
            よろしければ削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['receive_opt.opt_delete.delete', 'client_code' => $client_code, 'user_id' => $user_id]]) }}
        <table class="mb-4 table table-bordered table-striped" style="word-break: keep-all;">
            <tbody>
                <tr>
                    <th>メールアドレス</th>
                    <td>{{ $user_data_list['mail_address'] }}</td>
                </tr>
                <tr>
                    <th>Fromドメイン</th>
                    <td>{{ $user_data_list['from_domain'] }}</td>
                </tr>
                <tr>
                    <th>オプトアウト日時</th>
                    <td>{{ $user_data_list['opt_out_date'] }}</td>
                </tr>
            </tbody>
        </table>
        @can('auth_delete', 'OPT')
            {{-- 顧客の権限が削除権限以上の時 --}}
            {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete']) }}
        @else
            {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete', 'disabled']) }}
        @endcan
        {{ Form::close() }}
    </div>
@stop
