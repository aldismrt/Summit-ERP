<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['member_code','name','phone','email','address','birthdate','gender','tier','points','total_spend','shoe_size','carrier_size','mountains_climbed','experience_level','is_active','joined_at'];
    protected $casts    = ['is_active'=>'boolean','mountains_climbed'=>'array','birthdate'=>'date','joined_at'=>'datetime','total_spend'=>'decimal:2'];
    public function transactions()     { return $this->hasMany(Transaction::class); }
    public function rentals()          { return $this->hasMany(Rental::class); }
    public function services()         { return $this->hasMany(Service::class); }
    public function pointTransactions(){ return $this->hasMany(PointTransaction::class); }
    public function getTierLabelAttribute(): string {
        return match($this->tier) { 'bronze'=>'Bronze','silver'=>'Silver','gold'=>'Gold','platinum'=>'Platinum',default=>'Bronze' };
    }
}
