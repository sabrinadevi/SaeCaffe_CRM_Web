@extends('layouts.admin')

@section('title', 'Customer Management')

@section('content')

<style>
/*
    |--------------------------------------------------------------------------
    | Customer Management - Unified Responsive Layout
    |--------------------------------------------------------------------------
    */

.customer-page {
    width: 100%;
    min-width: 0;
}

/*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

.customer-search-form {
    width: 100%;
}

.customer-search-input {
    width: 100%;
    height: 48px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #ffffff;
    padding: 0 16px;
    font-size: 14px;
    color: #111827;
    outline: none;
    transition: 0.2s ease;
}

.customer-search-input::placeholder {
    color: #9ca3af;
}

.customer-search-input:focus {
    border-color: #4a2e1f;
    box-shadow: 0 0 0 3px rgba(74, 46, 31, 0.08);
}

/*
    |--------------------------------------------------------------------------
    | Customer List
    |--------------------------------------------------------------------------
    */

.customer-list-wrapper {
    width: 100%;
    min-width: 0;
    overflow: hidden;
    border: 1px solid #e5ddd5;
    border-radius: 18px;
    background: #ffffff;
    box-shadow: 0 2px 10px rgba(52, 34, 23, 0.05);
}

/*
    |--------------------------------------------------------------------------
    | Desktop Header
    |--------------------------------------------------------------------------
    */

.customer-list-header {
    display: grid;
   grid-template-columns:
    1fr 1.25fr 1.35fr 0.8fr 0.8fr 1fr;

    align-items: center;
    gap: 16px;

    min-width: 0;

    padding: 16px 20px;

    background: #4A2E1F;
    color: #ffffff;
    font-size: 13px;
    line-height: 18px;
    font-weight: 700;
}

/*
    |--------------------------------------------------------------------------
    | Customer Row
    |--------------------------------------------------------------------------
    */

.customer-row {
    display: grid;

    grid-template-columns:
    1fr 1.25fr 1.35fr 0.8fr 0.8fr 1fr;

    align-items: center;

    gap: 16px;

    min-width: 0;

    padding: 16px 20px;

    border-top: 1px solid #f0ece8;

    background: #ffffff;

    transition: background 0.2s ease;
}

.customer-row:hover {
    background: #ffffff;
}

/*
    |--------------------------------------------------------------------------
    | Customer Data
    |--------------------------------------------------------------------------
    */

.customer-field {
    min-width: 0;
}

.customer-label {
    display: none;
}

.customer-value {
    min-width: 0;
    color: #374151;
    font-size: 14px;
    line-height: 20px;
    overflow-wrap: anywhere;
}

.customer-name {
    color: #111827;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s ease;
}

.customer-name:hover {
    color: #4a2e1f;
}

/*
    |--------------------------------------------------------------------------
    | Status
    |--------------------------------------------------------------------------
    */

.customer-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: fit-content;

    border-radius: 999px;

    padding: 5px 10px;

    font-size: 11px;
    line-height: 14px;
    font-weight: 600;
    white-space: nowrap;
}

.customer-status.active {
    background: #dcfce7;
    color: #15803d;
}

.customer-status.inactive {
    background: #fee2e2;
    color: #b91c1c;
}

/* BUTTON LIHAT DETAIL */

.customer-detail-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-width: 145px;
    padding: 9px 20px;

    border: 1px solid #4A2E1F;
    border-radius: 999px;

    background: transparent;
    color: #4A2E1F;

    font-size: 13px;
    font-weight: 600;

    white-space: nowrap;
    cursor: pointer;

    transition: all 0.25s ease;
}

/* HOVER: HANYA TOMBOL YANG BERUBAH */

.customer-detail-btn:hover {
    background: #4A2E1F;
    border-color: #4A2E1F;
    color: #ffffff;
}

.customer-detail-btn:active {
    transform: scale(0.97);
}

/*
    |--------------------------------------------------------------------------
    | Empty State
    |--------------------------------------------------------------------------
    */

