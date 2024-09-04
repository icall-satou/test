@php
    use App\Libs\CommonStringClass;
@endphp

@extends('adminlte::page')

@section('title', 'OPT+設定')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="container ml-lg-0 pt-3">
        {{ Form::open(['route' => 'setting_opt.index']) }}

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

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    OPT+設定
                </div>
            </div>
            <div class="card-body">
                {{-- エラー --}}
                @if (count($errors) > 0)
                    <div class="alert alert-danger" role="alert">
                        @foreach (array_unique($errors->all()) as $error)
                            <strong>{{ $error }}</strong><br>
                        @endforeach
                    </div>
                @endif
                {{-- 成功 --}}
                @if (session('message'))
                    <div class="alert alert-success">
                        <strong>{{ session('message') }}</strong>
                    </div>
                @endif

                <div class="row">
                    <div class="callout callout-info">
                        ワンクリック解除時、ユーザーがオプトアウトURLへアクセスした瞬間にオプトアウトユーザーになります。<br>
                        2段階アクセス時、ユーザーがオプトアウトURLへアクセスし、<br>
                        その画面内の配信停止ボタンを押下する事で、オプトアウトユーザーになります。
                    </div>
                </div>

                <div class="row d-flex align-items-center">
                    {{ Form::label('opt_out_method', 'オプトアウト形式', ['class' => 'col-form-label col-md-4']) }}
                    @foreach (config('const.setting_opt.OPT_OUT_METHOD') as $key => $value)
                        @if ($key === config('const.setting_opt.OPT_OUT_METHOD_DOUBLE_ID'))
                            <label class="radio-button col-md-3 form-check-label">
                        @else
                            <label class="radio-button col-md-2 form-check-label">
                        @endif
                            {{ Form::radio('opt_out_method', $key, old('opt_out_method', $opt_out_method === "$key" ? true : false)) }}
                            {{ $value }}
                        </label>
                    @endforeach
                </div>
                <div class="row">
                    {{ Form::label('from_domain_setting', 'Fromドメイン設定', ['class' => 'col-form-label col-md-2']) }}
                    @if ($view_sel_ses_instance_list_flag)
                        {{ Form::label('sel_ses_instance', '指定回線', ['class' => 'col-form-label col-md-2']) }}
                        {{ Form::select('sel_ses_instance', $sel_ses_instance_list, old('sel_ses_instance', $select_ses_instance), ['class' => 'form-control sel_ses_instance_list col-md-4']) }}
                    @else
                        {{ Form::hidden('sel_ses_instance', $select_ses_instance) }}
                    @endif
                </div>
                <br>
                <div class="row">
                        <table class="table table-bordered col-md-10">
                            <thead>
                                <tr>
                                    <th class="carrier-column">キャリア</th>
                                    <th>Fromドメイン</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (config('const.CARRIER_LIST') as $key => $carrier)
                                    <tr>
                                        <th>{{$carrier}}</th>
                                        <td>
                                            @foreach ($sel_domain_list as $instance => $target_instance_domain_list)
                                                <div class="sel_domain_list_{{$instance}}">
                                                    {{ Form::select('sel_domain_list_'.$instance.$carrier.'[]', $target_instance_domain_list, $opt_setting_domain_each_carrier[$instance][$carrier], ['class' => 'form-control select2bs4', 'multiple' => 'multiple', 'data-placeholder'=>'Choose anything']) }}
                                                </div>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                </div>
                <div class="text-center">
                    @can('auth_additional_update', 'OPT')
                        {{-- 顧客の権限が追加/更新権限以上の時 --}}
                        {{ Form::submit('設定', ['class' => 'btn btn-success bg-gradient-success col-3']) }}
                    @else
                        {{ Form::button('設定', ['class' => 'btn btn-success bg-gradient-success col-3', 'disabled']) }}
                    @endcan
                </div>
            </div>
        </div>

        {{ Form::close() }}
    </div>
@stop

@section('css')
{{-- select2用css  --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" >
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css">

<style>
    /* キャリア項目の幅設定 */
	.carrier-column{
        width: 100px;
	}

    /* 画面アクセス時、全体を非表示に設定（JavaScript読込み後に表示） */
    body {
        display:none;
    }
</style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script>
        $(function() {
            var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
            // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
            oClientCodeSelectElement.addEventListener('change', function() {
                var sClientCode = oClientCodeSelectElement.value;
                var sUrl = "/setting_opt/" + sClientCode
                window.location.href = sUrl;
            });

            // 各プルダウンにSelect2を適用
            $('.select2bs4').select2({
                theme: 'bootstrap4' // テーマをBootstrap4に設定
                , width: "100%"
            })

            @if ($view_sel_ses_instance_list_flag)
                // 各キャリアのFromドメイン初期表示
                ChangeSelDomainList($('#sel_ses_instance').val());

                // 「指定回線」項目のプルダウンの選択肢変更時
                $(".sel_ses_instance_list").on("change", function() {
                    ChangeSelDomainList($(this).val());
                });
            @endif

            // JavaScript読込み完了時、画面を表示する
            $('body').show();
        });

        function ChangeSelDomainList(p_nId) {
            $("[class^='sel_domain_list_']").each(function() {
                // 要素を非表示にする
                $(this).hide();
            });
            $("[class='sel_domain_list_"+p_nId+"']").each(function() {
                // 要素を表示させる
                $(this).show();
            });
        }
    </script>
@stop
