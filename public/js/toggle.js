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