.customer-empty {
    padding: 48px 20px;
    text-align: center;
    color: #6b7280;
    font-size: 14px;
}

/*
    |--------------------------------------------------------------------------
    | Tablet
    |--------------------------------------------------------------------------
    */

@media (max-width: 1024px) {

    .customer-list-header {
        grid-template-columns:
            0.9fr 1.1fr 1.2fr 0.7fr 0.75fr;

        gap: 12px;

        padding: 14px 16px;
    }

    .customer-row {
        grid-template-columns:
            0.9fr 1.1fr 1.2fr 0.7fr 0.75fr;

        gap: 12px;

        padding: 14px 16px;
    }

    .customer-value {
        font-size: 13px;
    }
}

/*
    |--------------------------------------------------------------------------
    | Mobile
    |--------------------------------------------------------------------------
    */

@media (max-width: 767px) {

    .customer-list-wrapper {
        border: 0;
        background: transparent;
        box-shadow: none;

        overflow: visible;
    }

    /*
        Hide desktop header.
        The customer rows themselves become cards.
        */
    .customer-list-header {
        display: none;
    }

    /*
        One same customer markup,
        re-arranged with CSS.
        */
    .customer-row {
        display: grid;

        grid-template-columns:
            minmax(0, 1fr) auto;

        gap: 0;

        width: 100%;

        padding: 14px;

        margin-bottom: 10px;

        border: 1px solid #e5e7eb;
        border-radius: 16px;

        background: #ffffff;

        box-shadow: 0 2px 8px rgba(52, 34, 23, 0.04);
    }

    .customer-row:last-child {
        margin-bottom: 0;
    }

    /*
        Member Code
        */
    .customer-field.member-code {
        grid-column: 1;
        grid-row: 1;
    }

    /*
        Status
        */
    .customer-field.status {
        grid-column: 2;
        grid-row: 1;

        align-self: start;
        justify-self: end;
    }

    /*
        Name
        */
    .customer-field.name {
        grid-column: 1 / -1;
        grid-row: 2;

        margin-top: 14px;
    }

    /*
        Phone
        */
    .customer-field.phone {
        grid-column: 1;
        grid-row: 3;

        margin-top: 12px;
    }

    /*
        Point
        */
    .customer-field.point {
        grid-column: 2;
        grid-row: 3;

        margin-top: 12px;

        text-align: right;
    }

    /*
        Action
        */
    .customer-field.action {
        grid-column: 1 / -1;
        grid-row: 4;

        margin-top: 14px;
    }

    .customer-label {
        display: block;

        margin-bottom: 2px;

        color: #9ca3af;

        font-size: 10px;
        line-height: 14px;
        font-weight: 600;

        letter-spacing: 0.05em;

        text-transform: uppercase;
    }

    .customer-value {
        font-size: 13px;
        line-height: 18px;
    }

    .customer-name {
        font-size: 15px;
        line-height: 20px;
    }

    .customer-status {
        padding: 4px 9px;
        font-size: 10px;
        line-height: 13px;
    }

    .customer-detail-btn:hover {
    background: #4A2E1F;
    border-color: #4A2E1F;
    color: #ffffff;
}
    .customer-detail-btn:active {
        transform: scale(0.99);
    }

    /*
        Empty state
        */
    .customer-empty {
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(52, 34, 23, 0.04);
    }
}

/*
    |--------------------------------------------------------------------------
    | Very Small Phones
    |--------------------------------------------------------------------------
    */

@media (max-width: 380px) {

    .customer-row {
        padding: 12px;
    }

    .customer-value {
        font-size: 12px;
    }

    .customer-name {
        font-size: 14px;
    }

    .customer-detail-btn {
        min-height: 40px;
        font-size: 12px;
    }
}
</style>


