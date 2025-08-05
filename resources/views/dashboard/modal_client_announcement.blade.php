@extends('adminlte::page')

@section('title', '管理者通知編集画面')

@section('content_header')
    <h1>管理者通知編集画面面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4 category" id="mail_detail"
        data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.CLIENT') }}">
        @if (isset($client_data['id']))
            @php ($action = '更新')
        @else
            @php ($action = '登録')
        @endif

        <h5 class="text-center mb-4">管理者通知を{{ $action }}</h5>
        <div class="alert-text"></div>
        {{ Form::textarea('client_message', $client_data['message'] ?? '', ['class' => 'form-control', 'rows' => 10, 'placeholder' => '5,000字以内で入力してください']) }}

        @if (isset($client_data['id']))
            <button type="button" class="btn bg-gradient-dark btn-block col-3 mx-auto mt-4 update-btn"
            style="width: auto; min-width: 80px; white-space: nowrap; overflow: visible;"
            value="{{ $client_data['id'] ?? 0 }}">{{ $action }}</button>
        @else
            <button type="button" class="btn bg-gradient-dark btn-block col-3 mx-auto mt-4 store-btn"
            style="width: auto; min-width: 80px; white-space: nowrap; overflow: visible;">{{ $action }}</button>
        @endif
    </div>
@stop
