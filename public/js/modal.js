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
}

//----------------------------------------------------------
//#概要　　モーダルウィンドウに表示する内容を設定する処理
//#ＩＮ　　data			： モーダルウィンドウに表示する画面データ
//#　　　　top_message	： モーダルウィンドウ上部に表示するメッセージ内容（空の場合は表示されません）
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
function setModalContents(data, top_message = "") {
	// モーダルウィンドウの内容を初期化
	$('#modalTarget').html('');

	if (top_message !== "") {
		// 画面上部に表示するメッセージを追加
		var sMessage = setModalTopSuccessMessage(top_message);
		data = sMessage + data;
	}

	// モーダルウィンドウに表示する内容をセット
	$('#modalTarget').append(data);
}

//----------------------------------------------------------
//#概要　　モーダルウィンドウの画面上部に表示する成功メッセージを設定
//#ＩＮ　　p_sTopMessage	： 表示したいメッセージ
//#ＯＵＴ　無し
//#戻り値　sMessageHtml		： メッセージを表示するHTML
//----------------------------------------------------------
function setModalTopSuccessMessage(p_sTopMessage) {
	var sMessageHtml = '<div class="alert alert-success">';
	sMessageHtml += '<strong>' + p_sTopMessage + '</strong>';
	sMessageHtml += '</div>';

	return sMessageHtml;
}

//----------------------------------------------------------
//#概要　　ページ更新時に実行するModal用の処理
//#ＩＮ　　p_nSessionMessage   ： 更新した際にsessionに渡したメッセージなどの値
//#　　　　						  データ更新時にモーダルを開く必要がある場合は、この値にデータを入れてください
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
function readyModalEvent(p_sDataUrl = '', p_nSessionMessage = '') {
	// modalを閉じる時の処理
	$('.js-modal-close').on('click', function () {
		closeModal();
	});

	// データを更新してsessionにメッセージが存在している場合、該当データのモーダルウィンドウを開く
	if (p_sDataUrl !== "" && p_nSessionMessage !== "") {
		getDetail(p_sDataUrl, p_nSessionMessage);
	}
}

//----------------------------------------------------------
//#概要　　detailを取る通信
//#ＩＮ　　p_sDataUrl		： モーダルウィンドウに表示するデータを取得する対象URL（bladeファイルなど指定）
//#　　　　p_sTopMessage	： モーダルウィンドウ上部に表示するメッセージ
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
async function getDetail(p_sDataUrl, p_sTopMessage = '') {
	// modalを開く
	$('#modalTarget').html('');
	$('#modalTarget').append("取得中");
	openModal();

	// データ取得
	await fetch(p_sDataUrl, { method: 'GET' })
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
				setModalContents(message, p_sTopMessage);
			} else {
				setModalContents($('<p>取得に失敗しました</p>'), p_sTopMessage);
			}
		})
		.catch(error => {
			setModalContents($('<p>取得に失敗しました</p>'), p_sTopMessage);
		});
}

//----------------------------------------------------------
//#概要　　detailを取るpost通信
//#ＩＮ　　p_sDataUrl		： モーダルウィンドウに表示するデータを取得する対象URL（bladeファイルなど指定）
//#　　　　data			： モーダルウィンドウに表示するデータを取得する際に使用するデータ
//#　　　　p_sTopMessage	： モーダルウィンドウ上部に表示するメッセージ
//#ＯＵＴ　無し
//#戻り値　無し
//----------------------------------------------------------
async function postDetail(p_sDataUrl, data = [], p_sTopMessage = '') {
	// modalを開く
	$('#modalTarget').html('');
	$('#modalTarget').append("取得中");
	openModal();

	// データ取得
	await fetch(p_sDataUrl, {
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
				setModalContents(message, p_sTopMessage);
			} else {
				setModalContents($('<p>取得に失敗しました</p>'), p_sTopMessage);
			}
		})
		.catch(error => {
			const errorMessage = error.message || '取得に失敗しました';
			setModalContents($('<p>' + errorMessage + '</p>'), p_sTopMessage);
		});
}
