@extends('adminlte::page')

@section('title', 'ページ別ロール設定')

@section('content_header')

@stop

@section('content')
    {{-- tableが常にcontainerの幅一杯になるのをd-flexで防止 --}}
    <div class="container mx-0 px-0 pt-3 d-flex flex-column align-items-start">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    ロール設定
                </div>
            </div>
            <div class="card-body" style="display: block;">
                {{ Form::open(['route' => 'role_manage.page_setting', 'method' => 'GET', 'id' => 'page_setting_form']) }}
                <div class="row form-group">
                    <label for="product_page" class="col-form-label font-weight-normal">ページ別設定：</label>
                    <div class="col-sm-4">
                        {{-- 商材プルダウン --}}
                        {{ Form::select('product_page', $product_page_data, $product_id, ['class' => 'form-control', 'id' => 'product_page']) }}
                    </div>
                </div>
                {{ Form::close() }}

                {{ Form::open(['route' => 'role_manage.page_setting_update']) }}
                <input type="hidden" name="product_id" value="{{ $product_id }}">
                <div class="row form-group align-items-center">
                    <div class="col-auto">
                        <label for="page_role_check" class="col-form-label font-weight-normal mb-0 cursor-pointer">以下のページ別設定を利用する：</label>
                    </div>
                    <div class="col-auto">
                        <div class="form-check">
                            <input type="checkbox" name="page_role_check" value="1" id="page_role_check"
                                class="form-check-input" @checked(old('page_role_check', $page_role_check))>
                            <label for="page_role_check" class="form-check-label cursor-pointer"></label>
                        </div>
                    </div>
                </div>

                {{-- チェックボックス→トグル --}}
                {{-- <div class="row form-group align-items-center">
                    <div class="col-auto">
                        <label class="col-form-label font-weight-normal mb-0">下記のページ別設定を利用する：</label>
                    </div>
                    <div class="col-auto">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" name="page_role_check" value="1" id="page_role_check_toggle"
                                class="custom-control-input" @checked(old('page_role_check', $page_role_check))>
                            <label for="page_role_check_toggle" class="custom-control-label"></label>
                        </div>
                    </div>
                </div> --}}

                <table id="client_code_data" class="table table-bordered text-nowrap table-responsive mb-3"
                    style="word-break: keep-all;text-align:center;">
                    <thead>
                        <th>&nbsp;</th>
                        <th>&nbsp;</th>
                        @foreach ($account_data as $account)
                            <th style="width:150px">{{ $account->name }}</th>
                        @endforeach
                    </thead>
                    <tbody>
                        @foreach ($result_page_data as $page_key => $page_data)
                            <tr>
                                {{-- ページ名 奇数行なら背景を黒くする --}}
                                <td rowspan="{{ count($page_data['role_list']) }}"
                                    style="vertical-align:middle;width:150px; @if ($loop->iteration % 2 != 0) background-color: rgba(0, 0, 0, .05); @endif">
                                    {{ $page_data['page_name'] }}
                                </td>

                                @foreach ($page_data['role_list'] as $role_key => $role_data)
                                    @if (!$loop->first)
                            <tr>
                        @endif
                        {{-- ロール名 奇数行なら背景を黒くする --}}
                        <td @if ($loop->parent->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                            {{ $role_data['role_type'] }}
                        </td>
                        @foreach ($role_data['account_list'] as $account_id => $account_data)
                            {{-- アカウントごとのロール設定 奇数行なら背景を黒くする --}}
                            <td @if ($loop->parent->parent->iteration % 2 != 0) style="background-color: rgba(0, 0, 0, .05);" @endif>
                                <input type="checkbox"
                                    name="role_flags[{{ $page_key }}][{{ $role_key }}][{{ $account_id }}]"
                                    value="1" @checked(old('role_flags[{{ $page_key }}][{{ $role_key }}][{{ $account_id }}]', $account_data['role_flag']))>
                            </td>
                        @endforeach
                        @if (!$loop->first)
                            </tr>
                        @endif
                        @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="text-center mt-3">
                    @can('auth_additional_update', 'OTHER')
                        {{-- 追加/更新権限のある顧客に表示 --}}
                        {{ Form::submit('設定', ['class' => 'btn bg-gradient-info col-3']) }}
                    @else
                        {{ Form::submit('設定', ['class' => 'btn bg-gradient-info col-3', 'disabled']) }}
                    @endcan
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>
@stop

@section('js')
    <script>
        // PHP変数をJavaScriptに渡す
        var errors = {!! json_encode($errors->all()) !!};
        var message = {!! json_encode(session('message')) !!};
    </script>
    <script src="{{ asset('js/role_manage/page_setting.js') }}"></script>
@stop
