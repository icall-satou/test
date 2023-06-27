@extends('adminlte::page')

@section('title', 'CSVクリーニング')

@section('content_header')
<h1>CSVクリーニング</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4',true)
@section('content')
{{ Form::open(['route' => ['csv_cleaning.index'], 'files' => true, 'name' => 'upload']) }}
@csrf
<div class="container ml-lg-0">
    <div class="card">
        {{-- エラー --}}
        @if (count($errors) > 0)
            <div class="alert alert-danger" role="alert">
                @foreach(array_unique($errors->all()) as $error)
                    <strong>{{ $error }}</strong><br>
                @endforeach
            </div>
        @endif
        <div class="card-header bg-primary">
            <div class="card-title col-form-label">
                CSVアップロード
            </div>
            <div class="row pl-sm-1">
                <div class="col-12">
                {{ Form::select('client_code', $client_code_data_sel, $client_code, ['class' => 'form-control ', 'id' => 'client_code']) }}
                </div>
            </div>
        </div>
        <div class="card-body">
            <div>
                「メールアドレス記載列」項目には、 数値を入力してください。<br>
            </div>
            <div class="row row-cols-1 row-cols-sm-1">
                <div class="col col-sm-12 col-md-6 form-group">
                    @if (config('const.csv_cleaning.USE_CSVCLEANING_AWSCHECK'))
                    <div class="row pr-md-2">
                        {{Form::label('from_address','Fromアドレス', ['class'=> 'col-form-label col-6 col-md-5 col-xl-4 px-xl-0']) }}
                        <div class="col-12 col-xl-8">
                            {{Form::textarea('from_address', null, ['class' => 'form-control', 'id' => 'from_address', 'placeholder' => '', 'rows' => '3'])}}
                        </div>
                    </div>
                    @endif
                    <div class="row pr-md-2">
                        {{Form::label('mailaddress_column','メールアドレス記載列', ['class'=> 'col-form-label col-6 col-md-5 col-xl-4 px-xl-0']) }}
                        <div class="col-12 col-xl-6">
                            {{Form::text('mailaddress_column', $mailaddress_column, ['id' => 'mailaddress_column', 'class' => 'form-control', 'size' => 7])}}
                        </div>
                        列目
                    </div>
                    <div class="row pr-md-2">
                        {{Form::label('csvfile_upload','ファイルアップロード', ['class'=> 'col-form-label col-6 col-md-5 col-xl-4 px-xl-0']) }}
                        <div class="col-12 col-xl-8">
                            {{Form::file('csvfile_upload', ['id'=>'csvfile_upload', 'class'=>'form-control'])}}
                        </div>
                    </div>
                    <div class="row pr-md-2">
                        {{Form::label('resultnotice_address','結果通知先アドレス', ['class'=> 'col-form-label col-6 col-md-5 col-xl-4 px-xl-0']) }}
                        <div class="col-12 col-xl-8">
                            {{Form::textarea('resultnotice_address', null, ['class' => 'form-control', 'id' => 'resultnotice_address', 'placeholder' => '', 'rows' => '3'])}}
                        </div>
                    </div>
                    <div class="row pr-md-2">
                        {{Form::label('outputdata_item_type','出力データ項目', ['class'=> 'col-form-label col-6 col-md-5 col-xl-4 px-xl-0']) }}
                        <div class="col-12 col-xl-8">
                            @foreach (config("const.csv_cleaning.OUTPUTDATA_TYPE_RADIO_LIST") as $key => $value)
                                <label class="radio-button">
                                @if ($key === 1)
                                    {{ Form::radio('outputdata_item_type', $key, old('outputdata_item_type', $outputdata_item_type_value === "" ? true : old('search_type', $outputdata_item_type_value === $key ? true:false)), ['class' => 'radio-button__input']) }}
                                @else
                                    {{ Form::radio('outputdata_item_type', $key, old('outputdata_item_type', $outputdata_item_type_value === $key ? true : false), ['class' => 'radio-button__input']) }}
                                @endif
                                    <span class="radio-button__icon">{{$value}}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="row">
                        @if(!$client_data) {{-- 顧客情報がないならdisabled化 --}}
                            {{ Form::button('アップロード', ['class' => 'btn btn-primary col-6 mx-auto','disabled']) }}
                        @else
                            @can('auth_additional_update',$client_data) {{--追加/更新権限のある顧客に表示--}}
                                {{ Form::submit('アップロード', ['class' => 'btn btn-primary col-6 mx-auto']) }}
                            @else
                                {{ Form::button('アップロード', ['class' => 'btn btn-primary col-6 mx-auto','disabled']) }}
                            @endcan
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{ Form::close() }}

