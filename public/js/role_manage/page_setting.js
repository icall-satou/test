$(function() {
    // 成功・エラーメッセージ表示
    if (typeof errors !== 'undefined' && errors.length > 0) {
        errors.forEach(function(error) {
            toastr.error(error);
        });
    }
    if (typeof message !== 'undefined' && message) {
        toastr.success(message);
    }

    // 商材プルダウンの変更を検知してsubmit
    $('#product_page').change(function() {
        $('#page_setting_form').submit();
    });
});