$(function () {
    initializeClientList();
    bindEventHandlers();
    //initializeTooltips();
    initializeMessages();

    if (typeof clientId !== 'undefined' && clientId) {
        // 顧客選択がある場合は復元 空選択回避のため
        $('#client_list').val(clientId).trigger('change');
    }
});

/**
 * 成功・エラーメッセージを表示
 */
function initializeMessages() {
    if (typeof errors !== 'undefined' && errors.length > 0) {
        // エラーメッセージを逆順に表示
        errors.reverse().forEach(function (error) {
            toastr.error(error);
        });
        // アカウント登録フォームを展開
        $('.collapsed-card').removeClass('collapsed-card');
    }
    if (typeof message !== 'undefined' && message) {
        toastr.success(message);
    }
}

/**
 * 顧客リストをselect2で初期化
 */
function initializeClientList() {
    $('#client_list').select2({
        theme: 'bootstrap4',
        width: '100%',
        placeholder: '---',
    });

    // ドロップダウンが開かれたときに検索入力にプレースホルダーを設定
    $('#client_list').on('select2:open', function () {
        // 検索入力フィールドを取得
        let searchField = $('.select2-dropdown .select2-search__field');
        // プレースホルダーを設定
        searchField.attr('placeholder', '顧客名絞り込み');
    });
}

/**
 * イベントハンドラーをバインド
 */
function bindEventHandlers() {
    // 顧客リストの変更イベント
    $('#client_list').on('change', handleClientListChange);

    // モーダルの更新ボタンのクリックイベント
    $(document).on('click', '#modal_update_button', handleModalUpdate);
}

/**
 * 顧客リストが変更されたときの処理
 */
function handleClientListChange() {
    let selectedClientId = $(this).val();
    let type = '';

    // 対象顧客と登録種別を更新
    $('#target_client_name').text(clientList[selectedClientId] + '（ID：' + selectedClientId + '）');

    // 空配列でない場合は「既存顧客追加」、空配列の場合は「新規顧客登録」
    if (Array.isArray(clientAccountList[selectedClientId]) && clientAccountList[selectedClientId].length > 0) {
        type = '既存顧客追加';
    } else {
        type = '新規顧客登録';
    }
    $('#registration_type_name').text(type);

    // アカウント一覧を更新
    updateAccountList(selectedClientId);
}

/**
 * ツールチップを初期化
 */
function initializeTooltips() {
    $('.is-invalid').each(function () {
        const $input = $(this);
        const errorMessage = $input.data('error-message');

        if (errorMessage) {
            $input.on('mouseover', function (event) {
                const inputRight = $input.offset().left + $input.outerWidth();
                showTooltip({ pageX: inputRight, pageY: event.pageY }, errorMessage);
                // ツールチップのz-indexを上書き
                $('.tooltip-inner').css('z-index', '10000');
            }).on('mouseout', function () {
                hideTooltip();
            });
        }
    });
}

/**
 * アカウント一覧を更新
 * @param {string} clientId - 選択された顧客ID
 */
function updateAccountList(clientId) {
    let accounts = clientAccountList[clientId] || [];
    let tbody = $('#account_list tbody');
    // アカウント一覧をクリア
    tbody.empty();

    Object.values(accounts).forEach(function (account) {
        let row = $('<tr></tr>');
        row.append($('<td></td>').text(account.name || ''));
        row.append($('<td></td>').text(account.email || ''));
        row.append($('<td></td>').text(account.password || ''));
        row.append($('<td style="word-break: break-word;"></td>').html(account.memo || ''));
        row.append($('<td class="text-center align-middle"></td>').html(
            '<button class="btn btn-dark btn-sm btn-edit" onclick = "getDetail(\'/account_manage/' + account.id + '\')" > 編集</button > '
        ));
        tbody.append(row);
    });
}

/**
 * モーダルの更新ボタンのクリックイベント
 * 非同期でバリデーションに引っかからないかチェック
 */
function handleModalUpdate(event) {
    event.preventDefault();
    const form = $('#modal_update_form');
    const url = form.attr('action');
    const formData = form.serialize();

    $.ajax({
        url: url,
        method: 'POST',
        data: formData,
        dataType: 'json',
        success: function (response) {
            // バリデーションに引っかからなかった場合、フォームを通常の方法で送信
            form.off('submit').submit();
        },
        error: function (xhr) {
            if (xhr.status === 422) { // バリデーションエラー
                const errors = xhr.responseJSON.errors;

                // エラー項目分ループ
                Object.keys(errors).forEach(field => {
                    const inputField = $('#' + field);
                    inputField.addClass('is-invalid');
                    // ツールチップを表示
                    // tooltip.jsに記載はあるが、動的に表示するためにここで記載し付与
                    inputField.mouseover(function (event) {
                        const inputRight = inputField.offset().left + inputField.outerWidth();
                        showTooltip({ pageX: inputRight, pageY: event.pageY }, errors[field][0]);
                    }).mouseout(function () {
                        hideTooltip();
                    });

                    // トーストを表示
                    toastr.error(errors[field][0]);
                });
            } else {
                toastr.error('エラーが発生しました。');
            }
        }
    });
}

