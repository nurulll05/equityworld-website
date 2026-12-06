<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobVacancy extends Model
{
    use HasFactory;

    protected $table = 'job_vacancies';

    protected $fillable = [
        'title',
        'description',
        'qualifications',
        'branch',
        'employment_type',
        'deadline',
        'status',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'deadline' => 'date',
        'published_at' => 'datetime',
    ];

    /**
     * Relasi lowongan dengan HRD pembuatnya.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}