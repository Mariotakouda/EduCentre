<?php

namespace App\Models;

use App\identity_docEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'address',
        'birth_date',
        'educational_level',
        'lastDiplome',
        'identity_doc'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'identity_doc' => identity_docEnum::class,
    ];



    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}
