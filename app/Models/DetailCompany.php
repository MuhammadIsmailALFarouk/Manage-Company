<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailCompany extends Model
{
    /** @use HasFactory<\Database\Factories\DetailCompanyFactory> */
    use HasFactory;
    protected $table = 'detail_companies';
    protected $fillable = ['logo','description','addres','companies_id'];
    public function company(): BelongsTo
{
    return $this->belongsTo(Company::class, 'companies_id');
}
}
