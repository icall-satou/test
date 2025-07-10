@extends('adminlte::page')

@section('title', '着弾集計')

@section('content_header')
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="container col-12 col-xl-8 mx-0 px-0 pt-3">
        {{ Form::open(['route' => 'receive_total.index']) }}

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
                <div class="row row-cols-1 row-cols-xl-2">
                    <div class="col col-12 col-xl-6 form-group">
                        <div class="row pr-xl-2">
                            <label for="from_domain_group"
                                class="col-form-label col-2 col-xl-3 font-weight-normal">FROMドメイン<br>グループ</label>
                            <div class="col-10 col-xl-9">
                                {{ Form::select('from_domain_group[]', $from_domain_group_list, old('from_domain_group', $from_domain_group), ['class' => 'form-control', 'multiple' => 'multiple', 'size' => 6]) }}
                            </div>
                        </div>
                    </div>
                    <div class="col col-12 col-xl-6 form-group">
                        <div class="row pl-xl-2">
                            {{ Form::label('from_domain', 'FROMドメイン', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9">
                                {{ Form::textarea('from_domain', $from_domain, ['id' => 'from_domain', 'class' => 'form-control', 'rows' => 5]) }}
                            </div>
                        </div>
                    </div>
                    <div class="col col-12 col-xl-6 form-group">
                        <div class="row pr-xl-2 d-flex align-items-center">
                            {{ Form::label('search_type', '検索結果種別', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9">
                                @foreach (config('const.receive_total.SEARCH_TYPE_RADIO_LIST') as $key => $value)
                                    <label class="radio-button form-check-label mr-3">
                                        @if ($key === 'by_time')
                                            {{ Form::radio('search_type', $key, old('search_type', $search_type === '' ? true : old('search_type', $search_type === $key ? true : false)), ['class' => 'radio-button__input']) }}
                                        @else
                                            {{ Form::radio('search_type', $key, old('search_type', $search_type === $key ? true : false), ['class' => 'radio-button__input']) }}
                                        @endif
                                        <span class="radio-button__icon">{{ $value }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col col-12 col-xl-6 form-group">
                        <div class="row pl-xl-2 d-flex align-items-center">
                            {{ Form::label('spam_flag', '検索形式', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9">
                                @foreach ($spam_flag_list as $key => $value)
                                    <label class="radio-button form-check-label mr-3">
                                        {{ Form::radio('spam_flag', $key, old('spam_flag', (int) $spam_flag === $key ? true : false)) }}
                                        <span>{{ $value }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col col-12 col-xl-6 form-group">
                        <div class="row pr-xl-2">
                            {{ Form::label('search_date', '検索日', ['class' => 'col-form-label col-2 col-xl-3 font-weight-normal']) }}
                            <div class="col-10 col-xl-9">
                                {{-- コンポーネントのカレンダーを表示する --}}
                                <x-calendar name="search_date" id="search_date" :calendar_type="$search_type === 'by_time' ? config('const.CALENDAR_TYPE.DAY') : config('const.CALENDAR_TYPE.MONTH')" :post_data="$search_date" />
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 検索ボタン --}}
                <div class="text-center">
                    {{ Form::submit('検索', ['class' => 'btn bg-gradient-info col-3']) }}
                </div>
            </div>
        </div>
        {{ Form::close() }}
    </div>

    <div class="container col-12 col-xl-8 mx-0 px-0">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="far fa-lg fa-chart-bar mr-1">
                    </i>
                    各キャリアの着弾成功率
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
                    @foreach ($carrier_list as $name)
                        <div class="form-check-inline custom-switch">
                            {{ Form::checkbox('carrier[]', $name, false, ['id' => $name, 'class' => 'custom-control-input']) }}
                            {{ Form::label($name, $name, [
                                'class' => 'custom-control-label',
                                'style' =>
                                    'text-decoration:underline; text-decoration-color:' .
                                    config('const.CARRIER_COLOR_LIST')[$name === 'i.softbank' ? 'i_softbank' : $name] .
                                    '; text-decoration-thickness: 3px'
                            ]) }}
                        </div>
                    @endforeach
                </div>
                <div id="line-chart" class="graph-tooltip-target" style="height: 300px;" data-graph-x-unit="{{ $search_type }}" data-graph-y-unit="ratio"></div>
            </div>
        </div>
    </div>

    {{-- 検索結果 --}}
    <div class="mt-5">
        <div class="d-flex align-items-center mb-2">
            <h5 class="m-0 mr-4">
                {{ $display_date }}の配信
            </h5>
            @if ($search_type === 'by_time' || $search_type === '')
                <a href={{ route('receive_total.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $previous_result_date]) }}
                    type="button" class="btn bg-gradient-dark mr-2">1日前</button></a>
                <a href={{ route('receive_total.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $now_date]) }}
                    type="button" class="btn bg-gradient-dark mr-2">今日</button></a>
                <a href={{ route('receive_total.index', ['client_code' => $client_code, 'search_type' => 'by_time', 'search_date' => $next_result_date]) }}
                    type="button" class="btn bg-gradient-dark">1日後</button></a>
            @elseif($search_type === 'daily')
                <a href={{ route('receive_total.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $previous_result_date]) }}
                    type="button" class="btn bg-gradient-dark mr-2">先月</button></a>
                <a href={{ route('receive_total.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $now_date]) }}
                    type="button" class="btn bg-gradient-dark mr-2">今月</button></a>
                <a href={{ route('receive_total.index', ['client_code' => $client_code, 'search_type' => 'daily', 'search_date' => $next_result_date]) }}
                    type="button" class="btn bg-gradient-dark">来月</button></a>
            @endif
        </div>

        <div class="overflow-auto mw-100">
            <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
                <thead>
                    @if ($search_type === 'by_time' || $search_type === '')
                        <th class="bg-white font-weight-normal">時間(時)</th>
                    @elseif($search_type === 'daily')
                        <th class="bg-white font-weight-normal">日付(日)</th>
                    @endif
                    @foreach ($carrier_list as $value)
                        <th class="bg-white font-weight-normal">{{ $value }}</th>
                    @endforeach
                </thead>
                <tfoot>
                    <th class="bg-white" style="text-align: right;">合計</th>
                    @foreach ($carrier_list as $carrier)
                        <td class="bg-white" style="text-align: right;">
                            <div class="row">
                                <div class="col-6">
                                    {{ $result_carrier_total_data[$carrier]['total_receive'] }} /
                                    {{ $result_carrier_total_data[$carrier]['total_send'] }}
                                </div>
                                <div class="col-6">
                                    ({{ number_format($result_carrier_total_data[$carrier]['send_success_rate'], 1) }}%)
                                </div>
                            </div>
                        </td>
                    @endforeach
                </tfoot>
                <tbody>
                    @if ($search_type === 'by_time' || $search_type === '')
                        @for ($time = $start_of_heading; $time <= $end_of_heading; $time++)
                            <tr>
                                <th style="text-align: right;">{{ $time }}</th>
                                @foreach ($carrier_list as $carrier)
                                    <td style="text-align: right;">
                                        <div class="row">
                                            <div class="col-6">
                                                {{ $result_total_data[$time][$carrier]['total_receive'] }} /
                                                {{ $result_total_data[$time][$carrier]['total_send'] }}
                                            </div>
                                            <div class="col-6">
                                                ({{ number_format($result_total_data[$time][$carrier]['send_success_rate'], 1) }}%)
                                            </div>
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        @endfor
                    @elseif($search_type === 'daily')
                        @for ($day = $start_of_heading; $day <= $end_of_heading; $day++)
                            <tr>
                                <th style="text-align: right;">{{ $day }}</th>
                                @foreach ($carrier_list as $carrier)
                                    <td style="text-align: right;">
                                        <div class="row">
                                            <div class="col-6">
                                                {{ $result_total_data[$day][$carrier]['total_receive'] }} /
                                                {{ $result_total_data[$day][$carrier]['total_send'] }}
                                            </div>
                                            <div class="col-6">
                                                ({{ number_format($result_total_data[$day][$carrier]['send_success_rate'], 1) }}%)
                                            </div>
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        @endfor
                    @endif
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
                let search_type = $(this).val();
                switchSearchDateDisplay(search_type);
            });

            // 画面アクセス時や切替時に、年月日か年月かの表示を切り替える
            window.onload = switchSearchDateDisplay("{{ $search_type }}");

            // 各キャリアの着弾成功率のグラフを表示する処理（LineChart）
            // 各キャリアのグラフデータ格納配列を定義
            let docomo = [],
                au = [],
                softbank = [],
                i_softbank = [],
                icloud = [],
                gmail = [],
                yahoo = [],
                other = []

            // 各キャリアのグラフデータを取得
            @if ($search_type === 'by_time' || $search_type === '')
                // 検索条件が「時間別」の場合
                @for ($time = $start_of_heading; $time <= $end_of_heading; $time++)
                    docomo.push([{{ $time }},
                        {{ number_format($result_total_data[$time]['docomo']['send_success_rate'], 1) }}
                    ]);
                    au.push([{{ $time }},
                        {{ number_format($result_total_data[$time]['au']['send_success_rate'], 1) }}
                    ]);
                    softbank.push([{{ $time }},
                        {{ number_format($result_total_data[$time]['softbank']['send_success_rate'], 1) }}
                    ]);
                    i_softbank.push([{{ $time }},
                        {{ number_format($result_total_data[$time]['i.softbank']['send_success_rate'], 1) }}
                    ]);
                    icloud.push([{{ $time }},
                        {{ number_format($result_total_data[$time]['icloud']['send_success_rate'], 1) }}
                    ]);
                    gmail.push([{{ $time }},
                        {{ number_format($result_total_data[$time]['gmail']['send_success_rate'], 1) }}
                    ]);
                    yahoo.push([{{ $time }},
                        {{ number_format($result_total_data[$time]['yahoo']['send_success_rate'], 1) }}
                    ]);
                    other.push([{{ $time }},
                        {{ number_format($result_total_data[$time]['other']['send_success_rate'], 1) }}
                    ]);
                @endfor
            @elseif ($search_type === 'daily')
                // 検索条件が「日別」の場合
                @for ($day = $start_of_heading; $day <= $end_of_heading; $day++)
                    docomo.push([{{ $day }},
                        {{ number_format($result_total_data[$day]['docomo']['send_success_rate'], 1) }}
                    ]);
                    au.push([{{ $day }},
                        {{ number_format($result_total_data[$day]['au']['send_success_rate'], 1) }}
                    ]);
                    softbank.push([{{ $day }},
                        {{ number_format($result_total_data[$day]['softbank']['send_success_rate'], 1) }}
                    ]);
                    i_softbank.push([{{ $day }},
                        {{ number_format($result_total_data[$day]['i.softbank']['send_success_rate'], 1) }}
                    ]);
                    icloud.push([{{ $day }},
                        {{ number_format($result_total_data[$day]['icloud']['send_success_rate'], 1) }}
                    ]);
                    gmail.push([{{ $day }},
                        {{ number_format($result_total_data[$day]['gmail']['send_success_rate'], 1) }}
                    ]);
                    yahoo.push([{{ $day }},
                        {{ number_format($result_total_data[$day]['yahoo']['send_success_rate'], 1) }}
                    ]);
                    other.push([{{ $day }},
                        {{ number_format($result_total_data[$day]['other']['send_success_rate'], 1) }}
                    ]);
                @endfor
            @endif

            // 各キャリアの表示するグラフデータを格納
            let docomo_data = {
                data: docomo,
                color: '{{ config('const.CARRIER_COLOR_LIST.docomo') }}',
                lavel: "docomo"
            }
            let au_data = {
                data: au,
                color: '{{ config('const.CARRIER_COLOR_LIST.au') }}',
                lavel: "au"
            }
            let softbank_data = {
                data: softbank,
                color: '{{ config('const.CARRIER_COLOR_LIST.softbank') }}',
                lavel: "softbank"
            }
            let i_softbank_data = {
                data: i_softbank,
                color: '{{ config('const.CARRIER_COLOR_LIST.i_softbank') }}',
                lavel: "i.softbank"
            }
            let icloud_data = {
                data: icloud,
                color: '{{ config('const.CARRIER_COLOR_LIST.icloud') }}',
                lavel: "icloud"
            }
            let gmail_data = {
                data: gmail,
                color: '{{ config('const.CARRIER_COLOR_LIST.gmail') }}',
                lavel: "gmail"
            }
            let yahoo_data = {
                data: yahoo,
                color: '{{ config('const.CARRIER_COLOR_LIST.yahoo') }}',
                lavel: "yahoo"
            }
            let other_data = {
                data: other,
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

            // キャリアのリストを取得
            let carrier_list = @json($carrier_list);
            // 顧客コード
            const client_code = "{{ $client_code }}"
            // ログインユーザーid
            const user_id = "{{ Auth::user()->id }}";

            // ローカルストレージから選択したキャリアを取得
            let receive_total_carrier = JSON.parse(localStorage.getItem('receive_total_carrier')) || {};

            // ローカルストレージにチェック状態があるかどうか
            if (!receive_total_carrier[user_id] || !receive_total_carrier[user_id][client_code] || Object.keys(
                    receive_total_carrier[user_id][client_code]).length !== carrier_list.length) {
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
                    $('input[name="search_date"]').prop('placeholder', '{{ config('const.CALENDAR_PLACEHOLDER.DAY') }}');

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
                    $('input[name="search_date"]').prop('placeholder', '{{ config('const.CALENDAR_PLACEHOLDER.MONTH') }}');

                    // inputmaskの設定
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
                    min: 0,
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
            localStorage.setItem('receive_total_carrier', JSON.stringify(storage_data));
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
