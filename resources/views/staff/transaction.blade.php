@extends('layouts.staff')

@section('title', 'Input Transaksi - Staff')

@section('content')

<style>
/* =========================================================
       PAGE
    ========================================================== */

.staff-transaction-page {
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
}


/* =========================================================
       PAGE HEADER
    ========================================================== */

.staff-transaction-header {
    margin-bottom: 20px;
}

.staff-transaction-eyebrow {
    color: #8D745E;

    font-size: 11px;
    line-height: 16px;

    font-weight: 700;

    letter-spacing: .08em;

    text-transform: uppercase;
}

.staff-transaction-title {
    margin: 4px 0 0;

    color: #171717;

    font-size: 26px;
    line-height: 34px;

    font-weight: 600;
}

.staff-transaction-subtitle {
    margin: 6px 0 0;

    color: #7F6D60;

    font-size: 13px;
    line-height: 19px;
}


/* =========================================================
       MEMBER CARD
    ========================================================== */

.staff-transaction-card {
    background: #FFFFFF;

    border:
        1px solid #EADFD1;

    border-radius: 16px;

    box-shadow:
        0 8px 24px rgba(48, 31, 21, .04);

    overflow: hidden;
}


/* =========================================================
       SELECTED MEMBER
    ========================================================== */

.staff-selected-member {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 16px;

    padding: 20px;

    background: #FFF9F2;

    border-bottom:
        1px solid #EADFD1;
}

.staff-selected-member-info {
    min-width: 0;
}

.staff-selected-member-label {
    margin-bottom: 5px;

    color: #8D745E;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: .06em;

    text-transform: uppercase;
}

.staff-selected-member-name {
    color: #171717;

    font-size: 20px;

    line-height: 27px;

    font-weight: 600;
}

.staff-selected-member-meta {
    margin-top: 3px;

    color: #8A7667;

    font-size: 12px;

    line-height: 18px;
}


/* =========================================================
       POINT SUMMARY
    ========================================================== */

.staff-transaction-summary {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 12px;

    padding: 18px 20px;
}

.staff-transaction-summary-card {
    padding: 14px;

    background: #F7F3ED;

    border:
        1px solid #EADFD1;

    border-radius: 12px;
}

.staff-transaction-summary-label {
    color: #8B7768;

    font-size: 11px;

    line-height: 16px;
}

.staff-transaction-summary-value {
    margin-top: 5px;

    color: #171717;

    font-size: 23px;

    line-height: 30px;

    font-weight: 700;
}

.staff-transaction-summary-value.small {
    font-size: 16px;

    line-height: 24px;
}


/* =========================================================
       FORM AREA
    ========================================================== */

.staff-transaction-form {
    padding: 0 20px 20px;
}

.staff-transaction-label {
    display: block;

    margin-bottom: 7px;

    color: #4B443F;

    font-size: 12px;

    font-weight: 600;
}


/* =========================================================
       MONEY INPUT
    ========================================================== */

.staff-transaction-money {
    display: flex;
    align-items: center;

    width: 100%;

    border:
        1px solid #DDD2C8;

    border-radius: 12px;

    background: #FFFFFF;

    overflow: hidden;

    transition:
        border-color .2s ease,
        box-shadow .2s ease;
}

.staff-transaction-money:focus-within {
    border-color: #4A2E1F;

    box-shadow:
        0 0 0 3px rgba(74, 46, 31, .08);
}

.staff-transaction-money-prefix {
    display: flex;
    align-items: center;

    align-self: stretch;

    padding: 0 14px;

    background: #F7F3ED;

    border-right:
        1px solid #EADFD1;

    color: #7F6D60;

    font-size: 14px;

    font-weight: 600;
}

.staff-transaction-money-input {
    width: 100%;

    min-width: 0;

    border: 0;

    outline: 0;

    padding: 14px;

    background: transparent;

    color: #171717;

    font-family: inherit;

    font-size: 20px;

    line-height: 26px;

    font-weight: 600;
}

.staff-transaction-money-input::placeholder {
    color: #B1A399;
}


/* =========================================================
       POINT PREVIEW
    ========================================================== */

