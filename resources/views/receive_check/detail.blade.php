@extends('adminlte::page')

@section('title', '着弾メール詳細')

@section('content_header')
<h1>着弾メール詳細</h1>
@stop

@section('content')
    @if (!empty($mail_decode_data))
    <div class="overflow-auto mw-100">
        <table id="mail_detail" class="table table-bordered table-striped" style="word-break: keep-all;">
        <thead>
        </thead>
        <tbody>
            @foreach(config('const.receive_check.DISPLAY_MAIL_HEADER_LIST') as $key => $value)
            <tr>
                <td>{{$value}}</td>
                <td>{{$mail_decode_data[$key]}}</td>
            </tr>
            @endforeach
            @if(!empty($mail_decode_data['body']['text']))
            <tr>
                <td>本文</td>
                <td><div style="word-wrap: break-word; white-space: pre-wrap;">{{$mail_decode_data['body']['text']}}</div></td>
            </tr>
            @endif
            @if(!empty($mail_decode_data['body']['html']))
            <tr>
                <td>本文(HTML)</td>
                <td><div style="word-wrap: break-word; white-space: pre-wrap;">{{$mail_decode_data['body']['html']}}</div></td>
            </tr>
            @endif
            <tr>
                <td colspan='2'>
                    <button class="btn bg-gradient-dark btn-block col-3 mx-auto" type="button" data-toggle="collapse" data-target="#collapse_mail_raw_data" aria-expanded="false" aria-controls="collapse_mail_raw_data">
                        ソースを表示する
                    </button>
                    <div class="collapse" id="collapse_mail_raw_data">
                        <div class="pt-3" style="word-wrap: break-word; white-space: pre-wrap;">{!! $mail_raw_data !!}</div>
                    </div>
                </td>
            </tr>
        </tbody>
        </table>
    </div>
    @else
        該当のメールデータがありませんでした。
    @endif
@stop

@section('css')
@stop

@section('js')
<script>
</script>
@stop
