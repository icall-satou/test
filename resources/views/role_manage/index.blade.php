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
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    <div class="container ml-lg-0">
        @cannot('usage_product') {{-- 契約商材がない場合 --}}
            <p style="color: red;">ご契約中の商材がありません</p>
        @else
            @if ($request->input('result'))
                <div class="alert alert-success">
                    <strong>{{ $message }}</strong>
                </div>
            @endif
            {{ Form::open(['route' => 'role_manage.index']) }}
            <div class="card card-success">
                <div class="card-header">
                    <div class="card-title
                    col-form-label">
                        <i class="fas fa-lg fa-edit mr-1"></i>
                        ロール設定
                    </div>
                </div>
                <div class="card-body">
                    <table id="client_code_data" class="table table-bordered text-nowrap table-responsive"
                        style="word-break: keep-all;text-align:center;">
                        <thead>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            @foreach ($client_manage_data as $client)
                                <th style="width:150px">{{ $client->name }}</th>
                            @endforeach
                        </thead>
                        <tbody>
                            @foreach (config('const.PRODUCTS') as $auth => $product)
                                @can($auth)
                                    {{-- 商材の権限がある場合 --}}
                                    <tr>
                                        <td rowspan="3"
                                            style="vertical-align:middle;width:150px; @if ($loop->iteration % 2 != 0) background-color: rgba(0, 0, 0, .05); @endif">
                                            {{ $product }}
                                        </td>
                                        <td @if ($loop->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                            情報表示
                                        </td>

                                        @foreach ($client_manage_data as $client)
                                            {{-- もし該当商材、該当顧客で情報表示権限以上を有しているなら --}}
                                            <td
                                                @if ($loop->parent->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>

                                                <input class="{{ $product . $client->name }}" type="checkbox"
                                                    id="{{ $client->name }}" name="{{ $product . $client->name }}"
                                                    onclick="CheckBoxSelect(this,{{ $role_view }})" value="情報表示"
                                                    {{ $role_level[$client->name][$product] >= $role_view ? 'checked' : '' }}>
                                            </td>
                                        @endforeach
                                    </tr>

                                    <tr>
                                        <td @if ($loop->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                            追加/更新</td>
                                        @foreach ($client_manage_data as $client)
                                            {{-- もし該当商材、該当顧客で追加/更新権限以上を有しているなら --}}
                                            <td
                                                @if ($loop->parent->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                                <input class="{{ $product . $client->name }}" type="checkbox"
                                                    id="{{ $client->name }}" name="{{ $product . $client->name }}"
                                                    onclick="CheckBoxSelect(this,{{ $role_add_update }})" value="追加/更新"
                                                    {{ $role_level[$client->name][$product] >= $role_add_update ? 'checked' : '' }}>
                                            </td>
                                        @endforeach
                                    </tr>

                                    <tr>
                                        <td @if ($loop->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                            削除</td>
                                        @foreach ($client_manage_data as $client)
                                            {{-- もし該当商材、該当顧客で削除権限を有しているなら --}}
                                            <td
                                                @if ($loop->parent->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>

                                                <input class="{{ $product . $client->name }}" type="checkbox"
                                                    id="{{ $client->name }}" name="{{ $product . $client->name }}"
                                                    onclick="CheckBoxSelect(this,{{ $role_delete }})" value="削除"
                                                    {{ $role_level[$client->name][$product] >= $role_delete ? 'checked' : '' }}>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endcan
                            @endforeach

                            <tr>
                                {{-- その他項目の権限 --}}
                                <td rowspan="3"
                                    style="vertical-align:middle;width:150px; @if (count(config('const.PRODUCTS')) % 2 == 0) background-color: rgba(0, 0, 0, .05); @endif">
                                    その他
                                </td>

                                <td @if (count(config('const.PRODUCTS')) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                    情報表示
                                </td>
                                @foreach ($client_manage_data as $client)
                                    {{-- もし該当商材、該当顧客で情報表示権限以上を有しているなら --}}
                                    <td @if (count(config('const.PRODUCTS')) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                        <input class="OTHER
                                    {{ $client->name }}"
                                            type="checkbox" id="{{ $client->name }}" name="OTHER{{ $client->name }}"
                                            onclick="CheckBoxSelect(this,{{ $role_view }})" value="情報表示"
                                            {{ $client->client_role_other >= $role_view ? 'checked' : '' }}>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td @if (count(config('const.PRODUCTS')) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                    追加/更新
                                </td>
                                @foreach ($client_manage_data as $client)
                                    {{-- もし該当商材、該当顧客で追加/更新権限以上を有しているなら --}}
                                    <td
                                        @if (count(config('const.PRODUCTS')) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                        <input class="OTHER {{ $client->name }}" type="checkbox" id="{{ $client->name }}"
                                            name="OTHER{{ $client->name }}"
                                            onclick="CheckBoxSelect(this,{{ $role_add_update }})" value="追加/更新"
                                            {{ $client->client_role_other >= $role_add_update ? 'checked' : '' }}>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td @if (count(config('const.PRODUCTS')) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                    削除
                                </td>
                                @foreach ($client_manage_data as $client)
                                    {{-- もし該当商材、該当顧客で削除権限を有しているなら --}}
                                    <td
                                        @if (count(config('const.PRODUCTS')) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                        <input class="OTHER {{ $client->name }}" type="checkbox" id="{{ $client->name }}"
                                            name="OTHER{{ $client->name }}" onclick="CheckBoxSelect(this,{{ $role_delete }})"
                                            value="削除" {{ $client->client_role_other >= $role_delete ? 'checked' : '' }}>
                                    </td>
                                @endforeach
                            </tr>

                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <input type="submit" class='btn btn-success' id = 'editSet' value = '設定'>
                </div>
            @endcan
        </div>
        {{ Form::close() }}
    </div>
@stop

@section('js')
    <script>
        // 押したチェックボックスの権限によって、他のチェックボックスを連動させる関数
        function CheckBoxSelect(thisCheck, auth) {
            const ROLE_VIEW_FLAG = 1; // 情報表示権限に対するフラグ
            const ROLE_ADD_UPDATE_FLAG = 2; // 追加/更新権限に対するフラグ
            const ROLE_DELETE_FLAG = 3; // 削除権限に対するフラグ

            const inputClass = thisCheck.className; // 押したチェックボックスのclass名
            const el = document.getElementsByClassName(inputClass); // 押したチェックボックスのvalue

            const LIST_VIEW_FLAG = 0; // 情報表示権限に対する配列用フラグ
            const LIST_ADD_UPDATE_FLAG = 1; // 追加/更新権限に対する配列用フラグ
            const LIST_DELETE_FLAG = 2; // 削除権限に対する配列用フラグ

            // 情報表示権限をクリックかつ、情報表示権限にのみチェックがついている場合
            if (auth == ROLE_VIEW_FLAG && !(el[LIST_VIEW_FLAG].checked || el[LIST_ADD_UPDATE_FLAG].checked || el[
                    LIST_DELETE_FLAG].checked)) {
                // 情報表示権限のチェックを外す
                el[LIST_VIEW_FLAG].checked = false;
            } else {
                if (auth <= ROLE_DELETE_FLAG) {
                    // 削除権限なら同じ顧客名、商材の全てにチェックをつける
                    for (let i = 0; i < el.length; i++) {
                        el[i].checked = true;
                    }
                    if (auth <= ROLE_ADD_UPDATE_FLAG) {
                        // 追加/更新権限なら、削除権限のチェックを外す
                        el[LIST_DELETE_FLAG].checked = false;
                        if (auth == ROLE_VIEW_FLAG) {
                            // 情報表示権限なら、さらに追加/更新権限のチェックを外す
                            el[LIST_ADD_UPDATE_FLAG].checked = false;
                        }
                    }
                }
            }
        }
    </script>

@stop