.staff-transaction-preview {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 12px;

    margin-top: 12px;

    padding: 13px 14px;

    background: #F0FDF4;

    border:
        1px solid #D1FAE5;

    border-radius: 12px;
}

.staff-transaction-preview-label {
    color: #4B6B58;

    font-size: 11px;

    line-height: 16px;
}

.staff-transaction-preview-value {
    color: #15803D;

    font-size: 15px;

    font-weight: 700;

    white-space: nowrap;
}


/* =========================================================
       HELPER
    ========================================================== */

.staff-transaction-helper {
    margin-top: 8px;

    color: #968476;

    font-size: 11px;

    line-height: 16px;
}


/* =========================================================
       SUBMIT
    ========================================================== */

.staff-transaction-submit {
    width: 100%;

    min-height: 46px;

    margin-top: 18px;

    border: 0;

    border-radius: 12px;

    background: #4A2E1F;

    color: #FFFFFF;

    font-family: inherit;

    font-size: 13px;

    font-weight: 600;

    cursor: pointer;

    transition:
        background-color .2s ease,
        transform .2s ease;
}

.staff-transaction-submit:hover {
    background: #5B3927;
}

.staff-transaction-submit:active {
    transform: translateY(1px);
}

.staff-transaction-submit:disabled {
    opacity: .55;

    cursor: not-allowed;
}

/* MEMBER PICKER */

.staff-member-picker {
    padding: 26px;
}

.staff-member-picker-title {
    margin-bottom: 15px;
    color: #171717;
    font-size: 16px;
    font-weight: 700;
}

.staff-member-picker-form {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 10px;
    margin-bottom: 15px;
}

.staff-member-picker-input {
    width: 100%;
    min-width: 0;
    min-height: 44px;
    padding: 12px;
    border: 1px solid #DDD2C8;
    border-radius: 10px;
    font-family: inherit;
    font-size: 13px;
}

.staff-member-picker-button,
.staff-member-picker-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    padding: 9px 15px;
    border: 0;
    border-radius: 9px;
    background: #4A2E1F;
    color: white;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
}

.staff-member-picker-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.staff-member-picker-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    min-height: 105px;
    padding: 18px;
    border: 1px solid #EADFD1;
    border-radius: 14px;
    background: #FFFFFF;
    box-shadow: 0 4px 14px rgba(48, 31, 21, .035);
    transition: all .2s ease;
}

.staff-member-picker-item:hover {
    border-color: #C9B3A1;
    background: #FFFCF8;
    box-shadow: 0 7px 18px rgba(48, 31, 21, .07);
}

.staff-member-picker-name {
    color: #171717;
    font-size: 16px;
    line-height: 23px;
    font-weight: 700;
}

.staff-member-picker-meta {
    margin-top: 5px;
    color: #8A7667;
    font-size: 13px;
    line-height: 19px;
}
.staff-member-picker-empty {
    padding: 25px;
    color: #968476;
    text-align: center;
    font-size: 12px;
}

.staff-transaction-change-member {
    color: #4A2E1F;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
}


.staff-member-picker-link {
    min-width: 125px;
    flex-shrink: 0;
}

@media (max-width: 640px) {
    .staff-member-picker-form {
        grid-template-columns: 1fr;
    }

    .staff-member-picker-button {
        width: 100%;
    }

    .staff-member-picker-item {
        align-items: flex-start;
        flex-direction: column;
    }

    .staff-member-picker-link {
        width: 100%;
    }

    .staff-transaction-page {
    max-width: 100%;
}

.staff-member-picker {
    padding: 16px;
}

.staff-member-picker-list {
    grid-template-columns: 1fr;
}
}



/* =========================================================
       RESPONSIVE
    ========================================================== */

@media (max-width: 640px) {

    .staff-transaction-page {
        max-width: none;
    }

    .staff-transaction-title {
        font-size: 23px;

        line-height: 30px;
    }

    .staff-selected-member {
        align-items: flex-start;

        flex-direction: column;

        padding: 16px;
    }

    .staff-selected-member-name {
        font-size: 18px;

        line-height: 25px;
    }

    .staff-transaction-summary {
        grid-template-columns: 1fr;

        padding: 15px 16px;
    }

    .staff-transaction-form {
        padding: 0 16px 16px;
    }

    .staff-transaction-money-input {
        font-size: 18px;
    }

}
</style>


