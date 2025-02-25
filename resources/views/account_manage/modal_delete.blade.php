@extends('adminlte::page')

@section('title', 'アカウント削除確認')

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center text-danger">
            下記のアカウントを削除します。<br>
            よろしければ削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['account_manage.delete', 'account_id' => $account_data->id]]) }}
        {{ Form::hidden('_method', 'DELETE') }}
        <table class="mb-4 table table-bordered table-striped" style="word-break: keep-all;">
            <tbody>
                <tr>
                    <th>顧客名</th>
                    <td>{{ $account_data->client->client_name ?? '' }}</td>
                </tr>
                <tr>
                    <th>ログイン名</th>
                    <td>{{ $account_data->name ?? '' }}</td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td>{{ $account_data->email ?? '' }}</td>
                </tr>
                <tr>
                    <th>権限</th>
                    <td>{{ config('const.ROLE_SELECT_LIST')[$account_data->role] ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        @can('manage_auth')
            {{-- アイコールIP --}}
            {{ Form::submit('削除', ['class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete']) }}
        @else
            {{ Form::button('削除', ['class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete', 'disabled']) }}
        @endcan
        {{ Form::hidden('select_client_id', $select_client_id) }}
        {{ Form::close() }}
    </div>
@stop
