<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'plate',
        'brand',
        'model',
        'year',
        'color',
        'vin',
        'engine_no',
        'odometer',
    ];

    protected $casts = [
        'year' => 'integer',
        'odometer' => 'integer',
    ];

    /**
     * @return BelongsTo<Customer, Vehicle>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
