@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', 'IPアドレス管理')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="container col-12 col-xl-7 mx-0 px-0 pt-3">
        {{ Form::open(['route' => 'ip_address_management.insert']) }}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    閲覧許可IP
                </div>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus">
                        </i>
                    </button>
                </div>
            </div>

            <div class="card-body" style="display: block;">
                <div class="row form-group align-items-center">
                    {{ Form::label('carrier', '許可IPアドレス', ['class' => 'col-2 col-form-label font-weight-normal']) }}
                    <div class="col-10 input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-laptop"></i></span>
                        </div>
                        {{ Form::text('txt_AllowIpAddress', old('txt_AllowIpAddress', ''), ['class' => 'form-control', 'autocomplete' => 'off', 'data-inputmask' => "'alias': 'ip'"]) }}
                    </div>
                </div>

                <div class="row form-group">
                    {{ Form::label('send_type', 'メモ', ['class' => 'col-2 col-form-label font-weight-normal']) }}
                    <div class="col-10 input-group">
                        {{ Form::text('txt_Comment', old('txt_Comment', ''), ['class' => 'form-control ', 'autocomplete' => 'off', 'placeholder' => '40字まで']) }}
                    </div>
                </div>

                <div class="text-center">
                    @can('auth_additional_update', 'OTHER')
                        {{ Form::submit('登録', ['class' => 'btn bg-gradient-info col-3']) }}
                    @else
                        {{ Form::submit('登録', ['class' => 'btn bg-gradient-info col-3', 'disabled']) }}
                    @endcan
                </div>
            </div>
        </div>
        {{ Form::close() }}
    </div>

    <div class="col-12 col-xl-11 mt-5">
        <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
            <thead>
                <th class="bg-white font-weight-normal">許可IPアドレス</th>
                <th class="bg-white font-weight-normal">メモ</th>
                <th class="bg-white font-weight-normal">操作</th>
            </thead>
            <tbody>
                @if ($ip_address_management_data->count() === 0)
                    <tr>
                        <td colspan="3">
                            許可IPアドレスの設定はありません。
                        </td>
                    </tr>
                @endif
                @can('auth_view', 'OTHER')
                    {{ Form::open(['route' => 'ip_address_management.update', 'id' => 'form_edit']) }}
                    {{ Form::hidden('hdn_EditSettingId', '0', ['id' => 'hdn_EditSettingId']) }}
                    {{ Form::hidden('hdn_AllowIpAddress', '', ['id' => 'hdn_AllowIpAddress']) }}
                    {{ Form::hidden('hdn_Comment', '', ['id' => 'hdn_Comment']) }}
                    @foreach ($ip_address_management_data as $data)
                        <tr>
                            <td width="200">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-laptop"></i></span>
                                    </div>
                                    {{ Form::text('txt_AllowIpAddress' . $data->id, old('txt_AllowIpAddress' . $data->id, $data->ip_address), ['class' => 'form-control', 'id' => 'txt_AllowIpAddress' . $data->id, 'autocomplete' => 'off', 'data-inputmask' => "'alias': 'ip'"]) }}
                                </div>
                            </td>
                            <td>
                                {{ Form::text('txt_Comment' . $data->id, old('txt_Comment' . $data->id, $data->comment), ['class' => 'form-control ', 'id' => 'txt_Comment' . $data->id, 'autocomplete' => 'off', 'placeholder' => '40字まで']) }}
                            </td>
                            <td width="200">
                                <div class="d-flex justify-content-center">
                                    @can('auth_delete', 'OTHER')
                                        {{ Form::submit('設定', ['class' => 'col-4 btn bg-gradient-dark btn-block btn-xs m-2', 'data-id' => $data->id, 'onclick' => 'return actionUpdate(this)']) }}
                                        {{ Form::button('削除', ['class' => 'col-4 btn bg-gradient-danger btn-block btn-xs m-2', 'data-id' => $data->id, 'onclick' => 'return actionDelete(this)']) }}
                                    @elsecan('auth_additional_update', 'OTHER')
                                        {{ Form::submit('設定', ['class' => 'col-4 btn bg-gradient-dark btn-block btn-xs m-2', 'data-id' => $data->id, 'onclick' => 'return actionUpdate(this)']) }}
                                        {{ Form::button('削除', ['class' => 'col-4 btn bg-gradient-danger btn-block btn-xs m-2', 'disabled']) }}
                                    @else
                                        {{ Form::button('設定', ['class' => 'col-4 btn bg-gradient-dark btn-block btn-xs m-2', 'disabled']) }}
                                        {{ Form::button('削除', ['class' => 'col-4 btn bg-gradient-danger btn-block btn-xs m-2', 'disabled']) }}
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    {{ Form::close() }}
                @else
                    <tr>
                        <td colspan="3">
                            表示権限がありません。
                        </td>
                    </tr>
                @endcan
            </tbody>
        </table>
    </div>
@stop

@section('js')
    <script src="{{ asset('/js/jquery.inputmask.min.js') }}" type="text/javascript"></script>
    <script type='text/javascript'>
        $(function() {
            // エラーメッセージ表示
            @if (count($errors) > 0)
                @foreach (array_unique($errors->all()) as $error)
                    toastr.error('{{ $error }}');
                @endforeach
            @endif
            // 成功メッセージ表示
            @if (session('message') && session('message_type'))
                @if (session('message_type') === 'danger')
                    toastr.error('{{ session('message') }}');
                @else
                    toastr.success('{{ session('message') }}');
                @endif
            @endif

            // 入力欄補助機能
            $(":input").inputmask();
        });

        // 設定ボタン押下時
        function actionUpdate(p_oElem) {
            // 更新する設定IDをセット
            $('#hdn_EditSettingId').val($(p_oElem).data("id"));

            // 更新するIPアドレスを取得・セット
            var sUpdateAllowIpAddress = document.getElementById('txt_AllowIpAddress' + $(p_oElem).data("id")).value;
            $('#hdn_AllowIpAddress').val(sUpdateAllowIpAddress);
            // 更新するメモを取得・セット
            var sUpdateComment = document.getElementById('txt_Comment' + $(p_oElem).data("id")).value;
            $('#hdn_Comment').val(sUpdateComment);

            $('#form_edit').attr('action', '/ip_address_management/update');
            $('#form_edit').submit();
        }

        // 削除ボタン押下時の確認ポップアップ
        function actionDelete(p_oElem) {
            if (window.confirm('設定を削除してよろしいでしょうか？')) {
                // 更新する設定IDをセット
                $('#hdn_EditSettingId').val($(p_oElem).data("id"));
                $('#form_edit').attr('action', '/ip_address_management/delete');
                $('#form_edit').submit();
            } else {
                return false;
            }
        }
    </script>
@stop
