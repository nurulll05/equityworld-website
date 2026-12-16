<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternshipProgram extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TABEL DATABASE
    |--------------------------------------------------------------------------
    */

    protected $table = 'internship_programs';


    /*
    |--------------------------------------------------------------------------
    | KATEGORI PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    public const SMA_SMK = 'Magang SMA/SMK';

    public const MAHASISWA = 'Magang Mahasiswa';

    public const PROGRAM_NAMES = [
        self::SMA_SMK,
        self::MAHASISWA,
    ];


    /*
    |--------------------------------------------------------------------------
    | STATUS PROGRAM
    |--------------------------------------------------------------------------
    */

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_CLOSED = 'closed';

    public const STATUS_ARCHIVED = 'archived';


    /*
    |--------------------------------------------------------------------------
    | KOLOM YANG DAPAT DIISI
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'description',
        'requirements',
        'registration_start',
        'registration_end',
        'internship_start',
        'internship_end',
        'quota',
        'status',
        'created_by',
    ];


    /*
    |--------------------------------------------------------------------------
    | KONVERSI TIPE DATA
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'registration_start' => 'date',
        'registration_end' => 'date',
        'internship_start' => 'date',
        'internship_end' => 'date',
        'quota' => 'integer',
        'created_by' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    /*
    |--------------------------------------------------------------------------
    | ATRIBUT TAMBAHAN
    |--------------------------------------------------------------------------
    */

    protected $appends = [
        'is_open',
    ];


    /*
    |--------------------------------------------------------------------------
    | RELASI DENGAN USER PEMBUAT PROGRAM
    |--------------------------------------------------------------------------
    */

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SCOPE KATEGORI PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    public function scopeAllowedPrograms(
        Builder $query
    ): Builder
    {
        return $query->whereIn(
            'name',
            self::PROGRAM_NAMES
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SCOPE PROGRAM YANG SEDANG MEMBUKA PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function scopeOpenForRegistration(
        Builder $query
    ): Builder
    {
        $today = today()->toDateString();

        return $query
            ->allowedPrograms()

            ->where(
                'status',
                self::STATUS_PUBLISHED
            )

            ->where(function ($builder) use ($today) {

                $builder
                    ->whereNull('registration_start')
                    ->orWhereDate(
                        'registration_start',
                        '<=',
                        $today
                    );

            })

            ->where(function ($builder) use ($today) {

                $builder
                    ->whereNull('registration_end')
                    ->orWhereDate(
                        'registration_end',
                        '>=',
                        $today
                    );

            });
    }


    /*
    |--------------------------------------------------------------------------
    | CEK STATUS PENDAFTARAN ON / OFF
    |--------------------------------------------------------------------------
    */

    public function getIsOpenAttribute(): bool
    {
        // Hanya mengizinkan dua kategori program.

        if (!in_array(
            $this->name,
            self::PROGRAM_NAMES,
            true
        )) {
            return false;
        }


        // Program harus berstatus published.

        if ($this->status !== self::STATUS_PUBLISHED) {
            return false;
        }


        $today = today();


        // Pendaftaran belum dimulai.

        if (
            $this->registration_start &&
            $this->registration_start->gt($today)
        ) {
            return false;
        }


        // Pendaftaran sudah berakhir.

        if (
            $this->registration_end &&
            $this->registration_end->lt($today)
        ) {
            return false;
        }


        // Program aktif dan dapat menerima pendaftaran.

        return true;
    }
}