<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class InvoiceTemplate extends Model
{
    protected $fillable = [
        'name',
        'template_html',
    ];

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'template_id');
    }
}
