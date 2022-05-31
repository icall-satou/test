<?php

namespace App\Models\iPAX_Client_Manage;

use Illuminate\Database\Eloquent\Model;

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
        $this->connection = config('database.ipax_client_manage');
    }

}
