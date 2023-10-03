<?php

namespace App\Models\iPAX_DBReference;

use Illuminate\Database\Eloquent\Model;

class Base extends Model
{
    protected $connection;  //DB接続先

    /**
     * Create a new model instance.
     * @param array $attributes 
     * @return void
     */
    public function __construct(array $attributes = [], $server_id = 1)
    {
        parent::__construct($attributes);
        $server_name = 'database.dbReference'.$server_id;

        $this->connection = config($server_name);
    }

}
