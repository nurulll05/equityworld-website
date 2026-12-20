<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternshipDocument extends Model
{
    use HasFactory;

    protected $table = 'internship_documents';

    protected $fillable = [
        'job_application_id',
        'document_type',
        'file_path',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'date',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(
            JobApplication::class,
            'job_application_id'
        );
    }
}
