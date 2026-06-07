<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RentalItem extends Model {
    protected $fillable = ['rental_id','product_id','product_name','qty','price_per_day','days','subtotal','condition_out','condition_in'];
    protected $casts    = ['price_per_day'=>'decimal:2','subtotal'=>'decimal:2'];
    public function rental()  { return $this->belongsTo(Rental::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
