{{-- 2024/9/12 現在この画面は使用されていません--}}
@extends('adminlte::page')

@section('title', 'ステータス変更画面')

@section('content_header')
<h1>ステータス変更画面</h1>
@stop

{{$client_code}}
{{$user_id}}
@section('content')
<div class="overflow-auto mw-100" id="mail_detail">
    {{ Form::open(['route' => ['receive_opt.opt_status.update', 'client_code' => $client_code, 'user_id' => $user_id]]) }}
    <table class="table table-bordered table-striped" style="word-break: keep-all;">
    <thead>
    </thead>
    <tbody>
        <tr>
            <th>メールアドレス</th>
            <td>{{$user_data_list["mail_address"]}}</td>
        </tr>
        <tr>
            <th>Fromアドレス</th>
            <td>{{$user_data_list["from_domain"]}}</td>
        </tr>
        <tr>
            <th>オプト変更日時</th>
            <td>{{$user_data_list["opt_status_change_date"]}}</td>
        </tr>
        <tr>
            <th>オプトイン日時</th>
            <td>{{$user_data_list["opt_in_date"]}}</td>
        </tr>
        <tr>
            <th>オプトアウト日時</th>
            <td>{{$user_data_list["opt_out_date"]}}</td>
        </tr>
    </tbody>
    </table>
	<br>
    <div class="form-group m-0 mb-2" style="text-align:center;">
        <div class="row">
            {{Form::label('opt_status','オプトステータス', ['class'=> 'col-form-label col-md-4']) }}
            {{ Form::select('opt_status', $opt_status_list, $opt_status, ["class" => "form-control col-md-4"]) }}
        </div>
        <br>
        @can('auth_additional_update','OPT') {{-- 顧客の権限が追加/更新権限以上の時 --}}
            {{ Form::submit('設定', ['name' => 'btn_setting', 'class' => 'btn btn-info button_setting']) }}
        @else
            {{ Form::button('設定', ['class' => 'btn btn-info button_setting','disabled'])}}
        @endcan
    </div>
    {{ Form::close() }}
</div>
@stop
