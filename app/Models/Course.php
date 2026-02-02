<?php

namespace App\Models;

use App\CourseEnum;
use App\CourseStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model {
    protected $fillable = [
        'teacher_id', 
        'lesson_id', 
        'title', 
        'description', 
        'price', 
        'type', 
        'status'
    ];

    protected $casts = [
        'type' => CourseEnum::class, 
        'status' => CourseStatus ::class,
    ];

    /**
     * Relation vers le formateur (Teacher)
     */
    public function teacher(): BelongsTo {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Relation vers les modules pédagogiques
     */
    public function modules(): HasMany {
        return $this->hasMany(Module::class)->orderBy('order');
    }

    /**
     * Relation vers les inscriptions
     */
    public function enrollments(): HasMany {
        return $this->hasMany(Enrollment::class);
    }
}
