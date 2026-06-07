<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PointTransaction extends Model {
    protected $fillable = ['customer_id','type','points','balance_after','description','reference_type','reference_id'];
    public function customer() { return $this->belongsTo(Customer::class); }
}