<div class="staff-transaction-page">


    {{-- =====================================================
        HEADER
    ====================================================== --}}

    <div class="staff-transaction-header">

        <div class="staff-transaction-eyebrow">
            TRANSAKSI MEMBER
        </div>

        <h1 class="staff-transaction-title">
            Input Transaksi
        </h1>

        <p class="staff-transaction-subtitle">
    {{ $customer
        ? 'Masukkan total belanja member untuk menambahkan point.'
        : 'Cari dan pilih member sebelum memasukkan transaksi.'
    }}
</p>
    </div>

@if (!$customer)

    <div class="staff-transaction-card staff-member-picker">

        <h2 class="staff-member-picker-title">
            Pilih Member
        </h2>

        <form
    id="transactionMemberSearchForm"
    method="GET"
    action="{{ route('staff.transactions.create') }}"
    class="staff-member-picker-form"
>

           <input
    id="transactionMemberSearch"
    type="text"
    name="search"
    value="{{ $search }}"
    placeholder="Cari nama, email, atau member code"
    class="staff-member-picker-input"
    autocomplete="off"
>

            <button type="submit" class="staff-member-picker-button">
                Cari Member
            </button>

        </form>

       <div id="transactionMemberResults">

    <div class="staff-member-picker-list">

        @forelse($customers as $member)

            <div class="staff-member-picker-item">

                <div>
                    <div class="staff-member-picker-name">
                        {{ $member->nama }}
                    </div>

                    <div class="staff-member-picker-meta">
                        {{ $member->member_code }} • {{ $member->email }}
                    </div>

                    <div class="staff-member-picker-meta">
                        {{ number_format($member->saldo_point) }} Point
                    </div>
                </div>

                <a
                    href="{{ route('staff.transactions.create', ['id_customer' => $member->id_customer]) }}"
                    class="staff-member-picker-link"
                >
                    Pilih Member
                </a>

            </div>

        @empty

            <div class="staff-member-picker-empty">
                Member tidak ditemukan.
            </div>

        @endforelse

    </div>

    <div style="margin-top: 16px">
        {{ $customers->links() }}
    </div>

</div>

    </div>

@endif

{{-- =====================================================
    MAIN CARD
====================================================== --}}

@if ($customer)

<div class="staff-transaction-card">


        {{-- =================================================
            MEMBER
        ================================================== --}}

        <div class="staff-selected-member">

            <div class="staff-selected-member-info">

                <div class="staff-selected-member-label">
                    Member Dipilih
                </div>

                <div class="staff-selected-member-name">
                    {{ $customer->nama }}
                </div>

                <div class="staff-selected-member-meta">
    {{ $customer->member_code }}
    •
    {{ $customer->email }}
</div>

            </div>

        </div>


        {{-- =================================================
            SUMMARY
        ================================================== --}}

        <div class="staff-transaction-summary">


            {{-- POINT SAAT INI --}}
            <div class="staff-transaction-summary-card">

                <div class="staff-transaction-summary-label">
                    Point Saat Ini
                </div>

                <div class="staff-transaction-summary-value">
                    {{ number_format($customer->saldo_point) }}
                </div>

            </div>


            {{-- KONVERSI --}}
            <div class="staff-transaction-summary-card">

                <div class="staff-transaction-summary-label">
                    Konversi Point
                </div>

                <div class="
                    staff-transaction-summary-value
                    small
                ">
                    Rp10.000 = 1 Point
                </div>

            </div>

        </div>


        {{-- =================================================
            FORM TRANSAKSI
        ================================================== --}}

        <form method="POST" action="{{ route('staff.transactions.store') }}" class="staff-transaction-form"
            id="staffTransactionForm">

            @csrf


            {{-- CUSTOMER --}}
            <input type="hidden" name="id_customer" value="{{ $customer->id_customer }}">


            {{-- TOTAL BELANJA --}}
            <label for="totalBelanja" class="staff-transaction-label">
                Total Belanja
            </label>


            <div class="staff-transaction-money">

                <span class="staff-transaction-money-prefix">
                    Rp
                </span>

                <input id="totalBelanja" type="text" name="total_belanja" inputmode="numeric" autocomplete="off"
                    value="{{ old('total_belanja') }}" placeholder="0" class="staff-transaction-money-input" required>

            </div>


            {{-- POINT PREVIEW --}}
            <div class="staff-transaction-preview">

                <span class="staff-transaction-preview-label">
                    Point yang akan didapat
                </span>

                <span id="pointPreview" class="staff-transaction-preview-value">
                    +0 Point
                </span>

            </div>


            <div class="staff-transaction-helper">
                Setiap Rp10.000 belanja mendapatkan 1 point.
            </div>


            {{-- SUBMIT --}}
            <button type="submit" id="submitTransaction" class="staff-transaction-submit" disabled>
                Simpan Transaksi & Tambahkan Point
            </button>

        </form>

    </div>

    @endif

