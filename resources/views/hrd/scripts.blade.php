
<script>
(function () {

    'use strict';

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD HRD - EQUITYWORLD FUTURES
    |--------------------------------------------------------------------------
    | AJAX NAVIGATION
    | APPLICANT CRUD
    | VACANCY MANAGEMENT
    | EXECUTIVE REPORTING
    | RESPONSIVE INTERACTION
    |--------------------------------------------------------------------------
    */

    
    // =====================================================
    // 1. KONFIGURASI DASAR
    // TANPA AJAX NAVIGATION
    // =====================================================

    const applicantBaseUrl = @json(url('/hrd/applicants'));

    const vacancyBaseUrl = @json(url('/hrd/vacancies'));


    // =====================================================
    // 2. HELPER DOM
    // =====================================================

    function getElement(id) {

        return document.getElementById(id);

    }


    function escapeHtml(value) {

        return String(value ?? '-').replace(
            /[&<>"']/g,
            function (character) {

                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];

            }
        );

    }


    // =====================================================
    // 3. SIDEBAR TOGGLE
    // DESKTOP DAN MOBILE
    // =====================================================

    const mobileSidebarQuery = window.matchMedia(
        '(max-width: 768px)'
    );


    function updateSidebarAccessibility() {

        const shell = getElement('appShell');

        const toggle = document.querySelector('.mobile-toggle');

        if (!shell || !toggle) {
            return;
        }

        const expanded = mobileSidebarQuery.matches
            ? shell.classList.contains('sidebar-open')
            : !shell.classList.contains('sidebar-collapsed');

        toggle.setAttribute(
            'aria-expanded',
            String(expanded)
        );

    }


    // FUNGSI TOMBOL HAMBURGER

    window.toggleSidebar = function () {

        const shell = getElement('appShell');

        if (!shell) {
            return;
        }

        if (mobileSidebarQuery.matches) {

            shell.classList.remove('sidebar-collapsed');

            shell.classList.toggle('sidebar-open');

        } else {

            shell.classList.remove('sidebar-open');

            shell.classList.toggle('sidebar-collapsed');

        }

        updateSidebarAccessibility();

    };


    // MENUTUP SIDEBAR MOBILE

    function closeMobileSidebar() {

        const shell = getElement('appShell');

        if (!shell || !mobileSidebarQuery.matches) {
            return;
        }

        shell.classList.remove('sidebar-open');

        updateSidebarAccessibility();

    }


    // KLIK DI LUAR SIDEBAR UNTUK MENUTUP

    document.addEventListener('click', function (event) {

        if (!(event.target instanceof Element)) {
            return;
        }

        const shell = getElement('appShell');

        if (
            !shell ||
            !mobileSidebarQuery.matches ||
            !shell.classList.contains('sidebar-open')
        ) {
            return;
        }

        if (
            event.target.closest('.sidebar') ||
            event.target.closest('.mobile-toggle')
        ) {
            return;
        }

        closeMobileSidebar();

    });


    // TOMBOL ESCAPE

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeMobileSidebar();
        }

    });


    // MENYESUAIKAN SIDEBAR KETIKA UKURAN LAYAR BERUBAH

    mobileSidebarQuery.addEventListener('change', function () {

        const shell = getElement('appShell');

        if (!shell) {
            return;
        }

        shell.classList.remove('sidebar-open');

        shell.classList.remove('sidebar-collapsed');

        updateSidebarAccessibility();

    });


    // INISIALISASI SIDEBAR

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            updateSidebarAccessibility
        );

    } else {

        updateSidebarAccessibility();

    }


    window.addEventListener('pageshow', function () {

        closeMobileSidebar();

        updateSidebarAccessibility();

    });


    // KOMPATIBILITAS KODE LAMA

    window.invalidateHrdDashboardCache = function () {};


    // =====================================================
    // 13. PENCARIAN PELAMAR
    // =====================================================

    document.addEventListener('input', function (event) {

        const input = event.target;

        if (!(input instanceof HTMLInputElement)) {

            return;

        }


        if (

            input.id !== 'applicantSearch' &&

            !input.hasAttribute('data-applicant-search')

        ) {

            return;

        }


        const keyword = input.value
            .toLowerCase()
            .trim();


        const rows = document.querySelectorAll(
            '#applicantTable tbody tr, .applicant-row'
        );


        rows.forEach(function (row) {

            const content = (

                row.dataset.search ||

                row.innerText

            ).toLowerCase();


            row.style.display = content.includes(keyword)
                ? ''
                : 'none';

        });

    });


    // =====================================================
    // 14. HELPER CRUD PELAMAR
    // =====================================================

    function applicantElement(id) {

        return getElement(id);

    }


    async function fetchApplicant(id) {

        const response = await fetch(

            `${applicantBaseUrl}/${encodeURIComponent(id)}`,

            {

                method: 'GET',

                credentials: 'same-origin',

                headers: {

                    'Accept': 'application/json',

                    'X-Requested-With': 'XMLHttpRequest',

                }

            }

        );


        if (!response.ok) {

            throw new Error(
                'Gagal mengambil data pelamar. Status: ' +
                response.status
            );

        }


        const result = await response.json();


        if (result.success === false) {

            throw new Error(
                result.message || 'Data pelamar tidak ditemukan.'
            );

        }


        const applicant =
            result.data ||
            result.applicant ||
            result;


        if (!applicant || !applicant.id) {

            throw new Error(
                'Format data pelamar tidak valid.'
            );

        }


        return applicant;

    }


    // =====================================================
    // 15. BUKA FORM TAMBAH PELAMAR
    // =====================================================

    window.openApplicantCreate = function () {

        const modal = applicantElement(
            'applicantFormModal'
        );

        const form = applicantElement(
            'applicantForm'
        );


        if (!modal || !form) {

            alert('Form pelamar tidak ditemukan.');

            return;

        }


        form.reset();

        form.action = applicantBaseUrl;


        const method = applicantElement(
            'applicantMethod'
        );

        if (method) {

            method.value = 'POST';

        }


        const title = applicantElement(
            'applicantFormTitle'
        );

        if (title) {

            title.textContent = 'Tambah Pelamar';

        }


        const submit = applicantElement(
            'applicantSubmitButton'
        );

        if (submit) {

            submit.textContent = 'Simpan Pelamar';

            submit.disabled = false;

        }


        const userSelect = applicantElement(
            'app_user_id'
        );

        if (userSelect) {

            userSelect.disabled = false;

            userSelect.required = true;

        }


        const hiddenUser = applicantElement(
            'app_user_hidden'
        );

        if (hiddenUser) {

            hiddenUser.remove();

        }


        ['cv', 'transcript', 'photo'].forEach(function (id) {

            const input = applicantElement(
                'app_' + id
            );

            if (input) {

                input.required = true;

            }

        });


        modal.style.display = 'block';

        document.body.style.overflow = 'hidden';

    };


    // =====================================================
    // 16. TUTUP FORM PELAMAR
    // =====================================================

    window.closeApplicantModal = function () {

        const modal = applicantElement(
            'applicantFormModal'
        );

        if (modal) {

            modal.style.display = 'none';

        }

        document.body.style.overflow = '';

    };


    // =====================================================
    // 17. DETAIL PELAMAR
    // =====================================================

    window.showApplicant = async function (id) {

        const modal = applicantElement(
            'applicantDetailModal'
        );

        const content = applicantElement(
            'applicantDetailContent'
        );


        if (!modal || !content) {

            alert('Modal detail pelamar tidak ditemukan.');

            return;

        }


        modal.style.display = 'block';

        document.body.style.overflow = 'hidden';

        content.textContent = 'Memuat data pelamar...';


        try {

            const applicant = await fetchApplicant(id);


            const fields = [

                ['Nama Lengkap', applicant.full_name],

                ['Email', applicant.email],

                ['Nomor Telepon', applicant.phone],

                ['Tempat Lahir', applicant.birth_place],

                ['Tanggal Lahir', applicant.birth_date],

                ['Jenis Kelamin', applicant.gender],

                ['Domisili', applicant.domicile],

                ['Cabang', applicant.branch],

                ['Posisi', applicant.position],

                ['Pendidikan', applicant.education],

                ['Universitas', applicant.university],

                ['Status', applicant.status],

            ];


            let html = '<div class="applicant-detail-grid">';


            fields.forEach(function (field) {

                html += `

                    <div>

                        <strong>${escapeHtml(field[0])}</strong>

                        <p>${escapeHtml(field[1])}</p>

                    </div>

                `;

            });


            html += '</div>';


            html += `

                <div class="applicant-detail-address">

                    <strong>Alamat Lengkap</strong>

                    <p>${escapeHtml(applicant.address)}</p>

                </div>

                <hr>

                <h3>Dokumen Pelamar</h3>

                <div class="applicant-document-list">

            `;


            const documents = {

                cv: {
                    label: 'CV',
                    available: applicant.cv_path
                },

                transcript: {
                    label: 'Transkrip',
                    available: applicant.transcript_path
                },

                photo: {
                    label: 'Foto',
                    available: applicant.photo_path
                },

                ktp: {
                    label: 'KTP',
                    available: applicant.ktp_path || applicant.identity_path
                }

            };


            Object.entries(documents).forEach(function ([key, item]) {

                if (item.available) {

                    html += `

                        <a

                            href="${applicantBaseUrl}/${encodeURIComponent(id)}/documents/${encodeURIComponent(key)}"

                            target="_blank"

                            rel="noopener"

                            class="button"

                        >

                            Lihat ${escapeHtml(item.label)}

                        </a>

                    `;

                }

            });


            let supportingDocuments = applicant.supporting_documents;


            if (typeof supportingDocuments === 'string') {

                try {

                    supportingDocuments = JSON.parse(
                        supportingDocuments
                    );

                } catch (error) {

                    supportingDocuments = [];

                }

            }


            if (Array.isArray(supportingDocuments)) {

                supportingDocuments.forEach(function (document, index) {

                    html += `

                        <a

                            href="${applicantBaseUrl}/${encodeURIComponent(id)}/documents/supporting-${index}"

                            target="_blank"

                            rel="noopener"

                            class="button"

                        >

                            Dokumen Pendukung ${index + 1}

                        </a>

                    `;

                });

            }


            html += '</div>';

            content.innerHTML = html;


        } catch (error) {

            content.textContent = error.message;

        }

    };


    // =====================================================
    // 18. TUTUP DETAIL PELAMAR
    // =====================================================

    window.closeApplicantDetail = function () {

        const modal = applicantElement(
            'applicantDetailModal'
        );

        if (modal) {

            modal.style.display = 'none';

        }

        document.body.style.overflow = '';

    };


    // =====================================================
    // 19. EDIT DATA PELAMAR
    // =====================================================

    window.editApplicant = async function (id) {

        try {

            const applicant = await fetchApplicant(id);


            const form = applicantElement(
                'applicantForm'
            );

            const modal = applicantElement(
                'applicantFormModal'
            );


            if (!form || !modal) {

                throw new Error(
                    'Form edit pelamar tidak ditemukan.'
                );

            }


            form.reset();

            form.action =
                `${applicantBaseUrl}/${encodeURIComponent(id)}`;


            const method = applicantElement(
                'applicantMethod'
            );

            if (method) {

                method.value = 'PUT';

            }


            const fields = [

                'full_name',

                'email',

                'phone',

                'birth_place',

                'birth_date',

                'gender',

                'domicile',

                'address',

                'branch',

                'position',

                'availability',

                'education',

                'university',

                'status'

            ];


            fields.forEach(function (field) {

                const input = applicantElement(
                    'app_' + field
                );

                if (input) {

                    input.value = applicant[field] ?? '';

                }

            });


            const userSelect = applicantElement(
                'app_user_id'
            );

            if (userSelect) {

                userSelect.disabled = true;

                userSelect.value = applicant.user_id ?? '';

            }


            // Hidden user_id diperlukan karena select disabled
            // tidak dikirim oleh browser.

            let hiddenUser = applicantElement(
                'app_user_hidden'
            );


            if (!hiddenUser) {

                hiddenUser = document.createElement('input');

                hiddenUser.type = 'hidden';

                hiddenUser.name = 'user_id';

                hiddenUser.id = 'app_user_hidden';

                form.appendChild(hiddenUser);

            }


            hiddenUser.value = applicant.user_id ?? '';


            const agreement = applicantElement(
                'app_agreement'
            );

            if (agreement) {

                agreement.checked = Boolean(
                    applicant.agreement
                );

            }


            // Dokumen tidak wajib diunggah ulang ketika edit.

            ['cv', 'transcript', 'photo'].forEach(function (id) {

                const input = applicantElement(
                    'app_' + id
                );

                if (input) {

                    input.required = false;

                }

            });


            const title = applicantElement(
                'applicantFormTitle'
            );

            if (title) {

                title.textContent = 'Edit Data Pelamar';

            }


            const submit = applicantElement(
                'applicantSubmitButton'
            );

            if (submit) {

                submit.textContent = 'Simpan Perubahan';

                submit.disabled = false;

            }


            modal.style.display = 'block';

            document.body.style.overflow = 'hidden';


        } catch (error) {

            alert(error.message);

        }

    };


    // =====================================================
    // 20. HAPUS DATA PELAMAR
    // =====================================================

    window.deleteApplicant = function (id) {

        const confirmed = confirm(

            'Apakah kamu yakin ingin menghapus data lamaran ini? ' +

            'Akun pengguna tidak akan ikut dihapus.'

        );


        if (!confirmed) {

            return;

        }


        const form = applicantElement(
            'applicantDeleteForm'
        );


        if (!form) {

            alert('Form hapus tidak ditemukan.');

            return;

        }


        form.action =
            `${applicantBaseUrl}/${encodeURIComponent(id)}`;


        form.submit();

    };


    // =====================================================
    // 21. AUTO ISI NAMA DAN EMAIL
    // =====================================================

    document.addEventListener('change', function (event) {

        const select = event.target;


        if (

            !(select instanceof HTMLSelectElement) ||

            select.id !== 'app_user_id'

        ) {

            return;

        }


        const selected = select.options[
            select.selectedIndex
        ];


        if (!selected || !selected.value) {

            return;

        }


        const match = selected.text.match(
            /^(.*?)\s+\((.*?)\)$/
        );


        if (match) {

            const name = applicantElement(
                'app_full_name'
            );

            const email = applicantElement(
                'app_email'
            );


            if (name) {

                name.value = match[1];

            }

            if (email) {

                email.value = match[2];

            }

        }

    });


    // =====================================================
    // 22. MODAL PELAMAR
    // =====================================================

    document.addEventListener('click', function (event) {

        const formModal = applicantElement(
            'applicantFormModal'
        );

        const detailModal = applicantElement(
            'applicantDetailModal'
        );


        if (formModal && event.target === formModal) {

            window.closeApplicantModal();

        }


        if (detailModal && event.target === detailModal) {

            window.closeApplicantDetail();

        }


        const vacancyModal = applicantElement(
            'vacancyEditModal'
        );


        if (vacancyModal && event.target === vacancyModal) {

            window.closeVacancyEdit();

        }

    });


    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') {

            return;

        }


        window.closeApplicantModal();

        window.closeApplicantDetail();

        window.closeVacancyEdit();

    });


    // =====================================================
    // 23. EDIT LOWONGAN KERJA
    // =====================================================

    window.editVacancy = function (button) {

        const modal = applicantElement(
            'vacancyEditModal'
        );

        const form = applicantElement(
            'vacancyEditForm'
        );


        if (!modal || !form) {

            alert('Form edit lowongan tidak ditemukan.');

            return;

        }


        const id = button.dataset.id;


        if (!id) {

            alert('ID lowongan tidak ditemukan.');

            return;

        }


        form.action =
            `${vacancyBaseUrl}/${encodeURIComponent(id)}`;


        const fields = {

            title: 'vacancy_edit_title',

            branch: 'vacancy_edit_branch',

            employment_type: 'vacancy_edit_type',

            deadline: 'vacancy_edit_deadline',

            description: 'vacancy_edit_description',

            qualifications: 'vacancy_edit_qualifications',

            status: 'vacancy_edit_status'

        };


        Object.entries(fields).forEach(function ([key, elementId]) {

            const input = applicantElement(elementId);

            if (input) {

                input.value = button.dataset[key] || '';

            }

        });


        modal.style.display = 'block';

        document.body.style.overflow = 'hidden';

    };


    // =====================================================
    // 24. TUTUP MODAL EDIT LOWONGAN
    // =====================================================

    window.closeVacancyEdit = function () {

        const modal = applicantElement(
            'vacancyEditModal'
        );

        if (modal) {

            modal.style.display = 'none';

        }

        document.body.style.overflow = '';

    };


    // =====================================================
    // 25. KONFIRMASI AKSI DOKUMEN DAN SELEKSI
    // =====================================================

    window.confirmHrdAction = function (button) {

        const message =
            button.dataset.confirm ||
            'Apakah kamu yakin ingin melanjutkan tindakan ini?';


        if (!confirm(message)) {

            return false;

        }


        const form = button.closest('form');

        if (form) {

            form.requestSubmit();

        }

        return true;

    };


    // =====================================================
    // 26. CSV EXPORT HELPER
    // =====================================================

    function downloadCSV(tableId, filename) {

        const table = applicantElement(tableId);


        if (!table) {

            alert('Tabel data tidak ditemukan.');

            return;

        }


        const rows = Array.from(
            table.querySelectorAll('tr')
        );


        const csv = rows.map(function (row) {

            const cells = Array.from(
                row.querySelectorAll('th, td')
            );


            return cells.map(function (cell) {

                let value = cell.innerText

                    .replace(/\s+/g, ' ')

                    .trim();


                // Mitigasi CSV Formula Injection.

                if (/^[=+\-@\t\r]/.test(value)) {

                    value = "'" + value;

                }


                return '"' +
                    value.replace(/"/g, '""') +
                    '"';

            }).join(',');

        }).join('\r\n');


        const blob = new Blob(

            ['\uFEFF' + csv],

            {
                type: 'text/csv;charset=utf-8;'
            }

        );


        const blobUrl = URL.createObjectURL(blob);


        const link = document.createElement('a');

        link.href = blobUrl;

        link.download = filename;


        document.body.appendChild(link);

        link.click();

        document.body.removeChild(link);


        setTimeout(function () {

            URL.revokeObjectURL(blobUrl);

        }, 1000);

    }


    // =====================================================
    // 27. EXPORT DATA PELAMAR
    // =====================================================

    window.exportApplicantTable = function () {

        downloadCSV(

            'applicantTable',

            'data-pelamar-equityworld.csv'

        );

    };


    // =====================================================
    // 28. EXPORT LAPORAN REKRUTMEN
    // =====================================================

    window.exportRecruitmentReport = function () {

        downloadCSV(

            'reportTable',

            'laporan-rekrutmen-equityworld.csv'

        );

    };


    // =====================================================
    // 29. EXPORT LAPORAN CABANG
    // =====================================================

    window.exportBranchReport = function () {

        downloadCSV(

            'branchReportTable',

            'laporan-cabang-equityworld.csv'

        );

    };


    // =====================================================
    // 30. SUBMIT FORM: CEGAH KLIK GANDA
    // =====================================================

    document.addEventListener('submit', function (event) {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {

            return;

        }


        if (form.dataset.confirmedSubmit === 'true') {

            return;

        }


        const submitButton = form.querySelector(
            'button[type="submit"], input[type="submit"]'
        );


        if (!submitButton) {

            return;

        }


        if (form.dataset.allowMultiple === 'true') {

            return;

        }


        // Jangan menonaktifkan tombol untuk GET form.

        if (form.method.toUpperCase() === 'GET') {

            return;

        }


        // Jangan mengganggu validasi browser.

        if (!form.checkValidity()) {

            return;

        }


        submitButton.dataset.originalText =
            submitButton.innerText || submitButton.value || 'Simpan';


        submitButton.disabled = true;

        submitButton.classList.add('is-submitting');


        if (submitButton.tagName === 'BUTTON') {

            submitButton.innerText = 'Memproses...';

        }

    });


    // =====================================================
    // 31. RESET STATUS TOMBOL SAAT PAGE RESTORE
    // =====================================================

    window.addEventListener('pageshow', function () {

        document.querySelectorAll(
            'button.is-submitting'
        ).forEach(function (button) {

            button.disabled = false;

            button.classList.remove('is-submitting');

            if (button.dataset.originalText) {

                button.innerText =
                    button.dataset.originalText;

            }

        });

    });


})();
</script>