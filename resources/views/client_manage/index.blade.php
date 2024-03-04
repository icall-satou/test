@extends('adminlte::page')

@section('title', '顧客管理')

@section('content_header')
    <h1>顧客管理</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="overflow-auto mw-100">
        <div class="card">
            <div class="card-body">
                <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
                    <tbody>
                        <tr>
                            <th>顧客名</th>
                            <th>ログイン名</th>
                            <th>メールアドレス</th>
                            <th>&nbsp;</th>
                        </tr>
                        @foreach ($client_manage_show_data as $data)
                            </tr>
                            <td>
                                {{ $data['client_name'] }}
                            </td>
                            <td>
                                {{ $data['account_name'] }}
                            </td>
                            <td>
                                {{ $data['email'] }}
                            </td>
                            <td>
                                <button class="btn btn-block btn-info btn-xs"
                                    onclick="customerLogin({{ $data['account_id'] }})">
                                    ログイン
                                </button>
                            </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        // 「クリア」ボタン押下時の処理、検索日に入力した値を削除
        function customerLogin(account_id) {
            window.open('/client_manage/' + account_id);
            /*
            $(oform)
                .find("input")
                .not(":button, :submit, :hidden, :radio")
                .val("")
            ;
            */
        }
    </script>
@stop
