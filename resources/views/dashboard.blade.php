@extends('adminlte::page')

@section('title', 'ダッシュボード')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    <div class="container col-12 mx-0 px-0 pt-3">
        <div class="row">
            @can('usage_check')
                {{-- CHECK+利用時表示 --}}
                <div class="col-12 col-xl-6">
                    <div class="card graph-tooltip-target" id="line-chart-check" data-graph-y-unit="ratio">
                        <div class="card-header">
                            <div class="card-title">
                                <i class="far fa-lg fa-chart-bar mr-1">
                                </i>
                                CHECK+：着弾率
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
                                    <div class="form-check-inline custom-switch" style="margin-right: 0.5rem;">
                                        {{ Form::checkbox('carrier[]', $name, false, ['id' => 'check_' . $name, 'class' => 'custom-control-input']) }}
                                        {{ Form::label('check_' . $name, $name, [
                                            'class' => 'custom-control-label',
                                            'style' =>
                                                'text-decoration:underline; text-decoration-color:' .
                                                config('const.CARRIER_COLOR_LIST')[$name === 'i.softbank' ? 'i_softbank' : $name] .
                                                '; text-decoration-thickness: 3px',
                                        ]) }}
                                    </div>
                                @endforeach
                            </div>
                            <div id="show-line-chart-check" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>
            @endcan


            @can('usage_opt')
                @if ($opt_code_flag)
                    {{-- OPT+利用時表示 --}}
                    <div class="col-12 col-xl-6">
                        <div class="card graph-tooltip-target" id="line-chart-opt" data-graph-x-unit="daily" data-graph-y-unit="number">
                            <div class="card-header">
                                <div class="card-title">
                                    <i class="far fa-lg fa-chart-bar mr-1">
                                    </i>
                                    {{ config('const.CLIENT_LIST')[config('const.OPT+')] }}：デイリー送信数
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
                                        <div class="form-check-inline custom-switch" style="margin-right: 0.5rem;">
                                            {{ Form::checkbox('carrier[]', $name, false, ['id' => 'opt_' . $name, 'class' => 'custom-control-input']) }}
                                            {{ Form::label('opt_' . $name, $name, [
                                                'class' => 'custom-control-label',
                                                'style' =>
                                                    'text-decoration:underline; text-decoration-color:' .
                                                    config('const.CARRIER_COLOR_LIST')[$name === 'i.softbank' ? 'i_softbank' : $name] .
                                                    '; text-decoration-thickness: 3px',
                                            ]) }}
                                        </div>
                                    @endforeach
                                </div>
                                <div id="show-line-chart-opt" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan
        </div>
    </div>

    {{-- 緊急連絡 / 管理者通知 / お知らせ --}}
    <div class="container col-12 mx-0 px-0">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-bell mr-1"></i>
                    連絡事項・通知
                </div>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus">
                        </i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- 緊急連絡・ お知らせ (アイコールでのみ追加・編集・削除可能) --}}
                    <div class="col-12 col-xl-6 mb-4 mb-xl-0 pr-xl-3">
                        <div class="d-flex align-items-center mb-4">
                            <div class="font-weight-bold mr-3 text-danger" style="letter-spacing: 1px;">
                                <i class="fas fa-exclamation-circle"></i>
                                緊急連絡・ お知らせ
                            </div>
                            @can('manage_auth')
                                <button type="button" class="btn bg-gradient-dark mr-2" data-toggle="modal"
                                    onclick='getDetail("/emergency-announcement/store")' style="white-space: nowrap;">
                                    緊急連絡登録
                                </button>
                                <button type="button" class="btn bg-gradient-dark" data-toggle="modal"
                                    onclick='getDetail("/announcement/store")' style="white-space: nowrap;">
                                    お知らせ登録
                                </button>
                            @endcan
                        </div>

                        {{-- 緊急連絡 --}}
                        <div id="dashboard-emergency-list" class="category" data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.EMERGENCY') }}">
                            @foreach ($emergency_data as $key => $data)
                                <div class="card anouncement" data-id="{{ $data->id }}" data-delete-title="{{ $emergency_date[$key]['ins_date'] ?? '' }}  {{ $data->message }}">
                                    <div class="card-header d-flex px-3 pr-1">
                                        <div class="w-100 p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    <div class="px-1 text-white bg-danger mb-1 text-center" style="font-size: 0.75rem;">
                                                        緊急連絡
                                                    </div>
                                                    <span class="date">{{ $emergency_date[$key]['ins_date'] ?? '' }}</span>
                                                </div>
                                                <div class="text flex-grow-1" style="max-height: 300px; min-height: 100%; overflow-y: scroll; font-size: 0.9rem; word-break: break-all;">
                                                    {!! $data->message !!}
                                                </div>
                                            </div>
                                        </div>
                                        @can('manage_auth')
                                            <div class="p-0 pl-2 card-tools d-flex flex-nowrap align-items-start" style="width: 190px;">
                                                <button type="button" class="btn btn-dark btn-sm btn-edit mr-1"
                                                style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                value="{{ $data->id }}" data-toggle="modal" onclick='getDetail("/emergency-announcement/{{ $data->id }}")'>
                                                    編集
                                                </button>
                                                <button type="button" class="btn btn-primary btn-sm btn-edit notify-btn mr-1"
                                                style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                value="{{ $data->id }}">
                                                    通知
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm action-btn delete-btn"
                                                style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                value="{{ $data->id }}">
                                                    削除
                                                </button>
                                            </div>
                                        @endcan
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- お知らせ --}}
                        <div id="dashboard-announcement-list" class="category" data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.ANNOUNCEMENT') }}">
                            @foreach ($announcement_data as $key => $data)
                                <div id="announcement-{{ $data->id }}" class="card collapsed-card anouncement" data-id="{{ $data->id }}" data-delete-title="{{ $announce_date[$key]['ins_date'] ?? '' }} {{ $data->title }}">
                                    <div class="card-header d-flex align-items-center px-3 pr-1">
                                        <div class="w-100 p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    <span class="date">{{ $announce_date[$key]['ins_date'] ?? '' }}</span>
                                                </div>
                                                <div class="announcement-title" style="font-size: 0.9rem; word-break: break-all;">
                                                    {!! $data->title !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pl-2 card-tools d-flex flex-nowrap align-items-start" @can('manage_auth') style="width: 250px;" @endcan>
                                            @can('manage_auth')
                                                <button type="button" class="btn btn-dark btn-sm btn-edit mr-1"
                                                    style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                    value="{{ $data->id }}" data-toggle="modal"
                                                    onclick='getDetail("/announcement/{{ $data->id }}")'>
                                                    編集
                                                </button>

                                                <button type="button"
                                                    class="btn btn-primary btn-sm btn-edit notify-btn mr-1"
                                                    style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                    value="{{ $data->id }}">
                                                    通知
                                                </button>

                                                <button type="button"
                                                    class="btn btn-danger btn-sm action-btn delete-btn"
                                                    style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                    value="{{ $data->id }}">
                                                    削除
                                                </button>
                                            @endcan
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-la fa-plus">
                                                </i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="text" style="font-size: 0.9rem; word-break: break-all;">
                                            {!! $data->message !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            {{-- 登録がなかった場合 --}}
                            @if( $emergency_data->isEmpty() && $announcement_data->isEmpty() )
                                <div class="anouncement-none p-4 text-center">
                                    登録がありません
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- 管理者通知 (お客様側で利用) --}}
                    <div class="col-12 col-xl-6 pl-xl-3">
                        <div class="d-flex align-items-center mb-4">
                            <div class="font-weight-bold mr-3" style="color: #008CFF; letter-spacing: 1px;">
                                <i class="fas fa-user-cog"></i>
                                管理者通知
                            </div>
                            <button type="button" class="btn bg-gradient-dark" data-toggle="modal"
                                onclick='getDetail("/client-announcement/store")'>
                                管理者通知登録
                            </button>
                        </div>
                        <div id="dashboard-client-list" class="category" data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.CLIENT') }}">
                            @forelse ($client_data as $key => $data)
                                <div class="card anouncement" data-id="{{ $data->id }}" data-delete-title="{{ $client_date[$key]['ins_date'] ?? '' }} {{ $data->message }}">
                                    <div class="card-header d-flex px-3">
                                        <div class="w-100 p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    <span class="date">{{ $client_date[$key]['ins_date'] ?? '' }}</span>
                                                </div>
                                                <div class="text flex-grow-1" style="max-height: 300px; min-height: 100%; overflow-y: scroll; font-size: 0.9rem; word-break: break-all;">
                                                    {!! $data->message !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="p-0 pl-2 card-tools d-flex flex-nowrap align-items-start" style="width: 120px;">
                                            <button type="button" class="btn btn-dark btn-sm btn-edit mr-1"
                                            style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                            value="{{ $data->id }}" data-toggle="modal" onclick='getDetail("/client-announcement/{{ $data->id }}")'>
                                                編集
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm action-btn delete-btn"
                                            style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                            value="{{ $data->id }}">
                                                削除
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="client-anouncement-none p-4 text-center">
                                    登録がありません
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/tooltip.js') }}"></script>
    <script src="https://adminlte.io/themes/v3/plugins/flot/jquery.flot.js"></script>
    <script src="https://adminlte.io/themes/v3/plugins/flot/plugins/jquery.flot.resize.js"></script>
    {{-- jqueryUI「flot」で作られた集計グラフのカスタマイズ用 --}}
    <script src="{{ asset('js/flot_customize.js') }}"></script>

    <script>
        const to_date = "{{ date('Y/m/d') }}";
        $(function() {
            // エラーメッセージ表示
            @if (count($errors) > 0)
                @foreach (array_unique($errors->all()) as $error)
                    toastr.error('{{ $error }}');
                @endforeach
            @endif
            // 成功メッセージ表示
            @if (session('message'))
                toastr.success('{{ session('message') }}');
            @endif

            // 各キャリアの着弾成功率のグラフを表示する処理（LineChart）
            // 各キャリアのグラフデータ格納配列を定義
            let carrier_data_check = {
                docomo: [],
                au: [],
                softbank: [],
                'i.softbank': [],
                icloud: [],
                gmail: [],
                yahoo: [],
                other: []
            };

            let carrier_data_opt = {
                docomo: [],
                au: [],
                softbank: [],
                'i.softbank': [],
                icloud: [],
                gmail: [],
                yahoo: [],
                other: []
            };

            // 検索条件が「日別」の場合
            let result_total_data = @json($result_total_data);

            $.each(result_total_data, function(date, data) {
                @foreach (config('const.CARRIER_LIST') as $carrier)
                    carrier_data_check['{{ $carrier }}'].push([new Date(date).getTime() / 1000,
                        data['{{ $carrier }}']['send_success_rate'].toFixed(1)
                    ]);
                @endforeach
            });

            // 各キャリアのグラフデータを取得
            @for ($day = $start_of_heading; $day <= $end_of_heading; $day++)
                @foreach (config('const.CARRIER_LIST') as $carrier)
                    carrier_data_opt['{{ $carrier }}'].push([{{ $day }},
                        {{ $aggregate_data[$day][$carrier] ?? 0 }}
                    ]);
                @endforeach
            @endfor

            // 各キャリアの表示するグラフデータを格納
            let docomo_data_check = {
                data: carrier_data_check['docomo'],
                color: '{{ config('const.CARRIER_COLOR_LIST.docomo') }}',
                lavel: "docomo"
            }
            let au_data_check = {
                data: carrier_data_check['au'],
                color: '{{ config('const.CARRIER_COLOR_LIST.au') }}',
                lavel: "au"
            }
            let softbank_data_check = {
                data: carrier_data_check['softbank'],
                color: '{{ config('const.CARRIER_COLOR_LIST.softbank') }}',
                lavel: "softbank"
            }
            let i_softbank_data_check = {
                data: carrier_data_check['i.softbank'],
                color: '{{ config('const.CARRIER_COLOR_LIST.i_softbank') }}',
                lavel: "i.softbank"
            }
            let icloud_data_check = {
                data: carrier_data_check['icloud'],
                color: '{{ config('const.CARRIER_COLOR_LIST.icloud') }}',
                lavel: "icloud"
            }
            let gmail_data_check = {
                data: carrier_data_check['gmail'],
                color: '{{ config('const.CARRIER_COLOR_LIST.gmail') }}',
                lavel: "gmail"
            }
            let yahoo_data_check = {
                data: carrier_data_check['yahoo'],
                color: '{{ config('const.CARRIER_COLOR_LIST.yahoo') }}',
                lavel: "yahoo"
            }
            let other_data_check = {
                data: carrier_data_check['other'],
                color: '{{ config('const.CARRIER_COLOR_LIST.other') }}',
                lavel: "other"
            }

            // 各キャリアの表示するグラフデータを格納
            let docomo_data_opt = {
                data: carrier_data_opt['docomo'],
                color: '{{ config('const.CARRIER_COLOR_LIST.docomo') }}',
                lavel: "docomo"
            }
            let au_data_opt = {
                data: carrier_data_opt['au'],
                color: '{{ config('const.CARRIER_COLOR_LIST.au') }}',
                lavel: "au"
            }
            let softbank_data_opt = {
                data: carrier_data_opt['softbank'],
                color: '{{ config('const.CARRIER_COLOR_LIST.softbank') }}',
                lavel: "softbank"
            }
            let i_softbank_data_opt = {
                data: carrier_data_opt['i.softbank'],
                color: '{{ config('const.CARRIER_COLOR_LIST.i_softbank') }}',
                lavel: "i.softbank"
            }
            let icloud_data_opt = {
                data: carrier_data_opt['icloud'],
                color: '{{ config('const.CARRIER_COLOR_LIST.icloud') }}',
                lavel: "icloud"
            }
            let gmail_data_opt = {
                data: carrier_data_opt['gmail'],
                color: '{{ config('const.CARRIER_COLOR_LIST.gmail') }}',
                lavel: "gmail"
            }
            let yahoo_data_opt = {
                data: carrier_data_opt['yahoo'],
                color: '{{ config('const.CARRIER_COLOR_LIST.yahoo') }}',
                lavel: "yahoo"
            }
            let other_data_opt = {
                data: carrier_data_opt['other'],
                color: '{{ config('const.CARRIER_COLOR_LIST.other') }}',
                lavel: "other"
            }

            let datasets_check = {
                "docomo": docomo_data_check,
                "au": au_data_check,
                "softbank": softbank_data_check,
                "i.softbank": i_softbank_data_check,
                "icloud": icloud_data_check,
                "gmail": gmail_data_check,
                "yahoo": yahoo_data_check,
                "other": other_data_check
            }

            // グラフデータをオブジェクトに格納 関数内で使用
            let datasets_opt = {
                "docomo": docomo_data_opt,
                "au": au_data_opt,
                "softbank": softbank_data_opt,
                "i.softbank": i_softbank_data_opt,
                "icloud": icloud_data_opt,
                "gmail": gmail_data_opt,
                "yahoo": yahoo_data_opt,
                "other": other_data_opt
            };

            // 顧客コード
            const client_code = "{{ $client_code }}";
            // ログインユーザーid
            const user_id = "{{ Auth::user()->id }}";
            // キャリアリスト
            const carriers = @json(config('const.CARRIER_LIST'));
            const carrierCount = carriers.length; // キャリア数 ローカルストレージの管理と比較用

            // ローカルストレージから選択したキャリアを取得
            let storage_check = JSON.parse(localStorage.getItem('dashboard_check')) || {};
            let storage_opt = JSON.parse(localStorage.getItem('dashboard_opt')) || {};

            // check+
            if (storage_check[user_id] && storage_check[user_id][client_code] && Object.keys(storage_check[user_id][client_code]).length === carrierCount) {
                // ローカルストレージに保存されているチェックボックス復元
                $.each(storage_check[user_id][client_code], function(index, value) {
                    // i.softbankの場合、ドットをエスケープする
                    if (index === 'i.softbank') {
                        index = 'i\\.softbank';
                    }
                    $(`#check_${index}`).prop('checked', value);
                });
            } else {
                // ローカルストレージに保存されていない場合、全キャリア表示
                $('#line-chart-check input[type="checkbox"]').prop('checked', true);
            }
            // アクセス時チェック状態のグラフ表示
            if ($('#line-chart-check').length) {
                // グラフが存在している場合は再描画
                redrawGraph(datasets_check, 'line-chart-check');
                // アクセス時にもローカルストレージに保存
                updateGraphAndStorage(storage_check, datasets_check, user_id, client_code, 'line-chart-check');
            }

            // opt+
            if (storage_opt[user_id] && storage_opt[user_id][client_code] && Object.keys(storage_opt[user_id][client_code]).length === carrierCount) {
                // ローカルストレージに保存されているチェックボックス復元
                $.each(storage_opt[user_id][client_code], function(index, value) {
                    // i.softbankの場合、ドットをエスケープする
                    if (index === 'i.softbank') {
                        index = 'i\\.softbank';
                    }
                    $(`#opt_${index}`).prop('checked', value);
                });
            } else {
                // ローカルストレージに保存されていない場合、全キャリア表示
                $('#line-chart-opt input[type="checkbox"]').prop('checked', true);
            }
            // アクセス時チェック状態のグラフ表示
            if ($('#line-chart-opt').length) {
                // グラフが存在している場合は再描画
                redrawGraph(datasets_opt, 'line-chart-opt');
                // アクセス時にもローカルストレージに保存
                updateGraphAndStorage(storage_opt, datasets_opt, user_id, client_code, 'line-chart-opt');
            }

            // チェックボックスの変更時にグラフを再生成 & ローカルストレージに選択したキャリアを保存
            $("#line-chart-check input[type='checkbox']").change(function() {
                updateGraphAndStorage(storage_check, datasets_check, user_id, client_code,
                    'line-chart-check');
            });

            // チェックボックスの変更時にグラフを再生成 & ローカルストレージに選択したキャリアを保存
            $("#line-chart-opt input[type='checkbox']").change(function() {
                updateGraphAndStorage(storage_opt, datasets_opt, user_id, client_code, 'line-chart-opt');
            });

            // 閉じるボタンを押した際の処理
            $('#line-chart-check .btn.btn-tool').click(function() {
                // アニメーションを待ってからグラフを再生成
                setTimeout(function() {
                    updateGraphAndStorage(storage_check, datasets_check, user_id, client_code,
                        'line-chart-check');
                }, 100);
            });

            // 閉じるボタンを押した際の処理
            $('#line-chart-opt .btn.btn-tool').click(function() {
                // アニメーションを待ってからグラフを再生成
                setTimeout(function() {
                    updateGraphAndStorage(storage_opt, datasets_opt, user_id, client_code,
                        'line-chart-opt');
                }, 100);
            });

            // カードの開閉状態をローカルストレージに保存
            let dashboard_card = JSON.parse(localStorage.getItem('dashboard_card')) || {};
            // 取得
            $('.card').each(function() {
                dashboard_card[user_id] = dashboard_card[user_id] || {};
                dashboard_card[user_id][client_code] = dashboard_card[user_id][client_code] || {};
                let card_id = $(this).attr('id'); // カードのIDを取得
                let collapse = dashboard_card[user_id][client_code][card_id]; // ローカルストレージから状態を取得

                if (collapse === 'closed') {
                    $(this).addClass('collapsed-card'); // カードを折りたたむ
                    $(this).find('button[data-card-widget="collapse"]').find('i').first().removeClass(
                        'fa-minus').addClass('fa-plus');
                } else if (collapse === 'open') {
                    $(this).removeClass('collapsed-card'); // カードを開く
                    $(this).find('button[data-card-widget="collapse"]').find('i').first().removeClass(
                        'fa-plus').addClass('fa-minus');
                }
            });
            // 保存
            $('.btn-tool').on('click', function() {
                let card_id = $(this).closest('.card').attr('id'); // カードのIDを取得
                let collapse = $(this).closest('.card').hasClass( // カードが折りたたまれているかの状態を取得
                    'collapsed-card');
                dashboard_card[user_id][client_code][card_id] = collapse ? 'open' : 'closed'; // 状態を保存
                localStorage.setItem('dashboard_card', JSON.stringify(dashboard_card)); // ローカルストレージに保存
            });

            // actionボタンクリック時の処理
            $('#modalTarget,.category').on('click', 'button', function() {
                let id = $(this).val();
                let category_id = $(this).closest('.category').data('category-id');
                let action = '';
                let category_name = '';
                let data = {};
                let message = '';
                let title = '';

                // ボタンのクラスによって処理を分岐
                if ($(this).hasClass('update-btn')) {
                    action = 'update';
                } else if ($(this).hasClass('delete-btn')) {
                    action = 'delete';

                    // 削除確認
                    if (!confirm('下記を削除します。よろしいでしょうか？\n\n' + $(this).closest('.anouncement').attr('data-delete-title'))) {
                        return;
                    }
                } else if ($(this).hasClass('store-btn')) {
                    action = 'store';
                } else {
                    return;
                }

                // カテゴリーによって処理を分岐
                switch (category_id) {
                    // 緊急連絡
                    case {{ config('const.dashboard.ANNOUNCE_TYPE.EMERGENCY') }}:
                        message = $('textarea[name="emergency_message"]').val();
                        if (message) {
                            message = message.replace(/<script\b[^>]*>(.*?)<\/script>/gi, '');
                            data.emergency_message = message;
                        }
                        category_name = 'emergency-announcement';
                        break;

                        // 管理者通知
                    case {{ config('const.dashboard.ANNOUNCE_TYPE.CLIENT') }}:
                        message = $('textarea[name="client_message"]').val();
                        if (message) {
                            message = message.replace(/<script\b[^>]*>(.*?)<\/script>/gi, '');
                            data.client_message = message;
                        }
                        category_name = 'client-announcement';
                        break;

                        // お知らせ
                    case {{ config('const.dashboard.ANNOUNCE_TYPE.ANNOUNCEMENT') }}:
                        title = $('input[name="announcement_title"]').val();
                        message = $('textarea[name="announcement_message"]').val();
                        if (title) {
                            title = title.replace(/<script\b[^>]*>(.*?)<\/script>/gi, '');
                            data.announcement_title = title;
                        }
                        if (message) {
                            message = message.replace(/<script\b[^>]*>(.*?)<\/script>/gi, '');
                            data.announcement_message = message;
                        }
                        category_name = 'announcement';
                        break;

                    default:
                        toastr.error('操作に失敗しました。');
                        break;
                }
                // 非同期の登録/更新/削除処理
                handleCategoryAction(action, id, category_id, category_name, data);
            });

            @can('manage_auth')
                // 通知選択用定数 {1:'emergency',3:'announcement'} をJSに渡す
                const announceTypeMap = @json(config('const.notification_select.ANNOUNCE_TYPE'));

                $(document).on('click', '.notify-btn', function (e) {
                    e.stopPropagation();
                    const id = $(this).val();
                    const category_id = $(this).closest('.category').data('category-id');
                    const category = announceTypeMap[category_id];

                    if (category) {
                        window.location.href = `/notification_select/${category}/${id}`;
                    } else {
                        toastr.error('カテゴリ判定に失敗しました。');
                    }
                });
            @endcan
        });

        // グラフ生成関数
        function createLineChart(data, place) {
            let options = {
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
            };

            if (place === 'line-chart-check') {
                let now = @json($now);
                let week_ago = @json($week_ago);
                options.yaxes = [{
                    show: true,
                    min: 0,
                }];

                options.xaxes = [{
                    show: true,
                    mode: 'time',
                    timeformat: "%Y/%m/%d",
                    minTickSize: [1, 'day'],
                    min: new Date(week_ago).getTime() / 1000,
                    max: new Date(now).getTime() / 1000
                }];
            } else {
                options.yaxes = [{
                    show: true,
                    min: 0,
                    minTickSize: 1, // 1刻みで目盛りを表示
                    tickFormatter: function(val, axis) {
                        return val.toLocaleString(); // 数値をカンマ区切りの文字列に変換
                    }
                }];

                options.xaxes = [{
                    show: true,
                    min: 1,
                    max: {{ $end_of_heading }}
                }];
            }

            $.plot('#show-' + place, data, options);

            // Y軸の数値の表示位置調整
            slideFlotYaxis(place);
        }

        // チェック状態のグラフ表示 & ローカルストレージに選択したキャリアを保存
        function updateGraphAndStorage(storage_data, datasets, user_id, client_code, place) {
            let select_data = [];
            // 初期化
            storage_data[user_id] = storage_data[user_id] || {};
            storage_data[user_id][client_code] = {};

            // すべてのキャリアの状態を保存（チェックあり/なし両方）
            $('#' + place + ' input[type="checkbox"]').each(function() {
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
            if (place === 'line-chart-check') {
                localStorage.setItem('dashboard_check', JSON.stringify(storage_data));
            } else {
                localStorage.setItem('dashboard_opt', JSON.stringify(storage_data));
            }
            // グラフ生成
            createLineChart(select_data, place);
        }

        // チェック状態のグラフ表示
        function redrawGraph(datasets, place) {
            let select_data = [];
            // チェック済みのキャリア分ループ
            $('#' + place + ' input[type="checkbox"]:checked').each(function() {
                // チェック済みのキャリアをグラフ表示する配列に追加
                select_data.push(datasets[$(this).val()]);
            });
            // グラフ生成
            createLineChart(select_data, place);
        }

        // 各cardの更新または削除処理
        function handleCategoryAction(action, id, category_id, category_name, data) {
            // urlを生成
            let url = '/' + category_name + '/' + action;
            let method = 'post';
            if (action !== 'store') {
                url += '/' + id;
            }

            // methodを生成
            if (action === 'update') {
                method = 'patch';
            } else if (action === 'delete') {
                method = 'delete';
            }

            $.ajax({
                url: url,
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: JSON.stringify(data)

            }).done(function(response) {
                // 成功のトースト表示
                let alert = response.message ? response.message : '成功しました。';
                toastr.success(alert);

                if (action === 'delete') {
                    // 削除したデータを画面から削除
                    $('.category[data-category-id="' + category_id + '"] div[data-id="' + id + '"]')
                        .remove();
                    closeModal();
                } else {
                    let update_element = $('.category[data-category-id="' + category_id + '"] div[data-id="' + id + '"]');
                    let store_element = $('.category[data-category-id="' + category_id + '"]');
                    let element = '';

                    if (category_name === 'emergency-announcement') {
                        if (action === 'store') {
                            // 緊急連絡を登録
                            element = `
                                <div class="card anouncement" data-id="${response.id}" data-delete-title="${to_date} ${data.emergency_message}">
                                    <div class="card-header d-flex px-3 pr-1">
                                        <div class="w-100 p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    <div class="px-1 text-white bg-danger mb-1 text-center" style="font-size: 0.75rem;">
                                                        緊急連絡
                                                    </div>
                                                    <span class="date">${to_date}</span>
                                                </div>
                                                <div class="text flex-grow-1" style="max-height: 300px; min-height: 100%; overflow-y: scroll; font-size: 0.9rem; word-break: break-all;">
                            ` +
                                                    (`${data.emergency_message}`).replace(/\n/g, '<br>') +
                            `
                                                </div>
                                            </div>
                                        </div>
                                        @can('manage_auth')
                                            <div class="p-0 pl-2 card-tools d-flex flex-nowrap align-items-start" style="width: 190px;">
                                                <button type="button" class="btn btn-dark btn-sm btn-edit mr-1"
                                                style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                value="${response.id}" data-toggle="modal" onclick='getDetail("/emergency-announcement/${response.id}")'>
                                                    編集
                                                </button>
                                                <button type="button" class="btn btn-primary btn-sm btn-edit notify-btn mr-1"
                                                style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                value="${response.id}">
                                                    通知
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm action-btn delete-btn"
                                                style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                value="${response.id}">
                                                    削除
                                                </button>
                                            </div>
                                        @endcan
                                    </div>
                                </div>
                            `;
                            store_element.prepend(element);
                            // 0件時のメッセージ削除
                            $('.anouncement-none').remove();
                        } else if (action === 'update') {
                            // 緊急連絡を更新
                            let data_date = update_element.find('.date').text();
                            update_element.attr('data-delete-title', data_date + ' ' + data.emergency_message);
                            update_element.find('.text').html(data.emergency_message.replace(/\n/g, '<br>'));
                        }

                    } else if (category_name === 'announcement') {
                        if (action === 'store') {
                            // お知らせを登録
                            element = `
                                <div id="announcement-${response.id}" class="card collapsed-card anouncement" data-id="${response.id}" data-delete-title="${to_date} ${data.announcement_title}">
                                    <div class="card-header d-flex align-items-center px-3 pr-1">
                                        <div class="w-100 p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    <span class="date">${to_date}</span>
                                                </div>
                                                <div class="announcement-title" style="font-size: 0.9rem; word-break: break-all;">
                            ` +
                                                    (`${data.announcement_title}`).replace(/\n/g, '<br>') +
                            `
                                                </div>
                                            </div>
                                        </div>
                                        <div class="p-0 pl-2 card-tools d-flex flex-nowrap align-items-start" @can('manage_auth') style="width: 250px;" @endcan>
                                            @can('manage_auth')
                                                <button type="button" class="btn btn-dark btn-sm btn-edit mr-1"
                                                style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                value="${response.id}" data-toggle="modal" onclick='getDetail("/announcement/${response.id}")'>
                                                    編集
                                                </button>
                                                <button type="button" class="btn btn-primary btn-sm btn-edit notify-btn mr-1"
                                                style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                value="${response.id}">
                                                    通知
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm action-btn delete-btn"
                                                style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                value="${response.id}">
                                                    削除
                                                </button>
                                            @endcan
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-la fa-plus">
                                                </i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="text" style="font-size: 0.9rem; word-break: break-all;">
                            ` +
                                            (`${data.announcement_message}`).replace(/\n/g, '<br>') +
                            `
                                        </div>
                                    </div>
                                </div>
                            `;
                            store_element.prepend(element);
                            // 0件時のメッセージ削除
                            $('.anouncement-none').remove();
                        } else if (action === 'update') {
                            // お知らせを更新
                            let data_date = update_element.find('.date').text();
                            update_element.attr('data-delete-title', data_date + ' ' + data.announcement_title);
                            update_element.find('.announcement-title').html(data.announcement_title.replace(/\n/g,'<br>'));
                            update_element.find('.text').html(data.announcement_message.replace(/\n/g, '<br>'));
                        }

                    } else if (category_name === 'client-announcement') {
                        if (action === 'store') {
                            // 管理者通知を登録
                            element = `
                                <div class="card anouncement" data-id="${response.id}" data-delete-title="${to_date} ${data.client_message}">
                                    <div class="card-header d-flex px-3">
                                        <div class="w-100 p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    <span class="date">${to_date}</span>
                                                </div>
                                                <div class="text flex-grow-1" style="max-height: 300px; min-height: 100%; overflow-y: scroll; font-size: 0.9rem; word-break: break-all;">
                            ` +
                                                    (`${data.client_message}`).replace(/\n/g, '<br>') +
                            `
                                                </div>
                                            </div>
                                        </div>
                                        <div class="p-0 pl-2 card-tools d-flex flex-nowrap align-items-start" style="width: 120px;">
                                            <button type="button" class="btn btn-dark btn-sm btn-edit mr-1"
                                            style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                            value="${response.id}" data-toggle="modal" onclick='getDetail("/client-announcement/${response.id}")'>
                                                編集
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm action-btn delete-btn"
                                            style="height: 30px; width: 50px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                            value="${response.id}">
                                                削除
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                            store_element.prepend(element);
                            // 0件時のメッセージ削除
                            $('.client-anouncement-none').remove();
                        } else if (action === 'update') {
                            // 管理者通知を更新
                            let data_date = update_element.find('.date').text();
                            update_element.attr('data-delete-title', data_date + ' ' + data.client_message);
                            update_element.find('.text').html(data.client_message.replace(/\n/g, '<br>'));
                        }
                    }
                    closeModal();

                }
            }).fail(function(jqXHR, textStatus, errorThrown) {
                // modalにエラーメッセージを表示
                let obj = jqXHR.responseJSON;
                $.each(obj.errors, function(key, value) {
                    toastr.error(value);
                });
            });
        }
    </script>
@stop
