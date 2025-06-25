// トグルボタン横のテキストを表示
function setToggleText(toggle_id) {
    let input = 'input[type="checkbox"][id="' + toggle_id + '"]';
    if ($(input).prop('checked')) {
        $(`#${toggle_id}_checked`).removeClass('d-none');
        $(`#${toggle_id}_unchecked`).addClass('d-none');
    } else {
        $(`#${toggle_id}_checked`).addClass('d-none');
        $(`#${toggle_id}_unchecked`).removeClass('d-none');
    }
}
// トグルボタンクリック時にチェックボックスの値切替
function changeToggleText(toggle_id) {
    $(`#${toggle_id}_checked`).toggleClass('d-none');
    $(`#${toggle_id}_unchecked`).toggleClass('d-none');
}

//----------------------------------------------------------
//#概要    トグルボタンの選択肢を切り替える処理
//#引数    toggle_id_name   : トグルのID
// 　　    toggle_status_id : 変更したいトグルの状態（0:OFF, 1:ON）
//#返値    無し
//----------------------------------------------------------
function setToggleStatus(toggle_id_name, toggle_status_id) {
    var input_type_select = document.getElementById(toggle_id_name);   // チェックボックス要素
    var toggle_on_text = document.getElementById(toggle_id_name + '_checked');       // ON状態のテキスト
    var toggle_off_text = document.getElementById(toggle_id_name + '_unchecked');    // OFF状態のテキスト

    if (toggle_status_id === 1) {
        input_type_select.checked = true;           // チェックボックスをONにする
        toggle_on_text.classList.remove('d-none');  // ON状態のテキストを表示
        toggle_off_text.classList.add('d-none');    // OFF状態のテキストを非表示
    } else {
        input_type_select.checked = false;          // チェックボックスをOFFにする
        toggle_on_text.classList.add('d-none');     // ON状態のテキストを非表示
        toggle_off_text.classList.remove('d-none'); // OFF状態のテキストを表示
    }
}
