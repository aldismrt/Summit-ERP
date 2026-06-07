<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Promotion extends Model {
    use HasFactory;
    protected $fillable = ['code','name','type','value','min_purchase','max_discount','usage_limit','usage_count','member_only','start_date','end_date','is_active','description'];
    protected $casts    = ['is_active'=>'boolean','member_only'=>'boolean','start_date'=>'date','end_date'=>'date','value'=>'decimal:2','min_purchase'=>'decimal:2','max_discount'=>'decimal:2'];
    public function getIsValidAttribute(): bool {
        return $this->is_active && now()->between($this->start_date, $this->end_date)
            && ($this->usage_limit === null || $this->usage_count < $this->usage_limit);
    }
}
