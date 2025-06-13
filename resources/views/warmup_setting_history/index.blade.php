@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', 'ウォームアップ配信履歴')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- コンポーネントの確認ダイアログを表示する --}}
    <x-check-dialog-button id="check_stop_data" title_text="" text="中止してよろしいですか？" />

    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    {{ Form::open(['route' => 'warmup_setting_history.index', 'id' => 'warmup_setting_history_form']) }}
    <div class="container col-12 col-xl-10 mx-0 pt-3">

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
                ウォームアップ配信履歴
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
            {{-- 顧客名 --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('client_id', '顧客名', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('client_id', $opt_mail_client_list ?? [], old('client_id', $client_id), ['class' => 'form-control select2', 'id' => 'client_list']) }}
                    </div>
                </div>
            </div>

            {{-- ステータス --}}
            <div class="col-6 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('status', 'ステータス', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('status', $status_list ?? [], old('status', $status), ['id' => 'status', 'class' => 'form-control']) }}
                    </div>
                </div>
            </div>

            {{-- ローカルパート --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('local_part', 'ローカルパート', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::text('local_part', old('local_part') ?? $local_part, ['id' => 'local_part', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                    </div>
                </div>
            </div>

            {{-- Fromドメイン --}}
            <div class="col-6 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('from_domain', 'Fromドメイン', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::text('from_domain', old('from_domain') ?? $from_domain, ['id' => 'from_domain', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                    </div>
                </div>
            </div>

            {{-- 宛先アドレスグループ --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('address_group_name', '宛先アドレスグループ', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('address_group_name', $item_address_group ?? [], old('address_group_name', $address_group_name), ['class' => 'form-control', 'id' => 'address_group_list']) }}
                    </div>
                </div>
            </div>

            {{-- メール内容グループ --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('mail_content_group_name', 'メール内容グループ', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('mail_content_group_name', $item_mail_group ?? [], old('mail_content_group_name', $mail_content_group_name), ['class' => 'form-control', 'id' => 'mail_content_group_list']) }}
                    </div>
                </div>
            </div>

            {{-- スケジュールグループ --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('schedule_group_name', 'スケジュールグループ', ['class' => 'col-form-label col-3 col-xl-4 font-weight-normal']) }}
                    <div class="col-8 col-xl-8">
                        {{ Form::select('schedule_group_name', $item_schedule_group ?? [], old('schedule_group_name', $schedule_group_name), ['class' => 'form-control', 'id' => 'schedule_group_list']) }}
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-6 form-group">
            </div>

            {{-- 登録日 --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('send_date', '登録日', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-8 col-xl-9">
                        <div class="d-flex">
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="ins_date[from]" id="ins_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$ins_date['from']" />
                            <div class="align-self-center p-1">
                                &nbsp;～&nbsp;
                            </div>
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="ins_date[to]" id="ins_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$ins_date['to']" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- 開始日 --}}
            <div class="col-12 col-xl-6 form-group">
                <div class="row">
                    {{ Form::label('start_date', '開始日', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-8 col-xl-9">
                        <div class="d-flex">
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="start_date[from]" id="start_date_from" :calendar_type="config('const.CALENDAR_TYPE.DAY')" :post_data="$start_date['from']" />
                            <div class="align-self-center p-1">
                                &nbsp;～&nbsp;
                            </div>
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="start_date[to]" id="start_date_to" :calendar_type="config('const.CALENDAR_TYPE.DAY')" :post_data="$start_date['to']" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            @if (session()->has('fatal_error'))
                {{ Form::button('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2', 'disabled']) }}
            @else
                {{ Form::submit('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2']) }}
            @endif
        </div>
    </div>
    </div>
    </div>

    {{ Form::close() }}


    <div class="d-flex justify-content-between align-items-center @if (!method_exists($warmup_setting_data, 'hasPages') || !$warmup_setting_data->hasPages()) mb-3 @endif">
        <!-- 左側のコンテンツ -->
        <div class="d-flex align-items-center">
            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50 mr-2">
                    表示件数
                </span>
                <div>
                    {{ Form::select('display_count_id', $display_count_list, old('display_count_id', $display_count_id), ['class' => 'form-control display_count', 'form' => 'warmup_setting_history_form']) }}
                </div>
            </div>

            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50">
                    検索結果
                </span>
                <span class="font-weight-bold mx-1">
                    @if (session()->has('fatal_error'))
                        0
                    @else
                        {{ method_exists($warmup_setting_data, 'total')
                            ? number_format($warmup_setting_data->total())
                            : number_format($warmup_setting_data->count()) }}
                    @endif
                </span>
                <span class="text-black-50">
                    件
                </span>
            </div>
        </div>

        @if (!session()->has('fatal_error'))
            @if (method_exists($warmup_setting_data, 'hasPages') && $warmup_setting_data->hasPages())
                <!-- 右側のページネーション -->
                <div class="mt-3">
                    {{ $warmup_setting_data->links() }}
                </div>
            @endif
        @endif
    </div>

    <div class="overflow-auto mw-100 mt-3">
        <table class="table table-bordered table-striped mb-0" style="word-break: keep-all;">
            <thead>
                @foreach (config('const.warmup_history.VIEW_ITEM') as $item)
                    <th class="bg-white font-weight-normal">{{ $item }}</th>
                @endforeach
            </thead>
            <tbody>

                @foreach ($warmup_setting_data as $data)
                    <tr style="word-break: break-all;">
                        <td>{{ $data->id ?? '' }}</td>
                        <td>{{ $data->client->client_name ?? '' }}</td>
                        <td>{{ config('const.warmup_history.WARMUP_STATUS')[$data->status] ?? '' }}</td>
                        <td>{{ $data->local_part ?? '' }}</td>
                        <td>{{ $data->from_domain ?? '' }}</td>
                        <td>
                            {{-- 宛先アドレスグループ --}}
                            <a href="#"
                                onclick="getDetail('warmup_address_group/modal/{{ $data->address_group_id ?? '' }}')">
                                <span class="h6">
                                    @if ($data->addressGroup)
                                        {{ $data->addressGroup->group_name ?? '' }}
                                        @if ($data->addressGroup->is_deleted)
                                            (削除済み)
                                        @elseif($data->addressGroup->is_updated)
                                            (更新済み)
                                        @endif
                                    @endif
                                </span>
                            </a>
                        </td>
                        <td>
                            {{-- メール内容グループ --}}
                            <a href="#"
                                onclick="getDetail('warmup_mail_group/modal/{{ $data->mail_content_group_id ?? '' }}')">
                                <span class="h6">
                                    @if ($data->mailContentGroup)
                                        {{ $data->mailContentGroup->group_name ?? '' }}
                                        @if ($data->mailContentGroup->is_deleted)
                                            (削除済み)
                                        @elseif($data->mailContentGroup->is_updated)
                                            (更新済み)
                                        @endif
                                    @endif
                                </span>
                            </a>
                        </td>
                        <td>
                            {{-- スケジュールグループ --}}
                            <a href="#"
                                onclick="getDetail('warmup_schedule_group/modal/{{ $data->schedule_group_id ?? '' }}')">
                                <span class="h6">
                                    @if ($data->scheduleGroup)
                                        {{ $data->scheduleGroup->group_name ?? '' }}
                                        @if ($data->scheduleGroup->is_deleted)
                                            (削除済み)
                                        @elseif($data->scheduleGroup->is_updated)
                                            (更新済み)
                                        @endif
                                    @endif
                                </span>
                            </a>
                        </td>
                        <td>{{ $data->ins_date ?? '' }}</td>
                        <td style="white-space: nowrap;">{{ $data->start_date ?? '' }}</td>
                        <td style="white-space: nowrap;">{{ $data->end_date ?? '' }}</td>
                        <td style="white-space: nowrap;">
                            {{-- 操作 --}}
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('warmup_setting_history.reset', ['id' => $data->id, 'page' => $warmup_setting_data->currentPage()]) }}"
                                    class="btn bg-gradient-dark btn-sm mx-2 reset_button" data-id="{{ $data->id }}">
                                    再セット
                                </a>

                                @if (
                                    (int) $data->status === array_search('開始前', config('const.warmup_history.WARMUP_STATUS')) ||
                                        (int) $data->status === array_search('実施中', config('const.warmup_history.WARMUP_STATUS')))
                                    <a href="{{ route('warmup_setting_history.stop', ['id' => $data->id, 'page' => $warmup_setting_data->currentPage()]) }}"
                                        class="btn bg-gradient-danger btn-sm mx-2 stop_button"
                                        data-id="{{ $data->id }}">
                                        中止
                                    </a>
                                @else
                                    <button class="btn bg-gradient-danger btn-sm mx-2" disabled>
                                        中止
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center @if (!method_exists($warmup_setting_data, 'hasPages') || !$warmup_setting_data->hasPages()) mt-3 @endif">
        <!-- 左側のコンテンツ -->
        <div class="d-flex align-items-center">
            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50 mr-2">
                    表示件数
                </span>
                <div>
                    {{ Form::select(null, $display_count_list, old('display_count', $display_count_id), ['class' => 'form-control display_count', 'form' => 'warmup_setting_history_form']) }}
                </div>
            </div>

            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50">
                    検索結果
                </span>
                <span class="font-weight-bold mx-1">
                    @if (session()->has('fatal_error'))
                        0
                    @else
                        {{ method_exists($warmup_setting_data, 'total')
                            ? number_format($warmup_setting_data->total())
                            : number_format($warmup_setting_data->count()) }}
                    @endif
                </span>
                <span class="text-black-50">
                    件
                </span>
            </div>
        </div>

        @if (!session()->has('fatal_error'))
            @if (method_exists($warmup_setting_data, 'hasPages') && $warmup_setting_data->hasPages())
                <!-- 右側のページネーション -->
                <div class="mt-3">
                    {{ $warmup_setting_data->links() }}
                </div>
            @endif
        @endif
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

            $("#send_date_from").on("change.datetimepicker", function(e) {
                $('#send_date_to').datetimepicker('minDate', e.date);
            });
            $("#send_date_to").on("change.datetimepicker", function(e) {
                $('#send_date_from').datetimepicker('maxDate', e.date);
            });

            // display_countのセレクト変更時にフォームを送信
            $('.display_count').on('change', function() {
                var selectedValue = $(this).val();
                $('.display_count').not(this).val(selectedValue);
                $('#warmup_setting_history_form').submit();
            });

            // 中止ボタン押下時の確認ポップアップ
            let stopUrl;
            $('.stop_button').on('click', function(e) {
                e.preventDefault();
                stopUrl = $(this).attr('href');
                // タイトルを動的に変更
                $('#check_stop_data .modal-title').text('「ID : ' + $(this).data('id') +
                    '」 のウォームアップを中止しようとしています。');
                $('#check_stop_data').modal('show');
            });
            // 確認ダイアログで「はい」をクリックしたときの遷移
            $('#check_stop_data').on('dialog.confirm', function() {
                window.location.href = stopUrl;
            });

        });
    </script>
@stop
