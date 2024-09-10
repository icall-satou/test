@extends('adminlte::page')

@section('title', '共通設定')

@section('content_header')
    <h1>共通設定</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    <div class="overflow-auto mw-100">
        {{ Form::open(['route' => 'common_setting.update']) }}
        <div class="card">
            <div class="card-header bg-success">
                <div class="card-title col-form-label">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    共通設定
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped" style="word-break: keep-all;">
                    <thead>
                        <th style="width: 5%">順序入替</th>
                        <th style="width: 5%">表示順序</th>
                        <th>管理コード</th>
                        <th>名前</th>
                    </thead>
                    <tbody id="sortable">
                        @foreach ($client_code_data as $key => $value)
                            <tr data-id="{{ $value->client_code ?? '' }}">
                                <td class="handle text-center" style="cursor: grab"> <!-- ドラッグハンドル -->
                                    <i class="fas fa-grip-vertical"> </i>
                                </td>
                                <td>
                                    <div class="order">{{ $loop->iteration }}</div>
                                </td>
                                <td>
                                    {{ $value->client_code ?? '' }}
                                    {{ Form::hidden('client_code[]', $value->client_code ?? '', ['id' => 'client_code']) }}
                                </td>
                                <td>
                                    {{ Form::text(
                                        'client_code_name[' . ($value->client_code ?? '') . ']',
                                        old(
                                            'client_code_name[' . ($value->client_code_name ?? '') . ']',
                                            count($errors) > 0 ? '' : $value->client_code_name ?? '',
                                        ),
                                        ['id' => 'client_code_name', 'class' => 'form-control', 'placeholder' => '顧客コード（名前）で表示されます'],
                                    ) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <th colspan="2" style="text-align:center;">
                    @can('auth_additional_update', 'OTHER')
                        {{ Form::submit('設定', ['class' => 'btn btn-success']) }}
                    @else
                        {{ Form::button('設定', ['class' => 'btn btn-success', 'disabled']) }}
                    @endcan
                </th>
            </div>
        </div>
        {{ Form::close() }}
    </div>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        $(document).ready(function() {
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

            let sortable = new Sortable($('#sortable')[0], {
                handle: '.handle', // ドラッグハンドルのクラス
                animation: 150,
                onEnd: function(e) {
                    $('.order').each(function(index) {
                        $(this).text(index + 1);
                    });
                }
            });
        });
    </script>
@stop
