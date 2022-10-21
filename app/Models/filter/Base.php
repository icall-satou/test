<?php

namespace App\Models\filter;

use Jenssegers\Mongodb\Eloquent\Model as Moloquent;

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
        $this->connection = config('database.filter');
    }
}
