<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EmployeeSalary extends Model {
    protected $fillable = ['user_id','basic_salary','daily_rate','hourly_rate','pay_type','leave_quota','leave_used','is_active'];
    protected $casts    = ['is_active'=>'boolean','basic_salary'=>'decimal:2','daily_rate'=>'decimal:2','hourly_rate'=>'decimal:2'];
    public function user() { return $this->belongsTo(User::class); }
}
