@extends('adminlte::page')

@section('title', 'オプトデータ管理')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    {{ Form::open(['route' => 'receive_opt.index', 'class' => 'mb-0', 'id' => 'receive_opt_form']) }}
    <div class="container col-12 col-xl-9 mx-0 px-0 pt-3">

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

        {{-- 検索フォーム --}}
        @if ($search_form_close_flag)
            <div class="card collapsed-card">
            @else
                <div class="card">
        @endif
        <div class="card-header">
            <div class="card-title">
                {{-- 見出し --}}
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
            <div class="col form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('mail_address', 'メールアドレス', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-9 col-xl-9">
                        {{ Form::text('mail_address', $mail_address, ['id' => 'mail_address', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                    </div>
                </div>
            </div>
            <div class="col form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('opt_out_date', 'オプトアウト時間', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-9 col-xl-9">
                        <div class="d-flex">
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="opt_out_date[from]" id="opt_out_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')"
                                :post_data="$opt_out_date['from'] ?? ''" />
                            <div class="align-self-center p-1">
                                &nbsp;～&nbsp;
                            </div>
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="opt_out_date[to]" id="opt_out_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$opt_out_date['to'] ?? ''" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center">
            @if (session()->has('fatal_error'))
                {{ Form::button('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2 mr-3', 'disabled']) }}
                {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
            @else
                {{ Form::submit('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2 mr-3']) }}
                @if ($can_opt_view)
                    {{ Form::submit('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2']) }}
                @else
                    {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
                @endif
            @endif
        </div>
    </div>
    </div>
    </div>

    {{ Form::close() }}

    <div class="d-flex justify-content-between align-items-center mt-5">
        <!-- 左側のコンテンツ -->
        <div class="d-flex align-items-center">
            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50 mr-2">
                    表示件数
                </span>
                <div>
                    {{ Form::select('display_count', $display_count_list, old('display_count', $display_count_id), ['class' => 'form-control display_count', 'form' => 'receive_opt_form']) }}
                </div>
            </div>

            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50">
                    検索結果
                </span>
                <span class="font-weight-bold mx-1">
                    {{ number_format($opt_data_list->total()) }}
                </span>
                <span class="text-black-50">
                    件
                </span>
            </div>
        </div>

        @if ($opt_data_list->hasPages())
            <!-- 右側のページネーション -->
            <div class="mt-3">
                {{ $opt_data_list->links() }}
            </div>
        @endif
    </div>

    {{-- 検索結果 --}}

    <div class="overflow-auto mw-100 @if (!$opt_data_list->hasPages()) mt-3 @endif">
        <table id="opt_data_list" class="table table-bordered table-striped @if ($opt_data_list->hasPages()) mb-0 @endif" style="word-break: keep-all;">
            <thead>
                @foreach (config('const.receive_opt.OPT_SEARCH_DATA_VIEW_ITEM') as $item)
                    <th class="bg-white font-weight-normal">{{ $item }}</th>
                @endforeach
            </thead>
            <tbody>
                @foreach ($opt_data_list as $mail_log)
                    <tr>
                        @if ($can_opt_view)
                            <td>{{ $mail_log['mail_address'] }}</td>
                        @elseif ($can_opt_wildcard)
                            {{-- * でマスクするかどうか --}}
                            <td>{{ $mail_log['mail_address'] }}</td>
                        @else
                            <td>
                                @for ($i = 0, $length = strlen($mail_log['mail_address']); $i < $length; $i++)
                                    *
                                @endfor
                            </td>
                        @endif
                        <td>
                            @if ($mail_log['opt_in_flag'] && !$mail_log['opt_out_flag'])
                                {{ config('const.receive_opt.OPT_STATUS_LIST.1') }}
                            @elseif ($mail_log['opt_in_flag'] && $mail_log['opt_out_flag'])
                                {{ config('const.receive_opt.OPT_STATUS_LIST.2') }}
                            @elseif (!$mail_log['opt_in_flag'] && !$mail_log['opt_out_flag'])
                                {{ config('const.receive_opt.OPT_STATUS_LIST.3') }}
                            @endif
                        </td>
                        <td>
                            @if (isset($mail_log['opt_out_date']))
                                {{ $mail_log['opt_out_date'] }}
                            @endif
                        </td>
                        <td>
                            <div class="row">
                                <div class="col">
                                    @if ($can_opt_delete)
                                        {{-- 顧客の権限が削除権限以上の時 --}}
                                        <button class="btn btn-block bg-gradient-danger btn-xs"
                                            onclick='getDetail("/receive_opt/opt_delete/{{ $client_code }}/{{ $mail_log['_id'] }}")'>
                                            削除
                                        </button>
                                    @else
                                        <button class="btn btn-block bg-gradient-danger btn-xs" disabled>
                                            削除
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center">
            <!-- 左側のコンテンツ -->
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center mr-4">
                    <span class="text-black-50 mr-2">
                        表示件数
                    </span>
                    <div>
                        {{ Form::select(null, $display_count_list, old('display_count', $display_count_id), ['class' => 'form-control display_count' , 'form' => 'receive_opt_form']) }}
                    </div>
                </div>

                <div class="d-flex align-items-center mr-4">
                    <span class="text-black-50">
                        検索結果
                    </span>
                    <span class="font-weight-bold mx-1">
                        {{ number_format($opt_data_list->total()) }}
                    </span>
                    <span class="text-black-50">
                        件
                    </span>
                </div>
            </div>

            @if ($opt_data_list->hasPages())
                <!-- 右側のページネーション -->
                <div class="mt-3">
                    {{ $opt_data_list->links() }}
                </div>
            @endif
        </div>
    </div>
@stop

{{-- モーダルウィンドウ表示用HTML読込み --}}
@include('util.modal')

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

            $("#opt_out_date_from").on("change.datetimepicker", function(e) {
                $('#opt_out_date_to').datetimepicker('minDate', e.date);
            });
            $("#opt_out_date_to").on("change.datetimepicker", function(e) {
                $('#opt_out_date_from').datetimepicker('maxDate', e.date);
            });

            // 顧客コードのselect要素を取得
            var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
            // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
            oClientCodeSelectElement.addEventListener('change', function() {
                var sClientCode = oClientCodeSelectElement.value;
                var sUrl = `/receive_opt/${sClientCode}`;
                window.location.href = sUrl;
            });

            // display_countのセレクト変更時にフォームを送信
            $('.display_count').on('change', function() {
                var selectedValue = $(this).val();
                $('.display_count').not(this).val(selectedValue);
                $('#receive_opt_form').submit();
            });
        });
    </script>
@stop
