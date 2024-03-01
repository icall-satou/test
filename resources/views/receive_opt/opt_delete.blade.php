@extends('adminlte::page')

@section('title', 'オプトデータ削除画面')

@section('content_header')
    <h1>オプトデータ削除画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100" id="mail_detail">
        <div class="callout callout-danger">
            下記のデータを削除します。<br>
            よろしければ削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['receive_opt.opt_delete.delete', 'client_code' => $client_code, 'user_id' => $user_id]]) }}
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped" style="word-break: keep-all;">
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
            </div>
            <div class="card-footer">
                <div class="form-group m-0 mb-2" style="text-align:center;">
                    @can('auth_delete', 'OPT')
                        {{-- 顧客の権限が削除権限以上の時 --}}
                        {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn btn-danger button_delete']) }}
                    @else
                        {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn btn-danger button_delete', 'disabled']) }}
                    @endcan
                </div>
            </div>
        </div>
        {{ Form::close() }}
    </div>
@stop
