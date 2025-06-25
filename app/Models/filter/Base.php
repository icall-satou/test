<?php

namespace App\Models\filter;

use Jenssegers\Mongodb\Eloquent\Model as Moloquent;
use Illuminate\Support\Facades\Auth;

class Base extends Moloquent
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
        $user = Auth::user();
        $client_id = $user->client_id;

        // 顧客別にMongoDB接続情報を変更
        $this->connection = config('database.filter').$client_id;
    }
}
