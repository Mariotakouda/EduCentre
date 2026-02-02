<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\PaymentEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'enrollment_id',
        'transaction_ref',
        'amount',
        'payment_status'
    ];

    protected $casts = [
        'payment_status' => PaymentEnum::class,
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}
