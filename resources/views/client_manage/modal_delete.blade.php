@extends('adminlte::page')

@section('title', '顧客削除確認')

@section('content_header')
    <h1>顧客削除確認</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center text-danger">
            下記のアカウントを削除します。<br>
            よろしければ削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['client_manage.delete', 'account_id' => $account_data->id]]) }}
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
            </tbody>
        </table>
        @can('manage_auth')
            {{-- アイコールIP --}}
            {{ Form::submit('削除', ['class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete']) }}
        @else
            {{ Form::button('削除', ['class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete', 'disabled']) }}
        @endcan
        {{ Form::close() }}
    </div>
@stop
