@extends('adminlte::page')

@section('title', '緊急連絡編集画面')

@section('content_header')
    <h1>緊急連絡編集画面面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 category" id="mail_detail"
        data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.EMERGENCY') }}">
        <div class="alert-text"></div>
        <div class="card card-danger">
            <div class="card-header">
                <div class="card-title">緊急連絡事項</div>
            </div>
            <div class="card-body">
                <div class="callout callout-danger">
                    {{ Form::textarea('emergency_message', $emergency_data['message'] ?? '', ['class' => 'form-control', 'rows' => 5, 'placeholder' => '1万字以内で入力してください']) }}
                </div>
            </div>
            @can('manage_auth')
                <div class="card-footer">
                    <div class="form-group m-0">
                        @if (isset($emergency_data['id']))
                            <button type="button" class="btn btn-success float-left update-btn"
                                value={{ $emergency_data['id'] ?? 0 }}>更新</button>
                        @else
                            <button type="button" class="btn btn-success float-left store-btn">登録</button>
                        @endif
                    </div>
                @endcan
            </div>
        </div>
    </div>
@stop
