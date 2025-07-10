@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', '各種資料')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')

    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    <div class="container col-12 col-xl-9 mx-0 px-0 pt-3">
        {{ Form::open(['route' => 'various_document.sort_update']) }}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    各種資料
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped mb-3" style="word-break: keep-all;">
                    <thead>
                        @if ($manage_auth_flag)
                            <th style="width: 5%">順序入替</th>
                            <th style="width: 5%">表示順序</th>
                            <th>資料</th>
                            <th>説明</th>
                            <th style="width: 10%;">操作</th>
                        @else
                            <th>資料</th>
                            <th>説明</th>
                            <th style="width: 10%;">操作</th>
                        @endif
                    </thead>
                    <tbody id="sortable">
                        @foreach ($result_data as $value)
                            <tr data-id="{{ $value['id'] ?? '' }}">
                                @if ($manage_auth_flag)
                                    {{-- アイコールのみ --}}
                                    <td class="handle text-center align-middle" style="cursor: grab"> <!-- ドラッグハンドル -->
                                        <i class="fas fa-grip-vertical"> </i>
                                    </td>

                                    <td class="align-middle text-center">
                                        <div class="order">{{ $loop->iteration }}</div>
                                    </td>
                                @endif

                                <td class="align-middle" style="word-break: break-word;">
                                    {{ $value['file_name'] ?? '' }}
                                </td>

                                <td class="align-middle" style="word-break: break-word;">
                                    {!! $value['description'] ?? '' !!}
                                </td>

                                <td class="align-middle">
                                    <div class="d-flex justify-content-center">
                                        <div class="mx-2">
                                            {{-- ファイル名のみをURLに含める --}}
                                            <a href="{{ route('various_document.view', ['file_name' => rawurlencode($value['file_name'])]) }}"
                                                target="_blank" class="btn bg-gradient-info btn-sm">閲覧</a>
                                        </div>

                                        @if ($manage_auth_flag)
                                            {{-- アイコールのみ --}}
                                            <div class="mx-2">
                                                {{ Form::button('編集', [
                                                    'class' => 'btn bg-gradient-dark btn-sm',
                                                    'onclick' => 'getDetail("/various_document/modal_edit/' . $value['id'] . '")',
                                                ]) }}
                                            </div>

                                            <div class="mx-2">
                                                {{ Form::button('削除', [
                                                    'class' => 'btn bg-gradient-danger btn-sm',
                                                    'onclick' => 'getDetail("/various_document/modal_delete/' . $value['id'] . '")',
                                                ]) }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                {{-- ソート順を保存するためのIDをhiddenで保存 --}}
                                {{ Form::hidden('ids[]', $value['id'] ?? '', ['id' => 'id']) }}
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="text-center">
                    @if ($manage_auth_flag)
                        {{ Form::submit('設定', ['class' => 'btn bg-gradient-info col-3 mr-5']) }}

                        {{ Form::button('新規登録', ['class' => 'btn bg-gradient-dark col-3', 'onclick' => 'getDetail("/various_document/modal_store")']) }}
                    @endif
                </div>
            </div>
        </div>
    </div>
    {{ Form::close() }}
    </div>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script src="{{ asset('js/modal.js') }}"></script>
    <script>
        // 成功・エラーメッセージ表示
        @if (count($errors) > 0)
            @foreach ($errors->all() as $error)
                toastr.error({!! json_encode($error) !!});
            @endforeach
        @endif
        @if (session('message'))
            // toastr.options = {
            //     "timeOut": "5000",      // 通知の表示時間（ミリ秒）
            // }
            toastr.success('{{ session('message') }}');
        @endif

        // PHP変数をJavaScriptに渡す
        let fileMaxSize = @json(config('const.MAX_FILE_SIZE_SINGLE'));
    </script>
    <script src="{{ asset('js/various_document/various_document.js') }}"></script>
@stop
