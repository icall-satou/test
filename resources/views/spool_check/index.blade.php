@extends('adminlte::page')

@section('title', 'スプール確認')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    <div class="container col-12 col-xl-9 mx-0 px-0 pt-3">
        {{-- 管理コード（クライアントコード） --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fas fa-lg fa-building mr-1"></i>
                    管理コード
                </div>
                <div class="card-tools">
                    {{-- 最小化ボタン --}}
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus">
                        </i>
                    </button>
                </div>
            </div>

            <div class="card-body" style="display: block;">
                <div class="col-4">
                    {{-- クライアントコードのプルダウン --}}
                    {{ Form::select('client_code', $client_code_data_sel, $client_code, ['class' => 'form-control ', 'id' => 'client_code']) }}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    スプール確認
                </div>
            </div>
            <div class="card-body">
                <div style="background-color: #f8f9fa;">{{-- デフォルトのテーブル背景色を表示するため --}}
                    <table class="table table-bordered table-striped mb-3" style="word-break: keep-all;">
                        <thead>
                            <th class="bg-white font-weight-normal">キャリア</th>
                            <th class="bg-white font-weight-normal">スプール数</th>
                            <th class="bg-white font-weight-normal" style="width: 10%;">操作</th>
                        </thead>
                        <tbody>
                            @foreach ($display_data as $carrier)
                                <tr>
                                    <td>
                                        {{ $carrier }}
                                    </td>
                                    <td id="spool-count-{{ $carrier === 'i.softbank' ? 'i_softbank' : $carrier }}">
                                        {{ number_format($spool_data[$carrier] ?? 0) }}
                                    </td>
                                    <td class="text-center">
                                        @if (Gate::allows('auth_delete', 'OPT') &&
                                                isset($spool_data[$carrier]) &&
                                                $spool_data[$carrier] > 0 &&
                                                empty($lock_carrier) &&
                                                !session()->has('fatal_error'))
                                            {{-- 削除権限があり、スプール数が0より大きく、削除中でない場合 --}}
                                            <button class="btn btn-block bg-gradient-danger btn-xs"
                                                onclick="getDetail('/spool_check/{{ $client_code }}/{{ $carrier }}/{{ $spool_data[$carrier] }}')">
                                                削除
                                            </button>
                                        @else
                                            <button class="btn btn-block bg-gradient-danger btn-xs" disabled>
                                                削除
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <th class="bg-white font-weight-normal">合計</th>
                            <td class="bg-white" id="spool-count-all">
                                {{ number_format($all_total_data) }}
                            </td>
                            <td class="bg-white text-center">
                                @if (Gate::allows('auth_delete', 'OPT') && $all_total_data > 0 && empty($lock_carrier))
                                    {{-- 削除権限があり、スプール件数が0より大きく、削除中でない場合 --}}
                                    <button class="btn btn-block bg-gradient-danger btn-xs"
                                        onclick="getDetail('/spool_check/{{ $client_code }}/all/{{ $all_total_data }}')">
                                        一括削除
                                    </button>
                                @else
                                    <button class="btn btn-block bg-gradient-danger btn-xs" disabled>
                                        一括削除
                                    </button>
                                @endif
                            </td>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script>
        // PHP変数をJavaScriptに渡す
        let errors = {!! json_encode($errors->all()) !!};
        let message = {!! json_encode(session('message')) !!};
        let lock_carrier = {!! json_encode($lock_carrier) !!};
    </script>
    <script src="{{ asset('js/spool_check/spool_check.js') }}"></script>
@stop
