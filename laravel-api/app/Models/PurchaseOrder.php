<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['po_number','supplier_id','user_id','status','order_date','expected_date','received_date','subtotal','tax_amount','total','paid_amount','payment_status','notes'];
    protected $casts    = ['order_date'=>'date','expected_date'=>'date','received_date'=>'date','subtotal'=>'decimal:2','tax_amount'=>'decimal:2','total'=>'decimal:2','paid_amount'=>'decimal:2'];
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function user()     { return $this->belongsTo(User::class); }
    public function items()    { return $this->hasMany(PurchaseOrderItem::class); }
}
