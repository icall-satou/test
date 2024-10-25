@extends('adminlte::page')

@section('title', 'スプール確認画面')

@section('content_header')
    <h1>スプール確認画面</h1>
@stop

@section('content')
    <div class="overflow-auto mw-100 p-4" id="mail_detail">
        <div class="mb-4 text-center text-danger">
            下記キャリアのスプールを全て削除してもよろしいですか？<br>
            ※表示されている件数は現時点のものであり、削除実行時に件数が異なる場合があります。
        </div>
        {{ Form::open(['route' => ['spool_check.delete', 'client_code' => $client_code, 'carrier' => $carrier]]) }}
        {{ Form::hidden('_method', 'DELETE') }}
        <table class="mb-4 table table-bordered table-striped" style="word-break: keep-all;">
            <thead>
                <th>キャリア</th>
                <th>スプール数</th>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $carrier === 'all' ? '全て' : $carrier }}</td>
                    <td>{{ number_format($spool_count) }}</td>
                </tr>
            </tbody>
        </table>
        @if (Gate::allows('auth_delete', 'OPT'))
            {{-- アイコールIP又は opt+の削除権限がある場合 --}}
            {{ Form::submit('削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete']) }}
        @else
            {{ Form::button('削除', ['name' => 'btn_setting', 'class' => 'btn bg-gradient-danger btn-block col-3 mx-auto button_delete', 'disabled']) }}
        @endif
        {{ Form::close() }}
    </div>
@stop
