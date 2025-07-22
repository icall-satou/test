@extends('adminlte::page')

@section('title', '内容編集')

@section('content_header')
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div id="editForm">
            <div class="form-group">
                <label>タイトル</label>
                <input type="text" id="editTitle" class="form-control" value="{{ $title }}">
            </div>
            <div class="form-group">
                <label>内容</label>
                {{ Form::textarea('message', $message, ['id' => 'editMessage', 'class' => 'form-control', 'rows' => 15]) }}
            </div>
            <div class="text-center">
                <button type="button" class="btn bg-gradient-info" id="saveContentBtn">更新</button>
            </div>
        </div>
    </div>
@stop
