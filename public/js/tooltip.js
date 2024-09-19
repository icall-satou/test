// ツールチップ

// ツールチップ設置
$('<div class="tooltip-inner"></div>').appendTo('body');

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
// ツールチップ表示処理（集計グラフ用）
// 時間（日）毎の小さい〇にマウスオーバーした際の処理
// ---------------------------------------------
// ■使用方法
// マウスオーバー時にツールチップを表示させたいグラフに以下を指定
// クラス: graph-tooltip-target
// data属性: graph-type  → X軸の単位  by_time(時間別) or daily(日別) or 空白(この場合、YYYY/MM/DD形式で表示される)
// data属性: graph-unit  → Y軸の単位  ratio(%) または  number(件)
$('.graph-tooltip-target').bind('plothover', function (event, pos, item) {
    if (item) {
        let xUnit = $(this).data('graph-x-unit');
        let yUnit = $(this).data('graph-y-unit');
        let content = setGraphTooltipText(item, xUnit, yUnit);
        showTooltip(item,content);
    } else {
        hideTooltip();
    }
});

// ---------------------------------------------
// 関数
// ---------------------------------------------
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

// 集計グラフ用ツールチップの文面作成関数
function setGraphTooltipText(item, xUnit, yUnit) {
    // キャリア
    let carrier = item.series.lavel;

    // X軸の値
    let x = item.datapoint[0];
    if (!xUnit) {
        // 単位なしならYYYY/MM/DD形式で表示
        x = new Date(item.datapoint[0] * 1000).toLocaleDateString();
    }

    // X軸の単位
    let xUnitString = '';
    if (xUnit === 'by_time') {
        xUnitString = '時';
    } else if (xUnit === 'daily') {
        xUnitString = '日';
    }

    // Y軸の値
    let y = item.datapoint[1];
    if (yUnit === 'ratio') {
        // 小数点第一位が0の数値は整数になっているので、小数点が表示されるように変換
        if (Number.isInteger(y)) {
            y = y + '.0';
        }
    } else if (yUnit === 'number') {
        // 文字列化
        y = y.toLocaleString();
    }

    // Y軸の単位
    let yUnitString = '';
    if (yUnit === 'ratio') {
        yUnitString = '%';
    } else if (yUnit === 'number') {
        yUnitString = '件';
    }

    return carrier + ' ' + x + xUnitString + ' ' + y + yUnitString;
}