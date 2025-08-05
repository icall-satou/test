@extends('adminlte::page')

@section('title', '通知先選択（' . $card_label . '）')

@section('content_header')
@stop
@section('plugins.Datatables', true)
@section('plugins.tempusdominus-bootstrap-4', true)

@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')
    <div class="container @if ($is_emergency) col-12 col-xl-6 @else col-12 @endif mx-0 px-0 pt-3">
        {{ Form::open(['route' => 'notification_select.check', 'id' => 'notification_select_form', 'method' => 'POST']) }}
        {{ Form::hidden('category', $category ?? '') }}
        {{ Form::hidden('ins_date', $ins_date ?? '') }}

        {{-- 編集内容を保持するhidden input --}}
        {{ Form::hidden('edited_message', $notification_plain_message ?? '', ['id' => 'edited_message']) }}
        {{ Form::hidden('edited_title', $notification->title ?? '', ['id' => 'edited_title']) }}

        {{-- 全体を囲むカード --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-bell mr-1"></i>
                    通知先選択（{{ $card_label }}）
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    {{-- ====================== 内容 ====================== --}}
                    <div class="col-12 @if ($is_emergency) col-xl-12 @else col-xl-6 @endif">
                        <div class="card card-primary card-tabs h-100" id="content-outer-card">
                            <div class="card-header p-0 pt-1">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#content-pane"
                                            role="tab">内容</a></li>
                                </ul>
                            </div>

                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="content-pane" role="tabpanel">

                                        {{-- ======= 内容カード ======= --}}
                                        <div class="card" id="content-card">
                                            <div class="card-header d-flex align-items-center px-3 pr-1">
                                                <div class="w-100 card-title mb-0 d-flex align-items-center">
                                                    <span class="text-muted mr-2"
                                                        style="font-size: 0.9rem;">{{ $ins_date }}</span>
                                                    <span style="font-size: 1rem; word-break: break-all;"
                                                        id="content-title">{!! $display_title !!}</span>
                                                </div>
                                                <div class="card-tools" style="width: 60px;">
                                                    <button type="button" class="btn btn-dark"
                                                        id="editContentBtn" style="white-space: nowrap;">編集</button>
                                                </div>
                                            </div>
                                            <div class="card-body" id="content-body"
                                                style="font-size: 0.95rem; word-break: break-all; max-height: 520px; min-height: 390px; overflow-y: auto;">
                                                <div id="content-message">{!! $notification->message ?? '' !!}</div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!$is_emergency)
                        {{-- ====================== 通知先 ====================== --}}
                        <div class="col-12 col-xl-6">
                            <div class="card card-primary card-tabs h-100" id="recipient-outer-card">
                                <div class="card-header p-0 pt-1">
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li class="nav-item"><a class="nav-link active" data-toggle="pill"
                                                href="#recipient-pane" role="tab">通知先</a></li>
                                    </ul>
                                </div>

                                <div class="card-body p-0">
                                    <div class="tab-content h-100">
                                        <div class="tab-pane fade show active h-100" id="recipient-pane" role="tabpanel">
                                            <div class="card h-100 p-3">
                                                <div class="card-body p-0 mt-2">
                                                    <div class="table-responsive"
                                                        style="max-height: 520px; overflow-y: auto;">
                                                        <table class="table table-bordered table-striped mb-0"
                                                            id="recipient_table" style="word-break: keep-all;">
                                                            <thead class="bg-white">
                                                                <tr>
                                                                    <th style="width: 40px;"
                                                                        class="text-center align-middle">
                                                                        <input type="checkbox" id="checkAll">
                                                                    </th>
                                                                    <th class="font-weight-normal">顧客名</th>
                                                                    <th class="font-weight-normal" style="width: 120px;">
                                                                        ログイン名</th>
                                                                    <th class="font-weight-normal">通知先アドレス</th>
                                                                    <th class="font-weight-normal text-center"
                                                                        id="contract-header"
                                                                        style="min-width: 120px; cursor: pointer;">契約商材
                                                                    </th>
                                                                    <th class="d-none">ID</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($client_manage_show_data as $data)
                                                                    <tr>
                                                                        <td class="text-center">
                                                                            <input type="checkbox" name="recipient[]"
                                                                                value="{{ $data['account_id'] }}">
                                                                        </td>
                                                                        <td>{{ $data['client_name'] }}</td>
                                                                        <td style="word-break: break-all;">
                                                                            {{ $data['account_name'] }}
                                                                        </td>
                                                                        <td style="word-break: break-word;">
                                                                            <strong>{{ $data['email'] }}</strong>
                                                                            @if (!empty($data['additional_emails']))
                                                                                <br>
                                                                                {!! implode('<br>', $data['additional_emails']) !!}
                                                                            @endif
                                                                        </td>

                                                                        <td class="text-center"
                                                                            data-product-types="{{ $data['product_types'] }}">
                                                                            <div class="d-flex justify-content-between">
                                                                                {{-- CHECK+ icon --}}
                                                                                <div class="flex-grow-1 text-center">
                                                                                    @if ($data['usage_status']['CHECK+'])
                                                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CHECK+'] }}"
                                                                                            data-tooltip="CHECK+"></i>
                                                                                    @else
                                                                                        <i
                                                                                            class="fas fa-check-circle fa-lg invisible"></i>
                                                                                    @endif
                                                                                </div>

                                                                                {{-- OPT+/MAIL+ --}}
                                                                                <div class="flex-grow-1 text-center">
                                                                                    @if ($data['usage_status']['MAIL+'])
                                                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['MAIL+'] }}"
                                                                                            data-tooltip="MAIL+"></i>
                                                                                    @elseif($data['usage_status']['OPT+'])
                                                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['OPT+'] }}"
                                                                                            data-tooltip="OPT+"></i>
                                                                                    @else
                                                                                        <i
                                                                                            class="fas fa-check-circle fa-lg invisible"></i>
                                                                                    @endif
                                                                                </div>

                                                                                {{-- CLEAN --}}
                                                                                <div class="flex-grow-1 text-center">
                                                                                    @if ($data['usage_status']['CLEAN'])
                                                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CLEAN'] }}"
                                                                                            data-tooltip="CLEAN"></i>
                                                                                    @else
                                                                                        <i
                                                                                            class="fas fa-check-circle fa-lg invisible"></i>
                                                                                    @endif
                                                                                </div>

                                                                                {{-- CLEAN+ --}}
                                                                                <div class="flex-grow-1 text-center">
                                                                                    @if ($data['usage_status']['CLEAN+'])
                                                                                        <i class="tooltip-target {{ config('const.CLIENT_ICON_LIST')['CLEAN+'] }}"
                                                                                            data-tooltip="CLEAN+"></i>
                                                                                    @else
                                                                                        <i
                                                                                            class="fas fa-check-circle fa-lg invisible"></i>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="d-none">{{ $data['client_id'] }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="text-center py-2">
                    <button type="submit" class="btn bg-gradient-info mx-2" id="nextBtn">次へ</button>
                    <a href="{{ route('dashboard.index') }}" class="btn bg-gradient-dark mx-2">キャンセル</a>
                </div>
            </div>
        </div>
    </div>
    {{ Form::close() }}
@stop

@section('js')
    <script>
        // Laravelの定数をJavaScriptで参照可能にする
        window.CLIENT_ICON_LIST = @json(config('const.CLIENT_ICON_LIST'));
        window.CLIENT_PRODUCT_SORT_ORDER = @json(config('const.notification_select.CLIENT_PRODUCT_SORT_ORDER'));
    </script>
    <script src="{{ asset('js/tooltip.js') }}"></script>
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/notification_select/notification_select.js') }}"></script>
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

            // 編集モーダル
            $('#editContentBtn').on('click', function() {
                const currentTitle = $('#content-title').html().trim();
                const currentMessage = $('#content-message').html(); // 変換なし

                postDetail('{{ route('notification_select.content_edit_modal') }}', {
                    category: '{{ $category }}',
                    title: currentTitle,
                    message: currentMessage,
                });
            });

            // 保存処理（モーダル内）
            $(document).on('click', '#saveContentBtn', function() {
                const newTitle = $('#editTitle').val();
                const newMessage = $('#editMessage').val();

                // hidden input に値を設定（フォーム送信用）
                $('#edited_message').val(newMessage);
                if (typeof newTitle !== 'undefined' && $('#content-title').length) {
                    $('#content-title').html(newTitle); // HTMLをそのまま反映
                    $('#edited_title').val(newTitle);
                }
                // 表示用には改行を<br>タグに変換
                $('#content-message').html(newMessage.replace(/\n/g, '<br>'));
                closeModal();
            });

            // フォーム送信前の検証
            $('#notification_select_form').on('submit', function(e) {
                // お知らせの場合のみチェック
                @if ($is_announcement)
                    // 選択されている通知先があるか確認
                    if ($('input[name="recipient[]"]:checked').length === 0) {
                        e.preventDefault();
                        toastr.error('通知先を選択してください。');
                        return false;
                    }
                @endif
                return true;
            });
        });
    </script>
@stop
