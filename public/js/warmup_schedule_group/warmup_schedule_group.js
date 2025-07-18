/**
 * warmup_schedule_group.js
 * スケジュールグループ設定ページ専用のJavaScriptファイル
 */

// グローバルカウンタ（時間ピッカーID連番用）
let timePickerCounter = 0;

$(function () {
    // 初期シード
    timePickerCounter = $('.schedule-time-group .input-group.date').length;
    initScheduleGroup();
});

/** 全体の初期化 */
function initScheduleGroup() {
    initNumberMask(); // 数値マスクの初期化
    bindConfirmDialog(); // 確認ダイアログバインド
    bindDeleteButton(); // 削除ボタンバインド
    bindEntryActions(); // 行追加・複製・削除などエントリ操作
    bindTimeInputActions(); // 時間入力追加・削除操作
    refreshLabelsAndNames(); // ラベル・name属性を更新
}

/** 数値マスクの初期化 */
function initNumberMask(target = null) {
    const $elements = target ? $(target).find('.number-mask') : $('.number-mask');
    $elements.inputmask('numeric', {
        rightAlign: false,
        groupSeparator: ",",
        autoGroup: true,
        removeMaskOnSubmit: true,
        allowMinus: false,
        allowPlus: false,
        digits: 0,
        max: 999,
        integerDigits: 3
    });
}

/** 確認ダイアログバインド */
function bindConfirmDialog() {
    $('#check_delete_data').on('dialog.confirm', function () {
        $('#delete_form').submit();
    });
}

/** 削除ボタンバインド */
function bindDeleteButton() {
    $('.delete_button').on('click', function () {
        const id = $(this).data('id');
        const groupName = $(this).data('group-name');
        // モーダルのタイトルを設定
        $('#check_delete_data .modal-title').text('「' + groupName + '」を削除しようとしています。');
        // フォームに削除対象IDをセット
        $('#delete_form').find('input[name="id"]').val(id);
        // Bootstrap モーダルを表示
        $('#check_delete_data').modal('show');
    });
}

/** 行追加・複製・削除などエントリ操作 */
function bindEntryActions() {
    // 行追加
    addRowClone('.schedule-entry', '.add-row-btn', function (newRow) {
        // 行追加後にラベル・name属性を更新
        resetRow(newRow);
        refreshLabelsAndNames();
        initTimePicker(newRow);
    });

    // 行削除
    removeRowClone('.schedule-entry', '.remove-row-btn', 1, function () {
        // 行削除後にラベル・name属性を更新
        refreshLabelsAndNames();
    });

    // 行コピー（複製）
    $(document).on('click', '.schedule-entry .fa-copy', function () {
        const clickedRow = $(this).closest('.schedule-entry');
        const newRow = clickedRow.clone();
        clickedRow.after(newRow);
        initClonedRow(newRow);
        refreshLabelsAndNames();
    });
}

/** 行をリセット（入力クリア・時間ピッカー再初期化・マスク適用） */
function resetRow(row) {
    // 入力値クリア
    row.find('input[type="text"], input[type="number"], input[type="hidden"], select, input.datetimepicker-input').val('');
    // 余分な時間入力を削除
    row.find('.schedule-times').not(':first').remove();
    // タイムピッカーID更新
    const $pickerGroup = row.find('.schedule-times:first .input-group.date');
    const newId = 'time-' + (++timePickerCounter);
    $pickerGroup.attr('id', newId);
    $pickerGroup.find('input.datetimepicker-input').attr('data-target', '#' + newId);
    $pickerGroup.find('.input-group-append').attr('data-target', '#' + newId);
    initTimePicker($pickerGroup);
    // 数値マスク再適用（新しく追加された行のみ）
    initNumberMask(row);
}

/** 時間入力追加・削除操作 */
function bindTimeInputActions() {
    // 時間入力追加
    addRowItem('.schedule-time-group', '.add-time-btn', '.schedule-times', function (newElement) {
        resetTimeInput(newElement);
        refreshLabelsAndNames();
        initTimePicker(newElement);
    });

    // 時間入力削除
    removeRowItem('.delete-time-btn', 1, '.schedule-times', '.schedule-time-group');
}

/** 時間入力をリセット（入力クリア・ID更新・ピッカー初期化） */
function resetTimeInput(el) {
    el.find('input').val('');
    const $pickerGroup = el.find('.input-group.date');
    const newId = 'time-' + (++timePickerCounter);
    $pickerGroup.attr('id', newId);
    $pickerGroup.find('input.datetimepicker-input').attr('data-target', '#' + newId);
    $pickerGroup.find('.input-group-append').attr('data-target', '#' + newId);
    initTimePicker($pickerGroup);
}

/** ラベル・name属性を更新 */
function refreshLabelsAndNames() {
    updateAllDayNumbers(); // 日数ラベルを振り直す
    updateTimeInputNames(); // 日付入力の name 属性を更新
}

/** 日数ラベルを振り直す */
function updateAllDayNumbers() {
    setTimeout(function () {
        $('.schedule-entry').each(function (index) {
            const $label = $(this).find('.col-form-label:contains("日目")');
            if ($label.length) {
                $label.text((index + 1) + '日目');
            }
        });
    }, 100);
}

/** 日付入力の name 属性を更新 */
function updateTimeInputNames() {
    $('.schedule-entry').each(function (rowIndex) {
        $(this).find('input.datetimepicker-input').attr('name', `times[${rowIndex}][]`);
    });
}

/** タイムピッカー初期化 */
function initTimePicker(elem) {
    // datetimepickerの初期化
    elem.datetimepicker({
        format: 'HH:mm',
        stepping: 1,
        useCurrent: false
    });

    // 入力マスクの初期化
    const $input = elem.find('.datetimepicker-input');
    $input.inputmask('datetime', {
        inputFormat: "HH:MM",
        placeholder: "__:__",
        clearIncomplete: true,
        showMaskOnHover: false,
        hourFormat: "24"
    });
}

/**
 * クローン行の初期化（入力値はそのまま、プラグインのみ再設定）
 */
function initClonedRow(row) {
    // タイムピッカーID更新と再初期化
    row.find('.input-group.date').each(function () {
        const $picker = $(this);
        const newId = 'time-' + (++timePickerCounter);
        $picker.attr('id', newId);
        $picker.find('input.datetimepicker-input').attr('data-target', '#' + newId);
        $picker.find('.input-group-append').attr('data-target', '#' + newId);
        initTimePicker($picker);
    });
    // 数値マスク再適用
    row.find('.number-mask').inputmask('numeric', {
        rightAlign: false,
        groupSeparator: ",",
        autoGroup: true,
        removeMaskOnSubmit: true,
        allowMinus: false,
        allowPlus: false,
        digits: 0,
        max: 999,
        integerDigits: 3
    });
    // detail_id を初期化
    row.find('input[name="detail_id[]"]').val('');
}
