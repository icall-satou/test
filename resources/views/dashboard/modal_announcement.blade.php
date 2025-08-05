@extends('adminlte::page')

@section('title', 'お知らせ編集画面')

@section('content_header')
    <h1>お知らせ編集画面面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4 category" id="mail_detail"
        data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.ANNOUNCEMENT') }}">
        @if (isset($announcement_data['id']))
            @php($action = '更新')
        @else
            @php($action = '登録')
        @endif

        <h5 class="text-center mb-4">お知らせを{{ $action }}</h5>
        <div class="alert-text"></div>
        {{ Form::text('announcement_title', $announcement_data['title'] ?? '', ['id' => 'announcement_title', 'class' => 'form-control mb-2', 'placeholder' => 'タイトル  50字以内で入力してください']) }}
        {{ Form::textarea('announcement_message', $announcement_data['message'] ?? '', ['id' => 'announcement_message', 'class' => 'form-control', 'placeholder' => '内容  10,000字以内で入力してください']) }}

        @can('manage_auth')
            @if (isset($announcement_data['id']))
                <button type="button" class="btn bg-gradient-dark btn-block col-3 mx-auto mt-4 action-btn update-btn"
                    style="width: auto; min-width: 80px; white-space: nowrap; overflow: visible;"
                    value="{{ $announcement_data['id'] ?? 0 }}">{{ $action }}</button>
            @else
                <button type="button" class="btn bg-gradient-dark btn-block col-3 mx-auto mt-4 store-btn"
                    style="width: auto; min-width: 80px; white-space: nowrap; overflow: visible;">{{ $action }}</button>
            @endif
        @endcan
    </div>
@stop
