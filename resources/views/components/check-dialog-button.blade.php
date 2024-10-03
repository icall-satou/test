{{-- モーダル --}}
<div class="modal fade" id="{{ $id }}" tabindex="-1" role="dialog" aria-labelledby="label1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="label1">{{ $attributes->get('title_text') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                {{ $attributes->get('text') }}
            </div>
            <div class="modal-footer d-flex justify-content-around">
                <button type="button" class="btn bg-gradient-info" id="yes_btn_{{ $id }}">はい</button>
                <button type="button" class="btn bg-gradient-dark" data-dismiss="modal">いいえ</button>
            </div>
            <div class="p-4">
                <label for="hide_modal_{{ $id }}" class="d-flex align-items-center">
                    {{ Form::checkbox('hide_modal_' . $id, 'hide_modal', old('hide_modal', false), ['id' => 'hide_modal_' . $id, 'class' => 'remember-checkbox']) }}
                    <span class="ml-2">今後この確認を表示しない</span>
                </label>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $(function() {
            let client_id = "{{ $attributes->get('client_id') }}";
            let client_code = "{{ $attributes->get('client_code') }}";
            let storage_key = 'check_dialog_flag_{{ $id }}_' + client_id + '_' + client_code;

            // モーダルが表示された際に呼ばれるイベント
            $('#{{ $id }}').on('show.bs.modal', function(e) {
                let check_dialog_flag = JSON.parse(localStorage.getItem(storage_key)) || false;

                show_modal = $(this).triggerHandler('dialog.show');
                if (show_modal === undefined) {
                    // indexにdialog.showイベント未定義の場合、デフォルトでモーダルを表示
                    show_modal = true;
                }

                if (!show_modal || check_dialog_flag === true) {
                    e.preventDefault(); // モーダルの表示を防止
                    // チェックダイアログ内でチェックを入れている場合は、モーダルを表示しない
                    $('#{{ $id }}').trigger('dialog.skip');
                }
            });

            // モーダル内の「はい」ボタンをクリックしたときの処理
            $('#yes_btn_{{ $id }}').on('click', function() {
                if ($('#hide_modal_{{ $id }}').is(':checked')) {
                    // チェックボックスがチェックされている場合、ローカルストレージに保存
                    localStorage.setItem(storage_key, JSON.stringify(true));
                }
                $('#{{ $id }}').modal('hide');
                $('#{{ $id }}').trigger('dialog.confirm');
            });
        });
    </script>
@endpush
