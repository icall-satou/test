@extends('adminlte::page')

@section('title', '管理者通知編集画面')

@section('content_header')
    <h1>管理者通知編集画面面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 category" id="mail_detail"
        data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.CLIENT') }}">
        <div class="alert-text"></div>
        <div class="card">
            <div class="card-header">
                <div class="card-title">管理者通知</div>
            </div>
            <div class="card-body">
                {{ Form::textarea('client_message', $client_data['message'] ?? '', ['class' => 'form-control', 'rows' => 10, 'placeholder' => '5,000字以内で入力してください']) }}
                @if (isset($client_data['id']))
                    <button type="button" class="btn bg-gradient-dark btn-block col-3 mx-auto mt-4 update-btn"
                        value={{ $client_data['id'] ?? 0 }}>更新</button>
                @else
                    <button type="button" class="btn bg-gradient-dark btn-block col-3 mx-auto mt-4 store-btn">登録</button>
                @endif
            </div>
        </div>
    </div>
@stop
