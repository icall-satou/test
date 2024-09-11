@extends('adminlte::page')

@section('title', '緊急連絡編集画面')

@section('content_header')
    <h1>緊急連絡編集画面面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 category" id="mail_detail"
        data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.EMERGENCY') }}">
        <div class="alert-text"></div>
        <div class="card">
            <div class="card-header">
                <div class="card-title">緊急連絡事項</div>
            </div>
            <div class="card-body">
                {{ Form::textarea('emergency_message', $emergency_data['message'] ?? '', ['class' => 'form-control', 'rows' => 10, 'placeholder' => '1万字以内で入力してください']) }}
                @can('manage_auth')
                    @if (isset($emergency_data['id']))
                        <button type="button" class="btn bg-gradient-dark btn-block col-3 mx-auto mt-4 update-btn"
                            value={{ $emergency_data['id'] ?? 0 }}>更新</button>
                    @else
                        <button type="button" class="btn bg-gradient-dark btn-block col-3 mx-auto mt-4 store-btn">登録</button>
                    @endif
                @endcan
            </div>
        </div>
    </div>
@stop
