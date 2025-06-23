/**
 * DataTables サーバーサイドモードのイベント発火順序と処理の使い分け
 *
 * ■ サーバーサイドモード（serverSide: true）のイベント発火順序：
 * 1. preXhr.dt イベントが発火
 * 2. サーバーにリクエストが送信される
 * 3. xhr.dt イベントが発火
 * 4. 返されたデータでテーブルが再描画される
 * 5. draw.dt イベントが発火
 *
 * ■ 処理の使い分け：
 * - draw()        : 軽微な更新や内部状態反映に使用
 * - ajax.reload() : 完全に最新データを取得する場合やリロード後の処理を挟みたい場合に使用
 */

// DataTableのエラーを表示しないようにする
// ※ 開発時はコメントアウトし、エラーを表示するようにする
$.fn.dataTable.ext.errMode = 'none';

class CustomDataTable {
    constructor(tableId, options = {}) {
        this.tableId = tableId;
        this.options = options;
        this.table = null;
        this.initialize();
        this.setupEvents();
    }

    // 基本設定
    get defaultConfig() {
        return {
            serverSide: true,         // サーバーサイドモード
            paging: true,           // ページネーション
            processing: true,         // ローディング
            searching: false,
            info: false,
            ordering: true,         // ソート
            scrollCollapse: true,   // 表示行数に合わせて高さを調整
            language: {
                processing: "処理中...",
                lengthMenu: "表示件数 _MENU_",
                zeroRecords: "該当するレコードがありません",
                info: "検索結果 _TOTAL_件",
                infoEmpty: "0件中0件表示",
                infoFiltered: "(全_MAX_件から抽出)",
                thousands: ",",
                loadingRecords: "読み込み中...",
                paginate: {
                    first: "先頭",
                    last: "最終",
                    next: ">",
                    previous: "<"
                }
            },
            dom: '<"d-flex justify-content-start align-items-center mb-3"<"mr-4"l><"mr-4 result-info"i><"ml-auto"p>>t<"d-flex justify-content-start align-items-center mt-3"<"mr-4"l><"mr-4 result-info"i><"ml-auto"p>>'
        };
    }

    /**
     * DataTablesの初期化
     * orderのように画面固有のオプションを追加設定する場合は、if文で分岐する
     */
    initialize() {
        const config = {
            ...this.defaultConfig,
            ajax: {
                url: this.options.ajaxUrl,
                type: "POST",
                data: (d) => this.handleAjaxData(d)
            },
            columns: this.options.columns,
            pageLength: this.options.pageLength,
            lengthMenu: this.options.lengthMenu,
        };

        // orderオプションが指定されている場合に適用
        if (this.options.order) {
            config.order = this.options.order;
        }

        // displayStartオプションが指定されている場合に適用（ページ開始位置）
        if (this.options.displayStart) {
            // 内部的にはpage.startを設定する
            config.displayStart = this.options.displayStart;
        }

        this.table = $(`#${this.tableId}`).DataTable(config);
        return this.table;
    }

    /**
     * Ajaxデータの処理
     * 関数にする事で動的にデータを読み込んで通信する事が可能
     * ここでサーバーへ送るデータを記載する
     */
    handleAjaxData(d) {
        console.log('ajax発火');

        d.page = Math.floor(d.start / d.length) + 1; // ページ番号

        // 検索フォームのデータを追加（単純な形式）
        const formData = this.getFormData();
        Object.assign(d, formData);

        // ソートデータの追加
        this.handleSortData(d);

        // CSRFトークンの追加
        d._token = $('meta[name="csrf-token"]').attr('content');

        console.log(d);
        return d;
    }

    // ソートデータの追加
    handleSortData(d) {
        // ソートデータの追加
        if (d.order && d.order.length > 0) {
            const columnIndex = d.order[0].column;
            const sortDirection = d.order[0].dir;

            // カラム名を取得（DataTablesに設定されたname属性）
            const columnName = this.options.columns[columnIndex].name;

            // より使いやすい形式でサーバーに送信
            d.sort_column = columnName; // カラム名
            d.sort_order = sortDirection; // 昇順・降順

            console.log('ソート条件:', columnName, sortDirection);
        }
    }

    // 検索フォームデータの取得（共通メソッド）
    getFormData() {
        if (!this.options.searchFormId) {
            return {};
        }

        const formData = $(`#${this.options.searchFormId}`).serializeArray();
        let result = {};

        // シンプルにkey-valueで格納
        $.each(formData, (key, val) => {
            result[val.name] = val.value;
        });

        return result;
    }

