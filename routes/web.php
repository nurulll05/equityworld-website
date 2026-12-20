<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\DashboardController as PortalDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobApplicationController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\WebsiteManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\RoleManagementController;
use App\Http\Controllers\Admin\ApplicantManagementController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\SecurityManagementController;

use App\Http\Controllers\HRD\ApplicantController;
use App\Http\Controllers\HRD\JobVacancyController;
use App\Http\Controllers\HRD\InternshipProgramController;
use App\Http\Controllers\HRD\SelectionController;
use App\Http\Controllers\HRD\ReportController;


// =====================================================
// HALAMAN UTAMA WEBSITE
// =====================================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// =====================================================
// HALAMAN PUBLIK
// =====================================================

Route::view('/tentang-kami', 'pages.tentang-kami')
    ->name('about');

Route::view('/galeri-magang', 'pages.galeri-magang')
    ->name('galeri-magang');

Route::get('/karier', [HomeController::class, 'careers'])
    ->name('careers');

Route::view('/magang', 'pages.magang')
    ->name('internship');

Route::view('/dokumentasi', 'pages.dokumentasi')
    ->name('dokumentasi');

Route::view('/kontak', 'pages.kontak')
    ->name('contact');

Route::view('/registrasi', 'pages.registrasi')
    ->name('registration');

Route::get('/persyaratan', [
    JobApplicationController::class,
    'requirements'
])->name('persyaratan');


// =====================================================
// HALAMAN LOGIN
// =====================================================

Route::get('/login', function (Request $request) {

    $intendedUrl = $request->session()->get('url.intended');

    $intendedPath = $intendedUrl
        ? parse_url($intendedUrl, PHP_URL_PATH)
        : null;

    $isApplicationFlow = in_array(
        $intendedPath,
        [
            '/form-staff',
            '/form-magang',
        ],
        true
    );

    return redirect()
        ->route('home')
        ->with('open_auth_modal', 'login')
        ->with(
            'auth_context',
            $isApplicationFlow ? 'application' : 'general'
        );

})->name('login');


// =====================================================
// HALAMAN REGISTER
// =====================================================

Route::get('/register', function (Request $request) {

    $intendedUrl = $request->session()->get('url.intended');

    $intendedPath = $intendedUrl
        ? parse_url($intendedUrl, PHP_URL_PATH)
        : null;

    $isApplicationFlow = in_array(
        $intendedPath,
        [
            '/form-staff',
            '/form-magang',
        ],
        true
    );

    return redirect()
        ->route('home')
        ->with('open_auth_modal', 'register')
        ->with(
            'auth_context',
            $isApplicationFlow ? 'application' : 'general'
        );

})->name('register');


// =====================================================
// AUTENTIKASI
// =====================================================

Route::middleware('guest')->group(function () {

    // PROSES LOGIN

    Route::post('/auth/login', [
        AuthController::class,
        'login'
    ])->name('auth.login');


    // PROSES REGISTRASI

    Route::post('/auth/register', [
        AuthController::class,
        'register'
    ])->name('auth.register');


    // HALAMAN LUPA PASSWORD

    Route::get('/forgot-password', [
        ForgotPasswordController::class,
        'showLinkRequestForm'
    ])->name('password.request');


    // KIRIM LINK RESET PASSWORD

    Route::post('/forgot-password', [
        ForgotPasswordController::class,
        'sendResetLinkEmail'
    ])->name('password.email');


    // HALAMAN RESET PASSWORD

    Route::get('/reset-password/{token}', [
        ForgotPasswordController::class,
        'showResetForm'
    ])->name('password.reset');


    // SIMPAN PASSWORD BARU

    Route::post('/reset-password', [
        ForgotPasswordController::class,
        'reset'
    ])->name('password.reset.update');

});


// =====================================================
// LOGOUT
// =====================================================

Route::post('/logout', [
    AuthController::class,
    'logout'
])->middleware('auth')
  ->name('logout');


