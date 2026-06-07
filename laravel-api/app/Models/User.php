<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name','email','password','role','phone','avatar','is_active','last_login_at'];
    protected $hidden   = ['password'];
    protected $casts    = ['is_active'=>'boolean','last_login_at'=>'datetime'];
    public function transactions() { return $this->hasMany(Transaction::class); }
    public function cashSessions()  { return $this->hasMany(CashSession::class); }
}
