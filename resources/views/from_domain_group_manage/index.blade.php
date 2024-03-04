@extends('adminlte::page')

@section('title', 'FROMドメイングループ管理')

@section('content_header')
    <h1>FROMドメイングループ管理</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    <div class="container ml-lg-0">
        <x-adminlte-card title="FROMドメイングループ登録" theme="success" icon="fas fa-lg fa-edit" collapsible>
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
                        {{ Form::label('group_name', 'グループ名', ['class' => 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-6 col-md-7 col-xl-9">
                            {{ Form::text('group_name', $group_name, ['id' => 'group_name', 'class' => 'form-control', 'placeholder' => 'test']) }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="row row-cols-1 row-cols-sm-2">
                <div class="col col-sm-12 col-md-6 form-group">
                    <div class="row pr-md-2">
                        {{ Form::label('from_domain_list_text', 'FROMドメイン', ['class' => 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                        <div class="col-6 col-md-7 col-xl-9">
                            {{ Form::textarea('from_domain_list_text', $from_domain_list_text, ['id' => 'from_domain_list_text', 'class' => 'form-control', 'placeholder' => 'test.com' . "\n" . 'test.jp']) }}
                        </div>
                    </div>
                </div>
            </div>
            <x-slot name="footerSlot">
                    @can('auth_additional_update', 'CHECK')
                        {{-- 削除権限がある顧客に表示 --}}
                        {{ Form::submit($op_name, ['class' => 'btn btn-success']) }}
                    @else
                        {{-- 権限がなければdisabled化 --}}
                        {{ Form::button($op_name, ['class' => 'btn btn-success', 'disabled']) }}
                    @endcan
                    <a href={{ route('from_domain_group_manage.index', ['client_code' => $client_code]) }}
                        class="btn btn-secondary float-right">クリア</a>
            </x-slot>

            {{ Form::close() }}
        </x-adminlte-card>

        <x-adminlte-card title="登録済み一覧" body-class="table-responsive p-0">
            {{ Form::open(['route' => 'from_domain_group_manage.delete', 'id' => 'form']) }}
            {{ Form::hidden('id', '', ['id' => 'id']) }}
            {{ Form::hidden('client_code', $client_code, ['id' => 'client_code']) }}
            <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
                <thead>
                    <th>グループ名</th>
                    <th>FROMドメイン</th>
                    <th></th>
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
                                            class="btn btn-info">編集</a>
                                        {{ Form::button('削除', ['class' => 'btn btn-danger', 'data-id' => $data->id, 'onclick' => 'return actionDelete(this)']) }}
                                    @else
                                        {{ Form::button('編集', ['class' => 'btn btn-info', 'id' => $data->id, 'disabled']) }}
                                        {{ Form::button('削除', ['class' => 'btn btn-danger', 'data-id' => $data->id, 'disabled']) }}
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            {{ Form::close() }}
            @if (false)
                {{ $from_domain_group_list->links() }}
            @endif
        </x-adminlte-card>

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