</div>


<script>
document.addEventListener('DOMContentLoaded', function() {

    const input =
        document.getElementById('totalBelanja');

    const preview =
        document.getElementById('pointPreview');

    const submitButton =
        document.getElementById('submitTransaction');


    if (!input || !preview || !submitButton) {
        return;
    }


    function getNumericValue(value) {

        return parseInt(
            String(value).replace(/\D/g, ''),
            10
        ) || 0;
    }


    function formatNumber(number) {

        return new Intl.NumberFormat('id-ID')
            .format(number);
    }


    function updateTransactionPreview() {

        const total =
            getNumericValue(input.value);


        /*
        |--------------------------------------------------------------------------
        | POINT PREVIEW
        |--------------------------------------------------------------------------
        |
        | Rp10.000 = 1 Point
        |
        */

        const point =
            Math.floor(total / 10000);


        preview.textContent =
            `+${formatNumber(point)} Point`;


        submitButton.disabled =
            total < 1;
    }


    input.addEventListener(
        'input',
        function() {

            const numericValue =
                getNumericValue(input.value);


            input.value =
                numericValue > 0 ?
                formatNumber(numericValue) :
                '';


            updateTransactionPreview();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | BEFORE SUBMIT
    |--------------------------------------------------------------------------
    |
    | Controller menerima integer biasa,
    | bukan string "70.000".
    |
    */

    const form =
        document.getElementById('staffTransactionForm');


    form?.addEventListener(
        'submit',
        function() {

            const numericValue =
                getNumericValue(input.value);


            input.value =
                numericValue.toString();

        }
    );


    updateTransactionPreview();

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('transactionMemberSearchForm');
    const input = document.getElementById('transactionMemberSearch');
    const results = document.getElementById('transactionMemberResults');

    if (!form || !input || !results) return;

    let timer = null;
    let controller = null;

    async function loadMembers(url = null) {

        const requestUrl = url || (() => {
            const target = new URL(form.action, window.location.origin);
            const search = input.value.trim();

            if (search) {
                target.searchParams.set('search', search);
            }

            return target.toString();
        })();

        if (controller) controller.abort();

        const currentController = new AbortController();
        controller = currentController;

        results.style.opacity = '0.5';

        try {
            const response = await fetch(requestUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                signal: currentController.signal,
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const html = await response.text();
            const parsed = new DOMParser()
                .parseFromString(html, 'text/html');

            const newResults = parsed.querySelector(
                '#transactionMemberResults'
            );

            if (!newResults) {
                throw new Error('Daftar member tidak ditemukan.');
            }

            results.innerHTML = newResults.innerHTML;

            window.history.replaceState({}, '', requestUrl);

        } catch (error) {

            if (error.name === 'AbortError') return;

            console.error('Live search member:', error);

        } finally {

            if (!currentController.signal.aborted) {
                results.style.opacity = '1';
            }
        }
    }

    // Pencarian otomatis saat mengetik
    input.addEventListener('input', function () {
        clearTimeout(timer);

        timer = setTimeout(function () {
            loadMembers();
        }, 350);
    });

    // Tombol Cari Member
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearTimeout(timer);
        loadMembers();
    });

    // Pagination tanpa reload halaman
    results.addEventListener('click', function (event) {
        const link = event.target.closest('.pagination a, nav a');

        if (!link || !results.contains(link)) return;

        event.preventDefault();
        loadMembers(link.href);
    });

});
</script>
@endsection