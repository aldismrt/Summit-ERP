<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['code','barcode','name','description','category_id','supplier_id','brand','unit','cost_price','sell_price','member_price','rental_price_day','stock','stock_min','stock_max','warehouse_location','is_rentable','is_active','image','weight','specs','warranty_months'];
    protected $casts    = ['is_rentable'=>'boolean','is_active'=>'boolean','specs'=>'array','cost_price'=>'decimal:2','sell_price'=>'decimal:2','member_price'=>'decimal:2','rental_price_day'=>'decimal:2'];
    public function category()       { return $this->belongsTo(Category::class); }
    public function supplier()       { return $this->belongsTo(Supplier::class); }
    public function stockMovements() { return $this->hasMany(StockMovement::class); }
    public function getIsLowStockAttribute(): bool { return $this->stock <= $this->stock_min; }
}
