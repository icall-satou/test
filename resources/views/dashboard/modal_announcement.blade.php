@extends('adminlte::page')

@section('title', 'お知らせ編集画面')

@section('content_header')
    <h1>お知らせ編集画面面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 category" id="mail_detail"
        data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.ANNOUNCEMENT') }}">
        <div class="alert-text"></div>
        <div class="card card-warning">
            <div class="card-header">
                <div class="card-title">お知らせ</div>
            </div>
            <div class="card-body">
                <div class="card card-warning">
                    <div class="card-header">
                        {{ Form::text('announcement_title', $announcement_data['title'] ?? '', ['id' => 'announcement_title', 'class' => 'form-control', 'placeholder' => 'タイトル  50字以内で入力してください']) }}
                    </div>
                    <div class="card-body">
                        {{ Form::textarea('announcement_message', $announcement_data['message'] ?? '', ['id' => 'announcement_message', 'class' => 'form-control', 'placeholder' => '内容  1万字以内で入力してください']) }}
                    </div>
                </div>
            </div>
            @can('manage_auth')
                <div class="card-footer">
                    <div class="form-group m-0">
                        @if (isset($announcement_data['id']))
                            <button type="button" class="btn btn-success float-left action-btn update-btn"
                                value={{ $announcement_data['id'] ?? 0 }}>更新</button>
                        @else
                            <button type="button" class="btn btn-success float-left store-btn">登録</button>
                        @endif
                    </div>
                @endcan
            </div>
        </div>
    </div>
@stop
