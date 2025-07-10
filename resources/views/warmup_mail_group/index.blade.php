@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', 'メール内容グループ管理')

@section('content_header')

@stop

@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- 確認ダイアログコンポーネント --}}
    <x-check-dialog-button id="check_delete_data" title_text="" text="削除してよろしいですか？" />

    {{-- モーダルウィンドウ表示用HTML読み込み --}}
    @include('util.modal')

    <div class="container col-12 col-xl-7 mx-0 px-0 pt-3">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    メール内容グループ設定
                </div>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus"></i>
                    </button>
                </div>
            </div>

            <div class="card-body" style="display: block;">
                {{ Form::open(['url' => $route_name]) }}

                <div class="form-group">
                    <div class="row">
                        {{ Form::label('group_name', 'グループ名', ['class' => 'col-form-label col-2 font-weight-normal']) }}
                        <div class="col-10">
                            {{ Form::text('group_name', $group_name, ['id' => 'group_name', 'class' => 'form-control']) }}
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        {{ Form::label('mail_content_text', 'メール内容', ['class' => 'col-form-label col-2 font-weight-normal']) }}
                        <div class="col-10">
                            {{ Form::textarea('mail_content_text', $mail_content_text, ['id' => 'mail_content_text', 'class' => 'form-control', 'rows' => 20]) }}
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    {{ Form::submit($op_name, ['class' => 'btn bg-gradient-info col-3']) }}
                </div>

                {{ Form::close() }}
            </div>
        </div>
    </div>

    <div class="container col-12 col-xl-7 mx-0 mt-5 px-0">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-list mr-1"></i>
                    登録済み一覧
                </div>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body" style="display: block;">
                <div class="overflow-auto mw-100">
                    {{ Form::open(['route' => 'warmup_mail_group.delete', 'id' => 'delete_form']) }}
                    {{ Form::hidden('_method', 'DELETE') }}
                    {{ Form::hidden('id', '') }}

                    <table class="table table-bordered table-striped" style="word-break: keep-all;">
                        <thead>
                            <th>グループ名</th>
                            <th>メール内容</th>
                            <th>操作</th>
                        </thead>
                        <tbody>
                            @if (!empty($mail_content_group_list))
                                @foreach ($mail_content_group_list as $data)
                                    <tr>
                                        <td class="align-middle">{{ $data->group_name ?? '' }}</td>
                                        <td class="align-middle">
                                            <a href="#" onclick="getDetail('warmup_mail_group/modal/{{ $data->id ?? '' }}')">
                                                <span class="h6">詳細</span>
                                            </a>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex justify-content-center">
                                                <div class="mx-2">
                                                    <a href="{{ route('warmup_mail_group.edit', ['id' => $data->id ?? '']) }}" class="btn bg-gradient-dark">編集</a>
                                                </div>

                                                <div class="mx-2">
                                                    {{ Form::button('削除', ['class' => 'btn bg-gradient-danger delete_button', 'data-id' => $data->id ?? '', 'data-group-name' => $data->group_name ?? '']) }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>

@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script>
        // エラーメッセージ表示
        @if (count($errors) > 0)
            @foreach (array_reverse($errors->all()) as $error)
                toastr.error({!! json_encode($error) !!});
            @endforeach
        @endif
        // 成功メッセージ表示
        @if (session('message'))
            toastr.success('{{ session('message') }}');
        @endif

        // 削除ボタン押下時の確認ポップアップ
        $('.delete_button').on('click', function() {
            $('#check_delete_data .modal-title').text('「' + $(this).data('group-name') + '」を削除しようとしています。');
            $('#check_delete_data').modal('show');
            $('#delete_form').find('input[name="id"]').val($(this).data('id'));
        });

        // 確認ダイアログで「はい」がクリックされたときのイベント
        $('#check_delete_data').on('dialog.confirm', function() {
            $('#delete_form').submit();
        });
    </script>
@stop
