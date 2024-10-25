$(function () {
    // 成功・エラーメッセージ表示
    if (typeof errors !== 'undefined' && errors.length > 0) {
        errors.forEach(function (error) {
            toastr.error(error);
        });
    }
    if (typeof message !== 'undefined' && message) {
        toastr.success(message);
    }

    // 削除中のトーストを表示
    if (typeof lock_carrier !== 'undefined' && lock_carrier) {
        toastr.options = {
            closeButton: true, // 閉じるボタンを有効にする
            timeOut: 0, // 自動で消えるタイマーを無効にする（0は無限）
            extendedTimeOut: 0 // ホバー時に追加されるタイムアウトも無効にする
        };
        toastr.info('<h5>現在「' + (lock_carrier === 'all' ? '全キャリア' : lock_carrier) + '」の削除中です。</h5>完了するまで次の「一括削除 / 削除」は使用できません。');
    }

    // 顧客コードのselect要素を取得
    var oClientCodeSelectElement = document.querySelector("select[name=client_code]");
    // 顧客コード選択変更時、選択した顧客コードの情報を表示するように画面を更新
    oClientCodeSelectElement.addEventListener('change', function () {
        var sClientCode = oClientCodeSelectElement.value;
        var sUrl = `/spool_check/${sClientCode}/?clientCodeSelector=1`;
        window.location.href = sUrl;
    });

    // 削除中の場合、スプール件数を更新
    const clientCode = $('#client_code').val();
    checkLockFile(clientCode);
});

function checkLockFile(clientCode) {
    const checkLockFileUrl = "/spool_check/lock_check/" + clientCode;

    // 最初にロックファイルの存在チェック
    $.get(checkLockFileUrl)
        .done(function (data) {
            if (data.lock_exists) {
                // ロックファイルが存在する場合のみ、定期チェックを開始
                updateSpoolCounts(clientCode);

                // 30秒ごとにロックファイルの存在チェック
                const intervalId = setInterval(() => {
                    $.get(checkLockFileUrl)
                        .done(function (data) {
                            if (data.lock_exists) {
                                // ロックファイルが存在する場合、スプール件数を更新
                                updateSpoolCounts(clientCode);
                            } else {
                                clearInterval(intervalId);
                                // ページリロード後にメッセージを表示するため実行を停止
                                location.reload(); // ロックファイルが存在しない場合、ページをリロード
                            }
                        })
                        .fail(function (error) {
                            // エラーが発生した場合は、30秒ごとのチェックを停止
                            clearInterval(intervalId);
                        });
                }, 30000); // 30秒ごとにチェック
            }
        });
}

function updateSpoolCounts(clientCode) {
    $.get("/spool_check/" + clientCode)
        .done(function (data) {
            if (data && data.spool_data) {
                let total = 0;
                // スプール件数を更新
                // entriesはspool_dataのkeyとvalueを配列にしたもの
                Object.entries(data.spool_data).forEach(([carrier, count]) => {
                    $("#spool-count-" + carrier).text(count.toLocaleString());
                    total += count;
                });
                $("#spool-count-all").text(total.toLocaleString());
            } else {
                location.reload(); // スプールデータが見つからない場合、ページをリロード
            }
        })
        .fail(function (error) {
            // スプール件数の取得に失敗した場合
        });
}
