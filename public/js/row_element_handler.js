//================================================================================
// row_element_handler.js
// 行のアイテムに関するJavaScript用の処理。
//================================================================================

/**
 * 指定された要素グループ内の特定クラスの要素をクローンして追加するボタンのイベントハンドラを設定
 *
 * @param {string} itemGroupClass - 要素を追加する対象のグループのクラス
 * @param {string} addButtonClass - 追加ボタンのクラス
 * @param {string} itemClass - クローンする要素のクラス
 * @param {function} afterAddCallback - 要素追加後に実行するコールバック関数（idの割り当てなど）
 *
 * 使用例:
 * addRowItem('.schedule-time-group', '.add-time-btn', '.schedule-times', function(newElement) {
 *     // 追加後の処理
 *     newElement.find('input').val('');
 *     initTimePicker(newElement.find('.timepicker'));
 * });
 */
function addRowItem(itemGroupClass, addButtonClass, itemClass, afterAddCallback = null) {
    $(document).on('click', addButtonClass, function () {
        const itemGroup = $(this).closest(itemGroupClass);

        // 指定されたクラスの要素を取得
        const sourceElement = itemGroup.find(itemClass).first();

        // 要素が存在するかチェック
        if (sourceElement.length === 0) {
            console.error('クローン元の要素が見つかりません:', itemClass);
            return; // 要素がなければ処理を中止
        }

        // 完全なクローン（イベント・プラグインデータ含む）
        const newElement = sourceElement.clone();

        // 入力値をクリア
        newElement.find('input[type="text"], input[type="number"], input[type="hidden"], select').val('');

        // 追加位置を決定（ボタンの前）
        $(this).before(newElement);

        // コールバック関数が指定されていれば実行
        // 追加した後のイベント初期化等を行う（複製したものはidが重複しているため、idの割り当てなどを行う）
        if (typeof afterAddCallback === 'function') {
            afterAddCallback(newElement);
        }
    });
}

/**
 * 削除ボタンでアイテムを削除する
 * @param {string} removeButtonClass - 削除ボタンのクラス
 * @param {number} minItems - 最低限残す要素数
 * @param {string} itemContainerClass - 削除する要素のクラス（削除ボタンの親または祖先要素）
 * @param {string} itemGroupClass - 削除する要素を含むグループのクラス（最低数チェック用）
 *
 * 使用例:
 * removeRowItem('.delete-time-btn', 1, '.schedule-times', '.schedule-time-group');
 */
function removeRowItem(removeButtonClass, minItems = 1, itemContainerClass, itemGroupClass) {
    $(document).on('click', removeButtonClass, function () {
        // 削除対象の要素を取得
        const itemToRemove = $(this).closest(itemContainerClass);
        // アイテムグループを取得
        const itemGroup = $(this).closest(itemGroupClass);

        // グループ内の同じタイプの要素数を確認
        const totalItems = itemGroup.find(itemContainerClass).length;

        // 最低限の要素数より多い場合のみ削除を許可
        if (totalItems > minItems) {
            itemToRemove.remove();
        }
    });
}

/**
 * 行追加ボタンで指定された行要素をクローンして追加する
 * @param {string} rowEntryClass - クローンする行要素のクラス
 * @param {string} addRowBtnClass - 行追加ボタンのクラス
 * @param {function} afterCloneCallback - クローン後に実行するコールバック関数（idの割り当てなど）
 *
 * 使用例:
 * addRowClone('.schedule-entry', '.add-row-btn', function(newRow) {
 *     // クローン後の処理（例：新しい行の値をリセット）
 *     newRow.find('input').val('');
 * });
 */
function addRowClone(rowEntryClass, addRowBtnClass, afterCloneCallback = null) {
    $(document).on('click', addRowBtnClass, function () {
        // クリックされたボタンから最も近い行要素を取得
        const clickedRow = $(this).closest(rowEntryClass);
        // 行のインデックスを取得（何番目の行か）
        const clickedIndex = $(rowEntryClass).index(clickedRow);

        // 完全なクローン（イベント・プラグインデータ含む）
        const newRow = clickedRow.clone();

        // 必要に応じてクローンした行の内容をリセット
        newRow.find('input[type="text"], input[type="number"], input[type="hidden"], select').val('');

        // コールバック関数が指定されていれば実行
        // クローン後のイベント初期化等を行う（複製したものはidが重複しているため、idの割り当てなどを行う）
        if (typeof afterCloneCallback === 'function') {
            afterCloneCallback(newRow, clickedIndex);
        }

        // クローンした行を元の行の後に挿入
        clickedRow.after(newRow);
    });
}

/**
 * 行削除ボタンで行要素を削除する
 * @param {string} rowEntryClass - 削除する行要素のクラス
 * @param {string} removeRowBtnClass - 行削除ボタンのクラス
 * @param {number} minRows - 最低限残す行数
 * @param {function} afterRemoveCallback - 削除後に実行するコールバック関数（オプション）
 *
 * 使用例:
 * removeRowClone('.schedule-entry', '.remove-row-btn', 1, function() {
 *     // 削除後の処理（例：残りの行の番号を振り直す）
 *     updateRowNumbers();
 * });
 */
function removeRowClone(rowEntryClass, removeRowBtnClass, minRows = 1, afterRemoveCallback = null) {
    $(document).on('click', removeRowBtnClass, function () {
        // 全ての行要素の数を取得
        const totalRows = $(rowEntryClass).length;

        // 最低限の行数より多い場合のみ削除を許可
        if (totalRows > minRows) {
            $(this).closest(rowEntryClass).remove();

            // コールバック関数が指定されていれば実行
            if (typeof afterRemoveCallback === 'function') {
                afterRemoveCallback();
            }
        }
    });
}




