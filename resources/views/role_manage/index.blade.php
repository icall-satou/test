@php
    $role_view = config('const.ROLE_FLAG_LIST.ROLE_VIEW_FLAG');
    $role_add_update = config('const.ROLE_FLAG_LIST.ROLE_ADD_UPDATE_FLAG');
    $role_delete = config('const.ROLE_FLAG_LIST.ROLE_DELETE_FLAG');
@endphp

@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', 'ロール管理')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- tableが常にcontainerの幅一杯になるのをd-flexで防止 --}}
    <div class="container mx-0 px-0 pt-3 d-flex flex-column align-items-start">
        @cannot('usage_product') {{-- 契約商材がない場合 --}}
            <p style="color: red;">ご契約中の商材がありません</p>
        @else
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-lg fa-edit mr-1"></i>
                        ロール設定
                    </div>
                </div>
                <div class="card-body" style="display: block;">
                    {{ Form::open(['route' => 'role_manage.page_setting', 'method' => 'GET', 'id' => 'page_setting_form']) }}
                    <div class="row form-group">
                        <label for="product_page" class="col-form-label font-weight-normal">ページ別設定：</label>
                        <div class="col-sm-4">
                            {{-- 商材プルダウン --}}
                            {{ Form::select('product_page', $product_page_data, $request->input('product_page'), ['class' => 'form-control', 'id' => 'product_page']) }}
                        </div>
                    </div>
                    {{ Form::close() }}

                    {{ Form::open(['route' => 'role_manage.index']) }}
                    <table id="client_code_data" class="table table-bordered text-nowrap table-responsive mb-3"
                        style="word-break: keep-all;text-align:center;">
                        <thead>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            @foreach ($client_manage_data as $client)
                                <th style="width:150px">{{ $client->name }}</th>
                            @endforeach
                        </thead>
                        <tbody>
                            @foreach ($product_data as $product_name => $client_data)
                                {{-- 商材の権限がある場合 --}}
                                <tr>
                                    <td rowspan="3"
                                        style="vertical-align:middle;width:150px; @if ($loop->iteration % 2 != 0) background-color: rgba(0, 0, 0, .05); @endif">
                                        {{ $product_name }}
                                    </td>
                                    <td @if ($loop->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                        情報表示
                                    </td>

                                    @foreach ($client_data as $client_account_id => $role_level)
                                        {{-- もし該当商材、該当顧客で「情報表示」権限以上を有しているなら --}}
                                        <td
                                            @if ($loop->parent->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>

                                            <input class="{{ $product_name . $client_account_id }}" type="checkbox"
                                                id="{{ $client_account_id }}" name="{{ $product_name . $client_account_id }}"
                                                onclick="CheckBoxSelect(this,{{ $role_view }})" value="情報表示"
                                                {{ $role_level >= $role_view ? 'checked' : '' }}>
                                        </td>
                                    @endforeach
                                </tr>

                                <tr>
                                    <td @if ($loop->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                        追加/更新</td>
                                    @foreach ($client_data as $client_account_id => $role_level)
                                        {{-- もし該当商材、該当顧客で「追加/更新」権限以上を有しているなら --}}
                                        <td
                                            @if ($loop->parent->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                            <input class="{{ $product_name . $client_account_id }}" type="checkbox"
                                                id="{{ $client_account_id }}" name="{{ $product_name . $client_account_id }}"
                                                onclick="CheckBoxSelect(this,{{ $role_add_update }})" value="追加/更新"
                                                {{ $role_level >= $role_add_update ? 'checked' : '' }}>
                                        </td>
                                    @endforeach
                                </tr>

                                <tr>
                                    <td @if ($loop->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                        削除</td>
                                    @foreach ($client_data as $client_account_id => $role_level)
                                        {{-- もし該当商材、該当顧客で「削除」権限を有しているなら --}}
                                        <td
                                            @if ($loop->parent->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>

                                            <input class="{{ $product_name . $client_account_id }}" type="checkbox"
                                                id="{{ $client_account_id }}" name="{{ $product_name . $client_account_id }}"
                                                onclick="CheckBoxSelect(this,{{ $role_delete }})" value="削除"
                                                {{ $role_level >= $role_delete ? 'checked' : '' }}>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach

                            <tr>
                                {{-- その他項目の権限 --}}
                                <td rowspan="3"
                                    style="vertical-align:middle;width:150px; @if (count($product_data) % 2 == 0) background-color: rgba(0, 0, 0, .05); @endif">
                                    その他
                                </td>

                                <td @if (count($product_data) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                    情報表示
                                </td>
                                @foreach ($client_manage_data as $client)
                                    {{-- もし該当商材、該当顧客で「情報表示」権限以上を有しているなら --}}
                                    <td @if (count($product_data) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                        <input class="OTHER{{ $client->client_account_id }}" type="checkbox"
                                            id="{{ $client->client_account_id }}" name="OTHER{{ $client->client_account_id }}"
                                            onclick="CheckBoxSelect(this,{{ $role_view }})" value="情報表示"
                                            {{ $client->client_role_other >= $role_view ? 'checked' : '' }}>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td @if (count($product_data) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                    追加/更新
                                </td>
                                @foreach ($client_manage_data as $client)
                                    {{-- もし該当商材、該当顧客で「追加/更新」権限以上を有しているなら --}}
                                    <td
                                        @if (count($product_data) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                        <input class="OTHER{{ $client->client_account_id }}" type="checkbox"
                                            id="{{ $client->client_account_id }}" name="OTHER{{ $client->client_account_id }}"
                                            onclick="CheckBoxSelect(this,{{ $role_add_update }})" value="追加/更新"
                                            {{ $client->client_role_other >= $role_add_update ? 'checked' : '' }}>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td @if (count($product_data) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                    削除
                                </td>
                                @foreach ($client_manage_data as $client)
                                    {{-- もし該当商材、該当顧客で「削除」権限を有しているなら --}}
                                    <td
                                        @if (count($product_data) % 2 == 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                        <input class="OTHER{{ $client->client_account_id }}" type="checkbox"
                                            id="{{ $client->client_account_id }}" name="OTHER{{ $client->client_account_id }}"
                                            onclick="CheckBoxSelect(this,{{ $role_delete }})" value="削除"
                                            {{ $client->client_role_other >= $role_delete ? 'checked' : '' }}>
                                    </td>
                                @endforeach
                            </tr>

                        </tbody>
                    </table>

                    <div class="text-center">
                        <input type="submit" class="btn bg-gradient-info col-3" id="editSet" value="設定">
                    </div>
                </div>
            @endcan
        </div>
        {{ Form::close() }}
    </div>
@stop

@section('js')
    <script>
        $(function() {
            // 成功メッセージ表示
            @if ($request->input('result'))
                toastr.success('{{ $message }}');
            @endif

            // 商材プルダウンの変更を検知してsubmit
            $('#product_page').change(function() {
                $('#page_setting_form').submit();
            });
        });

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
            if (auth == ROLE_VIEW_FLAG && !(el[LIST_VIEW_FLAG].checked || el[LIST_ADD_UPDATE_FLAG].checked || el[LIST_DELETE_FLAG].checked)) {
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
