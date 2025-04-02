@extends('adminlte::page')

@section('title', '各種資料編集画面')

@section('content_header')
    <h1>各種資料編集画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <h5 class="text-center mb-4">資料を更新</h5>

        <div class="mb-4 text-center text-danger">
            <strong> ※ 1 … MAIL+閲覧ON時、メモ・ファイル名に <u>OPT+</u> が含まれる場合、一覧に表示されません。<br> ※ 2 … MAIL+閲覧OFF時、メモ・ファイル名に <u>MAIL+</u>
                が含まれる場合、一覧に表示されません。</strong>
        </div>
        {{ Form::open(['route' => ['various_document.edit'], 'enctype' => 'multipart/form-data']) }}

        {{-- 説明ファイルをアップし直さなかった場合のため --}}
        {{ Form::hidden('id', $document->id ?? '') }}

        <table class="table table-borderless">
            <tbody>
                <tr>
                    <th style="width: 20%">アップロード</th>
                    <td>
                        <div class="d-flex align-items-center">
                            {{ Form::file('upload_file', ['id' => 'upload_file', 'class' => 'btn bg-gradient-dark']) }}
                            <div class="ml-3">
                                <div class="invalid-feedback" id="file_error" style="display: none;"></div>
                                <div id="file_name">{{ $document->file_name }}</div>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th>説明</th>
                    <td>
                        {{ Form::textarea('description', old('description', $document->description ?? ''), ['class' => 'form-control', 'placeholder' => '説明 ' . config('const.various_document.DESCRIPTION_MAX_LENGTH') . '文字以内で入力してください', 'rows' => 4]) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="text-center mt-4">
            @if (Gate::allows('manage_auth'))
                {{ Form::button('更新', ['id' => 'btn_update', 'name' => 'btn_update', 'class' => 'btn bg-gradient-info col-3 submit-btn']) }}
            @else
                {{ Form::button('更新', ['id' => 'btn_update', 'name' => 'btn_update', 'class' => 'btn bg-gradient-info col-3', 'disabled']) }}
            @endif
        </div>
        {{ Form::close() }}
    </div>
@stop