{{ Form::open(['route' => ['csv_cleaning.index'], 'files' => true, 'name' => 'list', 'id' => 'list']) }}
@csrf
<div class="overflow-auto mw-100">
    <table id="mail_log_list" class="table table-bordered table-striped" style="word-break: keep-all;">
        <tbody>
            <tr>
                <th>CSV登録日時</th>
                <th>ファイル名</th>
                <th>完了件数</th>
                <th>処理状況</th>
                <th>完了日時</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
            </tr>
            @foreach($upload_csv_show_data as $data)
            </tr>
                <td>
                    {{$data['created_at']}}
                </td>
                <td>
                    {{$data['csvfile_name']}}
                </td>
                <td>
                    {{$data['complate_count']}}/{{$data['data_count']}}
                </td>
                <td>
                    {{$data['status']}}
                </td>
                <td>
                    {{$data['complate_date']}}
                </td>
                @if(!$client_data) {{-- 顧客情報がないならdisabled化 --}}
                    <td>
                        <button class="btn btn-block btn-info btn-xs" type="button" onclick="dlkeyDelivery({{$data['log_id']}})" disabled>
                        DL key再配送
                        </button>
                    </td>
                    <td>
                        <button class="btn btn-block btn-info btn-xs" type="button" onclick="csvDownload({{$data['log_id']}})" disabled>
                        CSV DL
                        </button>
                    </td>
                    <td>
                        <button class="btn btn-block btn-info btn-xs" type="button" onclick="othercsvDownload({{$data['log_id']}})" disabled>
                            その他CSV DL
                        </button>
                        @foreach (config("const.csv_cleaning.OTHERCSV_DOWNLOAD_TYPE_RADIO_LIST") as $key => $value)
                            @if (!($key === 3 && config("const.csv_cleaning.USE_CSVCLEANING_AWSCHECK") === false))
                                <label class="radio-button" style='font-size:10px;'>
                                @if ($key === 1)
                                    {{ Form::radio('othercsv_download_type'.$data['log_id'], $key, old('othercsv_download_type', $othercsv_download_type_value === "" ? true : old('search_type', $othercsv_download_type_value === $key ? true:false)), ['class' => 'radio-button__input', 'id' => 'othercsv_download_type'.$data['log_id'],'disabled']) }}
                                @else
                                    {{ Form::radio('othercsv_download_type'.$data['log_id'], $key, old('othercsv_download_type', $othercsv_download_type_value === $key ? true : false), ['class' => 'radio-button__input', 'id' => 'othercsv_download_type'.$data['log_id'],'disabled']) }}
                                @endif
                                {{$value}}
                                </label>
                                <br>
                            @endif
                        @endforeach
                    </td>
                    <td>
                        @if ($data['cancel'] === config("const.csv_cleaning.CANCEL_NO"))
                            <button class="btn btn-block btn-info btn-xs" id="btn_cancel{{$data['log_id']}}" type="button" onclick="cleaningCancel({{$data['log_id']}})" disabled>
                            キャンセル
                            </button>
                            {{Form::hidden('cancel_type', 0, ['id' => 'cancel_type'.$data['log_id']])}}
                        @else
                            <button class="btn btn-block btn-info btn-xs" id="btn_cancel{{$data['log_id']}}" type="button" onclick="cleaningCancel({{$data['log_id']}})" disabled>
                            再開
                            </button>
                            {{Form::hidden('cancel_type', 1, ['id' => 'cancel_type'.$data['log_id']])}}
                        @endif
                    </td>
                @else
                    @can('auth_additional_update',$client_data) {{--追加/更新権限のある顧客に表示--}}
                        <td>
                            <button class="btn btn-block btn-info btn-xs" type="button" onclick="dlkeyDelivery({{$data['log_id']}})" @disabled($data['status_value'] !== config("const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE"))>
                                DL key再配送
                            </button>
                        </td>
                    @else {{--権限がなければdisabled化--}}
                        <td>
                            <button class="btn btn-block btn-info btn-xs" type="button" onclick="dlkeyDelivery({{$data['log_id']}})" disabled>
                            DL key再配送
                            </button>
                        </td>
                    @endcan
                    @can('auth_view',$client_data) {{--情報表示権限のある顧客に表示--}}
                        <td>
                            <button class="btn btn-block btn-info btn-xs" type="button" onclick="csvDownload({{$data['log_id']}})" @disabled($data['status_value'] !== config("const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE"))>
                            CSV DL
                            </button>
                        </td>
                        <td>
                            <button class="btn btn-block btn-info btn-xs" type="button" onclick="othercsvDownload({{$data['log_id']}})" @disabled($data['status_value'] !== config("const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE"))>
                                その他CSV DL
                            </button>
                            @foreach (config("const.csv_cleaning.OTHERCSV_DOWNLOAD_TYPE_RADIO_LIST") as $key => $value)
                                @if (!($key === 3 && config("const.csv_cleaning.USE_CSVCLEANING_AWSCHECK") === false))
                                    <label class="radio-button" style='font-size:10px;'>
                                    @if ($key === 1)
                                        {{ Form::radio('othercsv_download_type'.$data['log_id'], $key, old('othercsv_download_type', $othercsv_download_type_value === "" ? true : old('search_type', $othercsv_download_type_value === $key ? true:false)), ['class' => 'radio-button__input', 'id' => 'othercsv_download_type'.$data['log_id']]) }}
                                    @else
                                        {{ Form::radio('othercsv_download_type'.$data['log_id'], $key, old('othercsv_download_type', $othercsv_download_type_value === $key ? true : false), ['class' => 'radio-button__input', 'id' => 'othercsv_download_type'.$data['log_id']]) }}
                                    @endif
                                    {{$value}}
                                    </label>
                                    <br>
                                @endif
                            @endforeach
                        </td>
                    @else {{--権限がなければdisabled化--}}
                        <td>
                            <button class="btn btn-block btn-info btn-xs" type="button" onclick="csvDownload({{$data['log_id']}})" disabled>
                            CSV DL
                            </button>
                        </td>
                        <td>
                            <button class="btn btn-block btn-info btn-xs" type="button" onclick="othercsvDownload({{$data['log_id']}})" disabled>
                                その他CSV DL
                            </button>
                            @foreach (config("const.csv_cleaning.OTHERCSV_DOWNLOAD_TYPE_RADIO_LIST") as $key => $value)
                                @if (!($key === 3 && config("const.csv_cleaning.USE_CSVCLEANING_AWSCHECK") === false))
                                    <label class="radio-button" style='font-size:10px;'>
                                    @if ($key === 1)
                                        {{ Form::radio('othercsv_download_type'.$data['log_id'], $key, old('othercsv_download_type', $othercsv_download_type_value === "" ? true : old('search_type', $othercsv_download_type_value === $key ? true:false)), ['class' => 'radio-button__input', 'id' => 'othercsv_download_type'.$data['log_id'],'disabled']) }}
                                    @else
                                        {{ Form::radio('othercsv_download_type'.$data['log_id'], $key, old('othercsv_download_type', $othercsv_download_type_value === $key ? true : false), ['class' => 'radio-button__input', 'id' => 'othercsv_download_type'.$data['log_id'],'disabled']) }}
                                    @endif
                                    {{$value}}
                                    </label>
                                    <br>
                                @endif
                            @endforeach
                        </td>
                    @endcan
                    @can('auth_additional_update',$client_data) {{--追加/更新権限のある顧客に表示--}}
                        <td>
                            @if ($data['cancel'] === config("const.csv_cleaning.CANCEL_NO"))
                                <button class="btn btn-block btn-info btn-xs" id="btn_cancel{{$data['log_id']}}" type="button" onclick="cleaningCancel({{$data['log_id']}})" @disabled($data['status_value'] === config("const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE"))>
                                キャンセル
                                </button>
                                {{Form::hidden('cancel_type', 0, ['id' => 'cancel_type'.$data['log_id']])}}
                            @else
                                <button class="btn btn-block btn-info btn-xs" id="btn_cancel{{$data['log_id']}}" type="button" onclick="cleaningCancel({{$data['log_id']}})" @disabled($data['status_value'] === config("const.csv_cleaning.STATUS_LIST_CSVUPLOADCOMPLETE"))>
                                再開
                                </button>
                                {{Form::hidden('cancel_type', 1, ['id' => 'cancel_type'.$data['log_id']])}}
                            @endif
                        </td>
                    @else {{--権限がなければdisabled化--}}
                        <td>
                            @if ($data['cancel'] === config("const.csv_cleaning.CANCEL_NO"))
                                <button class="btn btn-block btn-info btn-xs" id="btn_cancel{{$data['log_id']}}" type="button" onclick="cleaningCancel({{$data['log_id']}})" disabled>
                                キャンセル
                                </button>
                                {{Form::hidden('cancel_type', 0, ['id' => 'cancel_type'.$data['log_id']])}}
                            @else
                                <button class="btn btn-block btn-info btn-xs" id="btn_cancel{{$data['log_id']}}" type="button" onclick="cleaningCancel({{$data['log_id']}})" disabled>
                                再開
                                </button>
                                {{Form::hidden('cancel_type', 1, ['id' => 'cancel_type'.$data['log_id']])}}
                            @endif
                        </td>
                    @endcan
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{Form::hidden('action_no', 0, ['id' => 'action_no'])}}
{{Form::hidden('log_id', 0, ['id' => 'log_id'])}}
{{Form::hidden('set_othercsv_download_type', 1, ['id' => 'set_othercsv_download_type'])}}
{{ Form::close() }}
@stop

