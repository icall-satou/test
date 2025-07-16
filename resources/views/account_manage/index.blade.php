@extends('adminlte::page')

@section('disabled_client_code', true)

@section('plugins.Select2', true)

@section('title', 'アカウント管理')

@section('content_header')
@stop

@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    <div id="modalWrap" class="modal-wrap" style="display: none;">
        <div class="modal-bg js-modal-close"></div>
        <div class="modal-frame-wrap">
            <div class="modal-frame">
                <div id="modalTarget" class="modal-contents">
                    {{-- コンテンツ --}}
                </div>
            </div>
            <div class="modal-close-button js-modal-close">
                {{-- 閉じるボタン --}}
            </div>
        </div>
    </div>

    <div class="container col-12 mx-0 pt-3">
        <div class="row align-items-start">
            <div class="col-12 col-xl-8 p-0">
                {{ Form::open(['route' => 'account_manage.store']) }}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fas fa-lg fa-building mr-1"></i>
                            顧客選択
                        </div>
                        <div class="card-tools">
                            {{-- 最小化ボタン --}}
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-la fa-minus">
                                </i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-4">
                                {{-- 全顧客リストのプルダウン --}}
                                {{ Form::select('client_id', $client_list->toArray(), old('client_id', $client_id), ['class' => 'form-control select2', 'id' => 'client_list']) }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 登録フォーム --}}
                <div class="card collapsed-card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fa fa-user-plus mr-1">
                            </i>
                            アカウント登録フォーム
                        </div>
                        <div class="card-tools">
                            {{-- 最小化ボタン --}}
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-la fa-plus">
                                </i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('', '対象顧客', ['class' => 'col-form-label font-weight-normal', 'id' => 'target_client']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <span id="target_client_name">
                                            {{-- jsで動的に更新します --}}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('', '登録種別', ['class' => 'col-form-label font-weight-normal', 'id' => 'registration_type']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        {{-- jsで動的に追加されます --}}
                                        <span id="registration_type_name">
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('name', 'ログイン名', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::text('name', old('name', ''), [
                                                'class' => 'form-control' . ($errors->has('name') ? ' is-invalid tooltip-input-target' : ''),
                                                'data-error-message' => $errors->first('name'),
                                            ]) }}
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-user"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('email', 'メールアドレス', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::text('email', old('email', ''), [
                                                'class' => 'form-control' . ($errors->has('email') ? ' is-invalid tooltip-input-target' : ''),
                                                'data-error-message' => $errors->first('email'),
                                            ]) }}
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-envelope"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('additional_mail_addresses', '追加通知先アドレス', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <x-dynamic-input
                                            fieldName="additional_mail_addresses"
                                            :values="old('additional_mail_addresses', [''])"
                                            placeholder=""
                                            :maxItems="config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT')"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('password', 'パスワード', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::text('password', session('password'), [
                                                'class' => 'form-control' . ($errors->has('password') ? ' is-invalid tooltip-input-target' : ''),
                                                'data-error-message' => $errors->first('password'),
                                            ]) }}
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-lock"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('password_confirmation', 'パスワード確認', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::text('password_confirmation', session('password_confirmation'), [
                                                'class' => 'form-control' . ($errors->has('password_confirmation') ? ' is-invalid tooltip-input-target' : ''),
                                                'data-error-message' => $errors->first('password_confirmation'),
                                            ]) }}
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-lock"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('role', '権限', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::select('role', config('const.ROLE_SELECT_LIST'), old('role', ''), [
                                                'class' => 'form-control' . ($errors->has('role') ? ' is-invalid tooltip-input-target' : ''),
                                                'placeholder' => '権限を選択してください',
                                                'data-error-message' => $errors->first('role'),
                                            ]) }}
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-user"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('memo', 'メモ', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::textarea('memo', old('memo', ''), [
                                                'class' => 'form-control' . ($errors->has('memo') ? ' is-invalid tooltip-input-target' : ''),
                                                'data-error-message' => $errors->first('memo'),
                                                'rows' => 2,
                                            ]) }}
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-pencil-alt"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 text-center mt-3">
                                @can('auth_additional_update', 'OTHER')
                                    {{ Form::submit('登録', ['class' => 'btn bg-gradient-info col-3']) }}
                                @else
                                    {{ Form::button('登録', ['class' => 'btn bg-gradient-info col-3', 'disabled']) }}
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>

                {{ Form::close() }}
            </div>
        </div>
    </div>

    {{-- アカウント一覧 --}}
    <div class="overflow-auto mw-100 mt-5">
        <table id="account_list" class="table table-bordered table-striped" style="word-break: keep-all;">
            <thead>
                <tr>
                    <th class="bg-white font-weight-normal">顧客名</th>
                    <th class="bg-white font-weight-normal">ログイン名</th>
                    <th class="bg-white font-weight-normal">メールアドレス</th>
                    <th class="bg-white font-weight-normal">追加通知先アドレス</th>
                    <th class="bg-white font-weight-normal">パスワード</th>
                    <th class="bg-white font-weight-normal">権限</th>
                    <th class="bg-white font-weight-normal">メモ</th>
                    <th class="bg-white font-weight-normal" style="width: 6%;">操作</th>
                </tr>
            </thead>
            <tbody>
                {{-- JavaScriptで動的に追加されます --}}
            </tbody>
        </table>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('css/modal.css') }}">
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script src="{{ asset('js/tooltip.js') }}"></script>
    <script src="{{ asset('js/modal.js') }}"></script>
    <script>
        // PHP変数をJavaScriptに渡す
        let errors = @json($errors->all());
        let message = @json(session('message'));
        let clientList = @json($client_list); // 顧客リスト
        let clientId = @json(old('client_id', $client_id)); // 顧客選択項目
        let allClientId = @json(config('const.account_manage.ALL_CLIENT_ID')); // 全顧客一覧用のclient_id
        let clientAccountList = @json($client_account_list); // 顧客IDごとのアカウントリスト
        let roleSelectList = @json(config('const.ROLE_SELECT_LIST')); // 権限プルダウンリスト
    </script>
    <script src="{{ asset('js/account_manage/account_manage.js') }}"></script>
@stop
