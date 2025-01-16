@extends('adminlte::page')

@section('title', 'CSVクリーニング')

@section('content_header')

@stop

@section('css')
<style>
    /* 画面アクセス時、全体を非表示に設定（JavaScript読込み後に表示） */
    body {
        display:none;
    }
</style>
@stop

@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    {{ Form::open(['route' => ['csv_cleaning.index'], 'files' => true, 'name' => 'upload', 'id' => 'upload']) }}
    @csrf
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

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    CSVアップロード
                </div>
            </div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-xl-2">
                    @if (config('const.csv_cleaning.USE_CSVCLEANING_AWSCHECK') &&
                            $use_awscleaning === config('const.csv_cleaning.CLEANING_TYPE_CLEAN_PLUS'))
                        <div class="col form-group">
                            <div class="row pr-xl-2 align-items-center">
                                <div class="col-3 col-xl-4">
                                    {{ Form::label('cleaning_type', 'クリーニング種別', ['class' => 'col-form-label font-weight-normal']) }}
                                </div>
                                <div class="col-9 col-xl-8">
                                    {{ config('const.csv_cleaning.CLEANING_TYPE_NAME_LIST')[config('const.csv_cleaning.CLEANING_TYPE_CLEAN_PLUS')] }}
                                </div>
                            </div>
                        </div>
                        <div class="col form-group">
                            <div class="row pr-xl-2 align-items-center">
                                <div class="col-3 col-xl-4">
                                    {{ Form::label('cleaning_processtype', 'クリーニング方法', ['class' => 'col-form-label font-weight-normal']) }}
                                </div>
                                <div class="col-9 col-xl-8">
                                    @foreach (config('const.csv_cleaning.CLEANING_PROCESSTYPE_LIST') as $key => $value)
                                        <label class="radio-button form-check-label mr-3">
                                            @if ((int) $input_data['cleaning_processtype'] === $key)
                                                {{ Form::radio('cleaning_processtype', $key, true, ['class' => 'radio-button__input']) }}
                                            @else
                                                {{ Form::radio('cleaning_processtype', $key, false, ['class' => 'radio-button__input']) }}
                                            @endif
                                            <span class="radio-button__icon">{{ $value }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="col form-group">
                            <div class="row pr-xl-2 align-items-center">
                                <div class="col-3 col-xl-4">
                                    {{ Form::label('cleaning_type', 'クリーニング種別', ['class' => 'col-form-label font-weight-normal']) }}
                                </div>
                                <div class="col-9 col-xl-8">
                                    {{ config('const.csv_cleaning.CLEANING_TYPE_NAME_LIST')[config('const.csv_cleaning.CLEANING_TYPE_CLEAN')] }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="row row-cols-1 row-cols-xl-2">
                    @if (config('const.csv_cleaning.USE_CSVCLEANING_AWSCHECK') &&
                            $use_awscleaning === config('const.csv_cleaning.CLEANING_TYPE_CLEAN_PLUS'))
                        <div class="col form-group" id="div_from_address">
                            <div class="row pr-xl-2">
                                <div class="col-3 col-xl-4">
                                    {{ Form::label('from_address', 'Fromアドレス', ['class' => 'col-form-label font-weight-normal']) }}<br>
                                    {{ Form::button('SPF情報コピー', [
                                        'id' => 'btn_spfcopy',
                                        'class' => 'btn bg-gradient-dark btn-xs px-2',
                                        'data-toggle' => 'modal',
                                        'onclick' => 'getDetail("/csv_cleaning/spf_copy/' . urlencode($set_sfp_copy_str) . '")',
                                    ])}}
                                    {{ Form::hidden('set_sfp_copy_str', $set_sfp_copy_str, ['id' => 'set_sfp_copy_str']) }}
                                </div>
                                <div class="col-9 col-xl-8">
                                    {{ Form::textarea('from_address', $input_data['from_address'], ['class' => 'form-control', 'id' => 'from_address', 'rows' => '3']) }}
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="col form-group">
                        <div class="row pr-xl-2">
                            <div class="col-3 col-xl-4">
                                {{ Form::label('resultnotice_address', '結果通知先アドレス', ['class' => 'col-form-label font-weight-normal']) }}
                            </div>
                            <div class="col-9 col-xl-8">
                                {{ Form::textarea('resultnotice_address', $input_data['resultnotice_address'], ['class' => 'form-control', 'id' => 'resultnotice_address', 'rows' => '3']) }}
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pr-xl-2">
                            <div class="col-3 col-xl-4">
                                <div class='col-form-label font-weight-normal'>
                                    ファイルアップロード
                                    <i class="tooltip-target fas fa-info-circle" style="font-size: initial;" data-tooltip="ドラッグアンドドロップでのアップロードも可能です。"></i>
                                </div>
                            </div>
                            <div class="col-9 col-xl-8">
                                {{ Form::file('csvfile_upload[]', ['id' => 'csvfile_upload', 'class' => 'btn bg-gradient-dark m-0 mb-1', 'multiple' => 'multiple']) }}
                                <div class="invalid-feedback" id="file_error" style="display: none;"></div>
                                <div id="file_name" style="font-size: 0.8rem;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pr-xl-2 align-items-center">
                            <div class="col-3 col-xl-4">
                                {{ Form::label('mailaddress_column', 'メールアドレス記載列', ['class' => 'col-form-label font-weight-normal']) }}
                            </div>
                            <div class="col-3 col-xl-4">
                                {{ Form::text('mailaddress_column', $input_data['mailaddress_column'], ['id' => 'mailaddress_column', 'class' => 'form-control', 'size' => 7, 'placeholder' => '※数値を入力']) }}
                            </div>
                            列目
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pr-xl-2 d-flex align-items-center">
                            <div class="col-3 col-xl-4">
                                {{ Form::label('outputdata_item_type', '出力データ項目', ['class' => 'col-form-label font-weight-normal']) }}
                            </div>
                            <div class="col-9 col-xl-8">
                                @foreach (config('const.csv_cleaning.OUTPUTDATA_TYPE_RADIO_LIST') as $key => $value)
                                    <label class="radio-button form-check-label mr-3">
                                        @if ((int) $input_data['outputdata_item_type'] === $key)
                                            {{ Form::radio('outputdata_item_type', $key, true, ['class' => 'radio-button__input']) }}
                                        @else
                                            {{ Form::radio('outputdata_item_type', $key, false, ['class' => 'radio-button__input']) }}
                                        @endif
                                        <span class="radio-button__icon">{{ $value }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pr-xl-2 d-flex align-items-center">
                            <div class="col-3 col-xl-4">
                                <div class='col-form-label font-weight-normal'>
                                    DLKey入力
                                </div>
                            </div>
                            <div class="col-9 col-xl-8">
                                <div class="d-flex custom-control custom-switch">
                                    @php
                                        $toggle_on = 1;  //トグルをONにした時の値
                                        $toggle_off = 0; //トグルをOFFにした時の値
                                        $toggle_id = 'dlkey_input_type'; //トグルのID
                                        $checkbox_name = $toggle_id; //input(hidden,チェックボックス)のname
                                        $old = old($checkbox_name, $input_data['dlkey_input_type']);

                                        //デフォルトのチェック状態
                                        $check_default = true;
                                        //チェック外されたらOFFにする
                                        if($old == $toggle_off){
                                            $check_default = false;
                                        }
                                    @endphp
                                    {{-- こちらのhidden要素はファサードでの記載を避けてください。valueでoldの値を参照してしまうので。参考: https://qiita.com/snbk/items/e8f3399f9285945b7868 --}}
                                    <input type="hidden" name="{{ $checkbox_name }}" value="{{ $toggle_off }}">
                                    <input type="checkbox" name="{{ $checkbox_name }}" id="{{ $toggle_id }}" class="custom-control-input" value="{{ $toggle_on }}" @if($check_default) checked="checked" @endif>
                                    <label for="{{ $toggle_id }}" class="custom-control-label">
                                        @foreach (config('const.csv_cleaning.DLKEY_INPUT_TYPE_RADIO_LIST') as $key => $value)
                                            @php
                                                $toggle_text_id = $toggle_id.'_unchecked';
                                                if ($key == $toggle_on){
                                                    $toggle_text_id = $toggle_id.'_checked';
                                                }
                                            @endphp
                                            <span id="{{ $toggle_text_id }}" class="d-none">
                                                {{ $value }}
                                            </span>
                                        @endforeach
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col form-group">
                        <div class="row pr-xl-2 d-flex">
                            <div class="col-3 col-xl-4">
                                {{ Form::label('csvdata_duplication_allowtype', 'CSV重複データ', ['class' => 'col-form-label font-weight-normal']) }}
                                <i class="tooltip-target fas fa-exclamation-circle ml-1 text-danger" data-tooltip="「削除しない」を選択すると、処理に時間がかかる場合があります。"></i>
                            </div>
                            <div class="col-9 col-xl-8 mt-1">
                                @foreach (config('const.csv_cleaning.CSVDATA_DUPLICATION_ALLOWTYPE_RADIO_LIST') as $key => $value)
                                    <label class="radio-button form-check-label mr-3">
                                        @if ((int) $input_data['csvdata_duplication_allowtype'] === $key)
                                            {{ Form::radio('csvdata_duplication_allowtype', $key, true, ['class' => 'radio-button__input']) }}
                                        @else
                                            {{ Form::radio('csvdata_duplication_allowtype', $key, false, ['class' => 'radio-button__input']) }}
                                        @endif
                                        <span class="radio-button__icon">{{ $value }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    @if ($use_claim_list)
                        {{-- クレームアドレスリストを照合する顧客に対して表示 --}}
                        <div class="col form-group">
                            <div class="row pr-xl-2 d-flex align-items-center">
                                <div class="col-3 col-xl-4 d-flex align-items-center">
                                    <label for="is_claim_excluded" class="col-form-label font-weight-normal">
                                        クレームアドレス<br>疑惑を除外
                                    </label>
                                    <i class="tooltip-target fas fa-exclamation-circle ml-1 text-danger" data-tooltip="CSVファイル内のアドレスに特定パターンの文字が含まれている場合、精査対象から除外します。"></i>
                                </div>
                                <div class="col-9 col-xl-8">
                                    <div class="d-flex custom-control custom-switch">
                                        @php
                                            $toggle_on = 1;  //トグルをONにした時の値
                                            $toggle_off = 0; //トグルをOFFにした時の値
                                            $toggle_id = 'is_claim_excluded'; //トグルのID
                                            $checkbox_name = $toggle_id; //input(hidden,チェックボックス)のname
                                            $old = old($checkbox_name, $input_data['is_claim_excluded']);

                                            //デフォルトのチェック状態
                                            $check_default = false;
                                            //チェック外されたらOFFにする
                                            if($old == $toggle_on){
                                                $check_default = true;
                                            }
                                        @endphp
                                        <input type="hidden" name="{{ $checkbox_name }}" value="{{ $toggle_off }}">
                                        <input type="checkbox" name="{{ $checkbox_name }}" id="{{ $toggle_id }}" class="custom-control-input" value="{{ $toggle_on }}" @if($check_default) checked="checked" @endif>
                                        <label for="{{ $toggle_id }}" class="custom-control-label">
                                            @foreach (config('const.csv_cleaning.IS_CLAIM_EXCLUDED_RADIO_LIST') as $key => $value)
                                                @php
                                                    $toggle_text_id = $toggle_id.'_unchecked';
                                                    if ($key == $toggle_on){
                                                        $toggle_text_id = $toggle_id.'_checked';
                                                    }
                                                @endphp
                                                <span id="{{ $toggle_text_id }}" class="d-none">
                                                    {{ $value }}
                                                </span>
                                            @endforeach
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- コンポーネントの確認ダイアログを表示する --}}
                <x-check-dialog-button id="check_dialog" client_id="{{ Auth::user()->client_id }}"
                    client_code="{{ $client_code }}" title_text="「結果通知先アドレス」が 空欄 です" text="完了メールが送信されませんが、よろしいですか？" :use_check_box="true" />

                {{-- コンポーネントの確認ダイアログを表示する --}}
                <x-check-dialog-button id="check_same_name_file" title_text="連続で同名ファイルをセットしようとしています" text="セットしてよろしいですか？" />

                <div class="text-center">
                    @if ($can_clean_additional_update)
                        {{-- 追加/更新権限のある顧客に表示 --}}
                        {{ Form::button('アップロード', ['id' => 'btn_upload', 'class' => 'btn bg-gradient-info col-3']) }}
                    @else
                        {{ Form::button('アップロード', ['class' => 'btn bg-gradient-info col-3', 'disabled']) }}
                    @endif
                </div>
            </div>
        </div>
    </div>
    {{ Form::close() }}

    {{ Form::open(['route' => ['csv_cleaning.index'], 'files' => true, 'name' => 'list', 'id' => 'list']) }}
    @csrf
    <div class="overflow-auto mw-100 mt-5">
        <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
            <tbody>
                <tr>
                    <th class="bg-white font-weight-normal">処理ID</th>
                    <th class="bg-white font-weight-normal">CSV登録日時</th>
                    <th class="bg-white font-weight-normal">ファイル名</th>
                    <th class="bg-white font-weight-normal">完了件数</th>
                    <th class="bg-white font-weight-normal">処理状況</th>
                    <th class="bg-white font-weight-normal">DL状況</th>
                    <th class="bg-white font-weight-normal">完了日時</th>
                    <th class="bg-white font-weight-normal">結果通知先アドレス</th>
                    <th class="bg-white font-weight-normal">処理完了データ</th>
                    <th class="bg-white font-weight-normal">操作</th>
                </tr>
                @foreach ($upload_csv_show_data as $data)
                    <tr>
                        <td>
                            {{ $data['log_id'] }}
                        </td>
                        <td>
                            {{ $data['created_at'] }}
                        </td>
                        <td>
                            {{ $data['csvfile_name'] }}
                        </td>
                        <td>
                            {{ $data['complate_count'] }}/{{ $data['data_count'] }}
                        </td>
                        <td id="status{{ $data['log_id'] }}">
                            {{ $data['status'] }}
                        </td>
                        <td>
                            {{ $data['dl_status'] }}
                        </td>
                        <td>
                            {{ $data['complate_date'] }}
                        </td>
                        <td>
                            @foreach ($data['resultnotice_address'] as $address)
                                {{ $address }}@if (!$loop->last)
                                    <br>
                                @endif
                            @endforeach
                        </td>
                        @if ($can_clean_view)
                            {{-- 情報表示権限のある顧客に表示 --}}
                            <td>
                                <div class="d-flex">
                                    @if (config('const.csv_cleaning.USE_CSVCLEANING_AWSCHECK') === true &&
                                            $use_awscleaning === config('const.csv_cleaning.CLEANING_TYPE_CLEAN_PLUS'))
                                        {{ Form::select('csv_download_type' . $data['log_id'], config('const.csv_cleaning.CSV_USEAWS_DOWNLOAD_TYPE_RADIO_LIST'), $csv_download_type_value, ['class' => 'form-control flex-fill', 'id' => 'csv_download_type' . $data['log_id']]) }}
                                    @else
                                        {{ Form::select('csv_download_type' . $data['log_id'], config('const.csv_cleaning.CSV_NOUSEAWS_DOWNLOAD_TYPE_RADIO_LIST'), $csv_download_type_value, ['class' => 'form-control flex-fill', 'id' => 'csv_download_type' . $data['log_id']]) }}
                                    @endif
                                    <button class="btn btn-block bg-gradient-dark btn-xs col-4 ml-2" type="button"
                                        onclick="csvDownload({{ $data['log_id'] }}, '{{ $client_code }}', {{$data['dlkey_input_type']}})"
                                        @disabled($data['status_value'] !== config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE'))>
                                        結果CSV DL
                                    </button>
                                </div>
                            </td>
                        @else
                            {{-- 権限がなければdisabled化 --}}
                            <td>
                                <div class="d-flex">
                                    @if (config('const.csv_cleaning.USE_CSVCLEANING_AWSCHECK') === true &&
                                            $use_awscleaning === config('const.csv_cleaning.CLEANING_TYPE_CLEAN_PLUS'))
                                        {{ Form::select('csv_download_type' . $data['log_id'], config('const.csv_cleaning.CSV_USEAWS_DOWNLOAD_TYPE_RADIO_LIST'), $csv_download_type_value, ['class' => 'form-control flex-fill', 'id' => 'csv_download_type' . $data['log_id']]) }}
                                    @else
                                        {{ Form::select('csv_download_type' . $data['log_id'], config('const.csv_cleaning.CSV_NOUSEAWS_DOWNLOAD_TYPE_RADIO_LIST'), $csv_download_type_value, ['class' => 'form-control flex-fill', 'id' => 'csv_download_type' . $data['log_id']]) }}
                                    @endif
                                    <button class="btn btn-block bg-gradient-dark btn-xs col-4 ml-2" type="button"
                                        onclick="csvDownload({{ $data['log_id'] }}, '{{ $client_code }}', {{$data['dlkey_input_type']}})"
                                        @disabled($data['status_value'] !== config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE'))>
                                        結果CSV DL
                                    </button>
                                </div>
                            </td>
                        @endif

                        @if ($can_clean_additional_update)
                            {{-- 追加/更新権限のある顧客に表示 --}}
                            <td>
                                <button class="btn btn-block bg-gradient-dark btn-xs mb-2" type="button"
                                    onclick="dlkeyDelivery({{ $data['log_id'] }}, '{{ $client_code }}')"
                                    @disabled(
                                        $data['status_value'] !== config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE')
                                        || $data['dlkey_input_type'] === config('const.csv_cleaning.DLKEY_INPUT_TYPE_OFF')
                                    )>
                                    DLkey再送
                                </button>

                                @if ($data['pause'] === config('const.csv_cleaning.PAUSE_NO'))
                                    <button class="btn btn-block bg-gradient-dark btn-xs mb-2" id="btn_pause{{ $data['log_id'] }}"
                                        type="button"
                                        onclick="cleaningPause({{ $data['log_id'] }}, '{{ $client_code }}')"
                                        @disabled($data['status_value'] === config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE') || $data['cancel'] === config('const.csv_cleaning.CANCEL_YES'))>
                                        一時停止
                                    </button>
                                    {{ Form::hidden('pause_type', 0, ['id' => 'pause_type' . $data['log_id']]) }}
                                @else
                                    <button class="btn btn-block bg-gradient-dark btn-xs mb-2" id="btn_pause{{ $data['log_id'] }}"
                                        type="button"
                                        onclick="cleaningPause({{ $data['log_id'] }}, '{{ $client_code }}')"
                                        @disabled($data['status_value'] === config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE') || $data['cancel'] === config('const.csv_cleaning.CANCEL_YES'))>
                                        再開
                                    </button>
                                    {{ Form::hidden('pause_type', 1, ['id' => 'pause_type' . $data['log_id']]) }}
                                @endif

                                <button class="btn btn-block bg-gradient-danger btn-xs" id="btn_cancel{{ $data['log_id'] }}" type="button"
                                    onclick="cleaningCancel({{ $data['log_id'] }}, '{{ $client_code }}')"
                                    @disabled($data['status_value'] === config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE') || $data['cancel'] === config('const.csv_cleaning.CANCEL_YES'))>
                                    キャンセル
                                </button>
                            </td>
                        @else
                            {{-- 権限がなければdisabled化 --}}
                            <td>
                                <button class="btn btn-block bg-gradient-dark btn-xs mb-2" type="button"
                                    onclick="dlkeyDelivery({{ $data['log_id'] }}, '{{ $client_code }}')"
                                    @disabled(
                                        $data['status_value'] !== config('const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE')
                                        || $data['dlkey_input_type'] === config('const.csv_cleaning.DLKEY_INPUT_TYPE_OFF')
                                    )>
                                    DLkey再送
                                </button>

                                @if ($data['pause'] === config('const.csv_cleaning.PAUSE_NO'))
                                    <button class="btn btn-block bg-gradient-dark btn-xs mb-2" id="btn_pause{{ $data['log_id'] }}" type="button" disabled>
                                        一時停止
                                    </button>
                                    {{ Form::hidden('pause_type', 0, ['id' => 'pause_type' . $data['log_id']]) }}
                                @else
                                    <button class="btn btn-block bg-gradient-dark btn-xs mb-2" id="btn_pause{{ $data['log_id'] }}" type="button" disabled>
                                        再開
                                    </button>
                                    {{ Form::hidden('pause_type', 1, ['id' => 'pause_type' . $data['log_id']]) }}
                                @endif

                                <button class="btn btn-block bg-gradient-danger btn-xs" id="btn_cancel{{ $data['log_id'] }}" type="button" disabled>
                                    キャンセル
                                </button>
                            </td>
                        @endif
                        <input type="hidden" id="status_value{{ $data['log_id'] }}" value="{{$data['status_value']}}">
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center align-items-center">
            <div class="mb-3 mr-3">
                <span class="text-black-50">
                    検索結果
                </span>
                <span class="font-weight-bold">
                    {{ number_format($upload_csv_data_paginate->total()) }}
                </span>
                <span class="text-black-50">
                    件
                </span>
            </div>

            {{-- ページネーション --}}
            {{ $upload_csv_data_paginate->links() }}
        </div>
    </div>
    {{ Form::hidden('action_no', 0, ['id' => 'action_no']) }}
    {{ Form::hidden('log_id', 0, ['id' => 'log_id']) }}
    {{ Form::hidden('hdn_client_code', '', ['id' => 'hdn_client_code']) }}
    {{ Form::hidden('set_csv_download_type', 1, ['id' => 'set_csv_download_type']) }}
    {{ Form::close() }}
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/toggle.js') }}"></script>
    <script src="{{ asset('js/tooltip.js') }}"></script>
    <script>
        $(function() {
            // エラーメッセージ表示
            @if (count($errors) > 0)
                @foreach (array_unique($errors->all()) as $error)
                    toastr.error('{{ $error }}');
                @endforeach
            @endif

            // 顧客コードのselect要素を取得
            var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
            var client_code = oClientCodeSelectElement.value;
            // ログインユーザーid
            var user_id = "{{ Auth::user()->id }}";

            // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
            oClientCodeSelectElement.addEventListener('change', function() {
                var sClientCode = oClientCodeSelectElement.value;
                var sUrl = "/csv_cleaning/" + sClientCode
                window.location.href = sUrl;
            });

            // ファイルアップロード時、ファイルサイズチェック・ファイル名表示
            document.getElementById('csvfile_upload').addEventListener('change', function() {
                // ファイル情報
                var files = this.files;
                var length = files.length;
                // ファイルサイズ
                var max_size_B = {{ config('const.MAX_FILE_SIZE_SINGLE') }} * 1024 * 1024;
                var total_max_size_B = {{ config('const.MAX_FILE_SIZE_TOTAL') }} * 1024 * 1024;
                var total_size = 0;

                // エラーメッセージ表示要素
                var file_error_element = document.getElementById('file_error');
                var file_error_name = [];
                // ファイル名表示要素
                var file_name_element = document.getElementById('file_name');
                var file_name = [];
                // アップロードボタン
                var upload_button = document.getElementById('btn_upload');
                // エラーフラグ
                var error_flag_single = false;
                var error_flag_total = false;

                file_name_element.innerHTML = '';

                for (var i = 0; i < length; i++) {
                    // ファイルサイズチェック
                    if (files[i].size > max_size_B) {
                        error_flag_single = error_flag_single || true;
                        file_error_name.push(files[i].name);
                    }

                    // ファイル名を保存
                    file_name.push(files[i].name);
                    // ファイルサイズ合計
                    total_size += files[i].size;
                }

                // 全ファイルの合計サイズが大きすぎる場合
                if (total_size > total_max_size_B) {
                    error_flag_total = error_flag_total || true;
                }

                // 単体のファイルサイズが大きすぎる場合
                if (error_flag_single) {
                    file_error_element.innerHTML = '<strong>以下のファイルサイズが大きすぎます（最大' + {{ config('const.MAX_FILE_SIZE_SINGLE') }} + 'MB）</strong>';
                    file_error_element.style.display = 'block';
                    this.classList.add('is-invalid');
                    file_name_element.innerHTML = file_error_name.join('<br>');
                    upload_button.disabled = true;
                }
                else if(error_flag_total) {
                // 全ファイルの合計サイズが大きすぎる場合
                    file_error_element.innerHTML = '<strong>ファイルの合計サイズが大きすぎます（最大' + {{ config('const.MAX_FILE_SIZE_TOTAL') }} + 'MB）</strong>';
                    file_error_element.style.display = 'block';
                    this.classList.add('is-invalid');
                    file_name_element.innerHTML = file_name.join('<br>');
                    upload_button.disabled = true;
                }
                else if(!error_flag_single && !error_flag_total) {
                // エラーでない場合
                    // エラーメッセージ非表示
                    file_error_element.style.display = 'none';
                    this.classList.remove('is-invalid');
                    // ファイル名表示
                    file_name_element.innerHTML = file_name.join('<br>');
                    // アップロードボタン有効化
                    upload_button.disabled = false;
                }
            });

            // アップロードが成功後ローカルストレージに保存
            @if (isset($upload_flag) && $upload_flag === true)
                // 入力データ
                var input_data = JSON.parse(localStorage.getItem('input_data')) || {};

                // 初期化
                if (!input_data[user_id]) {
                    input_data[user_id] = {};
                }
                if (!input_data[user_id][client_code]) {
                    input_data[user_id][client_code] = {};
                }

                if (input_data[user_id][client_code]) {
                    // メールアドレス記載列
                    input_data[user_id][client_code]['mailaddress_column'] = document.getElementById('mailaddress_column').value;
                    // 結果通知先アドレス
                    input_data[user_id][client_code]['resultnotice_address'] = document.getElementById('resultnotice_address').value;
                    // 出力データ項目
                    input_data[user_id][client_code]['outputdata_item_type'] = document.querySelector('input[name="outputdata_item_type"]:checked').value;
                    // CSV重複データ
                    input_data[user_id][client_code]['csvdata_duplication_allowtype'] = document.querySelector('input[name="csvdata_duplication_allowtype"]:checked').value;
                    // DLKey入力
                    input_data[user_id][client_code]['dlkey_input_type'] = 0;
                    if (document.querySelector('input[name="dlkey_input_type"]:checked')) {
                        // ONの場合
                        input_data[user_id][client_code]['dlkey_input_type'] = document.querySelector('input[name="dlkey_input_type"]:checked').value;
                    }
                    // クレームアドレス疑惑を除外
                    @if ($use_claim_list)
                        input_data[user_id][client_code]['is_claim_excluded'] = 0;
                        if (document.querySelector('input[name="is_claim_excluded"]:checked')) {
                            // ONの場合
                            input_data[user_id][client_code]['is_claim_excluded'] = document.querySelector('input[name="is_claim_excluded"]:checked').value;
                        }
                    @endif

                    // クリーニング種別が「CLEAN+」の場合に表示される項目
                    @if (config('const.csv_cleaning.USE_CSVCLEANING_AWSCHECK') && $use_awscleaning === config('const.csv_cleaning.CLEANING_TYPE_CLEAN_PLUS'))
                        // クリーニング方法
                        input_data[user_id][client_code]['cleaning_processtype'] = document.querySelector('input[name="cleaning_processtype"]:checked').value;
                        // Fromアドレス
                        input_data[user_id][client_code]['from_address'] = document.getElementById('from_address').value;
                    @endif

                    localStorage.setItem('input_data', JSON.stringify(input_data));
                }
            @endif

            // ローカルストレージから入力データを取得
            @if (count($errors) === 0)
                var input_data = JSON.parse(localStorage.getItem('input_data')) || {};
                var exist_user_client_data = input_data[user_id] && input_data[user_id][client_code];

                if (exist_user_client_data) {
                    // メールアドレス記載列
                    if (input_data[user_id][client_code]['mailaddress_column']) {
                        document.getElementById('mailaddress_column').value = input_data[user_id][client_code]['mailaddress_column'];
                    }
                    // 結果通知先アドレス
                    if (input_data[user_id][client_code]['resultnotice_address']) {
                        document.getElementById('resultnotice_address').value = input_data[user_id][client_code]['resultnotice_address'];
                    }
                    // 出力データ項目
                    if (input_data[user_id][client_code]['outputdata_item_type']) {
                        var outputdata_item_type_select = document.querySelector(
                            'input[name="outputdata_item_type"][value="' + input_data[user_id][client_code]['outputdata_item_type'] + '"]'
                        );
                        if (outputdata_item_type_select) {
                            outputdata_item_type_select.checked = true;
                        }
                    }
                    // CSV重複データ
                    if (input_data[user_id][client_code]['csvdata_duplication_allowtype']) {
                        var csvdata_duplication_allowtype_select = document.querySelector(
                            'input[name="csvdata_duplication_allowtype"][value="' + input_data[user_id][client_code]['csvdata_duplication_allowtype'] + '"]'
                        );
                        if (csvdata_duplication_allowtype_select) {
                            csvdata_duplication_allowtype_select.checked = true;
                        }
                    }

                    // DLKey入力（前回の入力がOFFの場合、各値を変更）
                    if (!input_data[user_id][client_code]['dlkey_input_type']) {
                        var toggle_off = 0; // トグルをOFFにした時の値
                        setToggleStatus('dlkey_input_type', toggle_off);
                    }

                    // クレームアドレス疑惑を除外（前回の入力がONの場合、各値を変更）
                    @if ($use_claim_list)
                        if (input_data[user_id][client_code]['is_claim_excluded']) {
                            var toggle_on = 1;  // トグルをONにした時の値
                            setToggleStatus('is_claim_excluded', toggle_on);
                        }
                    @endif

                    // クリーニング種別が「CLEAN+」の場合に表示される項目
                    @if (config('const.csv_cleaning.USE_CSVCLEANING_AWSCHECK') && $use_awscleaning === config('const.csv_cleaning.CLEANING_TYPE_CLEAN_PLUS'))
                        // クリーニング方法
                        if (input_data[user_id][client_code]['cleaning_processtype']) {
                            var cleaning_processtype_select = document.querySelector(
                                'input[name="cleaning_processtype"][value="' + input_data[user_id][client_code]['cleaning_processtype'] + '"]'
                            );
                            if (cleaning_processtype_select) {
                                cleaning_processtype_select.checked = true;
                            }
                        }
                        // Fromアドレス
                        if (input_data[user_id][client_code]['from_address']) {
                            document.getElementById('from_address').value = input_data[user_id][client_code]['from_address'];
                        }
                    @endif
                }
            @endif

            // CSVクリーニング方法の選択肢によってFROMアドレスの表示・非表示を切替
            if($('input[name="cleaning_processtype"]:checked').val() == {{ config('const.csv_cleaning.CLEANING_PROCESSTYPE_LIST_DBONLY') }}){
                $('#from_address').prop('disabled', true);
                $('#div_from_address').hide();
            } else {
                $('#from_address').prop('disabled', false);
                $('#div_from_address').show();
            }

            $("#btn_upload").on("click", function() {
                // フォーム送信前に各確認モーダルを表示
                checkBeforeSubmit();
            });

            // 画面を表示する
            $('body').show();
        });

        // DLkey入力
        let toggle_id = 'dlkey_input_type';
        // トグルボタン横のテキストを表示
        setToggleText(toggle_id);
        // トグルボタンクリック時にチェックボックスの値切替
        $('label[for="' + toggle_id + '"]').on('click', function() {
            changeToggleText(toggle_id);
        });

        @if ($use_claim_list)
            // クレームアドレス疑惑を除外
            let toggle_id_is_claim_excluded = 'is_claim_excluded';
            // トグルボタン横のテキストを表示
            setToggleText(toggle_id_is_claim_excluded);
            // トグルボタンクリック時にチェックボックスの値切替
            $('label[for="' + toggle_id_is_claim_excluded + '"]').on('click', function() {
                changeToggleText(toggle_id_is_claim_excluded);
            });
        @endif

        // コピーボタン押下時の処理
        $('#btn_spfcopy').click(function() {
            // コピー文字を取得
            var sfp_copy_str = $('#set_sfp_copy_str').val();
            $textarea = $('<textarea></textarea>');
            $textarea.text(sfp_copy_str);
            // テキストエリアを挿入
            $(this).append($textarea);
            $textarea.select();
            // コピー
            document.execCommand('copy');

            $textarea.remove();
        });

        // [クリーニング方法]のラジオボタン変更]時の処理
        $('input[name="cleaning_processtype"]:radio').change(function() {
            if($(this).val() == {{ config('const.csv_cleaning.CLEANING_PROCESSTYPE_LIST_DBONLY') }}){
                $('#from_address').prop('disabled', true);
                $('#div_from_address').hide();
            } else {
                $('#from_address').prop('disabled', false);
                $('#div_from_address').show();
            }
        });

        // 「DL key再配送」ボタン押下時の処理
        function dlkeyDelivery(log_id, client_code) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                    type: "post", //形式
                    url: "/csv_cleaning_control", //リクエストURL
                    dataType: 'json',
                    data: {
                        "action_no": 1,
                        "log_id": log_id,
                        "client_code": client_code,
                        "input_dlkey": ""
                    }
                })
                //成功時の処理
                .done((res) => {
                    if (res["check_flg"] == true) {
                        alert("DLkeyを記載したメールを送信しました。");
                    } else {
                        alert("再度【DLkey再配送】ボタンを押下してください。");
                    }
                    $('#action_no').val('1');
                })
                .fail(function(jqXHR, textStatus, errorThrown) {
                    alert("再度【DLkey再配送】ボタンを押下してください。");
                    $('#action_no').val('1');
                });
        }

        //----------------------------------------------------------
        //#概要    「アップロード」ボタンクリック時の確認
        //#引数    無し
        //#返値    無し
        //----------------------------------------------------------
        function checkBeforeSubmit() {
            // dlkey_input_typeのidを取得
            let dlkey_input_type_id = "{{ $toggle_id }}";
            // 結果通知先アドレスが空 かつ dlkey入力がオフ かどうかを判定
            let show_check_dialog_flag = $('#resultnotice_address').val() === '' && !$('#' + dlkey_input_type_id).prop('checked');
            // 連続同名ファイルチェック
            let show_check_same_name_file_flag = checkSameNameFile();

            let showDialogs = async () => {
                // 「結果通知先アドレス」が空欄で問題無いか確認
                if (show_check_dialog_flag) {
                    await new Promise(resolve => {
                        // モーダル表示
                        $('#check_dialog').modal('show');
                        // スキップ or 確認ボタンクリック時にモーダル閉じる
                        $('#check_dialog').one('dialog.skip dialog.confirm', resolve);
                    });
                }

                // 連続で同名のファイルをアップロードしても良いか確認
                if (show_check_same_name_file_flag) {
                    await new Promise(resolve => {
                        // モーダル表示
                        $('#check_same_name_file').modal('show');
                        // 確認ボタンクリック時にモーダル閉じる
                        $('#check_same_name_file').one('dialog.confirm', resolve);
                    });
                }

                // フォーム送信
                $('#upload').submit();
            };

            showDialogs();
        }

        //----------------------------------------------------------
        //#概要    連続で同名のファイルをアップロードしようとしているかチェック
        //#引数    無し
        //#返値    same_name_flag : 同名ファイルがあるかどうかのフラグ
        //----------------------------------------------------------
        function checkSameNameFile() {
            let upload_files = document.getElementById('csvfile_upload').files; // アップロードされたファイル
            let session_file_name = @json(session('csv_cleaning.csvfilename')); // セッションに保存されたファイル名
            let same_name_flag = false;                                         // 同名ファイルがあるかどうかのフラグ
            let upload_file_count = upload_files.length;                        // アップロードされたファイルの数

            // ファイルがアップロードされていない時、又はセッションに保存されたファイル名がない時は処理しない
            if (upload_file_count === 0 || session_file_name === null) {
                return same_name_flag;
            }

            // 「/」で区切られたファイル名を配列に変換
            session_file_name = session_file_name.split('/');
            // アップロードしたファイルの名前を確認
            for (let i = 0; i < upload_file_count; i++) {
                // ファイル名とセッションに保存されたファイル名が一致するかチェック
                if (session_file_name.includes(upload_files[i].name)) {
                    // 一致したらループを抜ける
                    same_name_flag = true;
                    break;
                }
            }

            return same_name_flag;
        }

        //----------------------------------------------------------
        //#概要    「結果CSV DL」ボタン押下時の処理
        //#引数1    log_id              : ログID
        //#引数2    client_code         : 顧客コード
        //#引数3    dlkey_input_type    : DLKeyが必要かどうか（1:必要, 0:不要）
        //#返値     無し
        //----------------------------------------------------------
        function csvDownload(log_id, client_code, dlkey_input_type) {
            var nActionTypeCsvDownload = {{config('const.csv_cleaning.ACTION_TYPE_CSVDOWNLOAD')}};  // アクション番号：ダウンロード

            // DLKey入力がOFFの場合、DLKeyを入力せずにダウンロード
            if (dlkey_input_type == {{ config('const.csv_cleaning.DLKEY_INPUT_TYPE_OFF') }}) {
                submitForCsvDownload(nActionTypeCsvDownload, log_id, client_code);
                return;
            }

            // 以下、DLKey入力がONの場合
            nInputDlkey = window.prompt("DLKeyを入力してください", "");
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                    type: "post", //形式
                    url: `/csv_cleaning_control`, //リクエストURL
                    dataType: 'json',
                    data: {
                        "action_no": nActionTypeCsvDownload,
                        "log_id": log_id,
                        "client_code": client_code,
                        "input_dlkey": nInputDlkey
                    }
                })
                //成功時の処理
                .done((res) => {
                    if (res["check_flg"] == true) {
                        submitForCsvDownload(nActionTypeCsvDownload, res["log_id"], res["client_code"]);
                    } else {
                        alert("入力したDLkeyが間違っています。");
                    }

                })
                .fail(function(jqXHR, textStatus, errorThrown) {
                    alert("再度【結果CSV DL】ボタンを押下してください。");
                });
        }

        //----------------------------------------------------------
        //#概要     CSVダウンロードのためにデータを送信する処理
        //#引数1    p_nActionNo         : アクション番号
        //#引数2    p_nLogId            : ログID
        //#引数3    p_sClientCode       : 顧客コード
        //#返値     無し
        //----------------------------------------------------------
        function submitForCsvDownload (p_nActionNo, p_nLogId, p_sClientCode) {
            $('#action_no').val(p_nActionNo);
            $('#log_id').val(p_nLogId);
            $('#hdn_client_code').val(p_sClientCode);
            var sTargetName = '#csv_download_type' + p_nLogId;
            var nDownloadType = $(sTargetName).val();
            $('#set_csv_download_type').val(nDownloadType);
            $('#list').submit();
        }

        // 「一時停止/再開」ボタン押下時の処理
        function cleaningPause(log_id, client_code) {
            var btn_name = '#pause_type' + log_id;
            var pause_str = "一時停止";
            if ($(btn_name).val() == 1) {
                pause_str = "再開";
            }
            if (confirm(pause_str + "しますが宜しいですか")) {
                var pause_type = 0;
                btn_name = '#pause_type' + log_id;
                if ($(btn_name).val() == 0) {
                    pause_type = 1;
                }
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "post", //形式
                    url: `/csv_cleaning_control`, //リクエストURL
                    dataType: 'json',
                    data: {
                        "action_no": {{config('const.csv_cleaning.ACTION_TYPE_PAUSE')}},
                        "log_id": log_id,
                        "client_code": client_code,
                        "input_dlkey": "",
                        "pause_type": pause_type
                    }
                })
                //成功時の処理
                .done((res) => {
                    if (res["check_flg"] == true) {
                        btn_name = '#btn_pause' + res["log_id"];
                        var status_id = '#status' + res["log_id"];
                        if (res["pause_type"] == 0) {
                            // ボタンの内容を変更
                            $(btn_name).text("一時停止");
                            btn_name = '#pause_type' + log_id;
                            $(btn_name).val(0);

                            // 処理状況の文言を変更
                            var status = $("#status_value" + res["log_id"]).val();
                            var status_list = <?=json_encode(config("const.csv_cleaning.STATUS_LIST")) ?>;
                            var status_name = status_list[status];
                            $(status_id).text(status_name);
                        } else {
                            // ボタンの内容を変更
                            $(btn_name).text("再開");
                            btn_name = '#pause_type' + log_id;
                            $(btn_name).val(1);

                            // 処理状況の文言を変更
                            $(status_id).text("{{config("const.csv_cleaning.PAUSE_STATUS_NAME")}}");
                        }
                        alert("CSVクリーニングを" + pause_str + "しました。");
                    } else {
                        alert("再度【" + pause_str + "】ボタンを押下してください。");
                    }
                })
                .fail(function(jqXHR, textStatus, errorThrown) {
                    alert("再度【" + cancel_str + "】ボタンを押下してください。");
                });
            }
        }

        // 「キャンセル」ボタン押下時の挙動
        function cleaningCancel(log_id, client_code) {
            var cancel_str = "キャンセル";

            if (confirm(cancel_str + "しますが宜しいですか")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "post", //形式
                    url: `/csv_cleaning_control`, //リクエストURL
                    dataType: 'json',
                    data: {
                        "action_no": {{config('const.csv_cleaning.ACTION_TYPE_CANCEL')}},
                        "log_id": log_id,
                        "client_code": client_code,
                        "input_dlkey": ""
                    }
                })
                //成功時の処理
                .done((res) => {
                    if (res["check_flg"] == true) {
                        // 対象のキャンセルボタンをdisable化する
                        var cancel_btn_name = '#btn_cancel' + res["log_id"];
                        $(cancel_btn_name).prop('disabled', true);

                        // 対象の一時停止/再開ボタンをdisable化する
                        var pause_btn_name = '#btn_pause' + res["log_id"];
                        $(pause_btn_name).prop('disabled', true);

                        // 処理状況の文言を変更
                        var status_id = '#status' + res["log_id"];
                        $(status_id).text("{{config("const.csv_cleaning.CANCEL_STATUS_NAME")}}");
                        alert("CSVクリーニングを" + cancel_str + "しました。");
                    } else {
                        alert("再度【" + cancel_str + "】ボタンを押下してください。");
                    }
                })
                .fail(function(jqXHR, textStatus, errorThrown) {
                    alert("再度【" + cancel_str + "】ボタンを押下してください。");
                });
            }
        }
    </script>
@stop
