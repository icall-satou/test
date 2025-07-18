$(function () {
    // 日付範囲の相互制御
    $("#send_date_from").on("change.datetimepicker", function (e) {
        $('#send_date_to').datetimepicker('minDate', e.date);
    });
    $("#send_date_to").on("change.datetimepicker", function (e) {
        $('#send_date_from').datetimepicker('maxDate', e.date);
    });

    // 初期状態では全てのセレクトを非表示かつ無効化
    $("#sub_type_permanent").css("display", "none").prop('disabled', true);
    $("#sub_type_transient").css("display", "none").prop('disabled', true);
    $("#sub_type_undetermined").css("display", "none").prop('disabled', true);

    // 「バウンスタイプ」項目選択変更時、「ステータス」項目の選択肢の内容を変更する
    var oTypeSelectElement = document.querySelector("select[name=type]");
    var sOldType = oTypeSelectElement.value || "";

    // 初期表示時にも実行
    changeSubTypeSelDisplay(sOldType, "");

    oTypeSelectElement.addEventListener('change', function () {
        var sType = oTypeSelectElement.value;
        changeSubTypeSelDisplay(sType, sOldType);
        sOldType = sType;
    });

    // CSV出力ボタン押下時
    $('#btn_csv').on('click', function (e) {
        // hiddenフィールドを追加して、CSVボタンが押されたことを示す
        $('#search_bounce_form').append('<input type="hidden" name="btn_csv" value="true">');
        // フォームのsubmitイベントをキャンセルしないよう、標準のsubmitメソッドを使用
        $('#search_bounce_form').submit();
        // hiddenフィールドを削除（再利用時のため）
        $('input[name="btn_csv"]').remove();
    });

    // display_countのセレクト変更時にフォームを送信
    $('.display_count').on('change', function () {
        var selectedValue = $(this).val();
        $('.display_count').not(this).val(selectedValue);
        $('#search_bounce_form').submit();
    });
});

//----------------------------------------------------------
//#概要     「バウンスタイプ」項目の選択に応じて「ステータス」項目の選択肢を変更する処理
//#ＩＮ     p_sType     ：「バウンスタイプ」項目の選択肢
//#　　     p_sOldType  ：「バウンスタイプ」項目の前の選択肢
//#ＯＵＴ   なし
//#戻り値   なし
//----------------------------------------------------------
function changeSubTypeSelDisplay(p_sType, p_sOldType) {
    // まず全てのサブタイプセレクトを非表示・無効化
    $("#sub_type_permanent").css("display", "none").prop('disabled', true);
    $("#sub_type_transient").css("display", "none").prop('disabled', true);
    $("#sub_type_undetermined").css("display", "none").prop('disabled', true);

    // 「バウンスタイプ」項目の選択肢に応じて、「ステータス」項目の選択肢を変更
    switch (p_sType) {
        case "Permanent":
            // 「恒久的エラー」の場合
            $("#sub_type_permanent").css("display", "").prop('disabled', false);
            break;
        case "Transient":
            // 「一時的エラー」の場合
            $("#sub_type_transient").css("display", "").prop('disabled', false);
            break;
        case "Undetermined":
            // 「不明」の場合
            $("#sub_type_undetermined").css("display", "").prop('disabled', false);
            break;
        default:
            // 「全て」の場合や初期表示時
            // デフォルト値
            $("#sub_type_permanent").css("display", "").val($("#sub_type_permanent option:first").val());
            break;
    }
}