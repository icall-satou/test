$(function () {
    let sortable = new Sortable($('#sortable')[0], {
        handle: '.handle', // ドラッグハンドルのクラス
        animation: 150,
        onEnd: function (e) {
            $('.order').each(function (index) {
                $(this).text(index + 1);
            });
        }
    });

    // モーダル内のファイルアップロード時、ファイルサイズチェック・ファイル名表示
    $(document).on('change', '#upload_file', function () {
        // ファイル情報
        let files = this.files;
        let file = files[0];
        let fileSize = file.size;
        let maxSize = fileMaxSize * 1024 * 1024; // 最大サイズをバイトに変換
        let fileType = file.type;

        // 各要素
        let form = $(this).closest('form');
        let submitBtn = form.find('.submit-btn');
        let fileErrorElement = form.find('#file_error');
        let fileNameElement = form.find('#file_name');

        if (files.length === 0) {
            return;
        }

        // PDFファイルのみ許可
        if (fileType !== 'application/pdf') {
            fileErrorElement.html('<strong>アップロード：ファイル形式が違います。</strong>').show();
            submitBtn.prop('disabled', true);
            fileNameElement.html(file.name);
            return;
        }

        // ファイルサイズチェック
        if (fileSize > maxSize) {
            fileErrorElement.html('<strong>ファイルサイズが大きすぎます（最大' + fileMaxSize + 'MB）</strong>').show();
            fileNameElement.html(file.name);
            submitBtn.prop('disabled', true);
            return;
        }


        // バリデーションが全て通過した場合
        fileErrorElement.hide();
        submitBtn.prop('disabled', false);
        fileNameElement.html(file.name);

    });

    // 登録・更新ボタンクリック時
    $(document).on('click', '.submit-btn', function () {
        let files = $('#upload_file').val();
        let button = $(this);
        let isUpdate = button.attr('id') === 'btn_update';
        let form = $(this).closest('form');

        // 更新時はファイルを選択しないケースがある
        if (!files && !isUpdate) {
            let fileErrorElement = form.find('#file_error');
            let fileNameElement = form.find('#file_name');
            let submitBtn = form.find('.submit-btn');

            // ファイルが選択されていない場合
            if (files.length === 0) {
                fileErrorElement.html('<strong>アップロード：ファイルが選択されていません。</strong>').show();
                submitBtn.prop('disabled', true);
                fileNameElement.html('');
                return;
            }
        }

        form.submit();
    });
});


