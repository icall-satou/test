@extends('adminlte::page')

@section('title', '管理者通知編集画面')

@section('content_header')
    <h1>管理者通知編集画面面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 category" id="mail_detail"
        data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.CLIENT') }}">
        <div class="card card-success">
            <div class="card-header">
                <div class="card-title">管理者通知</div>
            </div>
            <div class="card-body">
                <div class="callout callout-success">
                    {{ Form::textarea('client_message', $client_data['message'] ?? '', ['class' => 'form-control', 'rows' => 5]) }}
                </div>
            </div>
            @can('manage_auth')
                <div class="card-footer">
                    <div class="form-group m-0">
                        @if (isset($client_data['id']))
                            <button type="button" class="btn btn-success float-left update-btn"
                                value={{ $client_data['id'] ?? 0 }}>更新</button>
                        @else
                            <button type="button" class="btn btn-success float-left store-btn">登録</button>
                        @endif
                    </div>
                @endcan
            </div>
        </div>
    </div>
@stop
