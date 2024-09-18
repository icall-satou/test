// ツールチップ

// ツールチップ設置
$('<div class="tooltip-inner"></div>').appendTo('body');
// ツールチップ表示処理
$('.tooltip-target').each(function() {
    $(this).hover(function(event) {
        // ツールチップを表示
        $('.tooltip-inner').html($(this).data('tooltip'))
            .css({
                top: event.pageY, // マウスの位置に応じて調整し、少し下にずらす
                left: event.pageX, // マウスの位置に応じて調整し、少し右にずらす
            })
            .fadeIn(200);
    }, function() {
        // マウスアウト時にツールチップを非表示にする
        $('.tooltip-inner').hide();
    });
});