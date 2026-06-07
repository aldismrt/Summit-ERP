<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SalaryComponent extends Model {
    protected $fillable = ['name','type','is_fixed','default_amount','is_active'];
    protected $casts    = ['is_fixed'=>'boolean','is_active'=>'boolean','default_amount'=>'decimal:2'];
}
