@extends('adminlte::page')

@section('title', 'ダッシュボード')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    <div class="container mx-0 px-0 pt-3 alert-text">
        {{-- エラー --}}
        @if (count($errors) > 0)
            <div class="alert alert-danger" role="alert">
                @foreach (array_unique($errors->all()) as $error)
                    <strong>{{ $error }}</strong><br>
                @endforeach
            </div>
        @endif
        {{-- 成功 --}}
    </div>

    <div class="container col-12 mx-0 px-0">
        {{-- 管理コード（クライアントコード） --}}
        <div id="dashboard-client-code" class="card">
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

            <div class="card-body">
                <div class="col-4">
                    {{-- クライアントコードのプルダウン --}}
                    {{ Form::select('client_code', $client_code_data_sel, $client_code, ['class' => 'form-control ', 'id' => 'client_code']) }}
                </div>
            </div>
        </div>


        <div class="row">
            @can('usage_check')
                {{-- CHECK+利用時表示 --}}
                <div class="col-12 col-xl-6">
                    <div class="card" id="line-chart-check">
                        <div class="card-header">
                            <div class="card-title">
                                <i class="far fa-chart-bar mr-1">
                                </i>
                                CHECK+：着弾率
                            </div>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool my-0" data-card-widget="collapse">
                                    <i class="fas fa-la fa-minus">
                                    </i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                @foreach (config('const.CARRIER_LIST') as $name)
                                    <div class="form-check-inline custom-switch">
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
                        <div class="card" id="line-chart-opt">
                            <div class="card-header">
                                <div class="card-title">
                                    <i class="far fa-chart-bar mr-1">
                                    </i>
                                    OPT+：デイリー送信数
                                </div>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool my-0" data-card-widget="collapse">
                                        <i class="fas fa-la fa-minus">
                                        </i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="form-group">
                                    @foreach (config('const.CARRIER_LIST') as $name)
                                        <div class="form-check-inline custom-switch">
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
                    <i class="fas fa-bell mr-1"></i>
                    連絡事項・通知
                </div>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool my-0" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus">
                        </i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- 緊急連絡・ お知らせ --}}
                    <div class="col-12 col-xl-6 mb-4 mb-xl-0 pr-xl-3">
                        <div class="d-flex align-items-center mb-4"> 
                            <div class="font-weight-bold mr-3 text-danger" style="letter-spacing: 1px;">
                                <i class="fas fa-exclamation-circle"></i>
                                緊急連絡・ お知らせ
                            </div>
                            @can('manage_auth')
                                <button type="button" class="btn bg-gradient-dark mr-2" data-toggle="modal"
                                    onclick='getDetail("/emergency-announcement/store")'>
                                    緊急連絡登録
                                </button>
                                <button type="button" class="btn bg-gradient-dark" data-toggle="modal"
                                    onclick='getDetail("/announcement/store")'>
                                    お知らせ登録
                                </button>
                            @endcan
                        </div>

                        @php( $col_class = 'col-12' )
                        @can('manage_auth')
                            @php( $col_class = 'col-10' )
                        @endcan

                        {{-- 緊急連絡 --}}
                        <div id="dashboard-emergency-list" class="category" data-category-id="{{ config('const.dashboard.ANNOUNCE_TYPE.EMERGENCY') }}">
                            @foreach ($emergency_data as $key => $data)
                                <div class="card anouncement" data-id="{{ $data->id }}" data-delete-title="{{ $emergency_date[$key]['ins_date'] ?? '' }}  {{ $data->message }}">
                                    <div class="card-header d-flex px-3 pr-1">
                                        <div class="{{ $col_class }} p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    <div class="px-1 text-white bg-danger mb-1 text-center" style="font-size: 0.75rem;">
                                                        緊急連絡
                                                    </div>
                                                    {{ $emergency_date[$key]['ins_date'] ?? '' }}
                                                </div>
                                                <div class="text flex-grow-1" style="max-height: 300px; min-height: 100%; overflow-y: scroll; font-size: 0.9rem; word-break: break-all;">
                                                    {!! $data->message !!}
                                                </div>
                                            </div>
                                        </div>
                                        @can('manage_auth')
                                            <div class="col flex-fill p-0 pr-0 pl-2 card-tools">
                                                <button type="button" class="btn btn-dark my-1 btn-sm btn-edit" value="{{ $data->id }}" data-toggle="modal" onclick='getDetail("/emergency-announcement/{{ $data->id }}")'>
                                                    編集
                                                </button>
                                                <button type="button" class="btn btn-danger my-1 btn-sm action-btn delete-btn" value="{{ $data->id }}">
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
                                    <div class="card-header d-flex px-3 pr-1">
                                        <div class="{{ $col_class }} p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    {{ $announce_date[$key]['ins_date'] ?? '' }}
                                                </div>
                                                <div class="announcement-title" style="font-size: 0.9rem; word-break: break-all;">
                                                    {!! $data->title !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col flex-fill p-0 pr-0 pl-2 card-tools">
                                            @can('manage_auth')
                                                <button type="button" class="btn btn-dark my-1 btn-sm btn-edit" value="{{ $data->id }}" data-toggle="modal" onclick='getDetail("/announcement/{{ $data->id }}")'>
                                                    編集
                                                </button>
                                                <button type="button" class="btn btn-danger my-1 btn-sm action-btn delete-btn" value="{{ $data->id }}">
                                                    削除
                                                </button>
                                            @endcan
                                            <button type="button" class="btn btn-tool my-1 ml-1 p-0" data-card-widget="collapse">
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

                    {{-- 管理者通知 --}}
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
                                        <div class="col-10 p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    {{ $client_date[$key]['ins_date'] ?? '' }}
                                                </div>
                                                <div class="text flex-grow-1" style="max-height: 300px; min-height: 100%; overflow-y: scroll; font-size: 0.9rem; word-break: break-all;">
                                                    {!! $data->message !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col flex-fill p-0 pr-0 card-tools text-right">
                                            <button type="button" class="btn btn-dark my-1 btn-sm btn-edit" value="{{ $data->id }}" data-toggle="modal" onclick='getDetail("/client-announcement/{{ $data->id }}")'>
                                                編集
                                            </button>
                                            <button type="button" class="btn btn-danger my-1 btn-sm action-btn delete-btn" value="{{ $data->id }}">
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
    <script src="https://adminlte.io/themes/v3/plugins/flot/jquery.flot.js"></script>
    <script src="https://adminlte.io/themes/v3/plugins/flot/plugins/jquery.flot.resize.js"></script>
    <script>
        const to_date = "{{ date('Y/m/d') }}";
        $(function() {
            // 顧客コードのselect要素を取得
            var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
            // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
            oClientCodeSelectElement.addEventListener('change', function() {
                var sClientCode = oClientCodeSelectElement.value;
                var sUrl = "/?client_code=" + sClientCode;
                window.location.href = sUrl;
            });

            // 各キャリアの着弾成功率のグラフを表示する処理（LineChart）
            // 各キャリアのグラフデータ格納配列を定義
            let carrier_data_check = {
                docomo: [],
                au: [],
                softbank: [],
                'i.softbank': [],
                gmail: [],
                yahoo: [],
                other: []
            };

            let carrier_data_opt = {
                docomo: [],
                au: [],
                softbank: [],
                'i.softbank': [],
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
                "gmail": gmail_data_opt,
                "yahoo": yahoo_data_opt,
                "other": other_data_opt
            };

            // 顧客コード
            const client_code = oClientCodeSelectElement.value;
            // ログインユーザーid
            const user_id = "{{ Auth::user()->id }}";

            // ローカルストレージから選択したキャリアを取得
            let storage_check = JSON.parse(localStorage.getItem('dashboard_check')) || {};
            let storage_opt = JSON.parse(localStorage.getItem('dashboard_opt')) || {};

            // ローカルストレージにチェック状態があるかどうか
            if (!storage_check[user_id] || !storage_check[user_id][client_code]) {
                // ローカルストレージに保存されていない場合、全キャリア表示
                $('#line-chart-check input[type="checkbox"]').prop('checked', true);
            } else {
                // ローカルストレージに保存されているチェックボックス復元
                $.each(storage_check[user_id][client_code], function(index) {
                    // i.softbankの場合、ドットをエスケープする
                    if (index === 'i.softbank') {
                        index = 'i\\.softbank';
                    }
                    $(`#check_${index}`).prop('checked', true);
                });
            }
            // アクセス時チェック状態のグラフ表示
            if ($('#line-chart-check').length) {
                // グラフが存在している場合は再描画
                redrawGraph(datasets_check, 'line-chart-check');
            }

            // ローカルストレージにチェック状態があるかどうか
            if (!storage_opt[user_id] || !storage_opt[user_id][client_code]) {
                // ローカルストレージに保存されていない場合、全キャリア表示
                $('#line-chart-opt input[type="checkbox"]').prop('checked', true);
            } else {
                // ローカルストレージに保存されているチェックボックス復元
                $.each(storage_opt[user_id][client_code], function(index) {
                    // i.softbankの場合、ドットをエスケープする
                    if (index === 'i.softbank') {
                        index = 'i\\.softbank';
                    }
                    $(`#opt_${index}`).prop('checked', true);
                });
            }
            // アクセス時チェック状態のグラフ表示
            if ($('#line-chart-opt').length) {
                // グラフが存在している場合は再描画
                redrawGraph(datasets_opt, 'line-chart-opt');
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

            $('<div class="tooltip-inner" id="line-chart-tooltip"></div>').css({
                position: 'absolute',
                display: 'none',
                opacity: 0.8
            }).appendTo('body');

            // 時間（日）毎の小さい〇にマウスオーバーした際の処理
            $('#line-chart-check').bind('plothover', function(event, pos, item) {
                if (item) {
                    let x = new Date(item.datapoint[0] * 1000).toLocaleDateString()
                    y = item.datapoint[1].toLocaleString()
                    carrier = item.series.lavel

                    // 小数点第一位が0の数値は整数になっているので、小数点が表示されるように変換
                    if (Number.isInteger(y)) {
                        y = y + ".0";
                    }
                    $('#line-chart-tooltip').html(carrier + ' ' + x + ' ' + y + '%')
                        .css({
                            top: item.pageY,
                            left: item.pageX
                        })
                        .fadeIn(200)
                } else {
                    $('#line-chart-tooltip').hide()
                }
            });

            // 時間（日）毎の小さい〇にマウスオーバーした際の処理
            $('#line-chart-opt').bind('plothover', function(event, pos, item) {
                if (item) {
                    let x = item.datapoint[0]
                    y = item.datapoint[1].toLocaleString()
                    carrier = item.series.lavel
                    sXAxisUnit = "日";

                    $('#line-chart-tooltip').html(carrier + ' ' + x + sXAxisUnit + ' ' + y + '件')
                        .css({
                            top: item.pageY,
                            left: item.pageX
                        })
                        .fadeIn(200)
                } else {
                    $('#line-chart-tooltip').hide()
                }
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


            // modalを閉じる時の処理
            $('.js-modal-close').on('click', function() {
                closeModal();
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
                let modal_flag = false;

                // ボタンのクラスによって処理を分岐
                if ($(this).hasClass('update-btn')) {
                    action = 'update';
                    modal_flag = true;
                } else if ($(this).hasClass('delete-btn')) {
                    action = 'delete';

                    // 削除確認
                    if (!confirm('下記を削除します。よろしいでしょうか？\n\n' + $(this).closest('.anouncement').data('delete-title'))) {
                        return;
                    }
                } else if ($(this).hasClass('store-btn')) {
                    action = 'store';
                    modal_flag = true;
                } else {
                    return;
                }

                // カテゴリーによって処理を分岐
                switch (category_id) {
                    // 緊急連絡
                    case {{ config('const.dashboard.ANNOUNCE_TYPE.EMERGENCY') }}:
                        message = $('textarea[name="emergency_message"]').val();
                        category_name = 'emergency-announcement';
                        data.emergency_message = message;
                        break;

                        // 管理者通知
                    case {{ config('const.dashboard.ANNOUNCE_TYPE.CLIENT') }}:
                        message = $('textarea[name="client_message"]').val();
                        category_name = 'client-announcement';
                        data.client_message = message;
                        break;

                        // お知らせ
                    case {{ config('const.dashboard.ANNOUNCE_TYPE.ANNOUNCEMENT') }}:
                        title = $('input[name="announcement_title"]').val();
                        message = $('textarea[name="announcement_message"]').val();
                        category_name = 'announcement';
                        data.announcement_title = title;
                        data.announcement_message = message;
                        break;

                    default:
                        if (modal_flag) {
                            // モーダル内にエラー表示
                            $('#modalTarget .alert-text').html(
                                '<div class="alert alert-danger"><strong> 操作に失敗しました </strong></div>');
                            break;
                        } else {
                            // モーダル外にエラー表示
                            $('.alert-text').html(
                                '<div class="alert alert-danger"><strong> 操作に失敗しました </strong></div>');
                            break;
                        }
                }
                // 非同期の登録/更新/削除処理
                handleCategoryAction(action, id, category_id, category_name, data);
            });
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
                    max: 100,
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
        }

        // チェック状態のグラフ表示 & ローカルストレージに選択したキャリアを保存
        function updateGraphAndStorage(storage_data, datasets, user_id, client_code, place) {
            let select_data = [];
            // 初期化
            storage_data[user_id] = storage_data[user_id] || {};
            storage_data[user_id][client_code] = {};

            // チェック済みのキャリア分ループ
            $('#' + place + ' input[type="checkbox"]:checked').each(function() {
                // チェック済みのキャリアをグラフ表示する配列に追加
                select_data.push(datasets[$(this).val()]);
                // チェックボックスのIDをキーにして、選択したキャリアを保存
                storage_data[user_id][client_code][$(this).val()] = true;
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
                    let update_element = $('.category[data-category-id="' + category_id + '"] div[data-id="' + id +
                        '"] .text');
                    let store_element = $('.category[data-category-id="' + category_id + '"]');
                    let element = '';

                    if (category_name === 'emergency-announcement') {
                        if (action === 'store') {
                            // 緊急連絡を登録
                            element = `
                                <div class="card anouncement" data-id="${response.id}" data-delete-title="${to_date} ${data.emergency_message}">
                                    <div class="card-header d-flex px-3 pr-1">
                                        @php( $col_class = 'col-12' )
                                        @can('manage_auth')
                                            @php( $col_class = 'col-10' )
                                        @endcan
                                        <div class="{{ $col_class }} p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    <div class="px-1 text-white bg-danger mb-1 text-center" style="font-size: 0.75rem;">
                                                        緊急連絡
                                                    </div>
                                                    ${to_date}
                                                </div>
                                                <div class="text flex-grow-1" style="max-height: 300px; min-height: 100%; overflow-y: scroll; font-size: 0.9rem; word-break: break-all;">
                            ` +
                                                    (`${data.emergency_message}`).replace(/\n/g, '<br>') +
                            `
                                                </div>
                                            </div>
                                        </div>
                                        @can('manage_auth')
                                            <div class="col flex-fill p-0 pr-0 pl-2 card-tools">
                                                <button type="button" class="btn btn-dark my-1 btn-sm btn-edit" value="${response.id}" data-toggle="modal" onclick='getDetail("/emergency-announcement/${response.id}")'>
                                                    編集
                                                </button>
                                                <button type="button" class="btn btn-danger my-1 btn-sm action-btn delete-btn" value="${response.id}">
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
                            update_element.html(data.emergency_message.replace(/\n/g, '<br>'));
                        }

                    } else if (category_name === 'announcement') {
                        if (action === 'store') {
                            // お知らせを登録
                            element = `
                                <div id="announcement-${response.id}" class="card collapsed-card anouncement" data-id="${response.id}" data-delete-title="${to_date} ${data.announcement_title}">
                                    <div class="card-header d-flex px-3 pr-1">
                                        @php( $col_class = 'col-12' )
                                        @can('manage_auth')
                                            @php( $col_class = 'col-10' )
                                        @endcan
                                        <div class="{{ $col_class }} p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    ${to_date}
                                                </div>
                                                <div class="announcement-title" style="font-size: 0.9rem; word-break: break-all;">
                            ` +
                                                    (`${data.announcement_title}`).replace(/\n/g, '<br>') +
                            `
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col flex-fill p-0 pr-0 pl-2 card-tools">
                                            @can('manage_auth')
                                                <button type="button" class="btn btn-dark my-1 btn-sm btn-edit" value="${response.id}" data-toggle="modal" onclick='getDetail("/announcement/${response.id}")'>
                                                    編集
                                                </button>
                                                <button type="button" class="btn btn-danger my-1 btn-sm action-btn delete-btn" value="${response.id}">
                                                    削除
                                                </button>
                                            @endcan
                                            <button type="button" class="btn btn-tool my-1 ml-1 p-0" data-card-widget="collapse">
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
                            update_element = $('.category[data-category-id="' + category_id + '"] div[data-id="' +
                                id + '"]');
                            update_element.find('.announcement-title').html(data.announcement_title.replace(/\n/g,
                                '<br>'));
                            update_element.find('.text').html(data.announcement_message.replace(/\n/g, '<br>'));
                        }

                    } else if (category_name === 'client-announcement') {
                        if (action === 'store') {
                            // 管理者通知を登録
                            element = `
                                <div class="card anouncement" data-id="${response.id}" data-delete-title="${to_date} ${data.client_message}">
                                    <div class="card-header d-flex px-3">
                                        <div class="col-10 p-0 card-title text-dark">
                                            <div class="d-flex h-100">
                                                <div class="pr-3" style="font-size: 0.9rem; color: #9C9C9C;">
                                                    ${to_date}
                                                </div>
                                                <div class="text flex-grow-1" style="max-height: 300px; min-height: 100%; overflow-y: scroll; font-size: 0.9rem; word-break: break-all;">
                            ` +
                                                    (`${data.client_message}`).replace(/\n/g, '<br>') +
                            `
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col flex-fill p-0 pr-0 card-tools text-right">
                                            <button type="button" class="btn btn-dark my-1 btn-sm btn-edit" value="${response.id}" data-toggle="modal" onclick='getDetail("/client-announcement/${response.id}")'>
                                                編集
                                            </button>
                                            <button type="button" class="btn btn-danger my-1 btn-sm action-btn delete-btn" value="${response.id}">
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
                            update_element.html(data.client_message.replace(/\n/g, '<br>'));
                        }
                    }
                    closeModal();

                }
            }).fail(function(jqXHR, textStatus, errorThrown) {
                // modalにエラーメッセージを表示
                let obj = jqXHR.responseJSON;
                if (action === 'delete') {
                    // 削除時のエラーメッセージ
                    $.each(obj.errors, function(key, value) {
                        toastr.error(value);
                    });
                } else {
                    // 登録/更新時のエラーメッセージ
                    $('#modalTarget .alert-text').html('');
                    $.each(obj.errors, function(key, value) {
                        $('#modalTarget .alert-text').prepend(
                            '<div class="alert alert-danger"><strong> ' + value + ' </strong></div>'
                        );
                    });
                }
            });
        }
    </script>
@stop
