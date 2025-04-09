@extends('adminlte::page')

@section('title', '苦情データ削除画面')

@section('content_header')
    <h1>苦情データ削除画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center text-danger">
            下記のデータを削除します。<br>
            よろしければ削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['search_complaint.delete', 'client_code' => $client_code]]) }}
        {{ Form::hidden('_method', 'DELETE') }}
        {{ Form::hidden('mail_address', $data['mail_address'] ?? '', ['id' => 'data']) }}
        <table class="mb-4 table table-bordered table-striped" style="word-break: keep-all;">
            <tbody>
                <tr>
                    <th>メールアドレス</th>
                    <td>{{ $data['mail_address'] ?? '' }}</td>
                </tr>
                <tr>
                    <th>苦情判定日時</th>
                    <td>{{ $data['ins_date'] ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        @can('manage_auth')
            {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete']) }}
        @endcan
        {{ Form::close() }}
    </div>
@stop
