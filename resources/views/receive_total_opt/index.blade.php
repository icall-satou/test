@extends('adminlte::page')

@section('css')
<link rel="stylesheet" href="{{ asset('/css/receive_total_opt/receive_total_opt.css') }}">
@stop

@section('title', '配信集計')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    <div class="container col-12 mx-0 pt-3">
        <div class="row align-items-start">
            <div class="col-12 col-xl-8 p-0">
                {{ Form::open(['route' => 'receive_total_opt.index']) }}

                {{-- 検索フォーム --}}
                @if ($search_form_close_flag)
                    <div class="card collapsed-card">
                @else
                    <div class="card">
                @endif
                    <div class="card-header">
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
                        <div class="card-title">
                            <i class="fas fa-lg fa-search mr-1"></i>
                            検索フォーム
                        </div>
                    </div>

                    @if ($search_form_close_flag)
                        <div class="card-body" style="display: none;">
                    @else
                        <div class="card-body" style="display: block;">
                    @endif
                        <div class="row row-cols-1">
                            <div class="form-group">
                                <div class="col-xl-6 row pr-xl-2 align-items-center">
                                    <label for="search_type"
                                        class="col-form-label col-2 col-xl-2 font-weight-normal">検索日</label>
                                    <div class="col-9 col-xl-10">
                                        @foreach (config('const.receive_total.SEARCH_TYPE_RADIO_LIST') as $key => $value)
                                            <label class="radio-button form-check-label mr-3">
                                                @if ($key === 'by_time')
                                                    {{ Form::radio('search_type', $key, old('search_type', $search_type === '' ? true : old('search_type', $search_type === $key ? true : false))) }}
                                                @else
                                                    {{ Form::radio('search_type', $key, old('search_type', $search_type === $key ? true : false)) }}
                                                @endif
                                                <span class="radio-button__icon">{{ $value }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row row-cols-1 row-cols-xl-2">
                            <div class="col form-group">
                                <div class="row pr-xl-2 align-items-center">
                                    <label for="search_date"
                                        class="col-form-label col-2 col-xl-2 font-weight-normal">集計日時</label>
                                    <div class="col-9 col-xl-10">
                                        {{-- コンポーネントのカレンダーを表示する --}}
                                        <x-calendar name="search_date" id="search_date" :calendar_type="$search_type === 'by_time' ? config('const.CALENDAR_TYPE.DAY') : config('const.CALENDAR_TYPE.MONTH')"
                                            :post_data="$search_date" />
                                    </div>
                                </div>
                            </div>
                            <div class="col form-group">
                                <div class="row pr-xl-2 align-items-center">
                                    <label for="search_date"
                                        class="col-form-label col-2 col-xl-2 font-weight-normal">送信種別</label>
                                    <div class="col-9 col-xl-10">
                                        {{ Form::select('send_type', config('const.receive_total_opt.SEND_TYPE_SELECT_LIST'), $send_type ?? 0, ['class' => 'form-control ', 'id' => 'send_type']) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            @if (session()->has('fatal_error'))
                                {{ Form::button('検索', ['class' => 'btn bg-gradient-info col-3', 'disabled']) }}
                            @else
                                {{ Form::submit('検索', ['class' => 'btn bg-gradient-info col-3']) }}
                            @endif
                        </div>
                    </div>
                </div>
                {{ Form::close() }}
            </div>

            <div class="col-12 col-xl-4 p-0 pl-xl-3">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            @if (!$last_day_send_type)
                                {{ now()->format('Y年m月d日') }} 送信集計
                            @else
                                直近24時間 送信集計
                            @endif
                        </div>
                    </div>

                    <div class="card-body">
                        {{-- 直近24時間の場合 --}}
                        @if ($last_day_send_type)
                            <div class="row mb-3">
                                <div class="col-3">
                                    <strong>集計時刻</strong>
                                </div>
                                <div class="col-9">
                                    {{ $before_date_label }} ～ {{ $now_date_label }}
                                </div>
                            </div>
                        @endif

                        <div class="row mb-3">
                            <div class="col-3">
                                <strong>
                                    @if (!$last_day_send_type)
                                        件数
                                    @else
                                        現在の送信数
                                    @endif
                                </strong>
                            </div>
                            <div class="col-9" style="text-align: right;">
                                <strong @if ($total_daily >= $max_send_count) style="color: red;" @endif>{{ number_format($total_daily ?? 0) }} </strong> / {{ number_format($max_send_count) }}
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="progress mb-3" style="font-size: initial;">
                                    <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="{{ $progress_rate }}" aria-valuemin="0"
                                        aria-valuemax="100" style="width: {{ $progress_rate }}%">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-3">
                                <strong>滞留数</strong>
                            </div>
                            <div class="col-9">
                                {{ number_format($spool_total) }}件
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container col-12 col-xl-8 mx-0 px-0">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="far fa-lg fa-chart-bar mr-1">
                    </i>
                    各キャリアの送信数
                </div>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus">
                        </i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    @foreach (config('const.CARRIER_LIST') as $name)
                        <div class="form-check-inline custom-switch">
                            {{ Form::checkbox('carrier[]', $name, false, ['id' => $name, 'class' => 'custom-control-input']) }}
                            {{ Form::label($name, $name, [
                                'class' => 'custom-control-label',
                                'style' =>
                                    'text-decoration:underline; text-decoration-color:' .
                                    config('const.CARRIER_COLOR_LIST')[$name === 'i.softbank' ? 'i_softbank' : $name] .
                                    '; text-decoration-thickness: 3px',
                            ]) }}
                        </div>
                    @endforeach
                </div>
                <div id="line-chart" class="graph-tooltip-target" style="height: 300px;" data-graph-x-unit="{{ $search_type }}" data-graph-y-unit="number"></div>
            </div>
        </div>
    </div>

    {{-- 検索結果 --}}
    <div class="mt-5">
        <div class="d-flex align-items-center mb-2">
            <h5 class="m-0 mr-4">
                {{ $display_date }}の配信
            </h5>
            @if ($search_type === 'by_time')
                @if (session()->has('fatal_error'))
                    <button type="button" class="btn bg-gradient-dark mr-2" disabled>1日前</button>
                    <button type="button" class="btn bg-gradient-dark mr-2" disabled>今日</button>
                    <button type="button" class="btn bg-gradient-dark" disabled>1日後</button>
                @else
                    <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $previous_result_date]) }}
                        type="button" class="btn bg-gradient-dark mr-2">1日前</button></a>
                    <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $now_date]) }}
                        type="button" class="btn bg-gradient-dark mr-2">今日</button></a>
                    <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $next_result_date]) }}
                        type="button" class="btn bg-gradient-dark">1日後</button></a>
                @endif
            @elseif($search_type === 'daily')
                @if (session()->has('fatal_error'))
                    <button type="button" class="btn bg-gradient-dark mr-2" disabled>先月</button>
                    <button type="button" class="btn bg-gradient-dark mr-2" disabled>今月</button>
                    <button type="button" class="btn bg-gradient-dark" disabled>来月</button>
                @else
                    <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $previous_result_date]) }}
                        type="button" class="btn bg-gradient-dark mr-2">先月</button></a>
                    <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $now_date]) }}
                        type="button" class="btn bg-gradient-dark mr-2">今月</button></a>
                    <a href={{ route('receive_total_opt.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $next_result_date]) }}
                        type="button" class="btn bg-gradient-dark">来月</button></a>
                @endif
            @endif
        </div>

        <div class="overflow-auto mw-100">
            <table id="mail_log_list" class="table table-bordered table-striped mail_log"
                style="table-layout: fixed; width: 100%;">
                <thead>
                    @if ($search_type === 'by_time')
                        <th class="bg-white font-weight-normal">時間(時)</th>
                    @elseif($search_type === 'daily')
                        <th class="bg-white font-weight-normal">日付(日)</th>
                    @endif
                    @foreach (config('const.CARRIER_LIST') as $value)
                        <th class="bg-white font-weight-normal">{{ $value }}</th>
                    @endforeach
                    <th class="bg-white font-weight-normal">総送信数</th>
                </thead>
                <tfoot>
                    <th class="bg-white" style="text-align: right;">合計</th>
                    @foreach (config('const.CARRIER_LIST') as $carrier)
                        <td class="bg-white" style="text-align: right;">
                            {{ number_format($carrier_total_data[$carrier] ?? 0) }}
                        </td>
                    @endforeach
                    <td class="bg-white" style="text-align: right;">
                        {{ number_format($all_total_data ?? 0) }}
                    </td>
                </tfoot>
                <tbody>
                    @for ($period = $start_of_heading; $period <= $end_of_heading; $period++)
                        <tr>
                            <th style="text-align: right;">{{ $period }}</th>

                            @foreach (config('const.CARRIER_LIST') as $carrier)
                                <td style="text-align: right;">
                                    {{ number_format($aggregate_data[$period][$carrier] ?? 0) }}
                                </td>
                            @endforeach
                            <td style="text-align: right;">
                                {{ number_format($time_total_data[$period] ?? 0) }}
                            </td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
@stop
@section('js')
    <script src="{{ asset('js/tooltip.js') }}"></script>
    <script src="https://adminlte.io/themes/v3/plugins/flot/jquery.flot.js"></script>
    <script src="https://adminlte.io/themes/v3/plugins/flot/plugins/jquery.flot.resize.js"></script>
    {{-- jqueryUI「flot」で作られた集計グラフのカスタマイズ用 --}}
    <script src="{{ asset('js/flot_customize.js') }}"></script>

    <script>
        $(function() {
            // エラーメッセージ表示
            @if (count($errors) > 0)
                @foreach (array_unique($errors->all()) as $error)
                    toastr.error('{{ $error }}');
                @endforeach
            @endif

            // 検索日の指定方法の変更によって、検索日選択の表示を切り替える
            $('input[name="search_type"]:radio').on('change', function() {
                var search_type = $(this).val();
                switchSearchDateDisplay(search_type);
            });

            // 画面アクセス時又は検索時に、検索タイプの指定に応じて、日時指定テキストボックスに入力できるフォーマットを切り替える
            window.onload = switchSearchDateDisplay("{{ $search_type }}");

            // 各キャリアの着弾成功率のグラフを表示する処理（LineChart）
            // 各キャリアのグラフデータ格納配列を定義
            let carrier_data = {
                docomo: [],
                au: [],
                softbank: [],
                'i.softbank': [],
                icloud: [],
                gmail: [],
                yahoo: [],
                other: []
            };

            // 各キャリアのグラフデータを取得
            @if ($search_type === 'by_time' || $search_type === '')
                // 検索条件が「時間別」の場合
                @for ($time = $start_of_heading; $time <= $end_of_heading; $time++)
                    @foreach (config('const.CARRIER_LIST') as $carrier)
                        carrier_data['{{ $carrier }}'].push([{{ $time }},
                            {{ $aggregate_data[$time][$carrier] ?? 0 }}
                        ]);
                    @endforeach
                @endfor
            @elseif ($search_type === 'daily')
                // 検索条件が「日別」の場合
                @for ($day = $start_of_heading; $day <= $end_of_heading; $day++)
                    @foreach (config('const.CARRIER_LIST') as $carrier)
                        carrier_data['{{ $carrier }}'].push([{{ $day }},
                            {{ $aggregate_data[$day][$carrier] ?? 0 }}
                        ]);
                    @endforeach
                @endfor
            @endif

            // 各キャリアの表示するグラフデータを格納
            let docomo_data = {
                data: carrier_data['docomo'],
                color: '{{ config('const.CARRIER_COLOR_LIST.docomo') }}',
                lavel: "docomo"
            }
            let au_data = {
                data: carrier_data['au'],
                color: '{{ config('const.CARRIER_COLOR_LIST.au') }}',
                lavel: "au"
            }
            let softbank_data = {
                data: carrier_data['softbank'],
                color: '{{ config('const.CARRIER_COLOR_LIST.softbank') }}',
                lavel: "softbank"
            }
            let i_softbank_data = {
                data: carrier_data['i.softbank'],
                color: '{{ config('const.CARRIER_COLOR_LIST.i_softbank') }}',
                lavel: "i.softbank"
            }
            let icloud_data = {
                data: carrier_data['icloud'],
                color: '{{ config('const.CARRIER_COLOR_LIST.icloud') }}',
                lavel: "icloud"
            }
            let gmail_data = {
                data: carrier_data['gmail'],
                color: '{{ config('const.CARRIER_COLOR_LIST.gmail') }}',
                lavel: "gmail"
            }
            let yahoo_data = {
                data: carrier_data['yahoo'],
                color: '{{ config('const.CARRIER_COLOR_LIST.yahoo') }}',
                lavel: "yahoo"
            }
            let other_data = {
                data: carrier_data['other'],
                color: '{{ config('const.CARRIER_COLOR_LIST.other') }}',
                lavel: "other"
            }

            // グラフデータをオブジェクトに格納 関数内で使用
            let datasets = {
                "docomo": docomo_data,
                "au": au_data,
                "softbank": softbank_data,
                "i.softbank": i_softbank_data,
                "icloud": icloud_data,
                "gmail": gmail_data,
                "yahoo": yahoo_data,
                "other": other_data
            };

            // 顧客コード
            const client_code = "{{ $client_code }}";
            // ログインユーザーid
            const user_id = "{{ Auth::user()->id }}";
            // キャリアリスト
            const carriers = @json(config('const.CARRIER_LIST'));
            const carrierCount = carriers.length; // キャリア数 ローカルストレージの管理と比較用

            // ローカルストレージから選択したキャリアを取得
            let receive_total_carrier = JSON.parse(localStorage.getItem('receive_total_opt')) || {};

            // ローカルストレージにチェック状態があるかどうか
            if (!receive_total_carrier[user_id] || !receive_total_carrier[user_id][client_code] || Object.keys(receive_total_carrier[user_id][client_code]).length !== carrierCount) {
                // ローカルストレージに保存されていない場合、全キャリア表示
                $('input[type="checkbox"]').prop('checked', true);
            } else {
                // ローカルストレージに保存されているチェックボックス復元
                $.each(receive_total_carrier[user_id][client_code], function(index, value) {
                    // i.softbankの場合、ドットをエスケープする
                    if (index === 'i.softbank') {
                        index = 'i\\.softbank';
                    }
                    $(`#${index}`).prop('checked', value);
                });
            }
            // チェック状態のグラフ表示
            redrawGraph(datasets);
            // アクセス時にもローカルストレージに保存
            updateGraphAndStorage(receive_total_carrier, datasets, user_id, client_code);

            // チェックボックスの変更時にグラフを再生成 & ローカルストレージに選択したキャリアを保存
            $("input[type='checkbox']").change(function() {
                updateGraphAndStorage(receive_total_carrier, datasets, user_id, client_code);
            });

        });

        // 時間別・日別によって検索日選択の表示を切り替える
        function switchSearchDateDisplay(p_sSearch_type) {
            switch (p_sSearch_type) {
                case "by_time":
                    $('[name="search_date"]').prop('placeholder', '{{ config('const.CALENDAR_PLACEHOLDER.DAY') }}');

                    // inputmaskの設定
                    $('.datetimepicker-input').inputmask('option', {
                        inputFormat: "yyyy-mm-dd",
                        clearIncomplete: true, // 不完全な入力をクリア
                    });

                    // 時間別（年月日の表示）
                    $('#search_date').datetimepicker('dayViewHeaderFormat', 'YYYY-MM-DD');
                    $('#search_date').datetimepicker('format', 'YYYY-MM-DD');
                    break;

                case "daily":
                    $('[name="search_date"]').prop('placeholder', '{{ config('const.CALENDAR_PLACEHOLDER.MONTH') }}');

                    // inputmaskの設定を一部更新
                    $('.datetimepicker-input').inputmask('option', {
                        inputFormat: "yyyy-mm",
                        clearIncomplete: true, // 不完全な入力をクリア
                    });

                    // 日別（年月の表示）
                    $('#search_date').datetimepicker('dayViewHeaderFormat', 'YYYY-MM');
                    $('#search_date').datetimepicker('format', 'YYYY-MM');
                    break;
            }
        }

        // グラフ生成関数
        function createLineChart(data) {
            $.plot('#line-chart', data, {
                grid: {
                    hoverable: true,
                    borderColor: '#f3f3f3',
                    borderWidth: 1,
                    tickColor: '#f3f3f3'
                },
                series: {
                    shadowSize: 0,
                    lines: {
                        show: true
                    },
                    points: {
                        show: true
                    }
                },
                lines: {
                    fill: false,
                    color: ['#3c8dbc', '#f56954']
                },
                yaxis: {
                    show: true,
                    minTickSize: 1,// 1刻みで目盛りを表示（少数点発生を防止）
                    min: 0,
                    tickFormatter: function(val, axis) {
                        return val.toLocaleString(); // 数値をカンマ区切りの文字列に変換
                    }
                },
                xaxis: {
                    show: true,
                    min: 0,
                    max: {{ $end_of_heading }},
                }
            });

            // Y軸の数値の表示位置調整
            slideFlotYaxis('line-chart');
        }

        // チェック状態のグラフ表示 & ローカルストレージに選択したキャリアを保存
        function updateGraphAndStorage(storage_data, datasets, user_id, client_code) {
            let select_data = [];
            // 初期化
            storage_data[user_id] = storage_data[user_id] || {};
            storage_data[user_id][client_code] = {};

            // すべてのキャリアの状態を保存（チェックあり/なし両方）
            $('input[type="checkbox"]').each(function() {
                let carrier = $(this).val();
                let isChecked = $(this).prop('checked');

                // チェック状態を保存（true/falseの両方）
                storage_data[user_id][client_code][carrier] = isChecked;

                // チェックされているキャリアのみグラフデータに追加
                if (isChecked) {
                    select_data.push(datasets[carrier]);
                }
            });

            // ローカルストレージに保存
            localStorage.setItem('receive_total_opt', JSON.stringify(storage_data));
            // グラフ生成
            createLineChart(select_data);
        }

        // チェック状態のグラフ表示
        function redrawGraph(datasets) {
            let select_data = [];
            // チェック済みのキャリア分ループ
            $('input[type="checkbox"]:checked').each(function() {
                // チェック済みのキャリアをグラフ表示する配列に追加
                select_data.push(datasets[$(this).attr('id')]);
            });
            // グラフ生成
            createLineChart(select_data);
        }
    </script>
@stop
