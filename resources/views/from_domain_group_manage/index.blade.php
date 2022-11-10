@extends('adminlte::page')

@section('title', 'FROMドメイングループ管理')

@section('content_header')
<h1>FROMドメイングループ管理</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4',true)
@section('content')

<div class="container ml-lg-0">
    <x-adminlte-card title={{$op_name}}"フォーム" theme="primary" icon="fas fa-lg fa-search" collapsible>
    {{-- エラー --}}
    @if (count($errors) > 0)
        <div class="alert alert-danger" role="alert">
        @foreach($errors->all() as $error)
            <strong>{{ $error }}</strong><br>
        @endforeach
        </div>
    @endif
        {{ Form::open(['route' => 'from_domain_group_manage.index']) }}
        <div class="row row-cols-1 row-cols-sm-2">
            <div class="col col-sm-12 col-md-6 form-group">
                <div class="row pr-md-2">
                    {{ Form::label('group_name','グループ名', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                    <div class="col-6 col-md-7 col-xl-9">
                        {{Form::text('group_name', $group_name, ['id' => 'group_name', 'class' => 'form-control'])}}
                    </div>
                </div>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-sm-2">
            <div class="col col-sm-12 col-md-6 form-group">
                <div class="row pr-md-2">
                    {{ Form::label('from_domain_list','FROMドメイン', ['class'=> 'col-form-label col-6 col-md-5 col-xl-3 px-xl-0']) }}
                    <div class="col-6 col-md-7 col-xl-9">
                        {{Form::textarea('from_domain_list', $from_domain_list, ['id' => 'from_domain_list', 'class' => 'form-control'])}}
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            {{ Form::submit($op_name, ['class' => 'btn btn-primary col-6 mx-auto']) }}
        </div>
        {{ Form::close() }}
    </x-adminlte-card>
    <x-adminlte-card title="登録済み一覧" body-class="table-responsive p-0">
        <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
            <thead>
                <th>グループ名</th>
                <th>FROMドメイン</th>
                <th></th>
            </thead>
            <tbody>
                <tr>
                    <td>てすと</td>
                    <td>てすと</td>
                    <td>編集/削除ボタン</td>
                </tr>
                @if(false)
                @foreach($mail_log_list as $mail_log)
                <tr>
                    <td>{{$mail_log->send_date}}</td>
                    <td>{{$mail_log->received_date}}</td>
                    <td>{{$mail_log->carrier}}</td>
                    <td>{{$mail_log->domain}}</td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
        @if(false)
        {{ $mail_log_list->links() }}
        @endif
    </x-adminlte-card>

</div>
@stop

@section('js')
<script>
</script>
@stop
