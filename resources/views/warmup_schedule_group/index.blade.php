@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', 'スケジュールグループ設定')

@section('content_header')

@stop

@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- 確認ダイアログコンポーネント --}}
    <x-check-dialog-button id="check_delete_data" title_text="" text="削除してよろしいですか？" />

    {{-- モーダルウィンドウ読み込み --}}
    @include('util.modal')

    <div class="container col-11 mx-0 px-0 pt-3">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    スケジュールグループ設定
                </div>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-la fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body" style="display:block;">
                {{ Form::open(['url' => $route_name]) }}

                <div class="form-group">
                    <div class="row">
                        {{ Form::label('group_name', 'グループ名', ['class' => 'col-form-label col-1 font-weight-normal']) }}
                        <div class="col-4">
                            {{ Form::text('group_name', $group_name, ['class' => 'form-control']) }}
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-form-label col-1 font-weight-normal">
                            スケジュール
                        </div>
                        <div class="col-11">
                            @php
                                // バリデーションエラー時: old('wait_time') を基に行数と値を復元
                                $oldWaits = old('wait_time', null);
                                if (!is_null($oldWaits)) {
                                    $oldTimes = old('times', []);
                                    $oldSends = old('send_limit', []);
                                    $oldHourlies = old('hourly_limit', []);
                                    $schedule_group_data = [];
                                    foreach ($oldWaits as $i => $wt) {
                                        // 時間入力がなければ空の入力欄1つを表示
                                        $timesArr = $oldTimes[$i] ?? [];
                                        if (empty($timesArr)) {
                                            $timesArr = [''];
                                        }
                                        $schedule_group_data[$i] = [
                                            'schedule_times' => $timesArr,
                                            'wait_time' => $wt,
                                            'send_limit' => $oldSends[$i] ?? '',
                                            'hourly_limit' => $oldHourlies[$i] ?? '',
                                        ];
                                    }
                                }
                            @endphp

                            @foreach ($schedule_group_data as $dayIndex => $row_data)
                                {{-- 以降は複製対象なため、id等の扱いに注意 --}}
                                <div class="schedule-entry row align-items-center mb-3">
                                    {{-- detail_id 用 hidden input --}}
                                    {{ Form::hidden('detail_id[]', $row_data['id'] ?? '') }}

                                    {{-- 日数ラベル --}}
                                    <div class="col-1 text-left pr-0">
                                        <label class="col-form-label">{{ $dayIndex + 1 }}日目</label>
                                        <i class="fa fa-copy fa-lg"></i>
                                    </div>

                                    {{-- 時間入力グループ --}}
                                    <div class="col-5 schedule-time-group">
                                        <div class="row">
                                            @foreach ($row_data['schedule_times'] as $time)
                                                <div class="col-3 d-flex schedule-times">
                                                    {{ Form::button('×', ['class' => 'delete-time-btn text-secondary border rounded']) }}
                                                    <x-calendar name="times[{{ $dayIndex }}][]"
                                                        id="time-{{ $dayIndex }}-{{ $loop->iteration }}"
                                                        :calendar_type="config('const.CALENDAR_TYPE.HOUR_ONLY')" :post_data="$time ?? ''" />
                                                </div>
                                            @endforeach
                                            {{ Form::button('+', ['class' => 'btn add-time-btn border rounded text-secondary fw-normal p-0', 'style' => 'width: 40px; height: 40px; font-size: 24px;']) }}
                                        </div>
                                    </div>

                                    <div class="col-6 pl-4">
                                        <div class="row">
                                            {{-- 待機時間 --}}
                                            <div class="col-4">
                                                <div class="form-group mb-0">
                                                    <label class="col-form-label font-weight-normal">送信処理の待機時間</label>
                                                    <div class="d-flex align-items-center">
                                                        {{ Form::text('wait_time[]', $row_data['wait_time'] ?? '', ['class' => 'form-control number-mask']) }}
                                                        <span class="ml-2">分</span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- 1送信処理通数 --}}
                                            <div class="col-4">
                                                <div class="form-group mb-0">
                                                    <label class="col-form-label font-weight-normal">1送信処理の通数</label>
                                                    <div class="d-flex align-items-center">
                                                        {{ Form::text('send_limit[]', $row_data['send_limit'] ?? '', ['class' => 'form-control number-mask']) }}
                                                        <span class="ml-2">通</span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- 時間ごとの送信上限 --}}
                                            <div class="col-3">
                                                <div class="form-group mb-0">
                                                    <label class="col-form-label font-weight-normal">時間ごとの送信上限</label>
                                                    <div class="d-flex align-items-center">
                                                        {{ Form::text('hourly_limit[]', $row_data['hourly_limit'] ?? '', ['class' => 'form-control number-mask']) }}
                                                        <span class="ml-2">通</span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- 行追加・削除ボタン --}}
                                            <div class="col-1 d-flex align-items-end justify-content-center"
                                                style="min-height: 80px;">
                                                <div>
                                                    {{ Form::button('<i class="fas fa-plus"></i>', ['class' => 'add-row-btn btn rounded-circle btn-xs bg-gradient-dark m-1 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                                    {{ Form::button('<i class="fas fa-minus"></i>', ['class' => 'remove-row-btn btn rounded-circle btn-xs bg-gradient-dark m-1 p-0 text-center', 'style' => 'width:22px; height:22px; line-height:22px;']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    {{ Form::submit($op_name, ['class' => 'btn bg-gradient-info col-3 ']) }}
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
            <div class="card-body" style="display:block;">
                <div class="overflow-auto mw-100">
                    {{ Form::open(['route' => 'warmup_schedule_group.delete', 'id' => 'delete_form']) }}
                    {{ Form::hidden('_method', 'DELETE') }}
                    {{ Form::hidden('id', '') }}
                    <table class="table table-bordered table-striped" style="word-break: keep-all;">
                        <thead>
                            <th>グループ名</th>
                            <th>スケジュール</th>
                            <th>操作</th>
                        </thead>
                        <tbody>
                            @if (!empty($schedule_group_list))
                                @foreach ($schedule_group_list as $data)
                                    <tr>
                                        <td class="align-middle">{{ $data->group_name }}</td>
                                        <td class="align-middle">
                                            <a href="#"
                                                onclick="getDetail('{{ route('warmup_schedule_group.modal', ['id' => $data->id]) }}')">
                                                @if (isset($data->scheduleDetails))
                                                    <span class="h5">{{ $data->scheduleDetails->count() }}日</span>
                                                @else
                                                    <span class="h5">0日</span>
                                                @endif
                                            </a>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex justify-content-center">
                                                <div class="mx-2">
                                                    <a href="{{ route('warmup_schedule_group.edit', ['id' => $data->id]) }}"
                                                        class="btn bg-gradient-dark">編集</a>
                                                </div>
                                                <div class="mx-2">
                                                    {{ Form::button('削除', ['class' => 'btn bg-gradient-danger delete_button', 'data-id' => $data->id, 'data-group-name' => $data->group_name]) }}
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
    <script src="{{ asset('js/row_element_handler.js') }}"></script>
    <script src="{{ asset('js/warmup_schedule_group/warmup_schedule_group.js') }}"></script>
    <script>
        // エラーメッセージ
        @if (count($errors) > 0)
            @foreach (array_reverse($errors->all()) as $error)
                toastr.error({!! json_encode($error) !!});
            @endforeach
        @endif
        // 成功メッセージ
        @if (session('message'))
            toastr.success('{{ session('message') }}');
        @endif
    </script>
@stop
