/**
 * 通知先選択画面用JavaScript（DataTablesソートプラグイン版）
 */

$(function () {
    // 商材アイコンのクラス定義（Bladeから渡された定数を参照）
    const contractIcons = window.CLIENT_ICON_LIST;

    // ソートモード定義（Bladeから渡された定数を参照）
    const sortModes = window.CLIENT_PRODUCT_SORT_ORDER;
    let currentMode = -1; // 初期状態（ソートなし）

    // DataTables のデフォルト矢印アイコンを表示させるため、初期表示時に
    // 'sorting' クラスを付与（上下グレーアイコン）
    $('#contract-header').addClass('sorting');

    // チェックボックス状態保持用
    let checkedValues = new Set();

    // カラムインデックス定数
    const COL_CHECKBOX = 0;
    const COL_CLIENT_NAME = 1;
    const COL_ACCOUNT_NAME = 2;
    const COL_EMAIL = 3;
    const COL_CONTRACT = 4;
    const COL_CLIENT_ID = 5;

    // ヘッダーアイコンを更新する関数
    function updateHeaderIcon(contractType) {
        const $header = $('#contract-header');
        $header.find('i').remove();

        if (contractType && contractIcons[contractType]) {
            $header.append(`<i class="${contractIcons[contractType]} ml-2"></i>`);
        }
    }

    // チェック状態を保存する関数
    function saveCheckboxStates() {
        checkedValues.clear();
        $('#recipient_table tbody input[type="checkbox"]:checked').each(function() {
            checkedValues.add($(this).val());
        });
    }

    // チェック状態を復元する関数
    function restoreCheckboxStates() {
        $('#recipient_table tbody input[type="checkbox"]').each(function() {
            const value = $(this).val();
            $(this).prop('checked', checkedValues.has(value));
        });
    }

    if ($('#recipient_table').length && $('#recipient_table tbody tr').length > 0) {
        const table = $('#recipient_table').DataTable({
            paging: false,
            searching: false,
            info: false,
            ordering: true,
            order: [],
            // ソート状態によるクラス付与を無効化（デフォルト戻し時にソート矢印が残る問題への対応）
            orderClasses: false,
            columns: [
                { orderable: false }, // COL_CHECKBOX
                { orderable: false }, // COL_CLIENT_NAME
                { orderable: false }, // COL_ACCOUNT_NAME
                { orderable: false }, // COL_EMAIL
                { orderDataType: 'contract-priority', orderable: false }, // COL_CONTRACT (disable default click)
                { visible: false, type: 'num' } // COL_CLIENT_ID (hidden) - 2次ソート用
            ],
            language: {
                emptyTable: "データがありません",
                zeroRecords: "検索条件に該当するデータがありません"
            }
        });

        $('#contract-header').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation(); // デフォルトの DataTables ソートを無効化

            // ソート前にチェック状態を保存
            saveCheckboxStates();

            currentMode = (currentMode + 1) % (sortModes.length + 1);
            // ソートキャッシュを無効化して優先度を再計算させる
            table.rows().invalidate('sort');

            if (currentMode === sortModes.length) {
                currentMode = -1;
                // デフォルト: 顧客名 → client_id の昇順
                table.order([[COL_CLIENT_NAME, 'asc'], [COL_CLIENT_ID, 'asc']]).draw();
                updateHeaderIcon(null);
            } else {
                const mode = sortModes[currentMode];
                // 【ソート】商材優先度 → client_id の昇順
                table.order([[COL_CONTRACT, 'asc'], [COL_CLIENT_ID, 'asc']]).draw();
                updateHeaderIcon(mode);
            }
        });

        $('#checkAll').on('change', function () {
            const isChecked = $(this).prop('checked');
            $('#recipient_table tbody input[type="checkbox"]').prop('checked', isChecked);
            // チェック状態を更新
            saveCheckboxStates();
        });

        // 並び替え後に (1) 残ったツールチップを消し (2) hover を再バインド (3) チェック状態を復元
        table.on('draw.dt', function () {
            // デフォルトモード時はヘッダーに付与されるソートクラスを除去し矢印を非表示
            if (currentMode === -1) {
                // 契約商材列(#contract-header)は上下グレーの矢印を残したいので除外
                $('#recipient_table thead th').not('#contract-header').removeClass('sorting_asc sorting_desc sorting');
            }

            $('.tooltip-inner').hide();
            $('.tooltip-target').off('.tooltipRebind').hover(function (event) {
                showTooltip(event, $(this).data('tooltip'));
            }, hideTooltip);

            // チェック状態を復元
            restoreCheckboxStates();
        });
    }

    /**
     * 契約優先度を計算して並び替え用配列を返すプラグイン
     * ext.order で定義すると td ノードを直接触れる
     */
    $.fn.dataTable.ext.order['contract-priority'] = function (settings, col) {
        const api = new $.fn.dataTable.Api(settings);
        return api.column(col, { order: 'index' }).nodes().map(function (td) {
            // data-* 属性は .attr() で直接取得する (jQuery.data() は camelCase 変換が入るため)
            const typesStr = ($(td).attr('data-product-types') || '').toString();
            const typesInRow = typesStr.split(',').map(s => s.trim()).filter(Boolean);

            // currentMode == -1 (デフォルト) の場合は全て priority=0
            let priority = 0;
            if (currentMode >= 0) {
                const targetType = sortModes[currentMode]; // 例: 'OPT+'

                // 未契約判定用に none を付与
                const rowTypes = typesInRow.length > 0 ? typesInRow : ['none'];

                const matched = rowTypes.includes(targetType);
                priority = matched ? 0 : 1; // 一致 → 0, 不一致 → 1
            }

            // priority をセルに保存（デバッグ用）
            $(td).data('priority', priority);

            return priority;
        }).toArray(); // DataTables へ値配列を返却
    };
});
