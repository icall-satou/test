@extends('adminlte::page')

@section('title', 'バウンス率集計')

@section('content_header')
@stop

@section('plugins.tempusdominus-bootstrap-4', true)

@section('content')
    <div class="container col-12 mx-0 pt-3">
        <div class="row align-items-start">
            <div class="col-12 col-xl-8 p-0">
                {{ Form::open(['route' => 'bounce_rate_total.index']) }}

                {{-- 検索フォーム --}}
                @if (isset($search_form_close_flag) && $search_form_close_flag)
                    <div class="card collapsed-card">
                    @else
                        <div class="card">
                @endif
                <div class="card-header">
                    <div class="card-tools">
                        {{-- 最小化ボタン --}}
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            @if (isset($search_form_close_flag) && $search_form_close_flag)
                                <i class="fas fa-la fa-plus"></i>
                            @else
                                <i class="fas fa-la fa-minus"></i>
                            @endif
                        </button>
                    </div>
                    <div class="card-title">
                        <i class="fas fa-lg fa-search mr-1"></i>
                        検索フォーム
                    </div>
                </div>

                @if (isset($search_form_close_flag) && $search_form_close_flag)
                    <div class="card-body" style="display: none;">
                    @else
                        <div class="card-body" style="display: block;">
                @endif
                <div class="row">
                    {{-- 検索日（ラジオボタン） --}}
                    <div class="col-12 col-xl-6 form-group">
                        <div class="row pr-xl-2 align-items-center">
                            <label for="search_type" class="col-form-label col-2 col-xl-4 font-weight-normal">検索日</label>
                            <div class="col-9 col-xl-8">
                                @foreach (config('const.bounce_rate_total.SEARCH_TYPE_RADIO_LIST') as $key => $value)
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
                    {{-- 集計日時（日付入力） --}}
                    <div class="col-12 col-xl-6 form-group">
                        <div class="row align-items-center">
                            <label for="search_date" class="col-form-label col-2 col-xl-2 font-weight-normal">集計日時</label>
                            <div class="col-9 col-xl-10">
                                {{-- コンポーネントのカレンダーを表示する --}}
                                <x-calendar name="search_date" id="search_date" :calendar_type="$search_type === 'by_time' ? config('const.CALENDAR_TYPE.DAY') : config('const.CALENDAR_TYPE.MONTH')" :post_data="$search_date" />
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

        {{-- 各キャリアのバウンス率グラフ --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="far fa-lg fa-chart-bar mr-1"></i>
                    各キャリアのバウンス率
                </div>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    {{-- 全キャリアのチェックボックス --}}
                    <div class="form-check-inline custom-switch">
                        <input type="checkbox" id="all_carrier" class="custom-control-input carrier-checkbox" checked>
                        <label class="custom-control-label" for="all_carrier"
                            style="text-decoration:underline; text-decoration-color:{{ config('const.ALL_CARRIER_COLOR') }}; text-decoration-thickness: 3px">全キャリア</label>
                    </div>
                    {{-- 各キャリアのチェックボックス --}}
                    @foreach (config('const.CARRIER_LIST') as $name)
                        <div class="form-check-inline custom-switch">
                            {{ Form::checkbox('carrier[]', $name, true, ['id' => $name, 'class' => 'custom-control-input carrier-checkbox']) }}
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
                <div id="line-chart" class="graph-tooltip-target" style="height: 300px;"
                    data-graph-x-unit="{{ $search_type }}" data-graph-y-unit="ratio"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4 p-0 pl-xl-3">
        {{ Form::open(['route' => 'bounce_rate_total.stop_transfer', 'method' => 'POST']) }}
        <div class="card">
            <div class="card-header">
                <div class="card-title">直近24時間 バウンス率</div>
            </div>

            <div class="card-body">
                {{-- 時刻ラベルはコントローラにて生成 --}}
                <div class="row mb-4">
                    <div class="col-3">
                        <strong>時刻</strong>
                    </div>
                    <div class="col-9">
                        {{ $before_date_label }} ～ {{ $now_date_label }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-3">
                        <strong>全キャリア</strong>
                    </div>
                    <div class="col-6" style="text-align: left;">
                        {{ number_format($daily_bounce_rate['total'] ?? 0, config('const.bounce_rate_total.BOUNCE_RATE_DECIMAL_PLACES')) }}%
                    </div>
                </div>

                @foreach (config('const.CARRIER_LIST') as $carrier)
                    <div class="row mb-3">
                        <div class="col-3">
                            <strong>{{ $carrier }}</strong>
                        </div>
                        <div class="col-6" style="text-align: left;">
                            {{ number_format($daily_bounce_rate[$carrier] ?? 0, config('const.bounce_rate_total.BOUNCE_RATE_DECIMAL_PLACES')) }}%
                        </div>

                        @if ($manage_auth_flag && !session()->has('fatal_error'))
                            <div class="col-3" style="text-align: left;">
                                @if (isset($carrier_transfer_settings[$carrier]) && $carrier_transfer_settings[$carrier]['is_active'])
                                    <button type="submit" class="btn bg-gradient-dark btn-sm stop-transfer-btn"
                                        name="carrier" value="{{ $carrier }}">
                                        転送停止
                                    </button>
                                @else
                                    <button type="button" class="btn bg-gradient-dark btn-sm" disabled>転送停止</button>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    {{ Form::close() }}
    </div>
    </div>

    {{-- 集計データ --}}
    <div class="mt-5">
        <div class="d-flex align-items-center mb-2">
            <h5 class="m-0 mr-4">
                {{ $display_date }}のバウンス率
            </h5>
            @if ($search_type === 'by_time')
                @if (session()->has('fatal_error'))
                    <button type="button" class="btn bg-gradient-dark mr-2" disabled>1日前</button>
                    <button type="button" class="btn bg-gradient-dark mr-2" disabled>今日</button>
                    <button type="button" class="btn bg-gradient-dark" disabled>1日後</button>
                @else
                    <a href={{ route('bounce_rate_total.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $previous_result_date]) }}
                        type="button" class="btn bg-gradient-dark mr-2">1日前</a>
                    <a href={{ route('bounce_rate_total.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $now_date]) }}
                        type="button" class="btn bg-gradient-dark mr-2">今日</a>
                    <a href={{ route('bounce_rate_total.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $next_result_date]) }}
                        type="button" class="btn bg-gradient-dark">1日後</a>
                @endif
            @elseif($search_type === 'daily')
                @if (session()->has('fatal_error'))
                    <button type="button" class="btn bg-gradient-dark mr-2" disabled>先月</button>
                    <button type="button" class="btn bg-gradient-dark mr-2" disabled>今月</button>
                    <button type="button" class="btn bg-gradient-dark" disabled>来月</button>
                @else
                    <a href={{ route('bounce_rate_total.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $previous_result_date]) }}
                        type="button" class="btn bg-gradient-dark mr-2">先月</a>
                    <a href={{ route('bounce_rate_total.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $now_date]) }}
                        type="button" class="btn bg-gradient-dark mr-2">今月</a>
                    <a href={{ route('bounce_rate_total.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $next_result_date]) }}
                        type="button" class="btn bg-gradient-dark">来月</a>
                @endif
            @endif
        </div>

        <div class="overflow-auto mw-100">
            <table id="bounce_rate_list" class="table table-bordered table-striped"
                style="table-layout: fixed; width: 100%;">
                <thead>
                    <tr>
                        @if ($search_type === 'by_time')
                            <th class="bg-white font-weight-normal">時間(時)</th>
                        @elseif($search_type === 'daily')
                            <th class="bg-white font-weight-normal">日付(日)</th>
                        @endif
                        @foreach (config('const.CARRIER_LIST') as $carrier)
                            <th class="bg-white font-weight-normal">{{ $carrier }}</th>
                        @endforeach
                        <th class="bg-white font-weight-normal">合計</th>
                    </tr>
                </thead>
                <tfoot>
                    <th class="bg-white" style="text-align: right;">キャリア別合計</th>
                    @foreach (config('const.CARRIER_LIST') as $carrier)
                        <td class="bg-white" style="text-align: right;">
                            {{ number_format($carrier_total_data[$carrier] ?? 0, config('const.bounce_rate_total.BOUNCE_RATE_DECIMAL_PLACES')) }}%
                        </td>
                    @endforeach
                    <td class="bg-white" style="text-align: right;">
                        {{ number_format($all_total_data ?? 0, config('const.bounce_rate_total.BOUNCE_RATE_DECIMAL_PLACES')) }}%
                    </td>
                </tfoot>
                <tbody>
                    @for ($period = $start_of_heading; $period <= $end_of_heading; $period++)
                        <tr>
                            <th style="text-align: right;">{{ $period }}</th>
                            @foreach (config('const.CARRIER_LIST') as $carrier)
                                <td style="text-align: right;">
                                    {{ number_format($aggregate_data[$period][$carrier] ?? 0, config('const.bounce_rate_total.BOUNCE_RATE_DECIMAL_PLACES')) }}%
                                </td>
                            @endforeach
                            <td style="text-align: right;">
                                {{ number_format($aggregate_data[$period]['total'] ?? 0, config('const.bounce_rate_total.BOUNCE_RATE_DECIMAL_PLACES')) }}%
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
    <script src="{{ asset('js/tooltip.js') }}"></script>
    <script src="https://adminlte.io/themes/v3/plugins/flot/jquery.flot.js"></script>
    <script src="https://adminlte.io/themes/v3/plugins/flot/plugins/jquery.flot.resize.js"></script>
    <script src="{{ asset('js/flot_customize.js') }}"></script>

    <script>
        // キャリアリスト
        const carriers = @json(config('const.CARRIER_LIST'));

        $(function() {
            // エラーメッセージ表示
            toastr.options.escapeHTML = false;
            @if (count($errors) > 0)
                @foreach (array_unique($errors->all()) as $error)
                    toastr.error(`{!! nl2br(e($error)) !!}`); // 改行を表示するためにバッククオートを使用
                @endforeach
            @endif

            // 成功メッセージ表示
            @if (session('success'))
                toastr.success(`{!! nl2br(e(session('success'))) !!}`);
            @endif

            // 検索日の指定方法の変更によって、検索日選択の表示を切り替える
            $('input[name="search_type"]:radio').on('change', function() {
                var search_type = $(this).val();
                switchSearchDateDisplay(search_type);
            });

            // 画面アクセス時又は検索時に、検索タイプの指定に応じて、日時指定テキストボックスに入力できるフォーマットを切り替える
            window.onload = switchSearchDateDisplay("{{ $search_type }}");

            // 1) 各キャリアの配列を準備（固定キーで初期化）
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

            // 2) X 軸ループで値を詰める
            @if ($search_type === 'by_time')
                @for ($p = $start_of_heading; $p <= $end_of_heading; $p++)
                    @foreach (config('const.CARRIER_LIST') as $c)
                        carrier_data['{{ $c }}'].push([{{ $p }},
                            {{ $aggregate_data[$p][$c] ?? 0 }}
                        ]);
                    @endforeach
                @endfor
            @else
                @for ($p = $start_of_heading; $p <= $end_of_heading; $p++)
                    @foreach (config('const.CARRIER_LIST') as $c)
                        carrier_data['{{ $c }}'].push([{{ $p }},
                            {{ $aggregate_data[$p][$c] ?? 0 }}
                        ]);
                    @endforeach
                @endfor
            @endif

            // 3) 全キャリア合計データ
            let all_carrier_data = [];
            @for ($p = $start_of_heading; $p <= $end_of_heading; $p++)
                all_carrier_data.push([{{ $p }}, {{ $aggregate_data[$p]['total'] ?? 0 }}]);
            @endfor

            // 4) データセット配列を作成
            let datasets = [];
            //   先頭に「全キャリア」を追加
            datasets.push({
                lavel: '全キャリア',
                data: all_carrier_data,
                color: '{{ config('const.ALL_CARRIER_COLOR') }}'
            });
            //   各キャリア
            @foreach (config('const.CARRIER_LIST') as $c)
                datasets.push({
                    lavel: '{{ $c }}',
                    data: carrier_data['{{ $c }}'],
                    color: '{{ config('const.CARRIER_COLOR_LIST.' . ($c === 'i.softbank' ? 'i_softbank' : $c)) }}'
                });
            @endforeach

            // ローカルストレージ初期化
            let bounce_rate_carrier = {};
            if (localStorage.getItem('bounce_rate_carrier')) {
                bounce_rate_carrier = JSON.parse(localStorage.getItem('bounce_rate_carrier'));
            }

            // ユーザーIDと顧客コード
            let user_id = "{{ Auth::user()->id }}";
            let client_code = "{{ $client_code }}";

            if (!bounce_rate_carrier[user_id]) {
                bounce_rate_carrier[user_id] = {};
            }

            if (!bounce_rate_carrier[user_id][client_code]) {
                bounce_rate_carrier[user_id][client_code] = {};
            }

            let carrierCount = {{ count(config('const.CARRIER_LIST')) }} + 1; // キャリア数 + 全キャリア

            // ローカルストレージにチェック状態があるかどうか
            if (!bounce_rate_carrier[user_id] || !bounce_rate_carrier[user_id][client_code] || Object.keys(
                    bounce_rate_carrier[user_id][client_code]).length !== carrierCount) {
                // ローカルストレージに保存されていない場合、全キャリア表示
                $('.carrier-checkbox').prop('checked', true);
            } else {
                // ローカルストレージに保存されているチェックボックス復元
                $.each(bounce_rate_carrier[user_id][client_code], function(index, value) {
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
            updateGraphAndStorage(bounce_rate_carrier, datasets, user_id, client_code);

            // チェックボックスの変更時にグラフを再生成 & ローカルストレージに選択したキャリアを保存
            $(".carrier-checkbox").change(function() {
                updateGraphAndStorage(bounce_rate_carrier, datasets, user_id, client_code);
            });

        });

        // 時間別・日別によって検索日選択の表示を切り替える
        function switchSearchDateDisplay(p_sSearch_type) {
            switch (p_sSearch_type) {
                case "by_time":
                    $('[name="search_date"]').prop('placeholder',
                        '{{ config('const.CALENDAR_PLACEHOLDER.DAY') ?? 'YYYY-MM-DD' }}');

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
                    $('[name="search_date"]').prop('placeholder',
                        '{{ config('const.CALENDAR_PLACEHOLDER.MONTH') ?? 'YYYY-MM' }}');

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

        // チェック状態のグラフ表示 & ローカルストレージに選択したキャリアを保存
        function updateGraphAndStorage(storage_data, datasets, user_id, client_code) {
            let select_data = [];
            // 初期化
            storage_data[user_id] = storage_data[user_id] || {};
            storage_data[user_id][client_code] = {};

            // すべてのキャリアの状態を保存（チェックあり/なし両方）
            $('.carrier-checkbox').each(function() {
                let carrier_id = $(this).attr('id');
                let isChecked = $(this).prop('checked');

                // チェック状態を保存
                storage_data[user_id][client_code][carrier_id] = isChecked;

                // チェックされているキャリアのみグラフデータに追加
                if (isChecked) {
                    let datasetIndex = (carrier_id === 'all_carrier') ? 0 : carriers.indexOf(carrier_id) + 1;
                    if (datasetIndex >= 0) {
                        select_data.push(datasets[datasetIndex]);
                    }
                }
            });

            // ローカルストレージに保存
            localStorage.setItem('bounce_rate_carrier', JSON.stringify(storage_data));

            // グラフ生成
            createLineChart(select_data);
        }

        // チェック状態のグラフ表示
        function redrawGraph(datasets) {
            let select_data = [];
            // チェック済みのキャリア分ループ
            $('.carrier-checkbox:checked').each(function() {
                let carrier_id = $(this).attr('id');
                // 全キャリアの場合
                if (carrier_id === 'all_carrier') {
                    select_data.push(datasets[0]);
                } else {
                    // その他のキャリアの場合
                    let datasetIndex = carriers.indexOf(carrier_id) + 1;
                    if (datasetIndex > 0) {
                        select_data.push(datasets[datasetIndex]);
                    }
                }
            });

            // グラフ生成
            createLineChart(select_data);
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
                    min: 0,
                },
                xaxis: {
                    show: true,
                    min: 0,
                    max: {{ $end_of_heading }},
                }
            });

            // Y軸の数値の表示位置調整
            if (typeof slideFlotYaxis === 'function') {
                slideFlotYaxis('line-chart');
            }
        }
    </script>
@stop
