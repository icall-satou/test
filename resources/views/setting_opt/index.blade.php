@php
    use App\Libs\CommonStringClass;
@endphp

@extends('adminlte::page')

@section('title', 'OPT+設定')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="container col-12 col-xl-9 mx-0 px-0 pt-3">
        {{ Form::open(['route' => 'setting_opt.index']) }}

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

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    OPT+設定
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-12 col-xl-4 mb-4">
                        {{ Form::label('opt_out_method', 'オプトアウト形式', ['class' => 'd-block col-form-label font-weight-bold text-dark mb-3']) }}
                        @foreach (config('const.setting_opt.OPT_OUT_METHOD') as $key => $value)
                            <label class="d-block radio-button form-check-label mb-3">
                                {{ Form::radio('opt_out_method', $key, old('opt_out_method', $opt_out_method === "$key" ? true : false)) }}
                                {{ $value }}
                                <div class="mt-1 pl-3 text-secondary" style="font-size: 0.8rem;">
                                    @if ($key === config('const.setting_opt.OPT_OUT_METHOD_DOUBLE_ID'))
                                        ユーザーがオプトアウトURLにアクセスし、画面内の配信停止ボタンを押すことで、オプトアウトが完了します。
                                    @else
                                        ユーザーがオプトアウトURLにアクセスした時点で、オプトアウトが完了します。
                                    @endif
                                </div>
                            </label>
                        @endforeach

                        @if (!empty($transfer_flag))
                            <div class="col-form-label font-weight-bold text-dark mb-2">
                                転送用緊急ドメイン設定
                            </div>
                            <div class="form-group m-0 mb-1">
                                <div class="row input-group align-items-center">
                                    <div class="col-12">
                                        @if (isset($sel_domain_list) &&
                                                !empty($sel_domain_list) &&
                                                isset($emergency_domain_list) &&
                                                !empty($emergency_domain_list))
                                            @foreach ($sel_domain_list as $instance => $target_instance_domain_list)
                                                {{-- 緊急ドメインリストの候補はdomain_listのデータをそのまま使用 --}}
                                                <div class="emergency_domain_list_{{ $instance }}">
                                                    {{ Form::select(
                                                        'emergency_domain_' . $instance . '[]',
                                                        $target_instance_domain_list,
                                                        old('emergency_domain_' . $instance . '[]', $emergency_domain_list[$instance]),
                                                        ['class' => 'form-control select2bs4 m-0', 'multiple' => 'multiple', 'data-placeholder' => 'Choose anything'],
                                                    ) }}
                                                </div>
                                            @endforeach
                                        @else
                                            {{ Form::select('emergency_domain[]', [], null, ['class' => 'form-control select2bs4 m-0', 'multiple' => 'multiple', 'data-placeholder' => '緊急ドメインが設定されていません', 'disabled' => 'disabled']) }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-12 col-xl-8 pl-xl-5">
                        @if ($view_sel_ses_instance_list_flag)
                            {{ Form::label('sel_ses_instance', '指定回線', ['class' => 'col-form-label font-weight-bold text-dark mb-3']) }}
                            <div class="form-group m-0 mb-3">
                                <div class="row input-group">
                                    <div class="col-4">
                                        {{ Form::select('sel_ses_instance', $sel_ses_instance_list, old('sel_ses_instance', $select_ses_instance), ['class' => 'form-control sel_ses_instance_list']) }}
                                    </div>
                                </div>
                            </div>
                        @else
                            {{ Form::hidden('sel_ses_instance', $select_ses_instance) }}
                        @endif

                        <div class="col-form-label font-weight-bold text-dark mb-2">
                            FROMドメイン設定
                        </div>
                        <div class="form-group m-0 mb-3 border border-top-0 border-left-0 border-right-0"
                            style="border-color: #c5c5c5;">
                            <div class="row input-group">
                                <div class="col-2">
                                    <div class="col-form-label font-weight-normal" style="color: #c5c5c5;">
                                        キャリア
                                    </div>
                                </div>
                                <div class="col-10">
                                    <div class="col-form-label font-weight-normal" style="color: #c5c5c5;">
                                        FROMドメイン
                                    </div>
                                </div>
                            </div>
                        </div>
                        @foreach (config('const.CARRIER_LIST') as $key => $carrier)
                            <div class="form-group m-0 mb-1">
                                <div class="row input-group align-items-center">
                                    <div class="col-2">
                                        <div class="col-form-label font-weight-normal">
                                            {{ $carrier }}
                                        </div>
                                    </div>
                                    <div class="col-10">
                                        @if (isset($sel_domain_list) && !empty($sel_domain_list))
                                            @foreach ($sel_domain_list as $instance => $target_instance_domain_list)
                                                <div class="sel_domain_list_{{ $instance }}">
                                                    {{ Form::select('sel_domain_list_' . $instance . $carrier . '[]', $target_instance_domain_list, $opt_setting_domain_each_carrier[$instance][$carrier], ['class' => 'form-control select2bs4 m-0', 'multiple' => 'multiple', 'data-placeholder' => 'Choose anything']) }}
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="sel_domain_list_empty">
                                                {{ Form::select('sel_domain_list_empty' . $carrier . '[]', [], null, ['class' => 'form-control select2bs4 m-0', 'multiple' => 'multiple', 'data-placeholder' => 'ドメインが設定されていません', 'disabled' => 'disabled']) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="text-center">
                    @if (auth()->user()->can('auth_additional_update', ['OPT', str_replace('.index', '', Route::currentRouteName())]) &&
                            !session()->has('fatal_error'))
                        {{-- 顧客の権限が追加/更新権限以上の時、かつfatalエラーでない時 --}}
                        {{ Form::submit('設定', ['class' => 'btn bg-gradient-info col-3']) }}
                    @else
                        {{ Form::button('設定', ['class' => 'btn bg-gradient-info col-3', 'disabled']) }}
                    @endif
                </div>
            </div>
        </div>

        {{ Form::close() }}
    </div>
@stop

@section('css')
    {{-- select2用css  --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css">

    <style>
        /* キャリア項目の幅設定 */
        .carrier-column {
            width: 100px;
        }

        /* 画面アクセス時、全体を非表示に設定（JavaScript読込み後に表示） */
        body {
            display: none;
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script>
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

            var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
            // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
            oClientCodeSelectElement.addEventListener('change', function() {
                var sClientCode = oClientCodeSelectElement.value;
                var sUrl = "/setting_opt/" + sClientCode;
                window.location.href = sUrl;
            });

            // 各プルダウンにSelect2を適用
            $('.select2bs4').select2({
                theme: 'bootstrap4', // テーマをBootstrap4に設定
                width: "100%"
            });

            @if ($view_sel_ses_instance_list_flag)
                // 各キャリアのFromドメイン初期表示
                ChangeSelDomainList($('#sel_ses_instance').val());
                // 緊急ドメイン初期表示
                ChangeEmergencyDomainList($('#sel_ses_instance').val());
                // 「指定回線」項目のプルダウンの選択肢変更時
                $(".sel_ses_instance_list").on("change", function() {
                    ChangeSelDomainList($(this).val());
                    ChangeEmergencyDomainList($(this).val());
                });
            @endif

            // JavaScript読込み完了時、画面を表示する
            $('body').show();
        });

        function ChangeSelDomainList(p_nId) {
            // FROMドメインの表示切替
            $("[class^='sel_domain_list_']").each(function() {
                // 要素を非表示にする
                $(this).hide();
            });
            $("[class='sel_domain_list_" + p_nId + "']").each(function() {
                // 要素を表示させる
                $(this).show();
            });
        }

        function ChangeEmergencyDomainList(p_nId) {
            // 緊急ドメインの表示切替
            $("[class^='emergency_domain_list_']").each(function() {
                // 要素を非表示にする
                $(this).hide();
            });
            $("[class='emergency_domain_list_" + p_nId + "']").each(function() {
                // 要素を表示させる
                $(this).show();
            });
        }
    </script>
@stop