// =====================================================
// DASHBOARD ADMIN
// =====================================================

Route::middleware([
    'auth',
    'single.device',
    'role:admin'
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        // DASHBOARD ADMIN

        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->middleware('permission:dashboard.view')
          ->name('dashboard');


        // PROFIL ADMIN

        Route::get('/profile', [
            ProfileController::class,
            'adminProfile'
        ])->middleware('permission:profile.manage')
          ->name('profile');


        // HALAMAN GANTI PASSWORD ADMIN

        Route::get('/change-password', [
            ProfileController::class,
            'adminPassword'
        ])->middleware('permission:profile.manage')
          ->name('password');


        // PROSES GANTI PASSWORD ADMIN

        Route::put('/change-password', [
            ProfileController::class,
            'updateAdminPassword'
        ])->middleware('permission:profile.manage')
          ->name('password.update');


        // =================================================
        // USER MANAGEMENT
        // =================================================

        Route::get('/users', [
            UserManagementController::class,
            'index'
        ])->middleware('permission:users.view')
          ->name('users.index');


        Route::get('/users/create', [
            UserManagementController::class,
            'create'
        ])->middleware('permission:users.create')
          ->name('users.create');


        Route::post('/users', [
            UserManagementController::class,
            'store'
        ])->middleware('permission:users.create')
          ->name('users.store');


        Route::patch('/users/{user}/status', [
            UserManagementController::class,
            'updateStatus'
        ])->middleware('permission:users.update-status')
          ->name('users.update-status');


        // =================================================
        // DATA PELAMAR ADMIN
        // =================================================

        Route::get('/applicants', [
            ApplicantManagementController::class,
            'index'
        ])->middleware('permission:applications.view')
          ->name('applicants.index');


        // DETAIL PELAMAR

        Route::get('/applicants/{id}', [
            ApplicantManagementController::class,
            'show'
        ])->middleware('permission:applications.view')
          ->name('applicants.show');


        // DOKUMEN PELAMAR

        Route::get('/applicants/{id}/documents/{document}', [
            ApplicantManagementController::class,
            'viewDocument'
        ])->middleware('permission:applications.view')
          ->name('applicants.documents.view');


        // =================================================
        // JADWAL SELEKSI ADMIN
        // =================================================

        Route::prefix('selection')
            ->name('selection.')
            ->controller(SelectionController::class)
            ->group(function () {

                Route::get('/schedule', 'schedule')
                    ->name('schedule');

                Route::post('/schedule', 'storeSchedule')
                    ->name('schedule.store');

                Route::put('/schedule/{id}', 'updateSchedule')
                    ->whereNumber('id')
                    ->name('schedule.update');

                Route::delete('/schedule/{id}', 'destroySchedule')
                    ->whereNumber('id')
                    ->name('schedule.destroy');

            });


        // =================================================
        // LAPORAN DATA PELAMAR ADMIN
        // =================================================

        Route::get('/reports', [
            ReportController::class,
            'index'
        ])->name('reports.index');

        Route::get('/reports/export', [
            ReportController::class,
            'export'
        ])->name('reports.export');


        // =================================================
        // ROLE MANAGEMENT
        // =================================================

        Route::prefix('roles')
            ->name('roles.')
            ->middleware('permission:roles.view')
            ->group(function () {

                Route::get('/', [
                    RoleManagementController::class,
                    'index'
                ])->name('index');


                Route::get('/create', [
                    RoleManagementController::class,
                    'create'
                ])->middleware('permission:roles.manage')
                  ->name('create');


                Route::post('/', [
                    RoleManagementController::class,
                    'store'
                ])->middleware('permission:roles.manage')
                  ->name('store');


                Route::get('/{role}/edit', [
                    RoleManagementController::class,
                    'edit'
                ])->middleware('permission:roles.manage')
                  ->name('edit');


                Route::put('/{role}', [
                    RoleManagementController::class,
                    'update'
                ])->middleware('permission:roles.manage')
                  ->name('update');

            });


        // =================================================
        // AUDIT LOG
        // =================================================

        Route::get('/audit-logs', [
            AuditLogController::class,
            'index'
        ])->name('audit-logs.index');


        // =================================================
        // SECURITY MANAGEMENT
        // =================================================

        Route::get('/security', [
            SecurityManagementController::class,
            'index'
        ])->name('security.index');


        // =================================================
        // WEBSITE MANAGEMENT / CMS
        // =================================================

        Route::prefix('website')
            ->name('website.')
            ->middleware('permission:website.manage')
            ->group(function () {

                Route::get('/visual', [
                    WebsiteManagementController::class,
                    'visual'
                ])->name('visual');


                Route::get('/edit/{page}', [
                    WebsiteManagementController::class,
                    'pageEditor'
                ])->name('edit');


                Route::post('/content', [
                    WebsiteManagementController::class,
                    'saveContent'
                ])->name('save');

            });


    });