<div class="customer-page space-y-6">

    {{-- ======================================================
        PAGE HEADER
    ======================================================= --}}
    <div class="min-w-0">

        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">
            Manajemen Member
        </h1>

        <p class="mt-1 text-sm text-gray-500 sm:text-base">
            Kelola data member Saé Cafe
        </p>

    </div>


    {{-- ======================================================
        SEARCH
    ======================================================= --}}
    <div class="w-full rounded-2xl bg-white p-4 shadow-sm sm:p-5">

        <form id="customer-search-form" method="GET" action="{{ route('admin.customers.index') }}"
            class="customer-search-form">

            <label for="customer-search" class="sr-only">
                Cari customer
            </label>

            <input id="customer-search" type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama, email, atau member code..." 
            class="customer-search-input" autocomplete="off">
        </form>

    </div>


    {{-- ======================================================
        CUSTOMER LIST
        SATU MARKUP UNTUK DESKTOP / TABLET / MOBILE
    ======================================================= --}}
    <div class="customer-list-wrapper">

       {{-- DESKTOP HEADER --}}
<div class="customer-list-header">

    <div>
        Member Code
    </div>

    <div>
        Nama
    </div>

    <div>
        Email
    </div>

    <div>
        Point
    </div>

    <div>
        Status
    </div>

    {{-- KOLOM BARU --}}
    <div>
        Aksi
    </div>

</div>


      
{{-- CUSTOMER ROWS --}}
<div id="customer-list">
    @include('admin.customers.partials.list')
</div>

{{-- PAGINATION --}}
<div id="customer-pagination" class="w-full overflow-x-auto">
    {{ $customers->links() }}
</div>

</div>

{{-- ======================================================
    CUSTOMER DETAIL MODAL
====================================================== --}}
<div id="customer-detail-modal" class="customer-modal" hidden>

    <div class="customer-modal-overlay" id="customer-modal-overlay"></div>

    <div class="customer-modal-container">

        <div id="customer-detail-content">
            {{-- Detail customer dimuat melalui AJAX --}}
        </div>

    </div>

</div>


<style>
/* CUSTOMER DETAIL MODAL */

.customer-modal[hidden] {
    display: none !important;
}

.customer-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.customer-modal-overlay {
    position: absolute;
    inset: 0;
    background: rgba(25, 18, 14, 0.55);
    backdrop-filter: blur(3px);
}

.customer-modal-container {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 650px;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 22px;
    background: #ffffff;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
}

.customer-detail-card {
    padding: 28px;
    color: #34251e;
}

.customer-detail-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 28px;
}

.customer-detail-profile {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.customer-detail-avatar {
    width: 58px;
    height: 58px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 18px;
    background: #f1e5da;
    color: #4a2e1f;
    font-size: 23px;
    font-weight: 700;
}

.customer-detail-identity h3 {
    margin: 0;
    font-size: 21px;
    font-weight: 700;
    color: #34251e;
}

.customer-detail-identity p {
    margin-top: 5px;
    color: #9a8172;
    font-size: 12px;
}

.customer-detail-close {
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 50%;
    background: #f5f1ed;
    color: #6b5142;
    font-size: 24px;
    cursor: pointer;
}

.customer-detail-section {
    margin-top: 24px;
}

.customer-detail-section h4 {
    margin-bottom: 12px;
    color: #4a2e1f;
    font-size: 15px;
    font-weight: 700;
}

.customer-detail-table {
    overflow: hidden;
    border: 1px solid #eee7e1;
    border-radius: 13px;
}

.customer-detail-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 13px 15px;
    border-bottom: 1px solid #f1ece7;
    font-size: 13px;
}

.customer-detail-item:last-child {
    border-bottom: 0;
}

.customer-detail-item > span {
    color: #927f72;
}

.customer-detail-item strong {
    color: #34251e;
    text-align: right;
    overflow-wrap: anywhere;
}

.customer-detail-status-control {
    display: flex;
    align-items: center;
    gap: 10px;
}

.customer-status-select {
    min-width: 125px;
    padding: 9px 12px;
    border: 1px solid #e5d9cf;
    border-radius: 9px;
    background: #fff;
    color: #4a2e1f;
    font-size: 13px;
    outline: none;
}

.customer-status-select:focus {
    border-color: #4a2e1f;
    box-shadow: 0 0 0 3px rgba(74, 46, 31, 0.08);
}

