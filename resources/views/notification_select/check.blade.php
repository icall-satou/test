@extends('adminlte::page')

@section('title', '最終確認')

@section('content_header')
@stop
@section('plugins.Datatables', true)

@section('content')
    <div class="container col-12 col-xl-6 mx-0 px-0 pt-3">
        {{ Form::open(['route' => 'notification_select.send', 'method' => 'POST', 'id' => 'notification_confirm_form']) }}

        {{-- 全体を囲むカード --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-check-circle mr-1"></i>
                    最終確認
                </div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    @if ($is_emergency)
                        <p class="mb-0">緊急連絡は、全てのアカウントに通知されます。</p>
                    @else
                        <p class="mb-0">選択したアカウントの通知用アドレスへ一斉送信しますか？</p>
                    @endif
                    <p class="mb-0">重複したアドレスは除外して送信します。</p>
                </div>

                @if (!$is_emergency)
                    {{-- 通知先テーブル --}}
                    <div class="table-responsive mb-4" style="max-height: 550px; overflow-y: auto;">
                        <table class="table table-bordered table-striped mb-0" style="word-break: keep-all;">
                            <thead class="bg-white">
                                <tr>
                                    <th class="font-weight-normal">顧客名</th>
                                    <th class="font-weight-normal">通知先アドレス</th>
                                    <th class="font-weight-normal" style="min-width: 150px;">契約商材</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($selected_accounts_info as $account)
                                    <tr>
                                        <td>{{ $account['client_name'] }}</td>
                                        <td style="word-break: break-all;">
                                            <strong>{{ $account['email'] }}</strong>
                                            @if (!empty($account['additional_emails']))
                                                <br>
                                                {!! implode('<br>', $account['additional_emails']) !!}
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <div class="d-flex justify-content-between">
                                                <div class="flex-grow-1 text-center">
                                                    @if (!empty($account['usage_status']['CHECK+']))
                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CHECK+'] }}"
                                                            data-tooltip="CHECK+"></i>
                                                    @else
                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CHECK+'] }} invisible"
                                                            data-tooltip="CHECK+"></i>
                                                    @endif
                                                </div>

                                                <div class="flex-grow-1 text-center">
                                                    @if (!empty($account['usage_status']['MAIL+']))
                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['MAIL+'] }}"
                                                            data-tooltip="MAIL+"></i>
                                                    @elseif (!empty($account['usage_status']['OPT+']))
                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['OPT+'] }}"
                                                            data-tooltip="OPT+"></i>
                                                    @else
                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['OPT+'] }} invisible"
                                                            data-tooltip="OPT+"></i>
                                                    @endif
                                                </div>

                                                <div class="flex-grow-1 text-center">
                                                    @if (!empty($account['usage_status']['CLEAN']))
                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CLEAN'] }}"
                                                            data-tooltip="CLEAN"></i>
                                                    @else
                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CLEAN'] }} invisible"
                                                            data-tooltip="CLEAN"></i>
                                                    @endif
                                                </div>

                                                <div class="flex-grow-1 text-center">
                                                    @if (!empty($account['usage_status']['CLEAN+']))
                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CLEAN+'] }}"
                                                            data-tooltip="CLEAN+"></i>
                                                    @else
                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CLEAN+'] }} invisible"
                                                            data-tooltip="CLEAN+"></i>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="d-flex justify-content-around py-1">
                    <button type="submit" class="btn bg-gradient-info px-4 btn-uniform">
                        送信
                    </button>
                    <button type="button" onclick="history.back()" class="btn bg-gradient-dark px-4 btn-uniform">
                        キャンセル
                    </button>
                </div>
            </div>
        </div>
        {{ Form::close() }}
        {{-- 送信中オーバーレイ --}}
        <div id="sendingOverlay" class="d-none position-fixed w-100 h-100"
            style="top:0; left:0; background:rgba(255,255,255,0.7); z-index:1050; display:flex; align-items:center; justify-content:center;">
            <div class="text-center">
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
                <div class="mt-3 font-weight-bold">送信中です。しばらくお待ちください…</div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/tooltip.js') }}"></script>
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

            // フォーム送信時にボタンを無効化しオーバーレイを表示
            $('#notification_confirm_form').on('submit', function() {
                // 全ボタンを無効化
                $(this).find('button').prop('disabled', true);
                $('button').prop('disabled', true);
                // オーバーレイ表示
                $('#sendingOverlay').removeClass('d-none');
            });
        });
    </script>
@stop
