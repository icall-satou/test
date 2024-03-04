@extends('adminlte::page')

@section('title', '配信集計')

@section('content_header')
    <link rel="stylesheet" href="{{ asset('/css/receive_total_opt/receive_total_opt.css') }}">
    <h1>配信集計</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    {{ Form::open(['route' => 'receive_total_opt.index']) }}
                    <div class="card-header bg-primary">
                        <div class="card-title">
                            <i class="fas fa-lg fa-search mr-1"></i>
                            {{ Form::label('search_type', '検索日', ['class' => 'col-form-label px-xl-0']) }}
                            @foreach (config('const.receive_total.SEARCH_TYPE_RADIO_LIST') as $key => $value)
                                <label class="radio-button form-check-label">
                                    @if ($key === 'by_time')
                                        {{ Form::radio('search_type', $key, old('search_type', $search_type === '' ? true : old('search_type', $search_type === $key ? true : false))) }}
                                    @else
                                        {{ Form::radio('search_type', $key, old('search_type', $search_type === $key ? true : false)) }}
                                    @endif
                                    <span class="radio-button__icon">{{ $value }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="row pl-sm-1">
                            <div class="col-12">
                                {{ Form::select('client_code', $client_code_data_sel, $client_code, ['class' => 'form-control ', 'id' => 'client_code']) }}
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        {{-- エラー --}}
                        @if (count($errors) > 0)
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $error)
                                    <strong>{{ $error }}</strong><br>
                                @endforeach
                            </div>
                        @endif
                        <div class="row row-cols-1 row-cols-sm-1">
                            <div class="col col-sm-12 col-md-6 form-group">
                                <div class="row pr-md-2">
                                    <div class="col-12 col-xl-9">
                                        {{-- コンポーネントのカレンダーを表示する --}}
                                        <x-calendar name="search_date" id="search_date" :calendar_type="$search_type === 'by_time' ? config('const.CALENDAR_TYPE.DAY') : config('const.CALENDAR_TYPE.MONTH')"
                                            :post_data="$search_date" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        {{ Form::submit('検索', ['class' => 'btn btn-primary']) }}
                        {{ Form::button('クリア', ['class' => 'btn btn-secondary clear-button float-right']) }}
                    </div>
                    {{ Form::close() }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-sum">
                    <div class="card-header bg-primary">
                        <div class="card-title">
                            直近24時間 送信集計
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-2">
                                <strong>時刻</strong>
                            </div>
                            <div class="col-10">
                                {{ $before_date_label }} ～ {{ $now_date_label }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2">
                                <strong>件数</strong>
                            </div>
                            <div class="col-10">
                                {{ $ses_last_day_send_num }}件
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <p>
        {{ $display_date }}の配信
    </p>

    <div>
        @if ($search_type === 'by_time')
            <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $previous_result_date]) }}
                type="button" class="btn btn-info">1日前</button></a>
            <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $now_date]) }}
                type="button" class="btn btn-info">今日</button></a>
            <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $next_result_date]) }}
                type="button" class="btn btn-info">1日後</button></a>
        @elseif($search_type === 'daily')
            <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $previous_result_date]) }}
                type="button" class="btn btn-info">先月</button></a>
            <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $now_date]) }}
                type="button" class="btn btn-info">今月</button></a>
            <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $next_result_date]) }}
                type="button" class="btn btn-info">来月</button></a>
        @endif
    </div>
    <br>

    <div class="overflow-auto mw-100">
        <div class="card">
            <div class="card-body">
                <table id="mail_log_list" class="table table-bordered table-striped mail_log">
                    <thead>
                        @if ($search_type === 'by_time')
                            <th>時間(時)</th>
                        @elseif($search_type === 'daily')
                            <th>日付(日)</th>
                        @endif
                        <th>総送信数</th>
                        <th>通常回線送信数</th>
                        <th>専用回線送信数</th>
                    </thead>
                    <tfoot>
                        <th>合計</th>
                        <td style="text-align: right;">
                            {{ $view_tfoot_send_total_data['total_send_count'] }}
                        </td>
                        <td style="text-align: right;">
                            {{ $view_tfoot_send_total_data['normal_send_count'] }}
                        </td>
                        <td style="text-align: right;">
                            {{ $view_tfoot_send_total_data['ses_send_count'] }}
                        </td>
                    </tfoot>
                    <tbody>
                        @for ($period = $start_of_heading; $period <= $end_of_heading; $period++)
                            <tr>
                                <th style="text-align: right;">{{ $period }}</th>
                                <td style="text-align: right;">
                                    {{ $view_tbody_send_data[$period]['total_send_count'] }}
                                </td>
                                <td style="text-align: right;">
                                    {{ $view_tbody_send_data[$period]['normal_send_count'] }}
                                </td>
                                <td style="text-align: right;">
                                    {{ $view_tbody_send_data[$period]['ses_send_count'] }}
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@stop
@section('js')
    <script>
        $(function() {
            // 検索日の指定方法の変更によって、検索日選択の表示を切り替える
            $('input[name="search_type"]:radio').on('change', function() {
                var search_type = $(this).val();
                switchSearchDateDisplay(search_type);
            });

            // 画面アクセス時又は検索時に、検索タイプの指定に応じて、日時指定テキストボックスに入力できるフォーマットを切り替える
            window.onload = switchSearchDateDisplay("{{ $search_type }}");

            // クリアボタン押下時の処理
            $(".clear-button").on("click", function() {
                clearForm(this.form);
            });

            var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
            // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
            oClientCodeSelectElement.addEventListener('change', function() {
                var sClientCode = oClientCodeSelectElement.value;
                var sUrl = "/receive_total_opt/" + sClientCode
                if ("{{ $search_date }}") {
                    sUrl += "/{{ $search_type }}/{{ $search_date }}";
                }
                window.location.href = sUrl;
            });
        });

        // 時間別・日別によって検索日選択の表示を切り替える
        function switchSearchDateDisplay(p_sSearch_type) {
            switch (p_sSearch_type) {
                case "by_time":
                    // inputmaskの設定
                    $('.datetimepicker-input').inputmask('datetime', {
                        inputFormat: "yyyy-mm-dd",
                        placeholder: "YYYY-MM-DD",
                        clearIncomplete: true // 不完全な入力をクリア
                    });

                    // 時間別（年月日の表示）
                    $('#search_date').datetimepicker('dayViewHeaderFormat', 'YYYY-MM-DD');
                    $('#search_date').datetimepicker('format', 'YYYY-MM-DD');
                    break;

                case "daily":
                    // inputmaskの設定
                    $('.datetimepicker-input').inputmask('datetime', {
                        inputFormat: "yyyy-mm",
                        placeholder: "YYYY-MM",
                        clearIncomplete: true // 不完全な入力をクリア
                    });

                    // 日別（年月の表示）
                    $('#search_date').datetimepicker('dayViewHeaderFormat', 'YYYY-MM');
                    $('#search_date').datetimepicker('format', 'YYYY-MM');
                    break;
            }
        }

        // 「クリア」ボタン押下時の処理、検索日に入力した値を削除
        function clearForm(oform) {
            $(oform)
                .find("input")
                .not(":button, :submit, :hidden, :radio")
                .val("");
        }
    </script>
@stop