// =====================================================
// DASHBOARD HRD
// =====================================================

Route::middleware([
    'auth',
    'single.device',
    'role:hrd'
])
    ->prefix('hrd')
    ->name('hrd.')
    ->group(function () {


        // =================================================
        // DASHBOARD UTAMA HRD
        // =================================================

        Route::get('/dashboard', [
            PortalDashboardController::class,
            'hrd'
        ])->name('dashboard');


        // =================================================
        // PROGRAM MAGANG
        // =================================================

        Route::prefix('programs/internship')
            ->name('programs.internship.')
            ->controller(InternshipProgramController::class)
            ->group(function () {


                // DAFTAR PROGRAM MAGANG

                Route::get('/', 'index')
                    ->name('index');


                // TAMBAH PROGRAM MAGANG

                Route::post('/', 'store')
                    ->name('store');


                // DETAIL PROGRAM MAGANG

                Route::get('/{id}', 'show')
                    ->whereNumber('id')
                    ->name('show');


                // EDIT PROGRAM MAGANG

                Route::put('/{id}', 'update')
                    ->whereNumber('id')
                    ->name('update');


                // UBAH STATUS PROGRAM MAGANG

                Route::patch('/{id}/status', 'updateStatus')
                    ->whereNumber('id')
                    ->name('status');


            });


        // =================================================
        // LOWONGAN PEKERJAAN
        // =================================================

        Route::prefix('programs/vacancies')
            ->name('programs.vacancies.')
            ->controller(JobVacancyController::class)
            ->group(function () {


                // DAFTAR LOWONGAN PEKERJAAN

                Route::get('/', 'index')
                    ->name('index');


                // TAMBAH LOWONGAN PEKERJAAN

                Route::post('/', 'store')
                    ->name('store');


                // DETAIL LOWONGAN PEKERJAAN

                Route::get('/{id}', 'show')
                    ->whereNumber('id')
                    ->name('show');


                // EDIT LOWONGAN PEKERJAAN

                Route::put('/{id}', 'update')
                    ->whereNumber('id')
                    ->name('update');


                // AKTIFKAN ATAU NONAKTIFKAN LOWONGAN

                Route::patch('/{id}/status', 'updateStatus')
                    ->whereNumber('id')
                    ->name('status');


            });


        // =================================================
        // DATA PENDAFTARAN MAGANG
        // =================================================

        Route::get('/applicants/internship', [
            ApplicantController::class,
            'indexInternship'
        ])->name('applicants.internship.index');


        // =================================================
        // DATA PELAMAR KERJA
        // =================================================

        Route::get('/applicants/staff', [
            ApplicantController::class,
            'indexStaff'
        ])->name('applicants.staff.index');


        // =================================================
        // KELOLA DATA PELAMAR
        // =================================================

        // TAMBAH PELAMAR

        Route::post('/applicants', [
            ApplicantController::class,
            'store'
        ])->name('applicants.store');


        // DETAIL PELAMAR

        Route::get('/applicants/{id}', [
            ApplicantController::class,
            'show'
        ])->whereNumber('id')
          ->name('applicants.show');


        // EDIT DATA PELAMAR

        Route::put('/applicants/{id}', [
            ApplicantController::class,
            'update'
        ])->whereNumber('id')
          ->name('applicants.update');


        // UBAH STATUS PELAMAR

        Route::patch('/applicants/{id}/status', [
            ApplicantController::class,
            'updateStatus'
        ])->whereNumber('id')
          ->name('applicants.status');


        // HAPUS DATA PELAMAR

        Route::delete('/applicants/{id}', [
            ApplicantController::class,
            'destroy'
        ])->whereNumber('id')
          ->name('applicants.destroy');


        // =================================================
        // DOKUMEN PELAMAR
        // =================================================

        Route::get('/applicants/{id}/documents/{document}', [
            ApplicantController::class,
            'viewDocument'
        ])->whereNumber('id')
          ->name('applicants.documents.view');


        // =================================================
        // LETTER OF ACCEPTANCE (LoA)
        // =================================================

        // PREVIEW LoA

        Route::get('/applicants/{id}/loa/preview', [
            ApplicantController::class,
            'previewLoa'
        ])->whereNumber('id')
          ->name('applicants.loa.preview');


        // TERBITKAN LoA

        Route::post('/applicants/{id}/loa/publish', [
            ApplicantController::class,
            'publishLoa'
        ])->whereNumber('id')
          ->name('applicants.loa.publish');


        // UNDUH LoA

        Route::get('/applicants/{id}/loa/download', [
            ApplicantController::class,
            'downloadLoa'
        ])->whereNumber('id')
          ->name('applicants.loa.download');


        // =================================================
        // SERTIFIKAT MAGANG
        // =================================================

        // PREVIEW SERTIFIKAT

        Route::get('/applicants/{id}/certificate/preview', [
            ApplicantController::class,
            'previewCertificate'
        ])->whereNumber('id')
          ->name('applicants.certificate.preview');


        // TERBITKAN SERTIFIKAT

        Route::post('/applicants/{id}/certificate/publish', [
            ApplicantController::class,
            'publishCertificate'
        ])->whereNumber('id')
          ->name('applicants.certificate.publish');


        // =================================================
        // JADWAL SELEKSI HRD
        // =================================================

        Route::prefix('selection')
            ->name('selection.')
            ->controller(SelectionController::class)
            ->group(function () {


                // DAFTAR JADWAL SELEKSI

                Route::get('/schedule', 'schedule')
                    ->name('schedule');


                // TAMBAH JADWAL SELEKSI

                Route::post('/schedule', 'storeSchedule')
                    ->name('schedule.store');


                // EDIT JADWAL SELEKSI

                Route::put('/schedule/{id}', 'updateSchedule')
                    ->whereNumber('id')
                    ->name('schedule.update');


                // HAPUS JADWAL SELEKSI

                Route::delete('/schedule/{id}', 'destroySchedule')
                    ->whereNumber('id')
                    ->name('schedule.destroy');


            });


        // =================================================
        // LAPORAN DATA PELAMAR HRD
        // =================================================

        Route::get('/reports', [
            ReportController::class,
            'index'
        ])->name('reports.index');


        // EKSPOR LAPORAN CSV

        Route::get('/reports/export', [
            ReportController::class,
            'export'
        ])->name('reports.export');


    });


