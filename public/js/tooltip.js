// ツールチップ

// ツールチップ設置
$('<div class="tooltip-inner"></div>').appendTo('body');

// ツールチップ表示用関数
function showTooltip(event, content) {
    $('.tooltip-inner').html(content)
        .css({
            top: event.pageY,
            left: event.pageX
        })
        .fadeIn(200);
}
// ツールチップ非表示用関数
function hideTooltip() {
    $('.tooltip-inner').hide();
}

// ---------------------------------------------
// ツールチップ表示処理（汎用版）
// ---------------------------------------------
// ■使用方法
// マウスオーバー時にツールチップを表示させたい要素に以下を指定
// クラス: tooltip-target
// data属性: tooltip (値がツールチップ内の文言になります)
$('.tooltip-target').each(function() {
    $(this).hover(function(event) {
        // マウスオーバーでツールチップ表示
        showTooltip(event, $(this).data('tooltip'));
    }, function() {
        // マウスアウトでツールチップ非表示
        hideTooltip();
    });
});

// ---------------------------------------------
// CHECK+集計グラフのツールチップ表示処理
// ---------------------------------------------
// ■引数
// item: グラフの情報
// sXAxisUnit: グラフのX軸の単位
// ■使用方法
// 各bladeに以下のようにplothoverイベントを記載
// $('#グラフのID').bind('plothover', function(event, pos, item) {
//     let sXAxisUnit = "日";
//     setReceiveTotalTooltip(item, sXAxisUnit);
// });
function setReceiveTotalTooltip(item, sXAxisUnit = '') {
    if (item) {
        let carrier = item.series.lavel;
        let x = item.datapoint[0];
        if (sXAxisUnit === ''){
            // 単位なしならYYYY/MM/DD形式で表示
            x = new Date(item.datapoint[0] * 1000).toLocaleDateString();
        }
        let y = item.datapoint[1];
        if (Number.isInteger(y)) {
            // 小数点第一位が0の数値は整数になっているので、小数点が表示されるように変換
            y = y + ".0";
        }
        showTooltip(item, carrier + ' ' + x + sXAxisUnit + ' ' + y + '%');
    } else {
        hideTooltip();
    }
}

// ---------------------------------------------
// OPT+集計グラフのツールチップ表示処理
// ---------------------------------------------
// ■引数
// item: グラフの情報
// sXAxisUnit: グラフのX軸の単位
// ■使用方法
// 各bladeに以下のようにplothoverイベントを記載
// $('#グラフのID').bind('plothover', function(event, pos, item) {
//     let sXAxisUnit = "日";
//     setReceiveTotalOptTooltip(item, sXAxisUnit);
// });
function setReceiveTotalOptTooltip(item, sXAxisUnit = '') {
    if (item) {
        let carrier = item.series.lavel;
        let x = item.datapoint[0];
        let y = item.datapoint[1].toLocaleString();
        showTooltip(item, carrier + ' ' + x + sXAxisUnit + ' ' + y + '件');
    } else {
        hideTooltip();
    }
}