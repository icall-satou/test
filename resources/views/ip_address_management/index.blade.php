@extends('adminlte::page')

@section('title', 'IPアドレス管理')

@section('content_header')
    <h1>IPアドレス管理</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    <div class="container ml-lg-0">
        {{-- エラー --}}
        @if (count($errors) > 0)
            <div class="alert alert-danger" role="alert">
                @foreach ($errors->all() as $error)
                    <strong>{{ $error }}</strong><br>
                @endforeach
            </div>
        @endif

        {{-- 処理メッセージ --}}
        @if (session('message') && session('message_type'))
            <div class="alert alert-{{ session('message_type') }}">
                <strong>{{ session('message') }}</strong>
            </div>
        @endif

        {{ Form::open(['route' => 'ip_address_management.insert']) }}
        <div class="card card-success">
            <div class="card-header">
                <div class="card-title col-form-label">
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
                <div class="row form-group">
                    {{ Form::label('carrier', '許可IPアドレス', ['class' => 'col-sm-2 col-form-label']) }}
                    <div class="col-sm-8 input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-laptop"></i></span>
                        </div>
                        {{ Form::text('txt_AllowIpAddress', old('txt_AllowIpAddress', ''), ['class' => 'form-control', 'autocomplete' => 'off', 'data-inputmask' => "'alias': 'ip'"]) }}
                    </div>
                </div>

                <div class="row form-group">
                    {{ Form::label('send_type', 'メモ', ['class' => 'col-sm-2 col-form-label']) }}
                    <div class="col-sm-8 input-group">
                        {{ Form::text('txt_Comment', old('txt_Comment', ''), ['class' => 'form-control ', 'autocomplete' => 'off', 'placeholder' => '40文字まで']) }}
                    </div>
                </div>
            </div>

            <div class="card-footer">
                @can('auth_additional_update', 'OTHER')
                    {{ Form::submit('登録', ['class' => 'btn btn-success mx-auto']) }}
                @else
                    {{ Form::submit('登録', ['class' => 'btn btn-success mx-auto', 'disabled']) }}
                @endcan
            </div>
        </div>
        {{ Form::close() }}
    </div>

    <div class="overflow-auto mw-100">
        <div class="card">
            <div class="card-body">
                <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
                    <thead>
                        <th>許可IPアドレス</th>
                        <th>メモ</th>
                        <th>操作</th>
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
                                    <td>
                                        <div class="col-sm-6 input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-laptop"></i></span>
                                            </div>
                                            {{ Form::text('txt_AllowIpAddress' . $data->id, old('txt_AllowIpAddress' . $data->id, $data->ip_address), ['class' => 'form-control', 'id' => 'txt_AllowIpAddress' . $data->id, 'autocomplete' => 'off', 'data-inputmask' => "'alias': 'ip'"]) }}
                                        </div>
                                    </td>
                                    <td>
                                        {{ Form::text('txt_Comment' . $data->id, old('txt_Comment' . $data->id, $data->comment), ['class' => 'form-control ', 'id' => 'txt_Comment' . $data->id, 'autocomplete' => 'off', 'placeholder' => '40文字まで']) }}
                                    </td>
                                    <td class="text-center">
                                        @can('auth_delete', 'OTHER')
                                            {{ Form::submit('設定', ['class' => 'btn btn-info mx-auto', 'data-id' => $data->id, 'onclick' => 'return actionUpdate(this)']) }}
                                            {{ Form::button('削除', ['class' => 'btn btn-danger mx-auto', 'data-id' => $data->id, 'onclick' => 'return actionDelete(this)']) }}
                                        @elsecan('auth_additional_update', 'OTHER')
                                            {{ Form::submit('設定', ['class' => 'btn btn-info mx-auto', 'data-id' => $data->id, 'onclick' => 'return actionUpdate(this)']) }}
                                            {{ Form::button('削除', ['class' => 'btn btn-danger mx-auto', 'disabled']) }}
                                        @else
                                            {{ Form::button('設定', ['class' => 'btn btn-info mx-auto', 'disabled']) }}
                                            {{ Form::button('削除', ['class' => 'btn btn-danger mx-auto', 'disabled']) }}
                                        @endcan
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
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('/js/jquery.inputmask.min.js') }}" type="text/javascript"></script>
    <script type='text/javascript'>
        $(function() {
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
