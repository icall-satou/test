@extends('adminlte::page')

@section('title', 'オプトデータ管理')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="container col-12 col-xl-9 mx-0 px-0 pt-3">
        {{-- 削除成功 --}}
        @if (session('delete_message'))
            <div class="alert alert-success">
                <strong>{{ session('delete_message') }}</strong>
            </div>
        @endif

        {{ Form::open(['route' => 'receive_opt.index']) }}

        {{-- 管理コード（クライアントコード） --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-building mr-1"></i>
                    管理コード
                </div>
                <div class="card-tools">
                    {{-- 最小化ボタン --}}
                    <button type="button" class="btn btn-tool my-0" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus">
                        </i>
                    </button>
                </div>
            </div>

            <div class="card-body" style="display: block;">
                <div class="col-4">
                    {{-- クライアントコードのプルダウン --}}
                    {{ Form::select('client_code', $client_code_data_sel, $client_code, ['class' => 'form-control ', 'id' => 'client_code']) }}
                </div>
            </div>
        </div>

        {{-- 検索フォーム --}}
        @if ($search_form_close_flag)
            <div class="card collapsed-card">
        @else
            <div class="card">
        @endif
            <div class="card-header">
                <div class="card-title">
                    {{-- 見出し --}}
                    <i class="fas fa-lg fa-search mr-1">
                    </i>
                    検索フォーム
                </div>
                <div class="card-tools">
                    {{-- 最小化ボタン --}}
                    <button type="button" class="btn btn-tool my-0" data-card-widget="collapse">
                        @if ($search_form_close_flag)
                            <i class="fas fa-la fa-plus">
                        @else
                            <i class="fas fa-la fa-minus">
                        @endif
                        </i>
                    </button>
                </div>
            </div>

            @if ($search_form_close_flag)
                <div class="card-body" style="display: none;">
            @else
                <div class="card-body" style="display: block;">
            @endif
                {{-- エラー --}}
                @if (count($errors) > 0)
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <strong>{{ $error }}</strong><br>
                        @endforeach
                    </div>
                @endif

                <div class="row row-cols-1 row-cols-xl-2">
                    <div class="col form-group">
                        <div class="row pr-xl-2">
                            {{ Form::label('mail_address', 'メールアドレス', ['class' => 'col-form-label col-3 col-xl-3 text-right font-weight-normal']) }}
                            <div class="col-9 col-xl-9">
                                {{ Form::text('mail_address', $mail_address, ['id' => 'mail_address', 'class' => 'form-control', 'placeholder' => 'test@test.com　※部分一致検索可']) }}
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pl-xl-2">
                            {{ Form::label('replace_domain', 'FROMドメイン', ['class' => 'col-form-label col-3 col-xl-3 text-right font-weight-normal']) }}
                            <div class="col-9 col-xl-9">
                                {{ Form::text('replace_domain', $replace_domain, ['id' => 'replace_domain', 'class' => 'form-control', 'placeholder' => 'test.com　※部分一致検索可']) }}
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pr-xl-2">
                            {{ Form::label('opt_out_date', 'オプトアウト時間', ['class' => 'col-form-label col-3 col-xl-3 text-right font-weight-normal']) }}
                            <div class="col-9 col-xl-9">
                                <div class="d-flex">
                                    {{-- コンポーネントのカレンダーを表示する --}}
                                    <x-calendar name="opt_out_date[from]" id="opt_out_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')"
                                        :post_data="$opt_out_date['from']" />
                                    <div class="align-self-center p-1">
                                        &nbsp;～&nbsp;
                                    </div>
                                    {{-- コンポーネントのカレンダーを表示する --}}
                                    <x-calendar name="opt_out_date[to]" id="opt_out_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')"
                                        :post_data="$opt_out_date['to']" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    {{ Form::submit('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2 mr-3']) }}
                    @can('auth_view', 'OPT')
                        {{ Form::submit('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2']) }}
                    @else
                        {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
                    @endcan
                </div>
            </div>
            {{ Form::close() }}
        </div>
    </div>

    {{-- 検索結果 --}}
    <div class="mt-5">
        <div class="overflow-auto mw-100 mt-5">
            <table id="opt_data_list" class="table table-bordered table-striped" style="word-break: keep-all;">
                <thead>
                    @foreach (config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM') as $item)
                        <th class="bg-white font-weight-normal">{{ $item }}</th>
                    @endforeach
                </thead>
                <tbody>
                    @foreach ($opt_data_list as $mail_log)
                        <tr>
                            @can('auth_view', 'OPT')
                                <td>{{ $mail_log['mail_address'] }}</td>
                            @elsecan('auth_view_wildcard')
                                {{-- * でマスクするかどうか --}}
                                <td>{{ $mail_log['mail_address'] }}</td>
                            @else
                                <td>
                                    @for ($i = 0, $length = strlen($mail_log['mail_address']); $i < $length; $i++)
                                        *
                                    @endfor
                                </td>
                            @endcan
                            <td>
                                @isset($mail_log['replace_domain'])
                                    {{ $mail_log['replace_domain'] }}
                                @endisset
                            </td>
                            <td>
                                @if ($mail_log['opt_in_flag'] && !$mail_log['opt_out_flag'])
                                    {{ config('const.receive_opt.OPT_STATUS_LIST.1') }}
                                @elseif ($mail_log['opt_in_flag'] && $mail_log['opt_out_flag'])
                                    {{ config('const.receive_opt.OPT_STATUS_LIST.2') }}
                                @elseif (!$mail_log['opt_in_flag'] && !$mail_log['opt_out_flag'])
                                    {{ config('const.receive_opt.OPT_STATUS_LIST.3') }}
                                @endif
                            </td>
                            <td>
                                @if (isset($mail_log['opt_out_date']))
                                    {{ $mail_log['opt_out_date'] }}
                                @endif
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col">
                                        @can('auth_delete', 'OPT')
                                            {{-- 顧客の権限が削除権限以上の時 --}}
                                            <button class="btn btn-block bg-gradient-danger btn-xs"
                                                onclick='getDetail("/receive_opt/opt_delete/{{ $client_code }}/{{ $mail_log['_id'] }}")'>
                                                削除
                                            </button>
                                        @else
                                            <button class="btn btn-block bg-gradient-danger btn-xs" disabled>
                                                削除
                                            </button>
                                        @endcan
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center align-items-center">
                <div class="mb-3 mr-3">
                    <span class="text-black-50">
                        検索結果
                    </span>
                    <span class="font-weight-bold">
                        {{ $opt_data_list->total() }}
                    </span>
                    <span class="text-black-50">
                        件
                    </span>
                </div>

                {{-- ページネーション --}}
                {{ $opt_data_list->links() }}
            </div>
        </div>
    </div>
@stop

{{-- モーダルウィンドウ表示用HTML読込み --}}
@include('util.modal')

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script>
        $(function() {
            $("#opt_out_date_from").on("change.datetimepicker", function(e) {
                $('#opt_out_date_to').datetimepicker('minDate', e.date);
            });
            $("#opt_out_date_to").on("change.datetimepicker", function(e) {
                $('#opt_out_date_from').datetimepicker('maxDate', e.date);
            });

            // 顧客コードのselect要素を取得
            var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
            // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
            oClientCodeSelectElement.addEventListener('change', function() {
                var sClientCode = oClientCodeSelectElement.value;
                var sUrl = `/receive_opt/${sClientCode}/?clientCodeSelector=1`;
                window.location.href = sUrl;
            });

            // 更新時のモーダル用イベント
            var sDataUrl =
                "/receive_opt/opt_status/{{ session('view_client_code') }}/{{ session('view_user_id') }}";
            readyModalEvent(sDataUrl, "{{ session('message') }}");
        });
    </script>
@stop
