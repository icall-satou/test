@extends('adminlte::page')

@section('title', '着弾メール確認')

@section('content_header')
<h1>着弾メール確認</h1>
@stop

@section('content')
<table id="mail_log_list" class="table table-bordered table-striped"></table>
@stop

@section('css')
<link rel=”stylesheet” href=”/css/admin_custom.css”>
@stop

@section('js')
<script>
$(function () {
    // デフォルトの設定を変更
    $.extend( $.fn.dataTable.defaults, { 
        language: {
            url: "https://cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Japanese.json"
        } 
    });
    pdfMake.fonts = {
        GenShin: {
        normal: 'GenShinGothic-Normal-Sub.ttf',
        bold: 'GenShinGothic-Normal-Sub.ttf',
        italics: 'GenShinGothic-Normal-Sub.ttf',
        bolditalics: 'GenShinGothic-Normal-Sub.ttf'
        }
    }
    var mail_log_list = @json($mail_log_list);
    $("#mail_log_list").DataTable({
        data: mail_log_list,
        columns: [
            {title:"受信日時", data:"msg_date"},
            {title:"キャリア", data:"carrier"},
            {title:"FROMドメイン", data:"domain"},
            {title:"メール詳細", data:"log_id",
                render: function (data) {
                    var url = '{{route("receive_check.detail", ["log_id"=>"*"])}}'.replace('*',data);
                    return '<a href='+url+' type="button" class="btn btn-block btn-info btn-xs"  target="_blank">確認</a>';
                }
            }
        ],
        dom: 'l<"row d-flex"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>>rtip',
        order: [0, 'desc'],
        buttons: [
            {
                extend: 'copy',
                text: 'コピー',
                exportOptions: {
                    columns: ':visible'
                },
            },{
                extend: 'csv',
                text: 'CSV出力',
                title: '着弾メール確認',
                exportOptions: {
                    columns: ':visible'
                },
            },{
                extend: 'excel',
                text: 'エクセル出力',
                title: '着弾メール確認',
                exportOptions: {
                    columns: ':visible'
                },
            },{
                extend: 'pdf',
                text: 'PDF出力',
                title: '着弾メール確認',
                exportOptions: {
                    columns: ':visible'
                },
                customize: function (doc) {
                    doc.defaultStyle.font= 'GenShin';
                },
            },{
                extend: 'print',
                text: '印刷',
                exportOptions: {
                    columns: ':visible'
                },
            }, {
                extend: 'colvis',
                text: 'カラムの表示切替',
                exportOptions: {
                    columns: ':visible'
                },
            }
        ]
    });
});
</script>
@stop
