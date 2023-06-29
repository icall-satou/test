@php
$role_view = config('const.ROLE_FLAG_LIST.ROLE_VIEW_FLAG');
$role_add_update = config('const.ROLE_FLAG_LIST.ROLE_ADD_UPDATE_FLAG');
$role_delete = config('const.ROLE_FLAG_LIST.ROLE_DELETE_FLAG');
@endphp

@extends('adminlte::page')

@section('title', 'ロール管理')

@section('content_header')
<h1>ロール管理</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4',true)
@section('content')
@if($request)
    <p id = "result" style="background-color:rgb(162, 228, 63); font-size:20px; padding-left:20px; width:40%;">{{$request->input('result')}}</p>
@endif
<div class="overflow-auto mw-100">
    @cannot('usage_product') {{-- 契約商材がない場合 --}}
        <p style="color: red;">ご契約中の商材がありません</p>
    @else
        {{ Form::open(['route' => 'role_manage.index']) }}
        <table id="client_code_data" class="table table-bordered table-striped text-nowrap table-responsive" style="word-break: keep-all;text-align:center;">
            <thead>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                @foreach($client_manage_data as $client)
                    <th style="width:150px">{{$client->name}}</th>
                @endforeach
            </thead>
            <tfoot>
                <th colspan="{{count($client_manage_name_data)+2}}" style="text-align:center;">
                    <input type="submit" class='btn btn-primary col-4 mx-auto' id = 'editSet' value = '設定'>
                </th>
            </tfoot>
            <tbody>
                @can('usage_check') {{-- CHECK＋利用している顧客に表示 --}}
                    <tr>
                        <td rowspan="3" style="vertical-align:middle;width:150px">CHECK+</td>
                        <td>情報表示</td>
                        @foreach($client_manage_data as $client)
                            @foreach($client_manage_name_data as $role)
                                @if($client->id == $role->client_account_id && $role->client_role_check >= $role_view)
                                    {{-- もし該当商材、該当顧客で情報表示権限以上を有しているなら --}}
                                    <td><input class="CHECK {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CHECK{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_view}})" value="情報表示" checked></td>
                                    @php
                                        continue 2;
                                    @endphp
                                @endif
                            @endforeach
                            <td><input class="CHECK {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CHECK{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_view}})" value="情報表示"></td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>追加/更新</td>
						@foreach($client_manage_data as $client)
                            @foreach($client_manage_name_data as $role)
                                @if($client->id == $role->client_account_id && $role->client_role_check >= $role_add_update)
                                    {{-- もし該当商材、該当顧客で追加/更新権限以上を有しているなら --}}
                                    <td><input class="CHECK {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CHECK{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_add_update}})" value="追加/更新" checked></td>
                                    @php
                                        continue 2;
                                    @endphp
                                @endif
                            @endforeach
                            <td><input class="CHECK {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CHECK{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_add_update}})" value="追加/更新"></td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>削除</td>
						@foreach($client_manage_data as $client)
                            @foreach($client_manage_name_data as $role)
                                @if($client->id == $role->client_account_id && $role->client_role_check >= $role_delete)
                                    {{-- もし該当商材、該当顧客で削除権限を有しているなら --}}
                                    <td><input class="CHECK {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CHECK{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_delete}})" value="削除" checked></td>
                                    @php
                                        continue 2;
                                    @endphp
                                @endif
                            @endforeach
                            <td><input class="CHECK {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CHECK{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_delete}})" value="削除"></td>
                        @endforeach
                    </tr>
                @endcan
                @can('usage_opt') {{-- OPT+利用している顧客に表示 --}}
                    <tr>
                        <td rowspan="3" style="vertical-align:middle;width:150px">OPT+</td>
                        <td>情報表示</td>
						@foreach($client_manage_data as $client)
                            @foreach($client_manage_name_data as $role)
                                @if($client->id == $role->client_account_id && $role->client_role_opt >= $role_view)
                                    {{-- もし該当商材、該当顧客で情報表示権限以上を有しているなら --}}
                                    <td><input class="OPT {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OPT{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_view}})" value="情報表示" checked></td>
                                    @php
                                        continue 2;
                                    @endphp
                                @endif
                            @endforeach
                            <td><input class="OPT {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OPT{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_view}})" value="情報表示"></td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>追加/更新</td>
						@foreach($client_manage_data as $client)
                            @foreach($client_manage_name_data as $role)
                                @if($client->id == $role->client_account_id && $role->client_role_opt >= $role_add_update)
                                    {{-- もし該当商材、該当顧客で追加/更新権限以上を有しているなら --}}
                                    <td><input class="OPT {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OPT{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_add_update}})" value="追加/更新" checked></td>
                                    @php
                                        continue 2;
                                    @endphp
                                @endif
                            @endforeach
                            <td><input class="OPT {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OPT{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_add_update}})" value="追加/更新"></td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>削除</td>
						@foreach($client_manage_data as $client)
                            @foreach($client_manage_name_data as $role)
                                @if($client->id == $role->client_account_id && $role->client_role_opt >= $role_delete)
                                    {{-- もし該当商材、該当顧客で削除権限を有しているなら --}}
                                    <td><input class="OPT {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OPT{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_delete}})" value="削除" checked></td>
                                    @php
                                        continue 2;
                                    @endphp
                                @endif
                            @endforeach
                            <td><input class="OPT {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OPT{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_delete}})" value="削除"></td>
                        @endforeach
                    </tr>
                @endcan
                @can('usage_cleanplus') {{-- CLEAN+利用している顧客に表示 --}}
                    <tr>
                        <td rowspan="3" style="vertical-align:middle;width:150px">CLEAN+</td>
                        <td>情報表示</td>
						@foreach($client_manage_data as $client)
                            @foreach($client_manage_name_data as $role)
                                @if($client->id == $role->client_account_id && $role->client_role_clean >= $role_view)
                                    {{-- もし該当商材、該当顧客で情報表示権限以上を有しているなら --}}
                                    <td><input class="CLEAN {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CLEAN{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_view}})" value="情報表示" checked></td>
                                    @php
                                        continue 2;
                                    @endphp
                                @endif
                            @endforeach
                            <td><input class="CLEAN {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CLEAN{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_view}})" value="情報表示"></td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>追加/更新</td>
						@foreach($client_manage_data as $client)
                            @foreach($client_manage_name_data as $role)
                                @if($client->id == $role->client_account_id && $role->client_role_clean >= $role_add_update)
                                    {{-- もし該当商材、該当顧客で追加/更新権限以上を有しているなら --}}
                                    <td><input class="CLEAN {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CLEAN{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_add_update}})" value="追加/更新" checked></td>
                                    @php
                                        continue 2;
                                    @endphp
                                @endif
                            @endforeach
                            <td><input class="CLEAN {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CLEAN{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_add_update}})" value="追加/更新"></td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>削除</td>
						@foreach($client_manage_data as $client)
                            @foreach($client_manage_name_data as $role)
                                @if($client->id == $role->client_account_id && $role->client_role_clean >= $role_delete)
                                    {{-- もし該当商材、該当顧客で削除権限を有しているなら --}}
                                    <td><input class="CLEAN {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CLEAN{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_delete}})" value="削除" checked></td>
                                    @php
                                        continue 2;
                                    @endphp
                                @endif
                            @endforeach
                            <td><input class="CLEAN {{$client->name}}" type="checkbox" id="{{$client->name}}" name="CLEAN{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_delete}})" value="削除"></td>
                        @endforeach
                    </tr>
                @endcan
                <tr>
                    {{-- その他項目の権限 --}}
                    <td rowspan="3" style="vertical-align:middle;width:150px">その他</td>
                    <td>情報表示</td>
					@foreach($client_manage_data as $client)
                        @foreach($client_manage_name_data as $role)
                            @if($client->id == $role->client_account_id && $role->client_role_other >= $role_view)
                                {{-- もし該当商材、該当顧客で情報表示権限以上を有しているなら --}}
                                <td><input class="OTHER {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OTHER{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_view}})" value="情報表示" checked></td>
                                @php
                                    continue 2;
                                @endphp
                            @endif
                        @endforeach
                        <td><input class="OTHER {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OTHER{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_view}})" value="情報表示"></td>
                    @endforeach
                </tr>
                <tr>
                    <td>追加/更新</td>
					@foreach($client_manage_data as $client)
                        @foreach($client_manage_name_data as $role)
                            @if($client->id == $role->client_account_id && $role->client_role_other >= $role_add_update)
                                {{-- もし該当商材、該当顧客で追加/更新権限以上を有しているなら --}}
                                <td><input class="OTHER {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OTHER{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_add_update}})" value="追加/更新" checked></td>
                                @php
                                    continue 2;
                                @endphp
                            @endif
                        @endforeach
                        <td><input class="OTHER {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OTHER{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_add_update}})" value="追加/更新"></td>
                    @endforeach
                </tr>
                <tr>
                    <td>削除</td>
					@foreach($client_manage_data as $client)
                        @foreach($client_manage_name_data as $role)
                            @if($client->id == $role->client_account_id && $role->client_role_other >= $role_delete)
                                {{-- もし該当商材、該当顧客で削除権限を有しているなら --}}
                                <td><input class="OTHER {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OTHER{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_delete}})" value="削除" checked></td>
                                @php
                                    continue 2;
                                @endphp
                            @endif
                        @endforeach
                        <td><input class="OTHER {{$client->name}}" type="checkbox" id="{{$client->name}}" name="OTHER{{$client->name}}" onclick="CheckBoxSelect(this,{{$role_delete}})" value="削除"></td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    @endcan
