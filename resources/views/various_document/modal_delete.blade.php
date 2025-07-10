@extends('adminlte::page')

@section('title', '各種資料削除画面')

@section('content_header')
    <h1>各種資料削除画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center text-danger">
            下記のデータを削除します。<br>
            よろしければ削除ボタンを押してください。
        </div>
        {{ Form::open(['route' => ['various_document.delete']]) }}
        {{ Form::hidden('_method', 'DELETE') }}
        {{ Form::hidden('id', $document->id) }}
        <table class="mb-4 table table-bordered table-striped" style="word-break: keep-all;">
            <tbody>
                <tr>
                    <th>資料</th>
                    <td>{{ $document->file_name ?? '' }}</td>
                </tr>
                <tr>
                    <th>説明</th>
                    <td>{{ $document->description ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        @can('manage_auth')
            {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete']) }}
        @else
            {{ Form::button('削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete', 'disabled']) }}
        @endcan
        {{ Form::close() }}
    </div>
@stop
