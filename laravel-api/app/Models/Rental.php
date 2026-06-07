<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rental extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['rental_number','customer_id','user_id','status','start_date','expected_return_date','actual_return_date','total_price','deposit','late_fee','id_card_number','notes'];
    protected $casts    = ['start_date'=>'date','expected_return_date'=>'date','actual_return_date'=>'date','total_price'=>'decimal:2','deposit'=>'decimal:2','late_fee'=>'decimal:2'];
    public function customer() { return $this->belongsTo(Customer::class); }
    public function user()     { return $this->belongsTo(User::class); }
    public function items()    { return $this->hasMany(RentalItem::class); }
    public function getIsOverdueAttribute(): bool {
        return $this->status === 'active' && now()->gt($this->expected_return_date);
    }
}