.customer-status-indicator {
    display: none;
}

.customer-detail-save-wrapper {
    margin-top: 15px;
}

.customer-detail-save-wrapper[hidden] {
    display: none !important;
}

.customer-save-status-btn {
    width: 100%;
    padding: 12px;
    border: 0;
    border-radius: 10px;
    background: #4a2e1f;
    color: white;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}

.customer-save-status-btn:hover {
    background: #382116;
}

.customer-save-status-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.customer-detail-footer {
    display: flex;
    justify-content: flex-end;
    margin-top: 25px;
    padding-top: 18px;
    border-top: 1px solid #eee7e1;
}

.customer-delete-btn {
    padding: 10px 17px;
    border: 1px solid #fecaca;
    border-radius: 10px;
    background: #fff5f5;
    color: #b91c1c;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.customer-delete-btn:hover {
    background: #fee2e2;
}

@media (max-width: 560px) {

    .customer-modal {
        padding: 12px;
    }

    .customer-modal-container {
        max-height: 92vh;
        border-radius: 17px;
    }

    .customer-detail-card {
        padding: 19px;
    }

    .customer-detail-identity h3 {
        font-size: 17px;
    }

    .customer-detail-item {
        align-items: flex-start;
        flex-direction: column;
        gap: 6px;
    }

    .customer-detail-item strong {
        text-align: left;
    }

    .customer-detail-status-control {
        width: 100%;
        flex-wrap: wrap;
    }

    .customer-status-select {
        flex: 1;
    }
}
</style>


