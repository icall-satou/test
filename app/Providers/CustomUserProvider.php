<?php

namespace App\Providers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\EloquentUserProvider;

// EloquentUserProviderを継承してカスタムユーザープロバイダーを作成
class CustomUserProvider extends EloquentUserProvider
{
    // EloquentUserProviderのコンストラクタをオーバーライド
    public function __construct($model)
    {
        // EloquentUserProviderのプロパティをセット
        $this->model = $model;
    }

    // EloquentUserProviderのvalidateCredentialsをオーバーライド
    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        $plain = $credentials['password']; // ユーザーが入力したパスワード
        $stored = $user->getAuthPassword(); // データベースに保存されているパスワード

        // パスワードが一致するかをチェック
        return $plain === $stored;
    }
}
