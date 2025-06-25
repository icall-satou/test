<?php

namespace App\Http\Controllers\VariousDocument;

use App\Http\Controllers\Controller;
use App\Repositories\iPAX_Client_Manage\Client\D_VariousDocumentRepositoryInterface;
use App\Http\Requests\VariousDocument\StoreVariousDocumentRequest;
use App\Http\Requests\VariousDocument\EditVariousDocumentRequest;
use App\Http\Requests\VariousDocument\DeleteVariousDocumentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\Libs\CommonStringClass;
use Carbon\Carbon;

class VariousDocumentController extends Controller
{
    const DOCUMENT_DIR_NAME = 'various_document'; // 資料ファイル保存ディレクトリ名
    protected $D_VariousDocument_repository; // 資料ファイルRepository

    public function __construct(
        D_VariousDocumentRepositoryInterface $D_VariousDocument_repository
    ) {
        $this->D_VariousDocument_repository = $D_VariousDocument_repository;
    }

    /**
     * 各種資料画面の表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $client_id = $user->client_id;
        $result_data = []; // 整合性チェックの結果を格納する配列

        $manage_flag = Gate::allows('manage_auth'); // アイコールIP接続かどうかを判断するフラグ
        $mailplus_flag = Gate::allows('usage_mailplus'); // MAIL+かどうかを判断するフラグ

        // storage/app/public/various_document ディレクトリが存在しない場合は作成
        if (!Storage::disk('public')->exists(self::DOCUMENT_DIR_NAME)) {
            Storage::disk('public')->makeDirectory(self::DOCUMENT_DIR_NAME, 0775); // パーミッションを0775に設定
        }

        // サーバーに保存されている全ての資料ファイルの取得
        $files = Storage::disk('public')->files(self::DOCUMENT_DIR_NAME);
        $storage_file_names = array_map('basename', $files); // ファイル名のみを取得

        // 資料データの取得
        $document_data = $this->D_VariousDocument_repository->getAllVariousDocument();

        // ソート順に格納するため、資料データでループ
        foreach ($document_data as $document) {
            $db_file_name = $document->file_name; // 資料ファイル名
            $description = $document->description; // 資料ファイルの説明
            // 改行を<br>タグに変換する前にエスケープ処理を行う
            $description = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
            $description = nl2br($description);

            // アイコールIPでない場合は、ファイル名と説明の文字列をチェック
            if (!$manage_flag) {
                // サーバーファイル名のチェックは、保存時に制御するため、ここではチェックしない
                if ($mailplus_flag) {
                    // MAIL+
                    if (CommonStringClass::isContain($db_file_name, 'OPT+') || CommonStringClass::isContain($description, 'OPT+')) {
                        continue; // 資料データを除外
                    }
                } else {
                    // OPT+
                    if (CommonStringClass::isContain($db_file_name, 'MAIL+') || CommonStringClass::isContain($description, 'MAIL+')) {
                        continue; // 資料データを除外
                    }
                }
            }

            // 整合性チェック
            if (in_array($db_file_name, $storage_file_names)) {
                $result_data[] = [
                    'id' => $document->id,
                    'file_name' => $db_file_name,
                    'description' => $description,
                ];
            }
        }

        return view('various_document.index', compact(
            'result_data'
        ));
    }

    /**
     * 登録モーダルの表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalStore(Request $request)
    {
        return view('various_document.modal_store');
    }

    /**
     * 編集モーダルの表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalEdit(Request $request)
    {
        $document = $this->D_VariousDocument_repository->getVariousDocument($request->id);
        return view('various_document.modal_edit', compact('document'));
    }

    /**
     * 削除モーダルの表示
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function modalDelete(Request $request)
    {
        $document = $this->D_VariousDocument_repository->getVariousDocument($request->id);
        return view('various_document.modal_delete', compact('document'));
    }

    /**
     * 各種資料の登録
     *
     * @param StoreVariousDocumentRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreVariousDocumentRequest $request)
    {
        try {
            $description = $request->description;
            $file = $request->file('upload_file');
            $file_name = $file->getClientOriginalName();

            $file_path = Storage::disk('public')->putFileAs(self::DOCUMENT_DIR_NAME, $file, $file_name);
            if (!$file_path) {
                throw new \Exception('資料ファイルの保存に失敗しました。');
            }

            $data = [
                'sort_order' => 1, // ソート順
                'file_name' => $file_name ?? '', // 資料ファイル名
                'description' => $description ?? '', // 資料ファイルの説明
            ];

            // DBに保存
            $this->D_VariousDocument_repository->storeVariousDocument($data);
        } catch (\Exception $e) {
            return redirect()->route('various_document.index')->withErrors(['errors' => ['エラーで登録できませんでした。']]);
        }

        return redirect()->route('various_document.index')->with([
            'message' => '資料を登録しました。',
        ]);
    }

    /**
     * 各種資料の並び順の更新
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sortUpdate(Request $request)
    {
        try {
            $sort_orders = $request->ids;
            $this->D_VariousDocument_repository->sortUpdateVariousDocument($sort_orders);
        } catch (\Exception $e) {
            return redirect()->route('various_document.index')->withErrors(['errors' => ['設定に失敗しました。']]);
        }

        return redirect()->route('various_document.index')->with([
            'message' => '設定を更新しました。',
        ]);
    }

    /**
     * 各種資料の編集（設定ボタンの更新）
     *
     * @param EditVariousDocumentRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit(EditVariousDocumentRequest $request)
    {
        try {
            // 既存の資料データを取得
            $old_document = $this->D_VariousDocument_repository->getVariousDocument($request->id);
            if (!$old_document) {
                throw new \Exception('資料ファイルデータが存在しません。');
            }

            $old_file_name = $old_document->file_name;
            $old_file_id = $old_document->id;

            // ファイルが送られてきている場合
            if ($request->hasFile('upload_file')) {
                $new_file = $request->file('upload_file');
                $new_file_name = $new_file->getClientOriginalName();
                $description = $request->description;

                // 同じファイル名で上書きしたい場合があるため、重複チェックをrequestファイルではなくここで行う
                if ($new_file_name === $old_file_name) {
                    // 上書きの場合
                    $db_update_data = [
                        'description' => $description,
                        'upd_date' => Carbon::now(),
                    ];
                } else {
                    // 新規の場合
                    // ファイル名の重複チェック
                    if ($this->D_VariousDocument_repository->getVariousDocumentByFilename($new_file_name)) {
                        // DBの重複チェック
                        throw new \Exception('既に同名のファイルが存在します。');
                    } elseif (Storage::disk('public')->exists(self::DOCUMENT_DIR_NAME . '/' . $new_file_name)) {
                        // サーバーの重複チェック
                        throw new \Exception('既に同名のファイルが存在します。');
                    }

                    // DBの更新データ
                    $db_update_data = [
                        'file_name' => $new_file_name,
                        'description' => $description,
                        'upd_date' => Carbon::now(),
                    ];
                }

                // DBの更新
                $this->D_VariousDocument_repository->editVariousDocument($old_file_id, $db_update_data);

                // サーバーの更新前の資料ファイルを取得
                $old_file_path = Storage::disk('public')->path(self::DOCUMENT_DIR_NAME . '/' . $old_file_name);

                // 更新前のサーバーの資料ファイルを削除
                if (file_exists($old_file_path)) {
                    unlink($old_file_path);
                }

                // サーバーに新規保存
                $file_path = Storage::disk('public')->putFileAs(self::DOCUMENT_DIR_NAME, $new_file, $new_file_name);
            } else {
                // ファイルが送られてきていない場合
                // DBの更新のみ
                $db_update_data = [
                    'description' => $request->description,
                    'upd_date' => Carbon::now(),
                ];

                // DBの更新
                $this->D_VariousDocument_repository->editVariousDocument($old_file_id, $db_update_data);
            }
        } catch (\Exception $e) {
            return redirect()->route('various_document.index')->withErrors(['errors' => [$e->getMessage()]]);
        }

        return redirect()->route('various_document.index')->with([
            'message' => '資料を更新しました。',
        ]);
    }

    /**
     * 各種資料の削除
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(DeleteVariousDocumentRequest $request)
    {
        $id = $request->id;
        $document = $this->D_VariousDocument_repository->getVariousDocument($id);
        if (!$document) {
            return redirect()->route('various_document.index')->withErrors(['errors' => ['資料ファイルが存在しません。']]);
        }
        try {
            $file_name = $document->file_name;
            $file_path = Storage::disk('public')->path(self::DOCUMENT_DIR_NAME . '/' . $file_name);
            // DBに保存されている資料ファイルと一致するサーバーの資料ファイルを削除
            if (file_exists($file_path)) {
                unlink($file_path);
            }

            // DBに保存されている資料ファイルを削除
            $this->D_VariousDocument_repository->deleteVariousDocument($id);
        } catch (\Exception $e) {
            return redirect()->route('various_document.index')->withErrors(['errors' => ['削除に失敗しました。']]);
        }

        return redirect()->route('various_document.index')->with([
            'message' => '「資料：' . $file_name . '」を削除しました。',
        ]);
    }

    /**
     * 各種資料の閲覧（ストレージから直接PDFファイルを表示）
     *
     * @param string $file_name ファイル名
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function viewDocument($file_name)
    {
        try {
            // URLエンコードされているのでデコード
            $file_name = urldecode($file_name);

            // ファイル名から資料データを検索
            $document = $this->D_VariousDocument_repository->getVariousDocumentByFilename($file_name);

            if (!$document) {
                throw new \Exception('資料ファイルが存在しません。');
            }

            $db_file_name = $document->file_name;
            $file_path = self::DOCUMENT_DIR_NAME . '/' . $db_file_name;

            // ファイルがサーバーに存在するかチェック
            if (!Storage::disk('public')->exists($file_path)) {
                throw new \Exception('資料ファイルが存在しません。');
            }

            // ユーザーに表示権限があるかチェック
            $manage_flag = Gate::allows('manage_auth');  // アイコールIP接続かどうか
            $mailplus_flag = Gate::allows('usage_mailplus');  // MAIL+かどうか

            // アイコールIPでない場合は、ファイル名と説明の文字列をチェック
            if (!$manage_flag) {
                $description = $document->description;
                if ($mailplus_flag) {
                    // MAIL+
                    if (CommonStringClass::isContain($db_file_name, 'OPT+') || CommonStringClass::isContain($description, 'OPT+')) {
                        throw new \Exception('資料ファイルが存在しません。');
                    }
                } else {
                    // OPT+
                    if (CommonStringClass::isContain($db_file_name, 'MAIL+') || CommonStringClass::isContain($description, 'MAIL+')) {
                        throw new \Exception('資料ファイルが存在しません。');
                    }
                }
            }

            // ファイルのMIMEタイプを判定
            // MIMEタイプとは、ファイルの種類を表すもので、PDFファイルの場合はapplication/pdfとなる
            $mime = Storage::disk('public')->mimeType($file_path);
        } catch (\Exception $e) {
            return redirect()->route('various_document.index')->withErrors(['errors' => ['閲覧に失敗しました。']]);
        }

        // ファイルを直接ストリーミング（ダウンロードではなく表示）
        return Storage::disk('public')->response($file_path, $file_name, [
            'Content-Type' => $mime, // ファイルの種類を表すもので、PDFファイルの場合はapplication/pdfとなる
            'Content-Disposition' => 'inline; filename="' . $file_name . '"' // ファイルを直接表示するためのヘッダー
        ]);
    }
}
