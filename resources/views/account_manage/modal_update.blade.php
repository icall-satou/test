@extends('adminlte::page')

@section('title', 'アカウント編集')

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <h5 class="text-center mb-4">アカウント情報を編集</h5>
        <div class="form-group row mb-3">
            <div class="col-4">
                {{ Form::label('modal_client_name', '顧客名', ['class' => 'col-form-label font-weight-normal']) }}
            </div>
            <div class="col-8">
                {{ $account_data->client->client_name ?? '' }}
            </div>
        </div>

        {{ Form::open(['route' => 'account_manage.update', 'id' => 'modal_update_form']) }}
        <div class="form-group row mb-3">
            <div class="col-4">
                {{ Form::label('modal_name', 'ログイン名', ['class' => 'col-form-label font-weight-normal']) }}
            </div>
            <div class="col-8">
                <div class="input-group">
                    {{ Form::text('modal_name', $account_data->name, [
                        'class' => 'form-control',
                        'id' => 'modal_name',
                    ]) }}
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group row mb-3">
            <div class="col-4">
                {{ Form::label('modal_email', 'メールアドレス', ['class' => 'col-form-label font-weight-normal']) }}
            </div>
            <div class="col-8">
                <div class="input-group">
                    {{ Form::email('modal_email', $account_data->email, [
                        'class' => 'form-control',
                        'id' => 'modal_email',
                    ]) }}
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group row mb-3">
            <div class="col-4">
                {{ Form::label('modal_additional_mail_addresses', '追加通知先アドレス', ['class' => 'col-form-label font-weight-normal']) }}
            </div>
            <div class="col-8">
                <x-dynamic-input
                    fieldName="modal_additional_mail_addresses"
                    :values="old('modal_additional_mail_addresses', $additional_mail_addresses_array ?? [''])"
                    placeholder=""
                    :maxItems="config('const.account_manage.ADD_MAIL_ADDRESS_MAX_COUNT')"
                />
            </div>
        </div>

        <div class="form-group row mb-3">
            <div class="col-4">
                {{ Form::label('modal_password', 'パスワード', ['class' => 'col-form-label font-weight-normal']) }}
            </div>
            <div class="col-8">
                <div class="input-group">
                    {{ Form::text('modal_password', $account_data->password, [
                        'class' => 'form-control',
                        'id' => 'modal_password',
                    ]) }}
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group row mb-3">
            <div class="col-4">
                {{ Form::label('modal_password_confirmation', 'パスワード再入力', ['class' => 'col-form-label font-weight-normal']) }}
            </div>
            <div class="col-8">
                <div class="input-group">
                    {{ Form::text('modal_password_confirmation', $account_data->password, [
                        'class' => 'form-control',
                        'id' => 'modal_password_confirmation',
                    ]) }}
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group row mb-3">
            <div class="col-4">
                {{ Form::label('modal_role', '権限', ['class' => 'col-form-label font-weight-normal']) }}
            </div>
            <div class="col-8">
                <div class="input-group">
                    {{ Form::select('modal_role', config('const.ROLE_SELECT_LIST'), $account_data->role, [
                        'class' => 'form-control',
                        'placeholder' => '権限を選択してください',
                        'id' => 'modal_role',
                    ]) }}
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group row mb-3">
            <div class="col-4">
                {{ Form::label('modal_memo', 'メモ', ['class' => 'col-form-label font-weight-normal']) }}
            </div>
            <div class="col-8">
                <div class="input-group">
                    {{ Form::textarea('modal_memo', $account_data->memo, [
                        'class' => 'form-control',
                        'id' => 'modal_memo',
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

        <div class="text-center mt-4">
            @can('auth_additional_update', 'OTHER')
                {{ Form::button('更新', ['class' => 'btn bg-gradient-info col-3', 'id' => 'modal_update_button']) }}
            @else
                {{ Form::button('更新', ['class' => 'btn bg-gradient-info col-3', 'disabled']) }}
            @endcan
        </div>

        {{ Form::hidden('modal_client_id', $account_data->client_id) }}
        {{ Form::hidden('modal_id', $account_data->id) }}
        {{ Form::hidden('select_client_id', $select_client_id) }}

        {{ Form::close() }}
    </div>
@stop
