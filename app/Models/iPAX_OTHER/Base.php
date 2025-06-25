<?php

namespace App\Models\iPAX_OTHER;

use Illuminate\Database\Eloquent\Model;

/**
 * 開発環境のみ、ipax_client_manage に接続します。
 */
class Base extends Model
{
    protected $connection;  //DB接続先

    /**
     * Create a new model instance.
     * @param array $attributes
     * @return void
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->connection = config('database.ipax_other'); // 開発環境のみenvファイルでipax_client_manageを設定
    }
}
