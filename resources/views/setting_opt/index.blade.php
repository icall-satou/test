@php
use App\Libs\CommonStringClass;
@endphp

@extends('adminlte::page')

@section('title', 'Opt+設定')

@section('content_header')
<h1>Opt+設定</h1>
@stop
@section('plugins.tempusdominus-bootstrap-4',true)
@section('content')

<div class="container ml-lg-0">
    <div class="card">
        {{ Form::open(['route' => 'setting_opt.index']) }}
        <div class="card-header bg-primary">
            <b>Opt+設定</b>
        </div>
        <div class="card-body">
            {{ Form::close() }}
        </div>
    </div>
</div>

@stop