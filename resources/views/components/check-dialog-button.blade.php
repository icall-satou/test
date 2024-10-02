{{-- モーダル --}}
<div class="modal fade" id="{{ $id }}" tabindex="-1" role="dialog" aria-labelledby="label1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="label1">「結果通知先アドレス」が 空欄 です</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                完了メールが送信されませんが、よろしいですか？
            </div>
            <div class="modal-footer d-flex justify-content-around">
                <button type="button" class="btn bg-gradient-info"
                    id="{{ $attributes->get('yes_btn_id') }}">はい</button>
                <button type="button" class="btn bg-gradient-dark" data-dismiss="modal">いいえ</button>
            </div>
            <div class="p-4">
                <label for="hide_modal" class="d-flex align-items-center">
                    {{ Form::checkbox('hide_modal', 'hide_modal', old('hide_modal', false), ['id' => 'hide_modal', 'class' => 'remember-checkbox']) }}
                    <span class="ml-2">今後この確認を表示しない</span>
                </label>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $(function() {
            var client_id = "{{ $attributes->get('client_id') }}";
            var client_code = "{{ $attributes->get('client_code') }}";
            var check_dialog_flag = JSON.parse(localStorage.getItem('check_dialog_flag')) || {};
            var show_modal = false;

            // モーダルが表示された際に呼ばれるイベント
            $('#{{ $id }}').on('show.bs.modal', function(e) {
                show_modal = $(this).triggerHandler('dialog.show');

                if (!show_modal || check_dialog_flag[client_id] && check_dialog_flag[client_id][
                        client_code
                    ] === true) {
                    e.preventDefault(); // モーダルの表示を防止
                    // チェックダイアログ内でチェックを入れている場合は、モーダルを表示しない
                    $('#{{ $id }}').trigger('dialog.skip');
                }
            });

            // モーダル内の「はい」ボタンをクリックしたときの処理
            $('#{{ $attributes->get('yes_btn_id') }}').on('click', function() {
                if ($('#hide_modal').is(':checked')) {
                    // チェックボックスがチェックされている場合、ローカルストレージに保存
                    if (!check_dialog_flag[client_id]) {
                        check_dialog_flag[client_id] = {};
                    }
                    check_dialog_flag[client_id][client_code] = true;
                    localStorage.setItem('check_dialog_flag', JSON.stringify(check_dialog_flag));
                }
                $('#{{ $id }}').modal('hide');
                $('#{{ $id }}').trigger('dialog.confirm');
            });
        });
    </script>
@endpush
