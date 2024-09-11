// トグルボタン横のテキストを切り替え
function toggleTextChange(toggle_id) {
    let input = 'input[type="checkbox"][id="' + toggle_id + '"]';
    if ($(input).prop('checked')) {
        $(`#${toggle_id}_checked`).removeClass('d-none');
    } else {
        $(`#${toggle_id}_unchecked`).removeClass('d-none');
    }
    $('label[for="' + toggle_id + '"]').on('click', function() {
        $(this).children('span').toggleClass('d-none');
    });
}