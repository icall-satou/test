<?php

namespace App\Models\iPAX_Client_Manage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// ログイン認証に使うテーブルのモデル
class D_ClientAccount extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // タイムスタンプのカラム名をオーバーライド
    const CREATED_AT = 'ins_date';
    const UPDATED_AT = 'upd_date';

    protected $fillable = [
        'name',
        'email',
        'password',
        'client_id',
        'role',
        'memo',
    ];
    public $ip;     //アクセスIP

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
        $this->primaryKey = 'id';
        $this->connection = config('database.ipax_client_manage');
    }

    public function ipchk()
    {
        return $this->ip;
    }

    // M_Clientとのリレーション (1対多)
    public function client()
    {
        return $this->belongsTo(M_Client::class, 'client_id', 'client_id');
    }

    // D_AccountPageRoleとのリレーション (1対多)
    public function accountPageRole()
    {
        return $this->hasMany(
            "App\Models\iPAX_Client_Manage\D_AccountPageRole",
            "client_account_id"
        );
    }
}
