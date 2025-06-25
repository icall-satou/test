$(function() {
    // 日付範囲の相互制御
    $("#ins_date_from").on("change.datetimepicker", function(e) {
        $('#ins_date_to').datetimepicker('minDate', e.date);
    });
    $("#ins_date_to").on("change.datetimepicker", function(e) {
        $('#ins_date_from').datetimepicker('maxDate', e.date);
    });

    // CSV出力ボタン押下時
    $('#btn_csv').on('click', function(e) {
        // hiddenフィールドを追加して、CSVボタンが押されたことを示す
        $('#search_complaint_form').append('<input type="hidden" name="btn_csv" value="true">');
        // フォームのsubmitイベントをキャンセルしないよう、標準のsubmitメソッドを使用
        $('#search_complaint_form').submit();
        // hiddenフィールドを削除（再利用時のため）
        $('input[name="btn_csv"]').remove();
    });

    // display_countのセレクト変更時にフォームを送信
    $('.display_count').on('change', function() {
        var selectedValue = $(this).val();
        $('.display_count').not(this).val(selectedValue);
        $('#search_complaint_form').submit();
    });
});
