@extends('adminlte::page')

@section('title', '苦情データ検索')

@section('content_header')
@stop

@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    {{ Form::open(['route' => 'search_complaint.index', 'id' => 'search_complaint_form']) }}
    <div class="container col-12 col-xl-9 mx-0 px-0 pt-3">

        {{-- 検索フォーム --}}
        @if ($search_form_close_flag)
            <div class="card collapsed-card">
            @else
                <div class="card">
        @endif
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-lg fa-search mr-1">
                </i>
                検索フォーム
            </div>
            <div class="card-tools">
                {{-- 最小化ボタン --}}
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    @if ($search_form_close_flag)
                        <i class="fas fa-la fa-plus">
                        @else
                            <i class="fas fa-la fa-minus">
                    @endif
                    </i>
                </button>
            </div>
        </div>

        @if ($search_form_close_flag)
            <div class="card-body" style="display: none;">
            @else
                <div class="card-body" style="display: block;">
        @endif
        <div class="row row-cols-1 row-cols-xl-2">
            <div class="col form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('mail_address', 'メールアドレス', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-9 col-xl-9">
                        {{ Form::text('mail_address', old('mail_address') ?? $mail_address, ['id' => 'mail_address', 'class' => 'form-control', 'placeholder' => '※部分一致検索可']) }}
                    </div>
                </div>
            </div>

            <div class="col form-group">
                <div class="row pr-xl-2">
                    {{ Form::label('ins_date', '苦情判定日時', ['class' => 'col-form-label col-3 col-xl-3 font-weight-normal']) }}
                    <div class="col-9 col-xl-9">
                        <div class="d-flex">
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="ins_date[from]" id="ins_date_from" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$ins_date['from'] ?? ''" />
                            <div class="align-self-center p-1">
                                &nbsp;～&nbsp;
                            </div>
                            {{-- コンポーネントのカレンダーを表示する --}}
                            <x-calendar name="ins_date[to]" id="ins_date_to" :calendar_type="config('const.CALENDAR_TYPE.MINUTE')" :post_data="$ins_date['to'] ?? ''" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center">
            @if (session()->has('fatal_error'))
                {{ Form::button('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2 mr-3', 'disabled']) }}
                {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
            @else
                {{ Form::submit('検索', ['name' => 'btn_search', 'class' => 'btn bg-gradient-info col-2 mr-3']) }}
                @if ($can_opt_view)
                    {{ Form::submit('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2']) }}
                @else
                    {{ Form::button('CSV出力', ['name' => 'btn_csv', 'class' => 'btn bg-gradient-dark col-2', 'disabled']) }}
                @endif
            @endif
        </div>
    </div>
    </div>
    </div>

    {{ Form::close() }}

    {{-- 検索結果 --}}
    @if (!session()->has('fatal_error') && $complaint_data_list->hasPages() && $manage_auth_flag)
        {{-- ページネーションがある場合 --}}
        <div class="text-right mt-4">
            <button type="button" class="btn bg-gradient-danger btn-sm mx-0 px-4"
                onclick='postDetail("/search_complaint/{{ $client_code }}", @json($bulk_delete_data))'>
                一括削除
            </button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center @if (!session()->has('fatal_error') && !$complaint_data_list->hasPages()) mt-5 @endif">
        <!-- 左側のコンテンツ -->
        <div class="d-flex align-items-center">
            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50 mr-2">
                    表示件数
                </span>
                <div>
                    {{ Form::select('display_count', $display_count_list, old('display_count', $display_count_id), ['class' => 'form-control display_count', 'form' => 'search_complaint_form']) }}
                </div>
            </div>

            <div class="d-flex align-items-center mr-4">
                <span class="text-black-50">
                    検索結果
                </span>
                <span class="font-weight-bold mx-1">
                    @if (session()->has('fatal_error'))
                        0
                    @else
                        {{ number_format($complaint_data_list->total()) }}
                    @endif
                </span>
                <span class="text-black-50">
                    件
                </span>
            </div>
        </div>

        <!-- 右側のページネーション -->
        @if (!session()->has('fatal_error') && $complaint_data_list->hasPages())
            <div class="mt-2">
                {{ $complaint_data_list->links() }}
            </div>
        @else
            {{-- ページネーションがない場合、一括削除ボタンを同じ位置に表示 --}}
            @if (!session()->has('fatal_error') && $manage_auth_flag)
                <button type="button" class="btn bg-gradient-danger btn-sm mx-0 px-4"
                    onclick='postDetail("/search_complaint/{{ $client_code }}", @json($bulk_delete_data ?? []))'>
                    一括削除
                </button>
            @endif
        @endif
    </div>

    <div class="overflow-auto mw-100 @if (!session()->has('fatal_error') && !$complaint_data_list->hasPages()) mt-3 @endif">
        <table id="complaint_data_list"
            class="table table-bordered table-striped @if (!session()->has('fatal_error') && $complaint_data_list->hasPages()) mb-0 @endif"
            style="word-break: keep-all;">
            <thead>
                @foreach (config('const.search_complaint.COMPLAINT_SEARCH_DATA_VIEW_ITEM') as $item)
                    <th class="bg-white font-weight-normal">{{ $item }}</th>
                @endforeach

                @if ($manage_auth_flag)
                    {{-- アイコールIPなら操作列を表示 --}}
                    <th class="bg-white font-weight-normal">操作</th>
                @endif
            </thead>
            <tbody>
                @foreach ($complaint_data_list as $data)
                    <tr>
                        @if ($can_opt_view)
                            {{-- 情報表示権限のある顧客に表示 --}}
                            <td>{{ $data['mail_address'] }}</td>
                        @elseif ($can_opt_wildcard)
                            {{-- * でマスクするかどうか --}}
                            <td>{{ $data['mail_address'] }}</td>
                        @else
                            <td>
                                @for ($i = 0, $length = strlen($data['mail_address']); $i < $length; $i++)
                                    *
                                @endfor
                            </td>
                        @endif
                        <td>{{ $data['ins_date'] ?? '' }}</td>
                        @if ($manage_auth_flag)
                            {{-- アイコールIPなら操作列を表示 --}}
                            <td>
                                <button class="btn btn-block bg-gradient-danger btn-xs"
                                    onclick="getDetail('/search_complaint/{{ $client_code }}/{{ $data['_id'] }}')">
                                    削除
                                </button>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center">
            <!-- 左側のコンテンツ -->
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center mr-4">
                    <span class="text-black-50 mr-2">
                        表示件数
                    </span>
                    <div>
                        {{ Form::select(null, $display_count_list, old('display_count', $display_count_id), ['class' => 'form-control display_count', 'form' => 'search_complaint_form']) }}
                    </div>
                </div>

                <div class="d-flex align-items-center mr-4">
                    <span class="text-black-50">
                        検索結果
                    </span>
                    <span class="font-weight-bold mx-1">
                        @if (session()->has('fatal_error'))
                            0
                        @else
                            {{ number_format($complaint_data_list->total()) }}
                        @endif
                    </span>
                    <span class="text-black-50">
                        件
                    </span>
                </div>
            </div>

            @if (!session()->has('fatal_error'))
                @if ($complaint_data_list->hasPages())
                    <!-- 右側のページネーション -->
                    <div class="mt-3">
                        {{ $complaint_data_list->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/search_complaint/search_complaint.js') }}"></script>
    <script>
        // 成功・エラーメッセージ表示
        @if (count($errors) > 0)
            @foreach ($errors->all() as $error)
                toastr.error({!! json_encode($error) !!});
            @endforeach
        @endif
        @if (session('message'))
            toastr.success('{{ session('message') }}');
        @endif
    </script>
@stop
