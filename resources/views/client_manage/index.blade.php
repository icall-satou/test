@extends('adminlte::page')

@section('title', '顧客管理')

@section('content_header')
    <h1>顧客管理</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    <div class="overflow-auto mw-100">
        <div class="card">
            <div class="card-body">
                <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
                    <tbody>
                        <tr>
                            <th>顧客名</th>
                            <th>ログイン名</th>
                            <th>メールアドレス</th>
                            <th>契約商材</th>
                            <th>操作</th>
                        </tr>
                        @foreach ($client_manage_show_data as $data)
                            </tr>
                            <td>
                                {{ $data['client_name'] }}
                            </td>
                            <td>
                                {{ $data['account_name'] }}
                            </td>
                            <td>
                                {{ $data['email'] }}
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-between">
                                    @foreach ($client_list as $value)
                                        <div class="flex-grow-1 text-center">
                                            @if ($data['usage_status'][$value])
                                                <i class="{{ config('const.CLIENT_ICON_LIST')[$value] }}"
                                                    data-tooltip="{{ $value }}"></i>
                                            @else
                                                {{-- 透明のアイコン --}}
                                                <i class="fas fa-check-circle fa-lg invisible"></i>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col">
                                        <button class="btn btn-block btn-info btn-xs"
                                            onclick="customerLogin({{ $data['account_id'] }})">
                                            ログイン
                                        </button>
                                    </div>
                                    <div class="col">
                                        <button class="btn btn-block btn-danger btn-xs"
                                            onclick="getDetail('/client_manage/{{ $data['account_id'] }}')">
                                            削除
                                        </button>
                                    </div>
                                    <div class="col">
                                        <button class="btn btn-block btn-success btn-xs"
                                            onclick="IPlogin({{ $data['account_id'] }})">
                                            IP許可
                                        </button>
                                    </div>
                                    <div class="col">
                                        <button class="btn btn-block btn-success btn-xs"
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
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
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

            // 商材名のツールチップを表示
            $('<div class="tooltip-inner" id="tooltip"></div>').css({
                position: 'absolute',
                display: 'none',
                opacity: 0.8
            }).appendTo('body');
            $('i[data-tooltip]').hover(function(event) {
                // ツールチップに表示する内容を設定
                let tooltipContent = $(this).data('tooltip'); // data-tooltip属性から内容を取得

                // ツールチップを表示
                $('#tooltip').html(tooltipContent)
                    .css({
                        top: event.pageY, // マウスの位置に応じて調整し、少し下にずらす
                        left: event.pageX, // マウスの位置に応じて調整し、少し右にずらす
                    })
                    .fadeIn(200);
            }, function() {
                // マウスアウト時にツールチップを非表示にする
                $('#tooltip').hide();
            });
        });

        // modalを閉じる時の処理
        $('.js-modal-close').on('click', function() {
            closeModal();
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
