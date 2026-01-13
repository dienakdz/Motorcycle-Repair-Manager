<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'unit',
        'default_price',
        'active',
    ];

    protected $casts = [
        'default_price' => 'decimal:2',
        'active' => 'boolean',
    ];
}
