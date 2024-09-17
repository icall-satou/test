@php
    use App\Libs\CommonStringClass;
@endphp

@extends('adminlte::page')

@section('title', 'CHECK+設定')

@section('content_header')
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="container col-12 col-xl-8 mx-0 px-0 pt-3">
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
                <div class="row mb-4">
                    <div class="col-12 col-xl-7">
                        <div class="col-form-label font-weight-bold text-dark mb-3">
                            通知設定
                        </div>
                        <div class="form-group m-0 mb-3">
                            <div class="row align-items-center">
                                <div class="col-3 col-xl-4">
                                    <div class='col-form-label font-weight-normal'>
                                        メール通知
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="d-flex custom-control custom-switch">
                                        @php
                                            $toggle_on = 1;  //トグルをONにした時の値
                                            $toggle_off = 0; //トグルをOFFにした時の値
                                            $toggle_id = 'email_notification'; //トグルのID
                                            $checkbox_name = $toggle_id; //input(hidden,チェックボックス)のname
                                            $old = old($checkbox_name, $email_notification);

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
                                            @foreach (config('const.setting.MAIL_NOTIFICATION') as $key => $value)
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
                        <div class="form-group m-0 mb-3">
                            <div class="row input-group w-100">
                                <div class="col-3 col-xl-4">
                                    {{ Form::label('rate_list', '通知対象送信数', ['class' => 'col-form-label font-weight-normal']) }}
                                </div>
                                <div class="col-2">
                                    {{ Form::text('email_notification_threshold', old('email_notification_threshold', $email_notification_threshold), ['class' => 'form-control', 'placeholder' => '1']) }}
                                </div>
                                <div class="d-flex align-items-center">
                                    通以上
                                </div>
                            </div>
                        </div>
                        @foreach (old('mail_address', $mail_address) as $key => $value)
                            <div class="form-group m-0 mb-3 mail_parent" id="register_mail">
                                <div class="row input-group align-items-center">
                                    <div class="col-3 col-xl-4">
                                        @if ($key === 0)
                                            {{ Form::label('mail_address', '通知先メールアドレス', ['class' => 'col-form-label font-weight-normal']) }}
                                        @else
                                            {{ Form::label('mail_address', '通知先メールアドレス', ['class' => 'col-form-label font-weight-normal', 'style' => 'visibility:hidden']) }}
                                        @endif
                                    </div>
                                    <div class="col-6 col-xl-6">
                                        {{ Form::text("mail_address[$key]", old("mail_address.$key", $value), ['id' => 'mail_address', 'class' => 'form-control', 'placeholder' => 'test@test.com']) }}
                                    </div>
                                    <div class="col-3 col-xl-2 d-flex align-items-center">
                                        {{ Form::button('＋', ['class' => 'btn rounded-circle btn-xs btn-block bg-gradient-dark add m-0 mr-2 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                        {{ Form::button('－', ['class' => 'btn rounded-circle btn-xs btn-block bg-gradient-dark del m-0 mr-2 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="form-group m-0 mb-3 mail_parent" id="add_mail" style="display: none;">
                            <div class="row input-group align-items-center">
                                <div class="col-3 col-xl-4">
                                    {{ Form::label('mail_address', '通知先メールアドレス', ['class' => 'col-form-label font-weight-normal', 'style' => 'visibility:hidden']) }}
                                </div>
                                <div class="col-6 col-xl-6">
                                    {{ Form::text('add_mail_address', '', ['id' => 'add_mail_address', 'class' => 'form-control']) }}
                                </div>
                                <div class="col-3 col-xl-2 d-flex align-items-center col-2">
                                    {{ Form::button('＋', ['class' => 'btn rounded-circle btn-xs btn-block bg-gradient-dark add m-0 mr-2 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                    {{ Form::button('－', ['class' => 'btn rounded-circle btn-xs btn-block bg-gradient-dark del m-0 mr-2 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                </div>
                            </div>
                        </div>
                        <div class="form-group m-0 mb-3">
                            <div class="row input-group align-items-center">
                                <div class="col-3 col-xl-4">
                                    {{ Form::label('rate_list', 'FROMドメイングループ', ['class' => 'col-form-label font-weight-normal']) }}
                                </div>
                                <div class="col-9 col-xl-8">
                                    @can('auth_additional_update', 'CHECK')
                                        {{-- 顧客の権限が追加/更新権限以上の時 --}}
                                        <a href={{ route('from_domain_group_manage.index', ['client_code' => $client_code]) }}
                                            class="btn bg-gradient-dark">編集</a>
                                    @else
                                        {{ Form::button('編集', ['class' => 'btn bg-gradient-dark', 'disabled']) }}
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-xl-5 mt-4 mt-xl-0">
                        <div class="col-form-label font-weight-bold text-dark mb-3">
                            通知基準設定
                        </div>
                        <div class="form-group m-0 mb-3 border border-top-0 border-left-0 border-right-0" style="border-color: #c5c5c5;">
                            <div class="row input-group">
                                <div class="col-3">
                                    {{ Form::label('carrier_list', 'キャリア', ['class' => 'col-form-label font-weight-normal mb-0', 'style' => 'color: #c5c5c5;']) }}
                                </div>
                                <div class="col-6 col-xl-5 d-flex align-items-center">
                                    {{ Form::label('rate_list', '着弾成功率', ['class' => 'col-form-label font-weight-normal mb-0', 'style' => 'color: #c5c5c5;']) }}
                                    <i class="fas fa-info-circle ml-1" style="color: #c5c5c5;" data-tooltip="着弾成功率の設定値以下になった場合、<br>通知先メールアドレスへ通知されます。<br>着弾成功率が空の場合通知されません。"></i>
                                </div>
                                <div class="col-3 col-xl-4">
                                    {{ Form::label('spam', '迷惑メール', ['class' => 'col-form-label font-weight-normal mb-0', 'style' => 'color: #c5c5c5;']) }}
                                </div>
                            </div>
                        </div>
                        @foreach (config('const.CARRIER_LIST') as $key => $value)
                            <div class="form-group m-0 mb-3">
                                <div class="row input-group align-items-center">
                                    <div class="col-3">
                                        {{ Form::label('rate', $value, ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-6 col-xl-5">
                                        @php $value = CommonStringClass::replacePeriodToUnderscore($value); @endphp
                                        {{ Form::text("rate[$value]", old("rate[$value]", !empty($rate[$value]) ? number_format($rate[$value], 1) : ''), ['class' => 'form-control', 'placeholder' => '0～99.9で入力']) }}
                                    </div>
                                    <div class="col-3 col-xl-4">
                                        @if (in_array($value, config('const.setting.SPAM_DECISION_CARRIER_LIST')))
                                            <div class="d-flex custom-control custom-switch">
                                                @php
                                                    $toggle_on = config('const.setting.CONTAIN_SPAM_FLAG_ID');  //トグルをONにした時の値
                                                    $toggle_off = config('const.setting.WITHOUT_SPAM_FLAG_ID'); //トグルをOFFにした時の値
                                                    $toggle_id = 'hdn_CheckContainSpam_' . $value; //トグルのID
                                                    $checkbox_name = 'without_spam_flag[' . $value . ']'; //input(hidden,チェックボックス)のname
                                                    $old = old("without_spam_flag.$value", $without_spam_flag[$value]);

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
                                                    @foreach (config('const.setting.SPAM_DECISION_TEXT') as $key => $value)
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
                        {{ Form::submit('設定', ['class' => 'btn bg-gradient-info col-3']) }}
                    @else
                        {{ Form::button('設定', ['class' => 'btn bg-gradient-info col-3', 'disabled']) }}
                    @endcan
                </div>
            </div>
        </div>

        {{ Form::close() }}
    @stop

    @section('js')
        <script src="{{ asset('js/customize.js') }}"></script>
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

                // ツールチップを表示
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
                            maxWidth: 'none', //max-width無効化
                            zIndex: '1', // 他UIより前に出す
                            fontSize: '0.8rem', // fontサイズ縮小
                            textAlign: 'left', //左寄せ
                        })
                        .fadeIn(200);
                }, function() {
                    // マウスアウト時にツールチップを非表示にする
                    $('#tooltip').hide();
                });

                // メール通知
                let toggle_id = 'email_notification';
                // トグルボタン横のテキストを表示
                setToggleText(toggle_id);
                // トグルボタンクリック時にチェックボックスの値切替
                $('label[for="' + toggle_id + '"]').on('click', function() {
                    changeToggleText(toggle_id);
                });

                // 迷惑メール設定
                const carriers = ['docomo', 'gmail', 'yahoo', 'other'];
                carriers.forEach(function(carrier) {
                    // トグルボタン横のテキストを表示
                    setToggleText('hdn_CheckContainSpam_' + carrier);
                    // トグルボタンクリック時にチェックボックスの値切替
                    $('label[for="hdn_CheckContainSpam_' + carrier + '"]').on('click', function() {
                        changeToggleText('hdn_CheckContainSpam_' + carrier);
                    });
                });
            });
        </script>
    @stop
