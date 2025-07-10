//================================================================================
// modal.js
// モーダルウィンドウに関するJavaScript用の処理。
// 「resources\views\util\modal.blade.php」と合わせて使用してください。
//================================================================================

//----------------------------------------------------------
//#概要　　モーダルウィンドウを開く
//#ＩＮ　　無し
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
function openModal() {
	$('#modalWrap').css('display', 'block');
	// 背面を固定
	const scrollbarWidth = window.innerWidth - document.body.clientWidth;
	$('body').css({ 'overflow': 'hidden', 'padding-right': scrollbarWidth + 'px' });
}

//----------------------------------------------------------
//#概要　　モーダルウィンドウを閉じる
//#ＩＮ　　無し
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
function closeModal() {
	$('#modalWrap').css('display', 'none');
	$('body').css({ 'overflow': '', 'padding-right': '' });

	// モーダル内にツールチップがある場合は非表示
	$('.tooltip-inner').hide();
}
// modalを閉じる時の共通処理
$('.js-modal-close').on('click', function() {
	closeModal();
});

//----------------------------------------------------------
//#概要　　モーダルウィンドウに表示する内容を設定する処理
//#ＩＮ　　data			 ： モーダルウィンドウに表示する画面データ
//#　　　　toastr_message： トーストの通知で表示するメッセージ内容（空の場合は表示されません）
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
function setModalContents(data, toastr_message = "") {
	// モーダルウィンドウの内容を初期化
	$('#modalTarget').html('');
	// モーダルウィンドウに表示する内容をセット
	$('#modalTarget').append(data);

	// tab_idをhidden inputに動的に設定
	let tabId = sessionStorage.getItem('tab_id');
	if (tabId) {
		// 既存のinputがあれば更新、なければ新規作成
		let $form = $('#mail_detail form');
		let $tabIdInput = $form.find('input[name="tab_id"]');
		if ($tabIdInput.length) {
			$tabIdInput.val(tabId);
		} else {
			$form.prepend($('<input>').attr({
				type: 'hidden',
				name: 'tab_id',
				value: tabId
			}));
		}
	}

	// トーストの通知を表示
	if(toastr_message !== "") {
		toastr.success(toastr_message);
	}
}

//----------------------------------------------------------
//#概要　　ページ更新時に実行するModal用の処理
//#ＩＮ　　p_nSessionMessage   ： 更新した際にsessionに渡したメッセージなどの値
//#　　　　						  データ更新時にモーダルを開く必要がある場合は、この値にデータを入れてください
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
function readyModalEvent(p_sDataUrl = '', p_nSessionMessage = '') {
	// データを更新してsessionにメッセージが存在している場合、該当データのモーダルウィンドウを開く
	if (p_sDataUrl !== "" && p_nSessionMessage !== "") {
		getDetail(p_sDataUrl, p_nSessionMessage);
	}
}

//----------------------------------------------------------
//#概要　　detailを取る通信
//#ＩＮ　　p_sDataUrl		： モーダルウィンドウに表示するデータを取得する対象URL（bladeファイルなど指定）
//#　　　　toastr_message   ： トーストの通知で表示するメッセージ内容（空の場合は表示されません）
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
async function getDetail(p_sDataUrl, toastr_message = '') {
	const message_class = 'd-flex flex-column justify-content-center h-100 p-4 text-center';

	// modalを開く
	$('#modalTarget').html('');
	$('#modalTarget').append('<div class="' + message_class + '">処理中</div>');
	openModal();

	// modalを開く時にタブIDがあれば、パラメータにタブIDを追加
	let tabId = sessionStorage.getItem('tab_id');
	let url = p_sDataUrl;
	if (tabId) {
		url += (url.includes('?') ? '&' : '?') + `tab_id=${tabId}`;
	}

	// データ取得
	await fetch(url, { method: 'GET' })
		.then(response => {
			if (!response.ok) {
				throw new Error('Network error');
			}
			return response.text();
		})
		.then(data => {
			// データセット
			const parser = new DOMParser();
			const doc = parser.parseFromString(data, "text/html");
			if (doc.getElementById("mail_detail")) {
				const message = doc.getElementById("mail_detail").outerHTML;
				setModalContents(message, toastr_message);
			} else {
				setModalContents($('<div class="' + message_class + '">処理に失敗しました</div>'), toastr_message);
			}
		})
		.catch(error => {
			setModalContents($('<div class="' + message_class + '">処理に失敗しました</div>'), toastr_message);
		});
}

//----------------------------------------------------------
//#概要　　detailを取るpost通信
//#ＩＮ　　p_sDataUrl		： モーダルウィンドウに表示するデータを取得する対象URL（bladeファイルなど指定）
//#　　　　data			： モーダルウィンドウに表示するデータを取得する際に使用するデータ
//#　　　　toastr_message   ： トーストの通知で表示するメッセージ内容（空の場合は表示されません）
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
async function postDetail(p_sDataUrl, data = [], toastr_message = '') {
	const message_class = 'd-flex flex-column justify-content-center h-100 p-4 text-center';

	// modalを開く
	$('#modalTarget').html('');
	$('#modalTarget').append('<div class="' + message_class + '">処理中</div>');
	openModal();

	// modalを開く時にタブIDがあれば、パラメータにタブIDを追加
	let tabId = sessionStorage.getItem('tab_id');
	let url = p_sDataUrl;
	if (tabId) {
		url += (url.includes('?') ? '&' : '?') + `tab_id=${tabId}`;
	}

	// データ取得
	await fetch(url, {
		method: 'POST',
		headers: {
			'Content-Type': 'application/json',
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		body: JSON.stringify(data)
	})
		.then(response => {
			if (!response.ok) {
				// JSONデータを取得してエラーメッセージを処理
				return response.json().then(data => {
					// カスタムエラーを投げる
					throw new Error(data.errors || 'Network error');
				});
			}
			return response.text();
		})
		.then(data => {
			// 正常なデータ処理
			const parser = new DOMParser();
			const doc = parser.parseFromString(data, "text/html");
			if (doc.getElementById("mail_detail")) {
				const message = doc.getElementById("mail_detail").outerHTML;
				setModalContents(message, toastr_message);
			} else {
				setModalContents($('<div class="' + message_class + '">処理に失敗しました</div>'), toastr_message);
			}
		})
		.catch(error => {
			const errorMessage = error.message || '処理に失敗しました';
			setModalContents($('<div class="' + message_class + '">' + errorMessage + '</div>'), toastr_message);
		});
}
