<?php

namespace App\Models;

use App\EnrollmentEnum;
use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model {
    protected $fillable = [
        'user_id', 
        'course_id', 
        'status', 
        'admin_comment', 
        'enrolled_at'
    ];

    protected $casts = [
        'status' => EnrollmentEnum::class,
        'enrolled_at' => 'datetime',
    ];

    /**
     * L'utilisateur (étudiant) qui s'inscrit
     */
    public function student(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Le cours auquel l'étudiant s'inscrit
     */
    public function course(): BelongsTo {
        return $this->belongsTo(Course::class);
    }

    /**
     * Le paiement associé à cette inscription
     */
    public function payment(): HasOne {
        return $this->hasOne(Payment::class);
    }
}
