@extends('adminlte::page')

@section('title', 'FROMドメイングループ管理')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    <div class="container mx-0 px-0 pt-3">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-edit mr-1"></i>
                    FROMドメイングループ登録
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
                {{-- エラー --}}
                @if (count($errors) > 0)
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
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

                {{ Form::open(['url' => $route_name]) }}

                <div class="row row-cols-1 row-cols-sm-2">
                    <div class="col col-sm-12 col-md-6 form-group">
                        <div class="row pr-md-2">
                            {{ Form::label('group_name', 'グループ名', ['class' => 'col-form-label col-6 col-md-5 col-xl-3 text-right font-weight-normal']) }}
                            <div class="col-6 col-md-7 col-xl-9">
                                {{ Form::text('group_name', $group_name, ['id' => 'group_name', 'class' => 'form-control', 'placeholder' => 'test']) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-sm-2">
                    <div class="col col-sm-12 col-md-6 form-group">
                        <div class="row pr-md-2">
                            {{ Form::label('from_domain_list_text', 'FROMドメイン', ['class' => 'col-form-label col-6 col-md-5 col-xl-3 text-right font-weight-normal']) }}
                            <div class="col-6 col-md-7 col-xl-9">
                                {{ Form::textarea('from_domain_list_text', $from_domain_list_text, ['id' => 'from_domain_list_text', 'class' => 'form-control', 'placeholder' => 'test.com' . "\n" . 'test.jp']) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    @can('auth_additional_update', 'CHECK')
                        {{-- 削除権限がある顧客に表示 --}}
                        {{ Form::submit($op_name, ['class' => 'btn bg-gradient-success col-3']) }}
                    @else
                        {{-- 権限がなければdisabled化 --}}
                        {{ Form::button($op_name, ['class' => 'btn bg-gradient-success col-3', 'disabled']) }}
                    @endcan
                </div>

                {{ Form::close() }}
            </div>
        </div>

        {{-- 検索結果 --}}
        <div class="mt-5">
            <div class="d-flex align-items-center mb-2">
                <h5 class="m-0">
                    登録済み一覧
                </h5>
            </div>
            <div class="overflow-auto mw-100">
                {{ Form::open(['route' => 'from_domain_group_manage.delete', 'id' => 'form']) }}
                {{ Form::hidden('id', '', ['id' => 'id']) }}
                {{ Form::hidden('client_code', $client_code, ['id' => 'client_code']) }}
                <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
                    <thead>
                        <th class="bg-white font-weight-normal">グループ名</th>
                        <th class="bg-white font-weight-normal">FROMドメイン</th>
                        <th class="bg-white font-weight-normal"></th>
                    </thead>
                    <tbody>
                        @if (!empty($from_domain_group_list))
                            @foreach ($from_domain_group_list as $data)
                                <tr>
                                    <td>{{ $data->group_name }}</td>
                                    <td>
                                        <ul class='from_domain_list'>
                                            @foreach ($data->from_domain_list_ary as $i => $from_domain)
                                                <li @if ($i >= config('const.from_domain_group_manage.FROM_DOMAIN_DEFAULT_DISPLAY_NUM')) class='hidden_item' @endif>
                                                    {{ $from_domain }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        @if (count($data->from_domain_list_ary) > config('const.from_domain_group_manage.FROM_DOMAIN_DEFAULT_DISPLAY_NUM'))
                                            <p class="accordion" style="text-decoration:underline"></p>
                                        @endif
                                    </td>
                                    <td>
                                        @can('auth_additional_update', 'CHECK')
                                            {{-- 削除権限がある顧客に表示 --}}
                                            <a href={{ route('from_domain_group_manage.edit', ['id' => $data->id, 'client_code' => $client_code]) }}
                                                class="btn bg-gradient-info">編集</a>
                                            {{ Form::button('削除', ['class' => 'btn bg-gradient-danger', 'data-id' => $data->id, 'onclick' => 'return actionDelete(this)']) }}
                                        @else
                                            {{ Form::button('編集', ['class' => 'btn bg-gradient-info', 'id' => $data->id, 'disabled']) }}
                                            {{ Form::button('削除', ['class' => 'btn bg-gradient-danger', 'data-id' => $data->id, 'disabled']) }}
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
                {{ Form::close() }}
                @if (false)
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="mb-3 mr-3">
                            <span class="text-black-50">
                                検索結果
                            </span>
                            <span class="font-weight-bold">
                                {{ number_format($from_domain_group_list->total()) }}
                            </span>
                            <span class="text-black-50">
                                件
                            </span>
                        </div>

                        {{-- ページネーション --}}
                        {{ $from_domain_group_list->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <style>
        .from_domain_list {
            list-style-type: none;
            padding-left: 0;
        }

        p.accordion::after {
            content: "もっと見る";
        }

        p.accordion.on-click::after {
            content: "閉じる";
        }
    </style>

@stop

@section('js')
    <script>
        //FROMドメインの「もっと見る」のトグル処理
        $('.hidden_item').toggle();
        $('.accordion').click(function() {
            $(this).toggleClass("on-click");
            $(this).prevAll('ul').children('.hidden_item').slideToggle();
        });

        // 削除ボタン押下時の確認ポップアップ
        function actionDelete(elem) {
            if (window.confirm('削除してよろしいでしょうか？')) {
                $('#id').val($(elem).data("id"));
                $('#form').attr('action', '/from_domain_group_manage/delete');
                $('#form').submit();
            } else {
                return false;
            }
        }
    </script>
@stop
