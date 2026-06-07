<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['service_number','customer_id','user_id','technician_id','status','item_name','item_brand','complaint','diagnosis','action_taken','estimated_cost','final_cost','estimated_done_date','actual_done_date'];
    protected $casts    = ['estimated_cost'=>'decimal:2','final_cost'=>'decimal:2','estimated_done_date'=>'date','actual_done_date'=>'date'];
    public function customer()   { return $this->belongsTo(Customer::class); }
    public function user()       { return $this->belongsTo(User::class); }
    public function technician() { return $this->belongsTo(User::class,'technician_id'); }
}
