<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model {
    protected $fillable = ['transaction_id','product_id','product_name','unit_price','cost_price','qty','discount','subtotal'];
    protected $casts    = ['unit_price'=>'decimal:2','cost_price'=>'decimal:2','discount'=>'decimal:2','subtotal'=>'decimal:2'];
    public function transaction() { return $this->belongsTo(Transaction::class); }
    public function product()     { return $this->belongsTo(Product::class); }
}
