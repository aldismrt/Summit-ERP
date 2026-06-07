<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Attendance extends Model {
    protected $fillable = ['user_id','date','check_in','check_out','status','late_minutes','overtime_minutes','work_hours','check_in_location','check_out_location','pin','notes','approved_by'];
    protected $casts    = ['date'=>'date','work_hours'=>'decimal:2'];
    public function user()       { return $this->belongsTo(User::class); }
    public function approvedBy() { return $this->belongsTo(User::class,'approved_by'); }
}
