
<script>
(function () {
    'use strict';

    /* =====================================================
       DASHBOARD HRD - EQUITYWORLD FUTURES
       AJAX NAVIGATION, CACHE, SEARCH, EXPORT
    ====================================================== */


    // =====================================================
    // 1. SIDEBAR MOBILE
    // =====================================================

    window.toggleSidebar = function () {

        const shell = document.getElementById('appShell');

        if (!shell) {
            return;
        }

        shell.classList.toggle('sidebar-open');

    };


    // =====================================================
    // 2. CACHE HALAMAN
    // =====================================================

    const dashboardPageCache = new Map();

    const CACHE_DURATION = 15000;

    let navigationRequestId = 0;


    // Membersihkan cache setelah ada perubahan data.
    window.invalidateHrdDashboardCache = function () {

        dashboardPageCache.clear();

    };


    // =====================================================
    // 3. VALIDASI URL NAVIGASI
    // =====================================================

    function isDashboardNavigation(url) {

        const currentUrl = new URL(window.location.href);

        const allowedPages = [
            'home',
            'applicants',
            'vacancies',
            'internship',
            'schedule',
            'results',
            'reports'
        ];

        return (
            url.origin === currentUrl.origin &&
            url.pathname === currentUrl.pathname &&
            allowedPages.includes(url.searchParams.get('page'))
        );

    }


    // =====================================================
    // 4. MENGAMBIL HALAMAN DARI SERVER
    // =====================================================

    function fetchDashboardPage(url) {

        const cacheKey = url.href;

        const cached = dashboardPageCache.get(cacheKey);


        // Gunakan cache jika masih berlaku.
        if (
            cached &&
            Date.now() - cached.createdAt < CACHE_DURATION
        ) {

            return cached.promise;

        }


        // Hapus cache lama.
        dashboardPageCache.delete(cacheKey);


        const promise = fetch(cacheKey, {

            method: 'GET',

            credentials: 'same-origin',

            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }

        }).then(function (response) {

            // Periksa kegagalan HTTP.
            if (!response.ok) {

                throw new Error(
                    'Permintaan halaman gagal. Status: ' +
                    response.status
                );

            }


            // Jika Laravel mengarahkan ke halaman login,
            // jangan simpan halaman login sebagai cache dashboard.
            if (response.redirected) {

                throw new Error(
                    'Session berakhir atau halaman dialihkan.'
                );

            }


            return response.text();

        }).catch(function (error) {

            dashboardPageCache.delete(cacheKey);

            throw error;

        });


        dashboardPageCache.set(cacheKey, {

            createdAt: Date.now(),

            promise: promise

        });


        return promise;

    }


    // =====================================================
    // 5. PREFETCH HALAMAN
    // =====================================================

    function prefetchDashboardPage(url) {

        if (!isDashboardNavigation(url)) {
            return;
        }

        fetchDashboardPage(url).catch(function () {

            // Prefetch gagal tidak mengganggu halaman aktif.

        });

    }


    // =====================================================
    // 6. UPDATE MENU AKTIF
    // =====================================================

    function updateActiveMenu(url) {

        const selectedPage =

            new URL(url, window.location.href)
                .searchParams.get('page') || 'home';


        document
            .querySelectorAll('.sidebar .nav-link')
            .forEach(function (link) {

                const linkUrl = new URL(
                    link.href,
                    window.location.href
                );

                const linkPage =
                    linkUrl.searchParams.get('page') || 'home';


                const isActive = linkPage === selectedPage;

                link.classList.toggle('active', isActive);


                if (isActive) {

                    link.setAttribute('aria-current', 'page');

                } else {

                    link.removeAttribute('aria-current');

                }

            });

    }


    // =====================================================
    // 7. NAVIGASI AJAX
    // =====================================================

    async function navigateDashboard(url, addHistory = true) {

        const shell = document.getElementById('appShell');

        const currentMain = document.querySelector('main.main');


        // Jika struktur dashboard tidak tersedia,
        // gunakan navigasi browser biasa.
        if (!shell || !currentMain) {

            window.location.assign(url.href);

            return;

        }


        // Nomor permintaan digunakan untuk mencegah
        // permintaan lama menimpa halaman terbaru.
        const requestId = ++navigationRequestId;


        shell.classList.add('is-loading');

        document.body.classList.add('navigation-loading');


        try {

            // Ambil halaman dari cache atau server.
            const html = await fetchDashboardPage(url);


            // Abaikan permintaan lama.
            if (requestId !== navigationRequestId) {

                return;

            }


            // Parse respons HTML.
            const template = document.createElement('template');

            template.innerHTML = html.trim();


            // Cari elemen main dari respons Laravel.
            const newMain = template.content.querySelector(
                'main.main'
            );


            // Jika respons bukan halaman dashboard,
            // arahkan menggunakan navigasi normal.
            if (!newMain) {

                throw new Error(
                    'Struktur halaman dashboard tidak ditemukan.'
                );

            }


            // Ganti konten utama.
            const activeMain = document.querySelector('main.main');

            if (!activeMain) {

                window.location.assign(url.href);

                return;

            }

            activeMain.replaceWith(newMain);


            // Update URL browser.
            if (addHistory) {

                window.history.pushState(

                    { dashboard: true },

                    '',

                    url.href

                );

            }


            // Update sidebar.
            updateActiveMenu(url.href);


            // Tutup sidebar mobile.
            shell.classList.remove('sidebar-open');


            // Kembali ke posisi atas.
            window.scrollTo(0, 0);


        } catch (error) {

            console.error(
                'Navigasi Dashboard HRD:',
                error
            );


            // Jangan biarkan permintaan lama
            // mengganggu navigasi terbaru.
            if (requestId !== navigationRequestId) {

                return;

            }


            // Jika AJAX gagal, gunakan navigasi normal.
            window.location.assign(url.href);


        } finally {

            if (requestId === navigationRequestId) {

                shell.classList.remove('is-loading');

                document.body.classList.remove(
                    'navigation-loading'
                );

            }

        }

    }


    // =====================================================
    // 8. PREFETCH SAAT KURSOR MENGARAH KE MENU
    // =====================================================

    document.addEventListener('pointerover', function (event) {

        const target = event.target;

        if (!(target instanceof Element)) {
            return;
        }


        const link = target.closest(

            '.sidebar a[href], ' +
            '.topbar a[href], ' +
            '.page-content a[href]'

        );


        if (!link) {
            return;
        }


        const url = new URL(
            link.href,
            window.location.href
        );


        if (
            isDashboardNavigation(url) &&
            url.href !== window.location.href
        ) {

            prefetchDashboardPage(url);

        }

    });


    // =====================================================
    // 9. KLIK MENU TANPA RELOAD PENUH
    // =====================================================

    document.addEventListener('click', function (event) {

        const target = event.target;

        if (!(target instanceof Element)) {
            return;
        }


        const link = target.closest('a[href]');


        if (
            !link ||
            event.defaultPrevented ||
            event.button !== 0 ||
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey ||
            link.target === '_blank' ||
            link.hasAttribute('download') ||
            link.hasAttribute('data-no-ajax')
        ) {

            return;

        }


        const url = new URL(
            link.href,
            window.location.href
        );


        if (!isDashboardNavigation(url)) {
            return;
        }


        event.preventDefault();


        if (url.href === window.location.href) {
            return;
        }


        navigateDashboard(url, true);

    });


    // =====================================================
    // 10. BACK DAN FORWARD BROWSER
    // =====================================================

    window.addEventListener('popstate', function () {

        const url = new URL(window.location.href);

        if (isDashboardNavigation(url)) {

            navigateDashboard(url, false);

        } else {

            window.location.reload();

        }

    });


    // =====================================================
    // 11. PENCARIAN DATA PELAMAR
    // =====================================================

    document.addEventListener('input', function (event) {

        if (
            !(event.target instanceof HTMLInputElement) ||
            event.target.id !== 'applicantSearch'
        ) {

            return;

        }


        const keyword = event.target.value
            .toLowerCase()
            .trim();


        const rows = document.querySelectorAll(

            '#applicantTable tbody .applicant-row'

        );


        rows.forEach(function (row) {

            const content = (
                row.dataset.search || row.innerText
            ).toLowerCase();


            row.style.display = content.includes(keyword)

                ? ''

                : 'none';

        });

    });


    // =====================================================
    // 12. EXPORT TABEL KE CSV
    // =====================================================

    window.exportApplicantTable = function () {

        const table = document.getElementById(
            'applicantTable'
        );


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


                // Perlindungan CSV Formula Injection.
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

        link.download = 'laporan-rekrutmen-equityworld.csv';


        document.body.appendChild(link);

        link.click();

        document.body.removeChild(link);


        // Bersihkan URL setelah browser memproses unduhan.
        setTimeout(function () {

            URL.revokeObjectURL(blobUrl);

        }, 1000);

    };


})();
</script>