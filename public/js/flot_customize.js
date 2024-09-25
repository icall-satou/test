// jqueryUI「flot」で作られた集計グラフのカスタマイズ用
// ※ 注意 ※
// 極力これは使わず、flot側のオプションで調整してください。
// ライブラリ(flot)の外から手を加えすぎると、アップデートがあった際に崩れ等の原因になります。

//Y軸の数値の左端が特定の状況で見切れるため、数値の座標を強制的にずらして対応
//例: 1000,800,600といった最大値になってから桁数が変わるY軸だと、先頭の1が見切れて000,800,600といった表示になる
function slideFlotYaxis(graph_id) {
    // Y軸の数字の数だけ実行
    $('#' + graph_id + ' .flot-svg .flot-y-axis text').each(function() {
        // 各数値の座標情報（x属性）を取得
        let currentX = parseFloat($(this).attr('x')) || 0; // デフォルト値は0
        console.log(currentX);
        // x属性を1文字分ずらす
        let newX = currentX + 6.9521484375;
        // 新しいx属性として設定
        $(this).attr('x', newX);
    });
}