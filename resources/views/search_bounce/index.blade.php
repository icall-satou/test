@extends('adminlte::page')

@section('title', 'バウンスデータ検索')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    <div class="container col-12 mx-0 pt-3">
        <div class="row align-items-start">
            <div class="col-12 col-xl-8 p-0">
                {{ Form::open(['route' => 'search_bounce.index']) }}

                {{-- 管理コード（クライアントコード） --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fas fa-lg fa-building mr-1"></i>
                            管理コード
                        </div>
                        <div class="card-tools">
                            {{-- 最小化ボタン --}}
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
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
                            <i class="fas fa-lg fa-search mr-1">
                            </i>
                            検索フォーム
                        </div>
                        <div class="card-tools">
                            {{-- 最小化ボタン --}}
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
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
                        <div class="row">
                            <div class="col-12 col-xl-5 form-group">
                                <div class="row">
                                    {{ Form::label('mail_address', 'メールアドレス', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                                    <div class="col-8 col-xl-8">
                                        {{ Form::text('mail_address', old('mail_address') ?? $mail_address, ['id' => 'mail_address', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-7 form-group">
                                <div class="row">
                                    {{ Form::label('send_date', 'バウンス判定日時', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                                    <div class="col-8 col-xl-9">
                                        <div class="d-flex">
                                            {{-- コンポーネントのカレンダーを表示する --}}
                                            <x-calendar name="send_date[from]" id="send_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')"
                                                :post_data="$send_date['from']" />
                                            <div class="align-self-center p-1">
                                                &nbsp;～&nbsp;
                                            </div>
                                            {{-- コンポーネントのカレンダーを表示する --}}
                                            <x-calendar name="send_date[to]" id="send_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')"
                                                :post_data="$send_date['to']" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-5 form-group">
                                <div class="row">
                                    {{ Form::label('type', 'バウンスタイプ', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                                    <div class="col-8 col-xl-8">
                                        {{ Form::select('type', $type_list, $type, ['class' => 'form-control', 'id' => 'type']) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-7 form-group">
                                <div class="row">
                                    {{ Form::label('sub_type', 'ステータス', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                                    <div class="col-8 col-xl-4">
                                        {{ Form::select('sub_type', config('const.search_bounce.SUB_TYPE_PERMANENT_LIST'), $sub_type, ['class' => 'form-control', 'id' => 'sub_type_permanent']) }}
                                        {{ Form::select('sub_type', config('const.search_bounce.SUB_TYPE_TRANSIENT_LIST'), $sub_type, ['class' => 'form-control', 'id' => 'sub_type_transient']) }}
                                        {{ Form::select('sub_type', config('const.search_bounce.SUB_TYPE_UNDETERMINED_LIST'), $sub_type, ['class' => 'form-control', 'id' => 'sub_type_undetermined']) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-5 form-group">
                                <div class="row">
                                    {{ Form::label('type', '送信管理', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                                    <div class="col-8 col-xl-8">
                                        {{ Form::select('simple_error', config('const.search_bounce.SIMPLE_ERROR_LIST'), $simple_error, ['class' => 'form-control', 'id' => 'simple_error']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            @if (session()->has('fatal_error'))
                                {{ Form::button('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2 mr-3', 'disabled']) }}
                                {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
                            @else
                                {{ Form::submit('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2 mr-3']) }}
                                @can('auth_view', 'OPT')
                                    {{-- 情報表示権限のある顧客に表示 --}}
                                    {{ Form::submit('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2']) }}
                                @else
                                    {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
                                @endcan
                            @endif
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>

            <div class="col-12 col-xl-4 p-0 pl-xl-3">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            直近24時間 バウンス率
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-3">
                                <strong>時刻</strong>
                            </div>
                            <div class="col-9">
                                {{ $yesterday->format('Y-m-d H:i:s') }} ～ {{ $now->format('Y-m-d H:i:s') }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <strong>バウンス率</strong>
                            </div>

                            {{-- バウンス率の色を変更 --}}
                            @php
                                $warning =
                                    (float) $bounce_rate > config('const.search_bounce.BOUNCE_RATE_WARNING') &&
                                    (float) $bounce_rate <= config('const.search_bounce.BOUNCE_RATE_DANGER');
                                $danger = (float) $bounce_rate > config('const.search_bounce.BOUNCE_RATE_DANGER');
                            @endphp

                            <div
                                class="col-9 @if ($warning) bg-warning @elseif ($danger) bg-danger @endif">
                                {{ $bounce_rate }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 検索結果 --}}
    <div class="text-right">
        @if (Gate::allows('manage_auth') || Gate::allows('delete_bounce', $client_code))
            @if (session()->has('fatal_error'))
                <button class="btn bg-gradient-danger btn-sm my-2 mx-0 px-4" disabled>
                    一括削除
                </button>
            @elseif ($bulk_delete_count > 0)
                {{-- 一括削除実行中 --}}
                <button class="btn bg-gradient-danger btn-sm my-2 mx-0 px-4" disabled>
                    一括削除
                </button>
            @else
                <button class="btn bg-gradient-danger btn-sm my-2 mx-0 px-4"
                    onclick='postDetail("/search_bounce/{{ $client_code }}", @json($bulk_delete_data))'>
                    一括削除
                </button>
            @endif
        @endif
    </div>
    <div class="overflow-auto mw-100">
        <table id="bounce_data_list" class="table table-bordered table-striped" style="word-break: keep-all;">
            <thead>
                @foreach (config('const.search_bounce.BOUNCE_SEARCH_DATA_VIEW_ITEM') as $item)
                    <th class="bg-white font-weight-normal">{{ $item }}</th>
                @endforeach
                @if (Gate::allows('manage_auth') || Gate::allows('delete_bounce', $client_code))
                    <th class="bg-white font-weight-normal">操作</th>
                @endif
            </thead>
            <tbody>
                @foreach ($bounce_data_list as $data)
                    <tr>
                        @can('auth_view', 'OPT')
                            {{-- 情報表示権限のある顧客に表示 --}}
                            <td>{{ $data['mail_address'] }}</td>
                        @elsecan('auth_view_wildcard')
                            {{-- * でマスクするかどうか --}}
                            <td>{{ $data['mail_address'] }}</td>
                        @else
                            <td>
                                @for ($i = 0, $length = strlen($data['mail_address']); $i < $length; $i++)
                                    *
                                @endfor
                            </td>
                        @endcan
                        <td>{{ $data['send_date'] ?? '' }}</td>
                        <td>
                            @if (isset(config('const.search_bounce.TYPE_LIST')[$data['type']]))
                                {{ config('const.search_bounce.TYPE_LIST')[$data['type']] }}
                            @endif
                        </td>
                        <td>
                            @can('manage_auth')
                                {{-- アイコールIPかどうか --}}
                                @if (isset(config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']]))
                                    {{ config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']] . '(' . $data['sub_type'] . ')' }}
                                @endif
                            @else
                                @if (isset(config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']]))
                                    {{ config('const.search_bounce.SUB_TYPE_LIST')[$data['sub_type']] }}
                                @endif
                            @endcan
                        </td>
                        <td>
                            @isset($data['simple_error_flag'])
                                {{ config('const.search_bounce.SIMPLE_ERROR_LIST')[$data['simple_error_flag'] === true ? config('const.search_bounce.SIMPLE_ERROR_PAUSE') : config('const.search_bounce.SIMPLE_ERROR_BLOCK')] }}
                            @endisset
                        </td>

                        @if (Gate::allows('manage_auth') || Gate::allows('delete_bounce', $client_code))
                            <td>
                                @if ($bulk_delete_count > 0)
                                    {{-- 一括削除実行中 --}}
                                    <button class="btn btn-block bg-gradient-danger btn-xs" disabled>
                                        削除
                                    </button>
                                @else
                                    <button class="btn btn-block bg-gradient-danger btn-xs"
                                        onclick="getDetail('/search_bounce/{{ $client_code }}/{{ $data['_id'] }}')">
                                        削除
                                    </button>
                                @endif
                            </td>
                        @endif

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
                    @if (session()->has('fatal_error'))
                        {{ number_format(0) }}
                    @else
                        {{ number_format($bounce_data_list->total()) }}
                    @endif
                </span>
                <span class="text-black-50">
                    件
                </span>
            </div>

            {{-- ページネーション --}}
            @if (!session()->has('fatal_error'))
                {{ $bounce_data_list->links() }}
            @endif
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script>
        window.addEventListener('load', function() {
            // 「ステータス」項目の表示を変更
            changeSubTypeSelDisplay("{{ $type }}");
        });

        $(function() {
            // 成功・エラーメッセージ表示
            @if (count($errors) > 0)
                @foreach ($errors->all() as $error)
                    toastr.error({!! json_encode($error) !!});
                @endforeach
            @endif
            @if (session('message'))
                // toastr.options = {
                //     "timeOut": "5000",      // 通知の表示時間（ミリ秒）
                // }
                toastr.success('{{ session('message') }}');
            @endif

            @if (Gate::allows('manage_auth') || Gate::allows('delete_bounce', $client_code))
                @if ($bulk_delete_count > 0)
                    toastr.options = {
                        closeButton: true, // 閉じるボタンを有効にする
                        timeOut: 0, // 自動で消えるタイマーを無効にする（0は無限）
                        extendedTimeOut: 0 // ホバー時に追加されるタイムアウトも無効にする
                    };
                    toastr.info('<h5>現在、一括削除中です。（残り：' +
                        '{{ number_format($bulk_delete_count) }}' + '件）</h5>完了するまで次の「一括削除 / 削除」は使用できません。');
                @endif
            @endif

            $("#send_date_from").on("change.datetimepicker", function(e) {
                $('#send_date_to').datetimepicker('minDate', e.date);
            });
            $("#send_date_to").on("change.datetimepicker", function(e) {
                $('#send_date_from').datetimepicker('maxDate', e.date);
            });

            // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
            var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
            oClientCodeSelectElement.addEventListener('change', function() {
                var sClientCode = oClientCodeSelectElement.value;
                var sUrl = `/search_bounce/${sClientCode}/?clientCodeSelector=1`;
                window.location.href = sUrl;
            });

            // 「バウンスタイプ」項目選択変更時、「ステータス」項目の選択肢の内容を変更する
            var oTypeSelectElement = document.querySelector("select[name=type]");
            var sOldType = "";
            oTypeSelectElement.addEventListener('change', function() {
                var sType = oTypeSelectElement.value;
                changeSubTypeSelDisplay(sType, sOldType);
                sOldType = sType;
            });
        });

        //----------------------------------------------------------
        //#概要     「バウンスタイプ」項目の選択に応じて「ステータス」項目の選択肢を変更する処理
        //#ＩＮ     p_sType     ：「バウンスタイプ」項目の選択肢
        //#　　     p_sOldType  ：「バウンスタイプ」項目の前の選択肢
        //#ＯＵＴ   なし
        //#戻り値   なし
        //----------------------------------------------------------
        function changeSubTypeSelDisplay(p_sType, p_sOldType) {
            var sSubTypePermanentDisplay = "none";
            var bSubTypePermanentDisabled = true;

            var sSubTypeTransientDisplay = "none";
            var bSubTypeTransientDisabled = true;

            var sSubTypeUndeterminedDisplay = "none";
            var bSubTypeUndeterminedDisabled = true;

            var oSubTypePermanentElement = document.getElementById('sub_type_permanent');
            var oSubTypeTransientElement = document.getElementById('sub_type_transient');
            var oSubTypeUndeterminedElement = document.getElementById('sub_type_undetermined');

            // 「バウンスタイプ」項目の選択肢に応じて、「ステータス」項目の選択肢を変更
            switch (p_sType) {
                case "Permanent":
                    // 「恒久的エラー」の場合
                    sSubTypePermanentDisplay = "";
                    bSubTypePermanentDisabled = false;
                    break;
                case "Transient":
                    // 「一時的エラー」の場合
                    sSubTypeTransientDisplay = "";
                    bSubTypeTransientDisabled = false;
                    break;
                case "Undetermined":
                    // 「不明」の場合
                    sSubTypeUndeterminedDisplay = "";
                    bSubTypeUndeterminedDisabled = false;
                    break;
                default:
                    // 「全て」の場合
                    switch (p_sOldType) {
                        case "Permanent":
                            sSubTypePermanentDisplay = "";
                            break;
                        case "Transient":
                            sSubTypeTransientDisplay = "";
                            break;
                        case "Undetermined":
                            sSubTypeUndeterminedDisplay = "";
                            break;
                        default:
                            sSubTypePermanentDisplay = "";
                    }
            }

            $("#sub_type_permanent").css("display", sSubTypePermanentDisplay);
            oSubTypePermanentElement.disabled = bSubTypePermanentDisabled;

            $("#sub_type_transient").css("display", sSubTypeTransientDisplay);
            oSubTypeTransientElement.disabled = bSubTypeTransientDisabled;

            $("#sub_type_undetermined").css("display", sSubTypeUndeterminedDisplay);
            oSubTypeUndeterminedElement.disabled = bSubTypeUndeterminedDisabled;
        }
    </script>
@stop
