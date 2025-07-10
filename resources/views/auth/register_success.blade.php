@extends('adminlte::page')

@section('title', 'アカウント登録成功')

@section('content_header')
<h1>アカウント登録に成功しました</h1>
@stop

@section('content')
<a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 dark:text-gray-500 underline">アカウント登録画面に戻る</a>
@stop

@section('css')
<link rel=”stylesheet” href=”/css/admin_custom.css”>
@stop

@section('js')
@stop
