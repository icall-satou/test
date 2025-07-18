@extends('adminlte::page')

@section('title', 'ウォームアップ設定')

@section('content_header')
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    {{-- コンポーネントの確認ダイアログを表示する --}}
    <x-check-dialog-button id="check_duplicate" title_text="設定済みのウォームアップ設定と競合します。" text="セットしてよろしいでしょうか？" />

    <div class="container col-12 col-xl-8 mx-0 px-0 pt-3">
        {{ Form::open(['route' => 'warmup_setting.store', 'id' => 'warmup-setting-form']) }}

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    ウォームアップ配信設定
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- ローカルパート -->
                    <div class="col-12 mb-3">
                        <div class="row">
                            {{ Form::label('local_part', 'ローカルパート', ['class' => 'col-form-label col-4 font-weight-normal']) }}
                            <div class="col-5">
                                {{ Form::text('local_part', old('local_part', $local_part), ['class' => 'form-control', 'id' => 'local_part']) }}
                            </div>
                        </div>
                    </div>

                    <!-- Fromドメイン -->
                    <div class="col-12 mb-3">
                        <div class="row">
                            {{ Form::label('from_domain', 'Fromドメイン', ['class' => 'col-form-label col-4 font-weight-normal']) }}
                            <div class="col-4">
                                {{ Form::select('from_domain', $from_domain_list ?? [], old('from_domain', $from_domain), ['class' => 'form-control', 'id' => 'from_domain']) }}
                            </div>
                        </div>
                    </div>

                    <!-- 宛先アドレスグループ -->
                    <div class="col-12 mb-3">
                        <div class="row">
                            {{ Form::label('address_group_id', '宛先アドレスグループ', ['class' => 'col-form-label col-4 font-weight-normal']) }}
                            <div class="col-5 mr-2">
                                {{ Form::select('address_group_id', $warmup_address_group ?? [], old('address_group_id', $default_address_group_id), ['class' => 'form-control', 'id' => 'address_group_id']) }}
                            </div>
                            <div class="col-2">
                                <a href="{{ route('warmup_address_group.index') }}" class="btn bg-gradient-dark">グループ設定</a>
                            </div>
                        </div>
                    </div>

                    <!-- メール内容グループ -->
                    <div class="col-12 mb-3">
                        <div class="row">
                            {{ Form::label('mail_content_group_id', 'メール内容グループ', ['class' => 'col-form-label col-4 font-weight-normal']) }}
                            <div class="col-5 mr-2">
                                {{ Form::select('mail_content_group_id', $warmup_mail_group ?? [], old('mail_content_group_id', $default_mail_content_group_id), ['class' => 'form-control', 'id' => 'mail_content_group_id']) }}
                            </div>
                            <div class="col-2">
                                <a href="{{ route('warmup_mail_group.index') }}" class="btn bg-gradient-dark">グループ設定</a>
                            </div>
                        </div>
                    </div>

                    <!-- スケジュールグループ -->
                    <div class="col-12 mb-3">
                        <div class="row">
                            {{ Form::label('schedule_group_id', 'スケジュールグループ', ['class' => 'col-form-label col-4 font-weight-normal']) }}
                            <div class="col-5 mr-2">
                                {{ Form::select('schedule_group_id', $warmup_schedule_group ?? [], old('schedule_group_id', $default_schedule_group_id), ['class' => 'form-control', 'id' => 'schedule_group_id']) }}
                            </div>
                            <div class="col-2">
                                <a href="{{ route('warmup_schedule_group.index') }}"
                                    class="btn bg-gradient-dark">グループ設定</a>
                            </div>
                        </div>
                    </div>

                    <!-- 開始日 -->
                    <div class="col-12 mb-3">
                        <div class="row">
                            {{ Form::label('start_date', '開始日', ['class' => 'col-form-label col-4 font-weight-normal']) }}
                            <div class="col-3">
                                <x-calendar name="start_date" id="start_date" :calendar_type="config('const.CALENDAR_TYPE.DAY')" :post_data="$start_date ?? ''" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ウォームアップ セットボタン -->
                <div class="text-center mt-4">
                    <button type="button" id="submit-btn" class="btn bg-gradient-info px-5">ウォームアップ セット</button>
                </div>
            </div>
        </div>

        {{ Form::close() }}
    @stop

    @section('js')
        <script src="{{ asset('js/toggle.js') }}"></script>
        <script src="{{ asset('js/tooltip.js') }}"></script>
        <script>
            $(function() {
                // エラーメッセージ表示
                @if (count($errors) > 0)
                    @foreach (array_reverse($errors->all()) as $error)
                        toastr.error('{{ $error }}');
                    @endforeach
                @endif
                // 成功メッセージ表示
                @if (session('message'))
                    toastr.success('{{ session('message') }}');
                @endif

                // セットボタンクリック時の処理
                $('#submit-btn').on('click', function(e) {
                    e.preventDefault();

                    // フォームの入力値を取得
                    const formData = {
                        local_part: $('#local_part').val(),
                        from_domain: $('#from_domain').val(),
                        schedule_group_id: $('#schedule_group_id').val(),
                        client_code: '{{ $client_code }}',
                        _token: '{{ csrf_token() }}'
                    };

                    // バリデーション
                    if (!formData.local_part || !formData.from_domain || !formData.schedule_group_id) {
                        // 必須項目が入力されていない場合はフォームのsubmitを実行
                        $('#warmup-setting-form').submit();
                        return;
                    }

                    // 重複チェックAPIを呼び出し
                    $.ajax({
                        url: '{{ route('warmup_setting.check_duplicate') }}',
                        type: 'POST',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                if (response.has_duplicates) {
                                    // 重複がある場合、確認ダイアログを表示
                                    $('#check_duplicate').modal('show');
                                } else {
                                    // 重複がない場合、確認フラグをセットせずにフォーム送信
                                    $('#warmup-setting-form').submit();
                                }
                            } else {
                                // APIエラーの場合
                                toastr.error(response.message || 'エラーが発生しました。');
                            }
                        },
                        error: function() {
                            toastr.error('通信エラーが発生しました。');
                        }
                    });
                });

                // 確認ダイアログで「はい」をクリックしたときの処理
                $('#check_duplicate').on('dialog.confirm', function() {
                    // フォームを送信
                    $('#warmup-setting-form').submit();
                });
            });
        </script>
    @stop