    // イベントの設定
    setupEvents() {
        // 共通イベント
        this.setupCommonEvents();

        // 検索ボタンのイベント
        if (this.options.searchButtonId) {
            this.setupSearchEvent();
        }

        // カスタムイベント
        if (this.options.customEvents) {
            this.options.customEvents(this.table);
        }
    }

    // 共通イベント
    setupCommonEvents() {
        // 処理中フラグの初期化
        this.isProcessing = false;

        // ajax通信前のイベント設定
        this.table.on('preXhr.dt', () => {
            console.log('preXhr.dt ajax通信前のイベント');

            // 処理中フラグを設定
            this.isProcessing = true;

            // DOM操作をバッチ化
            const $tableContainer = $(`#${this.tableId}_wrapper`);

            // 通信時押下できないように、ヘッダーとページネーションの一括無効化
            $tableContainer.find('.paginate_button').addClass('disabled');
            $tableContainer.find('thead th').css({ 'pointer-events': 'none', 'opacity': 0.6 });

            // テーブル内のボタンを効率的に無効化（CSSによる制御）
            $(`#${this.tableId} tbody`).addClass('processing-disabled');

            // 検索フォーム内のボタン・一括削除ボタンの一括クリック無効化（CSSによる制御）
            const buttonSelectors = [];
            if (this.options.searchFormId) buttonSelectors.push(`#${this.options.searchFormId}`);

            if (buttonSelectors.length > 0) {
                // 検索フォーム内のボタンのクリックを無効化
                $(buttonSelectors.join(',')).addClass('processing-disabled');
            }

            // 一括削除ボタンは個別に処理（親要素に適用）
            if (this.options.bulkDeleteButtonId) {
                const $bulkDeleteBtn = $(`#${this.options.bulkDeleteButtonId}`);
                if ($bulkDeleteBtn.length > 0) {
                    $bulkDeleteBtn.parent().addClass('processing-disabled');
                }
            }
        });

        // ajax通信完了後のイベント設定
        this.table.on('xhr.dt', () => {
            console.log('xhr.dt ajax通信完了後のイベント');

            // 処理中フラグをリセット
            this.isProcessing = false;

            // パフォーマンス最適化：DOM操作をバッチ化
            const $tableContainer = $(`#${this.tableId}_wrapper`);

            // ヘッダーとページネーションの一括有効化
            $tableContainer.find('thead th').css({ 'pointer-events': '', 'opacity': 1 });
            $tableContainer.find('.paginate_button').removeClass('disabled');

            // テーブル内のボタンを効率的に有効化（CSSクラス削除）
            $(`#${this.tableId} tbody`).removeClass('processing-disabled');

            // 検索フォーム内のボタン・一括削除ボタンの一括クリック有効化（CSSクラス削除）
            const buttonSelectors = [];
            if (this.options.searchFormId) buttonSelectors.push(`#${this.options.searchFormId}`);

            if (buttonSelectors.length > 0) {
                // 検索フォーム内のボタンのクリック無効化を解除
                $(buttonSelectors.join(',')).removeClass('processing-disabled');
            }

            // 一括削除ボタンは個別に処理（親要素から削除）
            if (this.options.bulkDeleteButtonId) {
                const $bulkDeleteBtn = $(`#${this.options.bulkDeleteButtonId}`);
                if ($bulkDeleteBtn.length > 0) {
                    $bulkDeleteBtn.parent().removeClass('processing-disabled');
                }
            }

            // カスタムイベントの設定
            if (this.options.onXhrSuccess) {
                this.options.onXhrSuccess(this.table, this.options);
            }
        });

        // イベント委譲によるボタンクリック制御
        $(`#${this.tableId}`).on('click', 'tbody .btn', (e) => {
            // 処理中の場合、または元々disabledなボタンの場合はクリックを無効化
            if (this.isProcessing || $(e.currentTarget).attr('data-originally-disabled') === 'true') {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        });

        // テーブルの描画後に結果情報を更新し、テーブルの高さを調整する
        this.table.on('draw.dt', () => {
            console.log('draw.dt イベント発火');
            this.updateResultInfo();

            // テーブルの幅制御（描画完了後に実行）
            setTimeout(() => {
                $(`#${this.tableId}`).css('width', '100%');
                $(`#${this.tableId}_wrapper`).css('overflow-x', 'auto');
            }, 50);

            // 元々disabledだったボタンのマーク処理
            // 処理中でない場合のみ実行
            if (!this.isProcessing) {
                const $disabledButtons = $(`#${this.tableId} tbody .btn[disabled]`);
                if ($disabledButtons.length > 0) {
                    $disabledButtons.attr('data-originally-disabled', 'true');
                }

                // 一括削除ボタンもマークを付ける
                if (this.options.bulkDeleteButtonId) {
                    const $bulkDeleteBtn = $(`#${this.options.bulkDeleteButtonId}[disabled]`);
                    if ($bulkDeleteBtn.length > 0) {
                        $bulkDeleteBtn.attr('data-originally-disabled', 'true');
                    }
                }
            }

            // 一括削除機能が有効な場合
            if (this.options.bulkDelete && this.options.bulkDelete.enabled) {
                this.setupBulkDeleteButton();
            }
        });


        // ソートイベント
        this.table.on('order.dt', () => {
            //console.log('ソート押されたイベント');
        });

        // 表示件数変更時に高さを再調整
        this.table.on('length.dt', () => {
            console.log('length.dt イベント発火');
            // テーブルの再描画とカラム幅の調整
            this.table.columns.adjust().draw();

            // テーブルの幅を100%に強制設定してはみ出しを防ぐ
            setTimeout(() => {
                $(`#${this.tableId}`).css('width', '100%');
                $(`#${this.tableId}_wrapper`).css('overflow-x', 'auto');
            }, 100);
        });
    }

    // 検索イベント
    setupSearchEvent() {
        $(`#${this.options.searchButtonId}`).on('click', () => {
            console.log('検索ボタン押されたイベント');
            // ボタンを無効化
            const $searchBtn = $(`#${this.options.searchButtonId}`);
            $searchBtn.prop('disabled', true).css('opacity', 0.6);

            this.table.ajax.reload(() => {
                // Ajax完了後にボタンを再度有効化
                $searchBtn.prop('disabled', false).css('opacity', 1);

                if (this.options.onSearchSuccess) {
                    this.options.onSearchSuccess();
                }
            });
        });
    }

    // エラー処理
    handleError(xhr) {
        if (xhr.responseJSON && xhr.responseJSON.errors) {
            Object.values(xhr.responseJSON.errors).forEach(error => {
                toastr.error(error[0]);
            });
        } else {
            toastr.error('処理中にエラーが発生しました');
        }
    }

    // 結果情報の更新
    updateResultInfo() {
        console.log('結果情報の更新');
        const pageInfo = this.table.page.info();
        $('.result-info').html(
            `<div class="text-muted"> 検索結果 ` +
            `<span class="font-weight-bold text-dark">${pageInfo.recordsTotal.toLocaleString()}</span> 件` +
            `</div>`
        );
    }

    // 一括削除ボタンの設定
    setupBulkDeleteButton() {
        // パフォーマンス最適化：既にセットアップ済みの場合はスキップ
        if (this.bulkDeleteSetupDone) {
            return;
        }

        const pageInfo = this.table.page.info();
        const bulkDeleteBtn = $(this.options.bulkDelete.buttonId);

        if (!bulkDeleteBtn.length) {
            console.error('一括削除ボタンが見つかりません:', this.options.bulkDelete.buttonId);
            return;
        }

        console.log('一括削除ボタン設定:', {
            recordsTotal: pageInfo.recordsTotal,
            buttonExists: bulkDeleteBtn.length > 0,
            buttonSelector: this.options.bulkDelete.buttonId
        });

        // ボタンのクリックイベントを設定（重複登録を防ぐため一度unbind）
        bulkDeleteBtn.off('click.bulkDelete').on('click.bulkDelete', () => {
            // 現在の検索条件を取得
            const whereParam = this.getFormData();
            console.log('一括削除条件:', whereParam);

            // 一括削除モーダルを表示
            if (this.options.bulkDelete.postDetailFunction) {
                // bladeのjsで設定した postDetailFunction: postDetail を実行
                this.options.bulkDelete.postDetailFunction(this.options.bulkDelete.url, {
                    where_param: whereParam,
                    data_count: this.table.page.info().recordsTotal // 最新のレコード数を取得
                });
            }
        });

        // セットアップ完了フラグを設定
        this.bulkDeleteSetupDone = true;
    }
}
