<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payroll extends Model {
    protected $fillable = ['payroll_number','user_id','month','year','period_start','period_end','working_days','present_days','absent_days','late_count','overtime_hours','basic_salary','overtime_pay','total_allowance','total_deduction','absence_deduction','late_deduction','gross_salary','net_salary','status','paid_date','created_by','components','notes'];
    protected $casts    = ['period_start'=>'date','period_end'=>'date','paid_date'=>'date','components'=>'array','basic_salary'=>'decimal:2','net_salary'=>'decimal:2','gross_salary'=>'decimal:2'];
    public function user()      { return $this->belongsTo(User::class); }
    public function createdBy() { return $this->belongsTo(User::class,'created_by'); }
}
