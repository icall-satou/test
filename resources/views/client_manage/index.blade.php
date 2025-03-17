@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', '顧客管理')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    <div class="overflow-auto mw-100 pt-3">
        <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
            <tbody>
                <tr>
                    <th class="bg-white font-weight-normal">顧客名</th>
                    <th class="bg-white font-weight-normal">ログイン名</th>
                    <th class="bg-white font-weight-normal">メールアドレス</th>
                    <th class="bg-white font-weight-normal">契約商材</th>
                    <th class="bg-white font-weight-normal">操作</th>
                </tr>
                @foreach ($client_manage_show_data as $data)
                    <tr>
                        <td>
                            {{ $data['client_name'] }}
                        </td>
                        <td>
                            {{ $data['account_name'] }}
                        </td>
                        <td style="word-break: break-word;">
                            {{ $data['email'] }}
                        </td>
                        <td class="text-center" style="width: 10%;">
                            <div class="d-flex justify-content-between">
                                {{-- 各商材に対して条件を柔軟に対応できるようにするため、ループではなく個別に記載 --}}
                                {{-- CHECK+のアイコン --}}
                                <div class="flex-grow-1 text-center">
                                    @if ($data['usage_status']['CHECK+'])
                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CHECK+'] }}"
                                            data-tooltip="CHECK+"></i>
                                    @else
                                        <i class="fas fa-check-circle fa-lg invisible"></i>
                                    @endif
                                </div>

                                {{-- OPT+/MAIL+のアイコン（どちらか片方のみ） --}}
                                <div class="flex-grow-1 text-center">
                                    @if ($data['usage_status']['MAIL+'])
                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['MAIL+'] }}"
                                            data-tooltip="MAIL+"></i>
                                    @elseif ($data['usage_status']['OPT+'])
                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['OPT+'] }}"
                                            data-tooltip="OPT+"></i>
                                    @else
                                        <i class="fas fa-check-circle fa-lg invisible"></i>
                                    @endif
                                </div>

                                {{-- CLEANのアイコン --}}
                                <div class="flex-grow-1 text-center">
                                    @if ($data['usage_status']['CLEAN'])
                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CLEAN'] }}"
                                            data-tooltip="CLEAN"></i>
                                    @else
                                        <i class="fas fa-check-circle fa-lg invisible"></i>
                                    @endif
                                </div>

                                {{-- CLEAN+のアイコン --}}
                                <div class="flex-grow-1 text-center">
                                    @if ($data['usage_status']['CLEAN+'])
                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CLEAN+'] }}"
                                            data-tooltip="CLEAN+"></i>
                                    @else
                                        <i class="fas fa-check-circle fa-lg invisible"></i>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="width: 20%;">
                            <div class="row justify-content-around">
                                <div class="col col-xl-3 p-1">
                                    <button class="btn btn-block bg-gradient-dark btn-xs"
                                        onclick="customerLogin({{ $data['account_id'] }})">
                                        ログイン
                                    </button>
                                </div>
                                <div class="col col-xl-3 p-1">
                                    <button class="btn btn-block bg-gradient-dark btn-xs"
                                        onclick="IPlogin({{ $data['account_id'] }})">
                                        IP許可
                                    </button>
                                </div>
                                <div class="col col-xl-3 p-1">
                                    <button class="btn btn-block bg-gradient-dark btn-xs"
                                        onclick="viewSetting({{ $data['account_id'] }})">
                                        閲覧設定
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/tooltip.js') }}"></script>
    <script>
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
        });

        // ログイン
        function customerLogin(account_id) {
            window.open('/client_manage/login/' + account_id);
        }

        // IPアドレス画面ログイン
        function IPlogin(account_id) {
            window.open('/client_manage/IPlogin/' + account_id);
        }

        // 閲覧設定画面ログイン
        function viewSetting(account_id) {
            window.open('/client_manage/view_Setting/' + account_id);
        }
    </script>
@stop
