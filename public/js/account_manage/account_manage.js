$(function () {
    initializeClientList();
    bindEventHandlers();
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
        // エラーメッセージの重複を除去
        const uniqueErrors = [...new Set(errors)]; // Setを使用して重複を除去できる配列を作成、...は配列を展開して新しい配列を作成

        // エラーメッセージを逆順に表示
        uniqueErrors.reverse().forEach(function (error) {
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
    });

    // 全顧客一覧をセット
    let selectedClientId = $('#client_list').val();
    handleClientListChange(selectedClientId);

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
    $('#client_list').on('change', function (e) {
        let selectedClientId = $(this).val();
        handleClientListChange(selectedClientId);
    });

    // モーダルの更新ボタンのクリックイベント
    // 後から追加された要素に対してイベントをバインドするため、$(document)にバインド
    $(document).on('click', '#modal_update_button', handleModalUpdate);
}

/**
 * 顧客リストが変更されたときの処理
 */
function handleClientListChange(selectedClientId) {
    let type = '';

    // 対象顧客と登録種別を更新
    $('#target_client_name').text(clientList[selectedClientId] + '（ID：' + selectedClientId + '）');

    // 全顧客一覧の場合は「---」で、登録ボタンを無効化
    if (parseInt(selectedClientId) === allClientId) {
        type = '---';
        $('input[type="submit"]').prop('disabled', true);
    }
    else {
        $('input[type="submit"]').prop('disabled', false);

        // 空配列でない場合は「既存顧客追加」、空配列の場合は「新規顧客登録」
        if (Array.isArray(clientAccountList[selectedClientId]) && clientAccountList[selectedClientId].length > 0) {
            type = '既存顧客追加';
        } else {
            type = '新規顧客登録';
        }
    }

    $('#registration_type_name').text(type);

    // アカウント一覧を更新
    updateAccountList(selectedClientId);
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

    Object.values(accounts).forEach(account => {
        let row = $('<tr></tr>');
        row.append($('<td style="word-break: break-word;"></td>').text(clientList[account.client_id] || ''));
        row.append($('<td style="word-break: break-word;"></td>').text(account.name || ''));
        row.append($('<td style="word-break: break-word;"></td>').text(account.email || ''));
        row.append($('<td style="word-break: break-word;"></td>').html(account.additional_mail_addresses || ''));
        row.append($('<td style="word-break: break-word;"></td>').text(account.password || ''));
        row.append($('<td style="word-break: break-word;"></td>').text(roleSelectList[account.role] || ''));
        row.append($('<td style="word-break: break-word;"></td>').html(account.memo || ''));
        row.append($('<td></td>').html(
            '<div class="d-flex justify-content-center">' +
            '<button class="btn bg-gradient-dark btn-sm mx-2" onclick="getDetail(\'/account_manage/update/' + account.id + '/' + clientId + '\')">編集</button>' +
            '<button class="btn bg-gradient-danger btn-sm mx-2" onclick="getDetail(\'/account_manage/delete/' + account.id + '/' + clientId + '\')">削除</button>' +
            '</div>'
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

                // 'is-invalid'クラスをクリア
                $('#modal_update_form input, #modal_update_form select, #modal_update_form textarea').removeClass('is-invalid');
                // ツールチップのイベントをクリア
                $('#modal_update_form input, #modal_update_form select, #modal_update_form textarea').off('mouseover mouseout');

                // 配列フィールドのエラーを統合し、トーストメッセージを収集
                const processedFields = new Set();
                const toastMessages = [];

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

                    // 配列フィールドの場合は基底フィールド名を取得
                    const baseFieldName = field.replace(/\.\d+$/, '');

                    // まだ処理していないフィールド（配列の場合は基底フィールド名）の場合のみトーストメッセージに追加
                    if (!processedFields.has(baseFieldName)) {
                        toastMessages.push(errors[field][0]);
                        processedFields.add(baseFieldName);
                    }
                });

                // トーストメッセージを逆順で表示
                toastMessages.reverse().forEach(message => {
                    toastr.error(message);
                });
            } else {
                toastr.error('エラーが発生しました。');
            }
        }
    });
}

