@php
    use App\Libs\CommonStringClass;
@endphp

@extends('adminlte::page')

@section('title', 'CHECK+設定')

@section('content_header')
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="container mx-0 px-0 pt-3">
        {{ Form::open(['route' => 'setting.index']) }}

        <div class="card">
            {{-- 管理コード（クライアントコード） --}}
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-building mr-1"></i>
                    管理コード
                </div>
                <div class="card-tools">
                    {{-- 最小化ボタン --}}
                    <button type="button" class="btn btn-tool my-0 py-0" data-card-widget="collapse">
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
                    CHECK+設定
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
                <div class="callout callout-info">
                    「着弾成功率」項目には、各キャリア 0～99.9 の数値を入力してください。<br>
                    着弾成功率の設定値以下になった場合、通知先メールアドレスへ通知されます。<br>
                    空の場合は、そのキャリアは通知されません。
                </div>
                <div class="row my-4">
                    <div class="col-md-7">
                        <div class="form-group m-0 mb-3">
                            <div class="row d-flex align-items-center">
                                {{ Form::label('email_notification', 'メール通知', ['class' => 'col-form-label col-md-4 font-weight-normal']) }}
                                <div class="col-auto">
                                    @foreach (config('const.setting.MAIL_NOTIFICATION') as $key => $value)
                                        <label class="radio-button form-check-label mr-3">
                                            @if ($key === 1)
                                                {{ Form::radio('email_notification', $key, old('email_notification', $email_notification === '' ? true : old('email_notification', $email_notification === "$key" ? true : false))) }}
                                            @else
                                                {{ Form::radio('email_notification', $key, old('email_notification', $email_notification === "$key" ? true : false)) }}
                                            @endif
                                            {{ $value }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="form-group m-0 mb-3">
                            <div class="row input-group">
                                {{ Form::label('rate_list', '通知対象送信数', ['class' => 'col-form-label col-md-4 font-weight-normal']) }}
                                <div class="col-md-2">
                                    {{ Form::text('email_notification_threshold', old('email_notification_threshold', $email_notification_threshold), ['class' => 'form-control', 'placeholder' => '1']) }}
                                </div>
                                <div class="col-md-2 d-flex align-items-center">通以上</div>
                            </div>
                        </div>

                        @foreach (old('mail_address', $mail_address) as $key => $value)
                            <div class="form-group m-0 mb-3 mail_parent" id="register_mail">
                                <div class="row input-group align-items-center">
                                    @if ($key === 0)
                                        {{ Form::label('mail_address', '通知先メールアドレス', ['class' => 'col-form-label col-md-4 mail_form_label font-weight-normal']) }}
                                    @else
                                        {{ Form::label('mail_address', '通知先メールアドレス', ['class' => 'col-form-label col-md-4 mail_form_label font-weight-normal', 'style' => 'visibility:hidden']) }}
                                    @endif
                                    <div class="col-md-6">
                                        {{ Form::text("mail_address[$key]", old("mail_address.$key", $value), ['id' => 'mail_address', 'class' => 'form-control', 'placeholder' => 'test@test.com']) }}
                                    </div>
                                    <div class="d-flex align-items-center col-md-2">
                                        {{ Form::button('＋', ['class' => 'btn rounded-circle btn-xs btn-block bg-gradient-info add m-0 mr-2 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                        {{ Form::button('－', ['class' => 'btn rounded-circle btn-xs btn-block bg-gradient-info del m-0 mr-2 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="form-group m-0 mb-3 mail_parent" id="add_mail" style="display: none;">
                            <div class="row input-group align-items-center">
                                {{ Form::label('mail_address', '通知先メールアドレス', ['class' => 'col-form-label col-md-4 mail_form_label font-weight-normal', 'style' => 'visibility:hidden']) }}
                                <div class="col-md-6">
                                    {{ Form::text('add_mail_address', '', ['id' => 'add_mail_address', 'class' => 'form-control']) }}
                                </div>
                                <div class="d-flex align-items-center col-md-2">
                                    {{ Form::button('＋', ['class' => 'btn rounded-circle btn-xs btn-block bg-gradient-info add m-0 mr-2 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                    {{ Form::button('－', ['class' => 'btn rounded-circle btn-xs btn-block bg-gradient-info del m-0 mr-2 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                </div>
                            </div>
                        </div>
                        <div class="form-group m-0 mb-3">
                            <div class="row">
                                {{ Form::label('rate_list', 'FROMドメイングループ', ['class' => 'col-form-label col-md-4 font-weight-normal']) }}
                                @can('auth_additional_update', 'CHECK')
                                    {{-- 顧客の権限が追加/更新権限以上の時 --}}
                                    <a href={{ route('from_domain_group_manage.index', ['client_code' => $client_code]) }}
                                        class="btn bg-gradient-info">編集</a>
                                @else
                                    {{ Form::button('編集', ['class' => 'btn bg-gradient-info', 'disabled']) }}
                                @endcan
                            </div>
                        </div>

                    </div>

                    <div class="col-md-5">
                        <div class="col form-group">
                            <div class="row pr-sm-2">
                                <div class="col-form-label col-md-3">
                                    {{ Form::label('carrier_list', 'キャリア', ['class' => 'mb-0']) }}
                                </div>
                                <div class="col-form-label col-4 col-sm-4 col-md-3 col-xl-5">
                                    {{ Form::label('rate_list', '着弾成功率', ['class' => 'mb-0']) }}
                                </div>
                                <div class="col-form-label col-1 col-sm-3 col-md-2 col-xl-4">
                                    {{ Form::label('spam', '迷惑メール', ['class' => 'mb-0']) }}
                                </div>
                            </div>
                        </div>
                        @foreach (config('const.CARRIER_LIST') as $key => $value)
                            <div class="col form-group">
                                <div class="row pr-sm-2">
                                    {{ Form::label('rate', $value, ['class' => 'col-form-label col-md-3 font-weight-normal']) }}
                                    <div class="col-4 col-sm-4 col-md-3 col-xl-5">
                                        @php $value = CommonStringClass::replacePeriodToUnderscore($value); @endphp
                                        {{ Form::text("rate[$value]", old("rate[$value]", !empty($rate[$value]) ? number_format($rate[$value], 1) : ''), ['class' => 'form-control', 'placeholder' => '80.0']) }}
                                    </div>
                                    <div class="col-1 col-sm-3 col-md-2 col-xl-4">
                                        @if (in_array($value, config('const.setting.SPAM_DECISION_CARRIER_LIST')))
                                            {{ Form::button(config('const.setting.SPAM_DECISION_TEXT.' . old("without_spam_flag.$value", $without_spam_flag[$value])), ['id' => 'btn_CheckContainSpam_' . $value, 'class' => 'btn bg-gradient-info btn_CheckContainSpam btn-block', 'data-carrier' => $value]) }}
                                            {{ Form::hidden("without_spam_flag[$value]", old("without_spam_flag.$value", $without_spam_flag[$value]), ['id' => 'hdn_CheckContainSpam_' . $value]) }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="text-center">
                    @can('auth_additional_update', 'CHECK')
                        {{-- 顧客の権限が追加/更新権限以上の時 --}}
                        {{ Form::submit('設定', ['class' => 'btn bg-gradient-success col-3']) }}
                    @else
                        {{ Form::button('設定', ['class' => 'btn bg-gradient-success col-3', 'disabled']) }}
                    @endcan
                </div>
            </div>
        </div>

        {{ Form::close() }}
    @stop

    @section('js')
        <script>
            $(function() {
                // メールアドレス入力欄数
                var mail_counter = {{ count(old('mail_address', $mail_address)) }};

                // 「＋」（追加）ボタンをクリックした時の挙動
                $(document).on("click", ".add", function() {
                    // メールアドレス入力項目の複製
                    var add_mail_element = document.getElementById('add_mail');
                    var clone_element = add_mail_element.cloneNode(true);

                    // 親要素のid書き換え
                    clone_element.id = "register_mail" + mail_counter;
                    clone_element.style.display = '';
                    // メールアドレス入力欄を追加
                    var add_target = $(this).parents(".mail_parent");
                    add_target.after(clone_element);

                    // 追加したメール入力項目の要素書き換え
                    var clone_mail_elememt = document.querySelector('#' + clone_element.id +
                        ' #add_mail_address');
                    var clone_mail_id = clone_mail_elememt.id
                    // nameを変更
                    $("#" + clone_mail_id).attr("name", "mail_address[" + mail_counter + "]");
                    // idを変更
                    clone_mail_elememt.id = "mail_address" + mail_counter;

                    mail_counter += 1;
                });
                // 「－」（削除）ボタンをクリックした時の挙動
                $(document).on("click", ".del", function() {
                    // メールアドレス入力欄の数を取得
                    var mail_element_count = $("[id^='register_mail']").length;
                    if (mail_element_count !== 1) {
                        // メールアドレス入力欄が1つではない場合、削除対象の入力欄を削除する
                        var remove_target = $(this).parents(".mail_parent");
                        $(remove_target).remove();

                        // 通知先メールアドレス入力項目の一番最初のラベル表示
                        var first_mail_lavel = document.getElementsByClassName("mail_form_label").item(0);
                        first_mail_lavel.style.visibility = "visible";
                    }
                });

                // 顧客コードのselect要素を取得
                var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
                // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
                oClientCodeSelectElement.addEventListener('change', function() {
                    var sClientCode = oClientCodeSelectElement.value;
                    var sUrl = "/setting/" + sClientCode;
                    window.location.href = sUrl;
                });

                // 迷惑メール判定設定変更時
                $(document).on("click", ".btn_CheckContainSpam", function() {
                    var sButtonId = $(this).attr('id'); // 迷惑メール判定ボタンID
                    var oElement = document.getElementById(sButtonId);
                    var sCarrier = oElement.dataset.carrier; // 編集中のキャリア名
                    var nValue = {{ config('const.setting.CONTAIN_SPAM_FLAG_ID') }}; // hdden要素に設定する値

                    // ボタン内の表示文言変更
                    if (oElement.textContent ===
                        "{{ config('const.setting.SPAM_DECISION_TEXT.' . config('const.setting.CONTAIN_SPAM_FLAG_ID')) }}"
                    ) {
                        // 含む ⇒ 含まない
                        oElement.textContent =
                            "{{ config('const.setting.SPAM_DECISION_TEXT.' . config('const.setting.WITHOUT_SPAM_FLAG_ID')) }}";
                        nValue = {{ config('const.setting.WITHOUT_SPAM_FLAG_ID') }};
                    } else {
                        // 含まない ⇒ 含む
                        oElement.textContent =
                            "{{ config('const.setting.SPAM_DECISION_TEXT.' . config('const.setting.CONTAIN_SPAM_FLAG_ID')) }}";
                    }

                    // 送信値変更
                    var sHdnValueId = "hdn_CheckContainSpam_" + sCarrier;
                    var oHdnValueElement = document.getElementById(sHdnValueId);
                    oHdnValueElement.value = nValue;

                });
            });
        </script>
    @stop