// =====================================================
// DASHBOARD PELAMAR
// =====================================================

Route::middleware([
    'auth',
    'single.device',
    'role:pelamar'
])
    ->prefix('pelamar')
    ->name('pelamar.')
    ->group(function () {


        // DASHBOARD PELAMAR

        Route::get('/dashboard', [
            PortalDashboardController::class,
            'pelamar'
        ])->name('dashboard');


        // UNDUH LoA MILIK PELAMAR

        Route::get('/lamaran/{id}/loa/download', [
            PortalDashboardController::class,
            'downloadLoa'
        ])->whereNumber('id')
          ->name('loa.download');


        // UNDUH SERTIFIKAT MAGANG

        Route::get('/lamaran/{id}/certificate/download', [
            PortalDashboardController::class,
            'downloadCertificate'
        ])->whereNumber('id')
          ->name('certificate.download');


        // EDIT PROFIL PELAMAR

        Route::put('/profile', [
            ProfileController::class,
            'update'
        ])->name('profile.update');


        // GANTI PASSWORD PELAMAR

        Route::put('/password', [
            ProfileController::class,
            'updatePassword'
        ])->name('password.update');


    });


// =====================================================
// FORMULIR LAMARAN STAFF DAN MAGANG
// =====================================================

Route::middleware([
    'auth',
    'single.device',
    'role:pelamar'
])->group(function () {

    // =================================================
    // FORMULIR LAMARAN STAFF
    // =================================================

    Route::get('/form-staff', function () {

        $hasActiveApplication =
            \App\Models\JobApplication::where(
                'user_id',
                auth()->id()
            )
            ->whereNotIn('status', [
                'ditolak',
                'dibatalkan',
            ])
            ->exists();

        if ($hasActiveApplication) {

            return redirect()
                ->route('pelamar.dashboard', [
                    'tab' => 'lamaran',
                ])
                ->with(
                    'info',
                    'Anda sudah memiliki lamaran aktif.'
                );

        }

        return app(JobApplicationController::class)
            ->staffForm(request());

    })->name('form.staff');


    // =================================================
    // FORMULIR PENDAFTARAN MAGANG
    // =================================================

    Route::get('/form-magang', function () {

        $hasActiveApplication =
            \App\Models\JobApplication::where(
                'user_id',
                auth()->id()
            )
            ->whereNotIn('status', [
                'ditolak',
                'dibatalkan',
            ])
            ->exists();

        if ($hasActiveApplication) {

            return redirect()
                ->route('pelamar.dashboard', [
                    'tab' => 'lamaran',
                ])
                ->with(
                    'info',
                    'Anda sudah memiliki lamaran aktif.'
                );

        }

        return app(JobApplicationController::class)
            ->internshipForm(request());

    })->name('form.magang');


    // =================================================
    // SIMPAN DATA LAMARAN
    // =================================================

    Route::post('/lamaran/kirim', [
        JobApplicationController::class,
        'store'
    ])->name('applications.store');

});

// =====================================================
// VERIFIKASI EMAIL
// =====================================================

// HALAMAN INFORMASI VERIFIKASI EMAIL

Route::get('/email/verify', function () {

    return view('auth.verify-email');

})->middleware('auth')
  ->name('verification.notice');


// =====================================================
// PROSES VERIFIKASI EMAIL
// =====================================================

Route::get('/email/verify/{id}/{hash}', function (
    EmailVerificationRequest $request
) {

    $request->fulfill();

    return redirect()
        ->route('home')
        ->with(
            'success',
            'Email berhasil diverifikasi! Silakan login.'
        );

})->middleware([
    'auth',
    'signed',
    'throttle:6,1'
])->name('verification.verify');


// =====================================================
// KIRIM ULANG EMAIL VERIFIKASI
// =====================================================

Route::post('/email/verification-notification', function (
    Request $request
) {

    if ($request->user()->hasVerifiedEmail()) {

        return back()->with(
            'success',
            'Email sudah terverifikasi.'
        );

    }

    $request->user()->sendEmailVerificationNotification();

    return back()->with(
        'success',
        'Tautan verifikasi berhasil dikirim ulang.'
    );

})->middleware([
    'auth',
    'throttle:6,1'
])->name('verification.send');