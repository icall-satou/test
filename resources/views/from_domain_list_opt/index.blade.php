@extends('adminlte::page')

@section('disabled_client_code', true)

@section('title', 'FROMドメイン一覧')

@section('content_header')

@stop
@section('plugins.tempusdominus-bootstrap-4', true)
@section('content')
    {{-- モーダルウィンドウ表示用HTML読込み --}}
    @include('util.modal')

    <div class="container col-12 col-xl-7 mx-0 px-0 pt-3">

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lg fa-edit mr-1"></i>
                    FROMドメイン一覧
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped mb-3" style="word-break: keep-all;">
                    <thead>
                        <th class="align-middle">ドメイン名
                            @if (!empty($domain_list))
                                <button id="copy_all_domain" type="button" class="btn btn-sm bg-transparent border-0 ml-2"
                                    onmouseover="this.classList.add('bg-light');"
                                    onmouseout="this.classList.remove('bg-light');">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="fa fa-copy fa-lg"></i>
                                        <span class="small">All Copy</span>
                                    </div>
                                </button>
                            @endif
                        </th>
                        <th class="align-middle">登録日時</th>
                    </thead>

                    <tbody>
                        @if (!empty($domain_list))
                            @foreach ($domain_list as $domain)
                                <tr>
                                    @if (!empty($domain['domain']))
                                        <td>
                                            {{-- コピー --}}
                                            <i class="far fa-copy fa-lg mr-2" style="cursor: pointer;"
                                                onclick="copyDomain('{{ $domain['domain'] }}')"></i>
                                            <strong>{{ $domain['domain'] }}</strong>
                                        </td>
                                        <td>
                                            {{ $domain['ins_date'] ?? '' }}
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/modal.js') }}"></script>
    <script>
        $(function() {
            toastr.options = {
                "timeOut": "1000", // 通知の表示時間（ミリ秒）
            }

            let domain_list = @json($domain_list ?? []);

            $('#copy_all_domain').on('click', function() {
                let allDomain = '';

                if (domain_list.length > 0) {
                    domain_list.forEach(function(domain) {
                        allDomain += domain.domain + '\n';
                    });
                    // 最後の改行を削除
                    allDomain = allDomain.trim();
                }

                // クリップボードにコピー
                navigator.clipboard.writeText(allDomain)
                    .then(() => postDetail('{{ route('setting_opt.domain_list_copy') }}', {
                        'allDomain': allDomain
                    }));
            });
        });

        function copyDomain(domain) {
            navigator.clipboard.writeText(domain)
                .then(() => toastr.success('コピーしました'));
        }
    </script>
@stop
