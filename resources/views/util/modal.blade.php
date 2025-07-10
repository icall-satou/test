{{-- モーダルウィンドウを開くためのテンプレートとCSS --}}

{{-- modal --}}
<div id="modalWrap" class="modal-wrap" style="display: none;">
    <div class="modal-bg js-modal-close"></div>
    <div class="modal-frame-wrap">
        <div class="modal-frame">
            <div id="modalTarget" class="modal-contents">
                {{-- コンテンツ --}}
            </div>
        </div>
        <div class="modal-close-button js-modal-close">
            {{-- 閉じるボタン --}}
        </div>
    </div>
</div>

@section('css')
{{-- modal用css  --}}
<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
<style>
	.pagination{
		flex-wrap: wrap;
	}
</style>
@stop
