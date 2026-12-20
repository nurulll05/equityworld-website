<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;
use Throwable;

class SelectionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. HELPER DATABASE
    |--------------------------------------------------------------------------
    */

    private function hasTable(string $table): bool
    {
        return Schema::hasTable($table);
    }

    private function findColumn(
        string $table,
        array $candidates
    ): ?string {

        if (!$this->hasTable($table)) {
            return null;
        }

        $columns = Schema::getColumnListing($table);

        foreach ($candidates as $candidate) {

            if (in_array($candidate, $columns, true)) {
                return $candidate;
            }

        }

        return null;
    }

    private function addIfColumn(
        array &$data,
        string $table,
        array $candidates,
        $value
    ): void {

        $column = $this->findColumn(
            $table,
            $candidates
        );

        if ($column !== null) {
            $data[$column] = $value;
        }
    }

    private function emptyPaginator(
        int $perPage = 15
    ): LengthAwarePaginator {

        return new LengthAwarePaginator(
            collect(),
            0,
            $perPage,
            LengthAwarePaginator::resolveCurrentPage(),
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. DATA PILIHAN PELAMAR
    |--------------------------------------------------------------------------
    */

    private function getApplicationOptions()
    {
        if (!$this->hasTable('job_applications')) {
            return collect();
        }

        $columns = Schema::getColumnListing(
            'job_applications'
        );

        $select = ['id'];

        foreach ([
            'full_name',
            'email',
            'position',
            'job_type',
            'status',
        ] as $column) {

            if (in_array($column, $columns, true)) {
                $select[] = $column;
            }

        }

        $query = DB::table('job_applications')
            ->select($select);

        if (in_array('created_at', $columns, true)) {
            $query->orderByDesc('created_at');
        }

        return $query->limit(500)->get();
    }

    /*
    |--------------------------------------------------------------------------
    | 3. PENGIRIMAN EMAIL JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    private function sendScheduleEmail(
        int $applicationId,
        array $schedule,
        string $event = 'created'
    ): array {

        try {

            if (!$this->hasTable('job_applications')) {

                return [
                    'sent' => false,
                    'message' => 'Data pelamar tidak ditemukan.',
                ];

            }

            $columns = Schema::getColumnListing(
                'job_applications'
            );

            if (!in_array('email', $columns, true)) {

                return [
                    'sent' => false,
                    'message' => 'Kolom email pelamar belum tersedia.',
                ];

            }

            // AMBIL DATA PELAMAR

            $applicant = DB::table('job_applications')
                ->where('id', $applicationId)
                ->first();

            if (!$applicant) {

                return [
                    'sent' => false,
                    'message' => 'Data pelamar tidak ditemukan.',
                ];

            }

            $email = trim(
                (string) ($applicant->email ?? '')
            );

            $name = $applicant->full_name ?? 'Pelamar';

            // VALIDASI EMAIL

            if (
                empty($email) ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {

                return [
                    'sent' => false,
                    'message' => 'Alamat email pelamar tidak valid atau belum tersedia.',
                ];

            }

            // FORMAT TANGGAL

            $date = Carbon::parse(
                $schedule['scheduled_at']
            )->locale('id');

            $formattedDate = $date->translatedFormat(
                'l, d F Y'
            );

            $formattedTime = $date->format(
                'H:i'
            ) . ' WIB';

            $stage = $schedule['selection_stage']
                ?? 'Wawancara';

            $location = $schedule['location']
                ?? 'Akan diinformasikan lebih lanjut.';

            $notes = $schedule['notes']
                ?? '-';

            // SUBJEK DAN ISI EMAIL

            if ($event === 'cancelled') {

                $subject = 'Pembatalan Jadwal Seleksi - PT. Equityworld Futures';

                $opening = 'Kami ingin menginformasikan bahwa jadwal seleksi Anda telah dibatalkan.';

            } elseif ($event === 'updated') {

                $subject = 'Perubahan Jadwal Seleksi - PT. Equityworld Futures';

                $opening = 'Kami ingin menginformasikan bahwa terdapat perubahan jadwal seleksi Anda.';

            } else {

                $subject = 'Undangan Seleksi - PT. Equityworld Futures';

                $opening = 'Kami mengundang Anda untuk mengikuti tahapan seleksi di PT. Equityworld Futures.';

            }

            $body = "

Yth. {$name},

{$opening}

Berikut informasi jadwal seleksi Anda:

Nama Pelamar : {$name}

Tahapan Seleksi : {$stage}

Tanggal : {$formattedDate}

Waktu : {$formattedTime}

Lokasi / Link Seleksi : {$location}

Catatan HRD : {$notes}

";

            if ($event === 'cancelled') {

                $body .= "

Mohon abaikan undangan seleksi sebelumnya.

Apabila terdapat informasi lebih lanjut, pihak HRD akan menghubungi Anda kembali.

";

            } else {

                $body .= "

Mohon hadir tepat waktu sesuai jadwal yang telah ditentukan.

Apabila terdapat pertanyaan mengenai jadwal seleksi, silakan menghubungi pihak HRD.

";

            }

            $body .= "

Terima kasih atas perhatian dan partisipasi Anda.

Hormat kami,

HRD
PT. Equityworld Futures
Human Resource Department

";

            // KIRIM EMAIL

            Mail::raw(
                $body,
                function ($message) use (
                    $email,
                    $name,
                    $subject
                ) {

                    $message
                        ->to($email, $name)
                        ->subject($subject);

                }
            );

            return [
                'sent' => true,
                'message' => null,
            ];

        } catch (Throwable $e) {

            Log::error(
                'Pengiriman email jadwal seleksi gagal.',
                [
                    'application_id' => $applicationId,
                    'error' => $e->getMessage(),
                ]
            );

            return [
                'sent' => false,
                'message' => 'Email gagal dikirim. Periksa konfigurasi SMTP.',
            ];

        }
    }

    /*
    |--------------------------------------------------------------------------
    | 4. SIMPAN STATUS PENGIRIMAN EMAIL
    |--------------------------------------------------------------------------
    */

    private function saveNotificationStatus(
        int $scheduleId,
        array $result
    ): void {

        if (!$this->hasTable('selection_schedules')) {
            return;
        }

        $data = [];

        if (
            Schema::hasColumn(
                'selection_schedules',
                'notification_sent_at'
            )
        ) {

            $data['notification_sent_at'] =
                $result['sent'] ? now() : null;

        }

        if (
            Schema::hasColumn(
                'selection_schedules',
                'notification_error'
            )
        ) {

            $data['notification_error'] =
                $result['sent']
                    ? null
                    : $result['message'];

        }

        if (!empty($data)) {

            DB::table('selection_schedules')
                ->where('id', $scheduleId)
                ->update($data);

        }
    }

    /*
    |--------------------------------------------------------------------------
    | 5. MENAMPILKAN JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function schedule()
    {
        $hasSchedules = $this->hasTable(
            'selection_schedules'
        );

        $hasApplications = $this->hasTable(
            'job_applications'
        );

        $scheduleRows = $this->emptyPaginator();

        $totalSchedules = 0;

        $upcomingSchedules = 0;

        $applications = $this->getApplicationOptions();

        if ($hasSchedules) {

            $scheduleQuery = DB::table(
                'selection_schedules as ss'
            );

            $scheduleQuery->select('ss.*');

            // KOLOM RELASI PELAMAR

            $applicationColumn = $this->findColumn(
                'selection_schedules',
                [
                    'application_id',
                    'job_application_id',
                ]
            );

            // RELASI KE JOB APPLICATIONS

            if (
                $hasApplications &&
                $applicationColumn
            ) {

                $scheduleQuery->leftJoin(
                    'job_applications as ja',
                    'ja.id',
                    '=',
                    'ss.' . $applicationColumn
                );

                foreach ([
                    'full_name',
                    'email',
                    'position',
                    'job_type',
                    'status',
                ] as $column) {

                    if (
                        Schema::hasColumn(
                            'job_applications',
                            $column
                        )
                    ) {

                        $scheduleQuery->addSelect(
                            'ja.' . $column .
                            ' as applicant_' . $column
                        );

                    }

                }

            }

            // TOTAL JADWAL

            $totalSchedules = DB::table(
                'selection_schedules'
            )->count();

            // KOLOM TANGGAL

            $scheduledColumn = $this->findColumn(
                'selection_schedules',
                [
                    'scheduled_at',
                    'schedule_at',
                    'interview_at',
                ]
            );

            // JADWAL MENDATANG

            if ($scheduledColumn) {

                $upcomingQuery = DB::table(
                    'selection_schedules'
                )->where(
                    $scheduledColumn,
                    '>=',
                    Carbon::now()
                );

                if (
                    Schema::hasColumn(
                        'selection_schedules',
                        'status'
                    )
                ) {

                    $upcomingQuery->whereNotIn(
                        'status',
                        [
                            'cancelled',
                            'dibatalkan',
                            'completed',
                            'selesai',
                        ]
                    );

                }

                $upcomingSchedules = $upcomingQuery->count();

                $scheduleQuery->orderBy(
                    'ss.' . $scheduledColumn,
                    'asc'
                );

            } elseif (
                Schema::hasColumn(
                    'selection_schedules',
                    'created_at'
                )
            ) {

                $scheduleQuery->orderByDesc(
                    'ss.created_at'
                );

            }

            // PAGINATION

            $scheduleRows = $scheduleQuery
                ->paginate(15)
                ->withQueryString();

        }

        return view(
            'hrd.selection.schedule.index',
            compact(
                'hasSchedules',
                'hasApplications',
                'scheduleRows',
                'totalSchedules',
                'upcomingSchedules',
                'applications'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 6. MENAMBAHKAN JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function storeSchedule(Request $request)
    {
        if (!$this->hasTable('selection_schedules')) {

            return back()->with(
                'error',
                'Tabel selection_schedules belum tersedia.'
            );

        }

        if (!$this->hasTable('job_applications')) {

            return back()->with(
                'error',
                'Tabel job_applications belum tersedia.'
            );

        }

        // KOLOM WAJIB

        $applicationColumn = $this->findColumn(
            'selection_schedules',
            [
                'application_id',
                'job_application_id',
            ]
        );

        $scheduledColumn = $this->findColumn(
            'selection_schedules',
            [
                'scheduled_at',
                'schedule_at',
                'interview_at',
            ]
        );

        if (
            !$applicationColumn ||
            !$scheduledColumn
        ) {

            return back()->with(
                'error',
                'Struktur tabel jadwal seleksi tidak lengkap.'
            );

        }

        // VALIDASI

        $validated = $request->validate([

            'application_id' => [
                'required',
                'integer',
                'exists:job_applications,id',
            ],

            'scheduled_at' => [
                'required',
                'date',
            ],

            'selection_stage' => [
                'nullable',
                'string',
                'max:100',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

        ]);

        // DATA JADWAL

        $data = [];

        $data[$applicationColumn] =
            $validated['application_id'];

        $data[$scheduledColumn] = Carbon::parse(
            $validated['scheduled_at']
        )->format('Y-m-d H:i:s');

        // TAHAPAN SELEKSI

        $this->addIfColumn(
            $data,
            'selection_schedules',
            [
                'selection_stage',
                'stage',
                'selection_type',
                'type',
            ],
            !empty($validated['selection_stage'])
                ? $validated['selection_stage']
                : 'Wawancara'
        );

        // LOKASI

        $this->addIfColumn(
            $data,
            'selection_schedules',
            [
                'location',
                'meeting_location',
                'place',
            ],
            $validated['location'] ?? null
        );

        // CATATAN

        $this->addIfColumn(
            $data,
            'selection_schedules',
            [
                'notes',
                'description',
            ],
            $validated['notes'] ?? null
        );

        // STATUS JADWAL

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['status'],
            'scheduled'
        );

        // HRD PEMBUAT JADWAL

        $this->addIfColumn(
            $data,
            'selection_schedules',
            [
                'created_by',
                'scheduled_by',
            ],
            Auth::id()
        );

        // STATUS NOTIFIKASI AWAL

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['notification_sent_at'],
            null
        );

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['notification_error'],
            null
        );

        // TIMESTAMP

        if (
            Schema::hasColumn(
                'selection_schedules',
                'created_at'
            )
        ) {
            $data['created_at'] = now();
        }

        if (
            Schema::hasColumn(
                'selection_schedules',
                'updated_at'
            )
        ) {
            $data['updated_at'] = now();
        }

        // SIMPAN JADWAL

        $scheduleId = DB::table(
            'selection_schedules'
        )->insertGetId($data);

        // KIRIM EMAIL UNDANGAN

        $notification = $this->sendScheduleEmail(
            (int) $validated['application_id'],
            [
                'scheduled_at' => $data[$scheduledColumn],
                'selection_stage' =>
                    $data[$this->findColumn(
                        'selection_schedules',
                        [
                            'selection_stage',
                            'stage',
                            'selection_type',
                            'type',
                        ]
                    )] ?? 'Wawancara',
                'location' =>
                    $validated['location'] ?? null,
                'notes' =>
                    $validated['notes'] ?? null,
            ],
            'created'
        );

        $this->saveNotificationStatus(
            $scheduleId,
            $notification
        );

        $redirect = redirect()
            ->route('hrd.selection.schedule')
            ->with(
                'success',
                'Jadwal seleksi berhasil disimpan.'
            );

        if ($notification['sent']) {

            $redirect->with(
                'email_success',
                'Undangan seleksi berhasil dikirim ke email pelamar.'
            );

        } else {

            $redirect->with(
                'warning',
                'Jadwal berhasil disimpan, tetapi email belum terkirim. ' .
                $notification['message']
            );

        }

        return $redirect;
    }

    /*
    |--------------------------------------------------------------------------
    | 7. MEMPERBARUI JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function updateSchedule(
        Request $request,
        $id
    ) {

        if (!$this->hasTable('selection_schedules')) {

            abort(
                404,
                'Tabel jadwal seleksi tidak ditemukan.'
            );

        }

        // CARI JADWAL

        $schedule = DB::table(
            'selection_schedules'
        )
            ->where('id', $id)
            ->first();

        abort_if(
            !$schedule,
            404,
            'Jadwal seleksi tidak ditemukan.'
        );

        // KOLOM WAJIB

        $applicationColumn = $this->findColumn(
            'selection_schedules',
            [
                'application_id',
                'job_application_id',
            ]
        );

        $scheduledColumn = $this->findColumn(
            'selection_schedules',
            [
                'scheduled_at',
                'schedule_at',
                'interview_at',
            ]
        );

        if (
            !$applicationColumn ||
            !$scheduledColumn
        ) {

            return back()->with(
                'error',
                'Kolom jadwal seleksi belum lengkap.'
            );

        }

        // VALIDASI

        $validated = $request->validate([

            'application_id' => [
                'required',
                'integer',
                'exists:job_applications,id',
            ],

            'scheduled_at' => [
                'required',
                'date',
            ],

            'selection_stage' => [
                'nullable',
                'string',
                'max:100',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'status' => [
                'nullable',
                'in:scheduled,completed,cancelled',
            ],

        ]);

        // DATA UPDATE

        $data = [

            $applicationColumn =>
                $validated['application_id'],

            $scheduledColumn => Carbon::parse(
                $validated['scheduled_at']
            )->format('Y-m-d H:i:s'),

        ];

        // TAHAPAN

        $stageColumn = $this->findColumn(
            'selection_schedules',
            [
                'selection_stage',
                'stage',
                'selection_type',
                'type',
            ]
        );

        if ($stageColumn) {

            $data[$stageColumn] =
                !empty($validated['selection_stage'])
                    ? $validated['selection_stage']
                    : (
                        $schedule->{$stageColumn}
                        ?? 'Wawancara'
                    );

        }

        // LOKASI

        $locationColumn = $this->findColumn(
            'selection_schedules',
            [
                'location',
                'meeting_location',
                'place',
            ]
        );

        if ($locationColumn) {

            $data[$locationColumn] =
                $validated['location'] ?? null;

        }

        // CATATAN

        $notesColumn = $this->findColumn(
            'selection_schedules',
            [
                'notes',
                'description',
            ]
        );

        if ($notesColumn) {

            $data[$notesColumn] =
                $validated['notes'] ?? null;

        }

        // STATUS

        if (
            Schema::hasColumn(
                'selection_schedules',
                'status'
            )
        ) {

            $data['status'] =
                $validated['status']
                ?? ($schedule->status ?? 'scheduled');

        }

        // RESET STATUS NOTIFIKASI

        if (
            Schema::hasColumn(
                'selection_schedules',
                'notification_sent_at'
            )
        ) {

            $data['notification_sent_at'] = null;

        }

        if (
            Schema::hasColumn(
                'selection_schedules',
                'notification_error'
            )
        ) {

            $data['notification_error'] = null;

        }

        if (
            Schema::hasColumn(
                'selection_schedules',
                'updated_at'
            )
        ) {

            $data['updated_at'] = now();

        }

        // UPDATE DATABASE

        DB::table('selection_schedules')
            ->where('id', $id)
            ->update($data);

        // KIRIM EMAIL PERUBAHAN ATAU PEMBATALAN

        $newStatus = $data['status']
            ?? ($schedule->status ?? 'scheduled');

        $event = $newStatus === 'cancelled'
            ? 'cancelled'
            : 'updated';

        $notification = $this->sendScheduleEmail(
            (int) $validated['application_id'],
            [
                'scheduled_at' => $data[$scheduledColumn],
                'selection_stage' =>
                    $stageColumn
                        ? ($data[$stageColumn] ?? 'Wawancara')
                        : 'Wawancara',
                'location' =>
                    $data[$locationColumn] ?? null,
                'notes' =>
                    $data[$notesColumn] ?? null,
            ],
            $event
        );

        $this->saveNotificationStatus(
            (int) $id,
            $notification
        );

        $redirect = redirect()
            ->route('hrd.selection.schedule')
            ->with(
                'success',
                'Jadwal seleksi berhasil diperbarui.'
            );

        if ($notification['sent']) {

            $redirect->with(
                'email_success',
                'Email pemberitahuan perubahan jadwal berhasil dikirim.'
            );

        } else {

            $redirect->with(
                'warning',
                'Jadwal berhasil diperbarui, tetapi email belum terkirim. ' .
                $notification['message']
            );

        }

        return $redirect;
    }

    /*
    |--------------------------------------------------------------------------
    | 8. MENGHAPUS JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function destroySchedule($id)
    {
        if (!$this->hasTable('selection_schedules')) {

            abort(
                404,
                'Tabel jadwal seleksi tidak ditemukan.'
            );

        }

        // CARI DATA JADWAL

        $schedule = DB::table(
            'selection_schedules'
        )
            ->where('id', $id)
            ->first();

        abort_if(
            !$schedule,
            404,
            'Jadwal seleksi tidak ditemukan.'
        );

        // CARI KOLOM RELASI

        $applicationColumn = $this->findColumn(
            'selection_schedules',
            [
                'application_id',
                'job_application_id',
            ]
        );

        // KIRIM EMAIL PEMBATALAN SEBELUM DATA DIHAPUS

        $notification = [
            'sent' => false,
            'message' => 'Informasi pembatalan email tidak tersedia.',
        ];

        if ($applicationColumn) {

            $applicationId = (int) (
                $schedule->{$applicationColumn}
            );

            $scheduledColumn = $this->findColumn(
                'selection_schedules',
                [
                    'scheduled_at',
                    'schedule_at',
                    'interview_at',
                ]
            );

            $stageColumn = $this->findColumn(
                'selection_schedules',
                [
                    'selection_stage',
                    'stage',
                    'selection_type',
                    'type',
                ]
            );

            $locationColumn = $this->findColumn(
                'selection_schedules',
                [
                    'location',
                    'meeting_location',
                    'place',
                ]
            );

            $notesColumn = $this->findColumn(
                'selection_schedules',
                [
                    'notes',
                    'description',
                ]
            );

            if ($scheduledColumn) {

                $notification = $this->sendScheduleEmail(
                    $applicationId,
                    [
                        'scheduled_at' =>
                            $schedule->{$scheduledColumn},

                        'selection_stage' =>
                            $stageColumn
                                ? ($schedule->{$stageColumn} ?? 'Wawancara')
                                : 'Wawancara',

                        'location' =>
                            $locationColumn
                                ? ($schedule->{$locationColumn} ?? null)
                                : null,

                        'notes' =>
                            $notesColumn
                                ? ($schedule->{$notesColumn} ?? null)
                                : null,
                    ],
                    'cancelled'
                );

            }

        }

        // HAPUS JADWAL

        DB::table('selection_schedules')
            ->where('id', $id)
            ->delete();

        $redirect = redirect()
            ->route('hrd.selection.schedule')
            ->with(
                'success',
                'Jadwal seleksi berhasil dihapus.'
            );

        if ($notification['sent']) {

            $redirect->with(
                'email_success',
                'Email pembatalan berhasil dikirim kepada pelamar.'
            );

        } else {

            $redirect->with(
                'warning',
                'Jadwal berhasil dihapus, tetapi email pembatalan tidak terkirim. ' .
                $notification['message']
            );

        }

        return $redirect;
    }
}