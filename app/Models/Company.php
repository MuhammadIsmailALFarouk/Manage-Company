<?php

namespace App\Models;

use App\Models\DetailCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Company extends Model
{
    /** @use HasFactory<\Database\Factories\CompanyFactory> */
    use HasFactory;
    protected $table = 'companies';
    protected $fillable = ['name','slug','industry','email','phone','website','city','country'];
    
    public function detailCompany(): HasOne
{
    return $this->hasOne(DetailCompany::class, 'companies_id');
}
}