@section('js')
<script>
    $(function(){
        // 顧客コードのselect要素を取得
        var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
        // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
        oClientCodeSelectElement.addEventListener('change',function(){
            var sClientCode = oClientCodeSelectElement.value;
            var sUrl = "/csv_cleaning/"+sClientCode
            window.location.href = sUrl;
        });
    });

    // 「DL key再配送」ボタン押下時の処理
    function dlkeyDelivery (log_id) {
        $.ajaxSetup( {
            headers: {
                'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
            }
        } );
        $.ajax( {
            type: "post", //形式
            url: "/csv_cleaning_control", //リクエストURL
            dataType: 'json',
            data: { "action_no": 1, "log_id": log_id, "input_dlkey": "" }
        } )
        //成功時の処理
        .done((res) =>{
            if (res["check_flg"] == true) {
                alert("DLkeyを記載したメールを送信しました。");
            } else {
                alert("再度【DLkey再配送】ボタンを押下してください。");
            }
            $('#action_no').val('1');
        } )
        .fail( function ( jqXHR, textStatus, errorThrown ){
            alert("再度【DLkey再配送】ボタンを押下してください。");
            $('#action_no').val('1');
        } );
    }
    // 「CSV DL」ボタン押下時の処理
    function csvDownload (log_id) {
        nInputDlkey = window.prompt("DLKeyを入力してください", "");
        $.ajaxSetup( {
            headers: {
                'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
            }
        } );
        $.ajax( {
            type: "post", //形式
            url: `/csv_cleaning_control`, //リクエストURL
            dataType: 'json',
            data: { "action_no": 2, "log_id": log_id, "input_dlkey": nInputDlkey } 
        } )
        //成功時の処理
        .done((res) =>{
            if (res["check_flg"] == true) {
                $('#action_no').val('2');
                $('#log_id').val(res["log_id"]);
                $('#list').submit();
            } else {
                alert("入力したDLkeyが間違っています。");
            }

        } )
        .fail( function ( jqXHR, textStatus, errorThrown ){
            alert("再度【CSV DL】ボタンを押下してください。");
        } );
    }
    // 「その他CSV DL」ボタン押下時の処理
    function othercsvDownload (log_id) {
        nInputDlkey = window.prompt("DLKeyを入力してください", "");
        $.ajaxSetup( {
            headers: {
                'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
            }
        } );
        $.ajax( {
            type: "post", //形式
            url: `/csv_cleaning_control`, //リクエストURL
            dataType: 'json',
            data: { "action_no": 3, "log_id": log_id, "input_dlkey": nInputDlkey } 
        } )
        //成功時の処理
        .done((res) =>{
            if (res["check_flg"] == true) {
                $('#action_no').val('3');
                $('#log_id').val(res["log_id"]);
                target_name = "input[name="+'othercsv_download_type'+res["log_id"]+"]:checked";
                download_type = $(target_name).val();
                $('#set_othercsv_download_type').val(download_type);
                $('#list').submit();
            } else {
                alert("入力したDLkeyが間違っています。");
            }

        } )
        .fail( function ( jqXHR, textStatus, errorThrown ){
            alert("再度【その他CSV DL】ボタンを押下してください。");
        } );
    }
    // 「キャンセル」ボタン押下時の処理
    function cleaningCancel (log_id) {
        btn_name = '#cancel_type'+log_id;
        cancel_str = "キャンセル";
        if ($(btn_name).val() == 1) {
            cancel_str = "再開";
        }
        if (confirm(cancel_str +"しますが宜しいですか")){
            cancel_type = 0;
            btn_name = '#cancel_type'+log_id;
            if ($(btn_name).val() == 0) {
                cancel_type = 1;
            }
            $.ajaxSetup( {
                headers: {
                    'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                }
            } );
            $.ajax( {
                type: "post", //形式
                url: `/csv_cleaning_control`, //リクエストURL
                dataType: 'json',
                data: { "action_no": 4, "log_id": log_id, "input_dlkey": "", "cancel_type": cancel_type } 
            } )
            //成功時の処理
            .done((res) =>{
                if (res["check_flg"] == true) {
                    btn_name = '#btn_cancel'+res["log_id"];
                    if(res["cancel_type"] == 0) {
                        $(btn_name).text("キャンセル");
                        btn_name = '#cancel_type'+log_id;
                        $(btn_name).val(0);
                    } else {
                        $(btn_name).text("再開");
                        btn_name = '#cancel_type'+log_id;
                        $(btn_name).val(1);
                    }
                    alert("CSVクリーニングを"+cancel_str+"しました。");
                } else {
                    alert("再度【"+cancel_str+"】ボタンを押下してください。");
                }
            } )
            .fail( function ( jqXHR, textStatus, errorThrown ){
                alert("再度【"+cancel_str+"】ボタンを押下してください。");
            } );
        }
    }

</script>
@stop
