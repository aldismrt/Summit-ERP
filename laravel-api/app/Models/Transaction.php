<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['invoice_number','type','status','customer_id','user_id','subtotal','discount_amount','tax_amount','total','paid_amount','change_amount','points_earned','points_used','promo_code','notes','paid_at'];
    protected $casts    = ['paid_at'=>'datetime','subtotal'=>'decimal:2','discount_amount'=>'decimal:2','tax_amount'=>'decimal:2','total'=>'decimal:2','paid_amount'=>'decimal:2','change_amount'=>'decimal:2'];
    public function customer() { return $this->belongsTo(Customer::class); }
    public function user()     { return $this->belongsTo(User::class); }
    public function items()    { return $this->hasMany(TransactionItem::class); }
    public function payments() { return $this->hasMany(TransactionPayment::class); }
}
