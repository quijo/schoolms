<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'parent_id',
        'status',
        'submitted_at',
        'cashier_approved_at',
        'registrar_approved_at',
        'principal_approved_at',
        'cashier_id',
        'registrar_id',
        'principal_id',
        'notes',
        'requirements',
        'grade_levels',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'cashier_approved_at' => 'datetime',
        'registrar_approved_at' => 'datetime',
        'principal_approved_at' => 'datetime',
        'requirements' => 'array',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrar_id');
    }

    public function principal(): BelongsTo
    {
        return $this->belongsTo(User::class, 'principal_id');
    }
}
