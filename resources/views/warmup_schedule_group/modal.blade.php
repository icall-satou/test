@extends('adminlte::page')

@section('title', 'スケジュールグループ詳細')

@section('content_header')
    <h1>スケジュールグループ詳細</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center">
            <h5>スケジュール</h5>
        </div>
        <div class="mb-4 text-center">
            <h6>グループ名：{{ $group->group_name ?? '' }}</h6>
        </div>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>日程</th>
                    <th>配信開始時間</th>
                    <th>送信処理の待機時間</th>
                    <th>1送信処理の通数</th>
                    <th>時間毎の送信上限</th>
                    <th>1日の合計予定配信数</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedule_details_data as $data)
                    <tr>
                        <td class="align-middle">{{ $data['day'] }}日目</td>
                        <td class="align-middle">
                            @foreach ($data['times_arr'] as $time)
                                <div>{{ $time }}</div>
                            @endforeach
                        </td>
                        <td class="align-middle">{{ $data['wait_time'] }}分</td>
                        <td class="align-middle">{{ $data['send_limit'] }}通</td>
                        <td class="align-middle">{{ $data['hourly_limit'] }}通</td>
                        <td class="align-middle">{{ $data['total_count'] }}通</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@stop
