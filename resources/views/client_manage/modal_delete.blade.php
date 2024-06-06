@extends('adminlte::page')

@section('title', '顧客削除確認')

@section('content_header')
    <h1>顧客削除確認</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100" id="mail_detail">
        <div class="callout callout-danger">
            下記のアカウントを削除します。<br>
            よろしければ削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['client_manage.delete', 'account_id' => $account_data->id]]) }}
        {{ Form::hidden('_method', 'DELETE') }}
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped" style="word-break: keep-all;">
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
            </div>
            <div class="card-footer">
                <div class="form-group m-0 mb-2" style="text-align:center;">
                    @can('manage_auth')
                        {{-- アイコールIP --}}
                        {{ Form::submit('削除', ['class' => 'btn btn-danger button_delete']) }}
                    @else
                        {{ Form::button('削除', ['class' => 'btn btn-danger button_delete', 'disabled']) }}
                    @endcan
                </div>
            </div>
        </div>
        {{ Form::close() }}
    </div>
@stop