<script>
document.addEventListener('DOMContentLoaded', function() {

    const form = document.getElementById('customer-search-form');
    const input = document.getElementById('customer-search');
    const list = document.getElementById('customer-list');
    const pagination = document.getElementById('customer-pagination');

    const modal = document.getElementById('customer-detail-modal');
    const modalContent = document.getElementById('customer-detail-content');
    const modalOverlay = document.getElementById('customer-modal-overlay');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    if (!form || !input || !list || !pagination || !modal || !csrfToken) {
        console.error('Elemen atau CSRF token Customer Management tidak ditemukan.');
        return;
    }

    let timer = null;
    let controller = null;


    // ==================================================
    // LIVE SEARCH DAN PAGINATION
    // ==================================================

    function loadCustomers() {

        const url = new URL(form.action, window.location.origin);
        const search = input.value.trim();

        if (search !== '') {
            url.searchParams.set('search', search);
        }

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        list.style.opacity = '0.55';

        fetch(url.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            signal: controller.signal,
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal mengambil data customer.');
            }

            return response.json();
        })
        .then(data => {
            list.innerHTML = data.html;
            pagination.innerHTML = data.pagination;
        })
        .catch(error => {
            if (error.name !== 'AbortError') {
                console.error(error);

                list.innerHTML = `
                    <div class="customer-empty">
                        Gagal memuat data customer.
                    </div>
                `;
            }
        })
        .finally(() => {
            list.style.opacity = '1';
        });
    }


    input.addEventListener('input', function() {
        clearTimeout(timer);

        timer = setTimeout(loadCustomers, 450);
    });

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        clearTimeout(timer);
        loadCustomers();
    });


    // ==================================================
    // BUKA DETAIL CUSTOMER
    // ==================================================

    function openCustomerDetail(url) {

        modal.hidden = false;
        modalContent.innerHTML = `
            <div style="padding:40px;text-align:center;color:#927f72">
                Memuat detail customer...
            </div>
        `;

        document.body.style.overflow = 'hidden';

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(async response => {
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Gagal memuat detail customer.');
            }

            return data;
        })
        .then(data => {
            modalContent.innerHTML = data.html;
        })
        .catch(error => {
            console.error(error);

            modalContent.innerHTML = `
                <div style="padding:30px;text-align:center">
                    Gagal memuat detail customer.
                    <br><br>
                    <button type="button"
                        onclick="document.getElementById('customer-detail-modal').hidden=true;document.body.style.overflow='';">
                        Tutup
                    </button>
                </div>
            `;
        });
    }


    // Event delegation: tombol tetap berfungsi setelah live search.
    list.addEventListener('click', function(event) {

        const button = event.target.closest('.customer-detail-btn');

        if (!button) return;

        openCustomerDetail(button.dataset.detailUrl);
    });


    // ==================================================
    // TUTUP DETAIL CUSTOMER
    // ==================================================

    function closeCustomerDetail() {
        modal.hidden = true;
        modalContent.innerHTML = '';
        document.body.style.overflow = '';
    }

    modal.addEventListener('click', function(event) {

        if (
            event.target === modalOverlay ||
            event.target.closest('#close-customer-detail')
        ) {
            closeCustomerDetail();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && !modal.hidden) {
            closeCustomerDetail();
        }
    });


    // ==================================================
    // DETEKSI PERUBAHAN STATUS
    // ==================================================

    modalContent.addEventListener('change', function(event) {

        if (!event.target.matches('#customer-status-select')) {
            return;
        }

        const select = event.target;
        const originalStatus = select.dataset.originalStatus;

        const saveWrapper = modalContent.querySelector(
            '#customer-save-wrapper'
        );

        if (!saveWrapper) return;

        saveWrapper.hidden = select.value === originalStatus;
    });


    // ==================================================
    // SIMPAN STATUS CUSTOMER
    // ==================================================

    modalContent.addEventListener('click', async function(event) {

        const button = event.target.closest('#save-customer-status');

        if (!button) return;

        const card = modalContent.querySelector('.customer-detail-card');
        const select = modalContent.querySelector('#customer-status-select');

        if (!card || !select) return;

        const originalStatus = select.dataset.originalStatus;
        const newStatus = select.value;

        if (newStatus === originalStatus) {
            return;
        }

        button.disabled = true;
        button.textContent = 'Menyimpan...';

        try {

            const response = await fetch(card.dataset.statusUrl, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    status_member: newStatus
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Gagal memperbarui status customer.'
                );
            }

            alert(data.message || 'Status customer berhasil diperbarui.');

            closeCustomerDetail();
            loadCustomers();

        } catch (error) {

            console.error(error);
            alert(error.message);

            button.disabled = false;
            button.textContent = 'Simpan Perubahan';
        }
    });


    // ==================================================
    // DELETE CUSTOMER
    // ==================================================

    modalContent.addEventListener('click', async function(event) {

        const button = event.target.closest('#delete-customer-btn');

        if (!button) return;

        const card = modalContent.querySelector('.customer-detail-card');

        if (!card) return;

        const confirmed = confirm(
            'Apakah kamu yakin ingin menghapus customer ini? Data akan dipindahkan ke Soft Delete.'
        );

        if (!confirmed) return;

        button.disabled = true;
        button.textContent = 'Menghapus...';

        try {

            const response = await fetch(card.dataset.deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Gagal menghapus customer.'
                );
            }

            alert(data.message || 'Customer berhasil dihapus.');

            closeCustomerDetail();
            loadCustomers();

        } catch (error) {

            console.error(error);
            alert(error.message);

            button.disabled = false;
            button.innerHTML = '🗑 Delete Customer';
        }
    });
    // ==================================================
    // AUTO REFRESH CUSTOMER
    // ==================================================

    window.setInterval(function() {

        // Jangan refresh ketika tab tidak aktif.
        if (document.hidden) {
            return;
        }

        // Jangan refresh ketika modal detail sedang terbuka.
        if (!modal.hidden) {
            return;
        }

        // Jangan refresh saat pengguna sedang mengetik pencarian.
        if (form.contains(document.activeElement)) {
            return;
        }

        // Jangan refresh jika request sebelumnya masih berjalan.
        if (list.style.opacity === '0.55') {
            return;
        }

        // Auto refresh hanya pada halaman pertama.
        const currentPage = Number(
            new URLSearchParams(window.location.search).get('page') || 1
        );

        if (currentPage > 1) {
            return;
        }

        // Ambil data customer terbaru.
        loadCustomers();

    }, 5000);
});
</script>

@endsection