</div>
{{ Form::close() }}
@stop
@section("js")
<script>
    // 押したチェックボックスの権限によって、他のチェックボックスを連動させる関数
    function CheckBoxSelect(thisCheck,auth){
        const ROLE_VIEW_FLAG = 1;              //情報表示権限に対するフラグ
        const ROLE_ADD_UPDATE_FLAG = 2;        //追加/更新権限に対するフラグ
        const ROLE_DELETE_FLAG = 3;            //削除権限に対するフラグ
        const inputClass = thisCheck.className;
        const el = document.getElementsByClassName(inputClass);
        // 情報表示権限をクリックかつ、情報表示権限にのみチェックがついている場合
        if(auth == ROLE_VIEW_FLAG && !(el[ROLE_VIEW_FLAG-1].checked || el[ROLE_ADD_UPDATE_FLAG-1].checked || el[ROLE_DELETE_FLAG-1].checked)){
            // 情報表示権限のチェックを外す
            el[ROLE_VIEW_FLAG-1].checked = false;
        }else{
            if(auth <= ROLE_DELETE_FLAG){
                // 削除権限なら同じ顧客名、商材の全てにチェックをつける
                for(let i = 0; i < el.length; i++){
                    el[i].checked = true;
                }
                if(auth <= ROLE_ADD_UPDATE_FLAG){
                    // 追加/更新権限なら、削除権限のチェックを外す
                    el[ROLE_DELETE_FLAG-1].checked = false;
                    if(auth == ROLE_VIEW_FLAG){
                        // 情報表示権限なら、さらに追加/更新権限のチェックを外す
                        el[ROLE_ADD_UPDATE_FLAG-1].checked = false;
                    }
                }
            }
        }
    }

    // 5秒後に設定完了メッセージを削除
    window.addEventListener('DOMContentLoaded',function(){
        setTimeout(() => {
            document.getElementById('result').innerHTML = '';
        },5000);
    });
</script>

@stop
