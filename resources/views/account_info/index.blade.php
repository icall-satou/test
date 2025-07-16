@extends('adminlte::page')

@section('title', 'アカウント情報')

@section('content_header')
@stop

@section('content')
    <div class="container col-12 mx-0 pt-3">
        <div class="row align-items-start">
            @if ($is_admin)
                {{-- 管理者権限の場合のみ表示するカード --}}
                <div class="col-12 col-xl-3 p-0 pr-xl-2">
                    {{-- 管理者カード --}}
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                <i class="fas fa-users mr-1"></i>
                                管理者
                            </div>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-la fa-minus">
                                    </i>
                                </button>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @foreach ($admin_users as $admin)
                                    <button type="button"
                                        onclick="location.href='{{ route('account_info.index', ['account_id' => $admin->id]) }}'"
                                        class="list-group-item list-group-item-action font-weight-normal text-left w-100 text-left {{ $admin->id == $account_id ? 'text-primary font-weight-bold' : '' }}">
                                        {{ $admin->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- 一般ユーザーカード --}}
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                <i class="fas fa-user mr-1"></i>
                                一般ユーザー
                            </div>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-la fa-minus">
                                    </i>
                                </button>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @foreach ($general_users as $general_user)
                                    <button type="button"
                                        onclick="location.href='{{ route('account_info.index', ['account_id' => $general_user->id]) }}'"
                                        class="list-group-item list-group-item-action font-weight-normal text-left w-100 text-left {{ $general_user->id == $account_id ? 'text-primary font-weight-bold' : '' }}">
                                        {{ $general_user->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- アカウント情報フォーム --}}
            <div class="col-12 col-xl-7 p-0 @if ($is_admin) pl-xl-2 @endif">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fas fa-user-edit mr-1"></i>
                            アカウント情報
                        </div>
                    </div>

                    {{ Form::open(['route' => 'account_info.update', 'method' => 'POST', 'id' => 'account_info_form']) }}

                    <div class="card-body">
                        <div class="row">
                            {{-- ログイン名 --}}
                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('name', 'ログイン名', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::text('name', old('name', $account_data->name ?? ''), [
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

                            {{-- メールアドレス --}}
                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('email', 'メールアドレス', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::text('email', old('email', $account_data->email ?? ''), [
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

                            {{-- パスワード --}}
                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('password', 'パスワード', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::input('password', 'password', old('password', $account_data->password ?? ''), [
                                                'id' => 'password',
                                                'class' => 'form-control' . ($errors->has('password') ? ' is-invalid tooltip-input-target' : ''),
                                                'data-error-message' => $errors->first('password'),
                                            ]) }}
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary" type="button"
                                                    id="togglePassword">
                                                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- パスワード再入力 --}}
                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('password_confirmation', 'パスワード再入力', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="input-group">
                                            {{ Form::input(
                                                'password',
                                                'password_confirmation',
                                                old('password_confirmation', $account_data->password ?? ''),
                                                [
                                                    'id' => 'password_confirmation',
                                                    'class' => 'form-control' . ($errors->has('password_confirmation') ? ' is-invalid tooltip-input-target' : ''),
                                                    'data-error-message' => $errors->first('password_confirmation'),
                                                ],
                                            ) }}
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary" type="button"
                                                    id="togglePasswordConfirmation">
                                                    <i class="fas fa-eye" id="togglePasswordConfirmationIcon"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 権限 --}}
                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('role', '権限', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <div class="form-control-plaintext">
                                            {{ config('const.ROLE_SELECT_LIST')[$account_data->role] ?? '' }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 追加通知先アドレス --}}
                            <div class="col-12">
                                <div class="form-group row mb-3">
                                    <div class="col-4 col-xl-4">
                                        {{ Form::label('additional_mail_addresses', '追加通知先アドレス', ['class' => 'col-form-label font-weight-normal']) }}
                                    </div>
                                    <div class="col-8 col-xl-8">
                                        <x-dynamic-input fieldName="additional_mail_addresses" :values="old(
                                            'additional_mail_addresses',
                                            $additional_mail_addresses_array ?? [''],
                                        )"
                                            placeholder="example@domain.com" :maxItems="config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT')" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{ Form::hidden('account_id', $account_id) }}
                        <div class="mt-3 text-center">
                            {{ Form::submit('更新', ['class' => 'btn bg-gradient-info col-3']) }}
                        </div>

                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/tooltip.js') }}"></script>
    {{-- セッションとエラーをJavaScriptに渡す --}}
    <script>
        let errors = @json($errors->all());
        let message = @json(session('message'));
    </script>
    <script src="{{ asset('js/account_info/account_info.js') }}"></script>
@stop
