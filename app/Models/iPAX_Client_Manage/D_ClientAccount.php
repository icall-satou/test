<?php

namespace App\Models\iPAX_Client_Manage;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class D_ClientAccount extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table;
    protected $connection;  //DB接続先

    // カラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    protected $fillable = [
        'name',
        'email',
        'password',
        'client_id',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table      = 'D_ClientAccount';
        $this->connection = config('database.ipax_client_manage');
    }

}
