$(function() {
    // 日付範囲の相互制御
    $("#ins_date_from").on("change.datetimepicker", function(e) {
        $('#ins_date_to').datetimepicker('minDate', e.date);
    });
    $("#ins_date_to").on("change.datetimepicker", function(e) {
        $('#ins_date_from').datetimepicker('maxDate', e.date);
    });

    // display_countのセレクト変更時にフォームを送信
    $('.display_count').on('change', function() {
        var selectedValue = $(this).val();
        $('.display_count').not(this).val(selectedValue);
        $('#search_complaint_form').submit();
    });
});
