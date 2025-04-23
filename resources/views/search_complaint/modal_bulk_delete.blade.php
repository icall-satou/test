@extends('adminlte::page')

@section('title', '苦情データ一括削除画面')

@section('content_header')
    <h1>苦情データ一括削除画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center text-danger">
            下記のデータを対象に削除します。<br>
            よろしければ一括削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['search_complaint.bulk_delete', 'client_code' => $client_code]]) }}
        {{ Form::hidden('_method', 'DELETE') }}
        {{ Form::hidden('where_param', json_encode($where_param), ['id' => 'where_param']) }}
        <table class="mb-4 table table-bordered table-striped" style="word-break: keep-all;">
            <tbody>
                <tr>
                    <th>対象アドレス件数</th>
                    <td>{{ number_format($data_count) }}</td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td>{{ $display_data['mail_address'] }}</td>
                </tr>
                <tr>
                    <th>苦情判定日時</th>
                    @if (isset($display_data['ins_date']['from']) || isset($display_data['ins_date']['to']))
                        <td>
                            {{ $display_data['ins_date']['from'] ?? '' }}
                            ～
                            {{ $display_data['ins_date']['to'] ?? '' }}
                        </td>
                    @else
                        <td>{{ $display_data['ins_date'] }}</td>
                    @endif
                </tr>
            </tbody>
        </table>
        @can('manage_auth')
            {{ Form::submit('一括削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete']) }}
        @endcan
        {{ Form::close() }}
    </div>
@stop
