<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['code','name','contact_person','phone','email','address','city','bank_name','bank_account','bank_holder','total_purchase','payment_terms','is_active','notes'];
    protected $casts    = ['is_active'=>'boolean','total_purchase'=>'decimal:2'];
    public function products()       { return $this->hasMany(Product::class); }
    public function purchaseOrders() { return $this->hasMany(PurchaseOrder::class); }
}
