
@extends('layouts.staff')

@section('title', 'Tambah Member - Staff')

@section('content')

<style>
/* =========================================
   STAFF - CREATE MEMBER
========================================= */

.member-create-page {
    --mc-brown: #4A2E1F;
    --mc-brown-dark: #382116;
    --mc-gold: #C39A63;
    --mc-cream: #F8F4EE;
    --mc-text: #302720;
    --mc-muted: #8C7A6C;
    --mc-border: #EAE0D5;

    width: 100%;
    max-width: 1120px;
    margin: 0 auto;
    padding: 12px 10px 35px;
    color: var(--mc-text);
}

/* MAIN LAYOUT */

.mc-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.65fr) minmax(230px, .75fr);
    gap: 20px;
    align-items: start;
}

/* FORM CARD */

.mc-form-card {
    background: #fff;
    border: 1px solid var(--mc-border);
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 7px 25px rgba(49,34,23,.045);
}

.mc-card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 22px 25px 19px;
    border-bottom: 1px solid #F1EAE3;
}

.mc-heading-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.mc-heading-icon {
    display: grid;
    place-items: center;
    width: 43px;
    height: 43px;
    border-radius: 12px;
    background: #F6EEE5;
    color: var(--mc-brown);
    flex-shrink: 0;
}

.mc-card-heading h2 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
}

.mc-card-heading p {
    margin: 4px 0 0;
    color: var(--mc-muted);
    font-size: 11px;
}

.mc-required-info {
    color: #A18D7C;
    font-size: 10px;
    white-space: nowrap;
}

.mc-required-info span {
    color: #B44A3D;
}

/* FORM BODY */

.mc-form-body {
    padding: 24px 25px 22px;
}

.mc-section-label {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0 0 18px;
    color: var(--mc-brown);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .6px;
    text-transform: uppercase;
}

.mc-section-label::after {
    content: "";
    height: 1px;
    flex: 1;
    background: #F0E9E1;
}

.mc-field {
    margin-bottom: 19px;
    min-width: 0;
}

.mc-field label {
    display: block;
    margin-bottom: 8px;
    color: #50443B;
    font-size: 12px;
    font-weight: 650;
}

.mc-field label span {
    color: #B44A3D;
}

.mc-input-wrap {
    position: relative;
}

.mc-input-icon {
    position: absolute;
    top: 50%;
    left: 14px;
    transform: translateY(-50%);
    color: #A18A76;
    pointer-events: none;
    display: flex;
}

.mc-input {
    width: 100%;
    min-height: 47px;
    padding: 12px 14px 12px 42px;
    border: 1px solid #E5D9CD;
    border-radius: 10px;
    background: #FFFEFC;
    color: var(--mc-text);
    font-family: inherit;
    font-size: 12px;
    outline: none;
    transition: .2s ease;
}

.mc-input::placeholder {
    color: #B2A69B;
}

.mc-input:focus {
    border-color: #8B6245;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(91,57,39,.09);
}

.mc-input.is-invalid {
    border-color: #C75C50;
}

.mc-error {
    margin-top: 6px;
    color: #B7473D;
    font-size: 11px;
}

.mc-help {
    display: flex;
    align-items: flex-start;
    gap: 6px;
    margin-top: 8px;
    color: #968578;
    font-size: 10px;
    line-height: 1.6;
}

.mc-help svg {
    flex-shrink: 0;
    margin-top: 1px;
}

.mc-date-field {
    max-width: 53%;
}

.mc-date-field .mc-input {
    padding-left: 42px;
}

/* EMAIL NOTE */

.mc-email-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 2px;
    padding: 12px 13px;
    border: 1px solid #EFE4D6;
    border-radius: 10px;
    background: #FBF7F1;
}

.mc-email-note-icon {
    color: #976B43;
    flex-shrink: 0;
}

.mc-email-note strong {
    display: block;
    margin-bottom: 3px;
    color: #65452F;
    font-size: 11px;
}

.mc-email-note p {
    margin: 0;
    color: #958273;
    font-size: 10px;
    line-height: 1.6;
}

/* ACTIONS */

.mc-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 24px;
    padding-top: 19px;
    border-top: 1px solid #F0EBE5;
}

.mc-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    min-height: 43px;
    padding: 11px 17px;
    border-radius: 10px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 650;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.mc-btn-cancel {
    border: 1px solid #DDD0C3;
    background: #fff;
    color: #624B3A;
}

.mc-btn-cancel:hover {
    background: #F8F3ED;
    border-color: #AD927B;
}

.mc-btn-submit {
    border: 1px solid var(--mc-brown);
    background: var(--mc-brown);
    color: white;
    box-shadow: 0 4px 10px rgba(74,46,31,.13);
}

.mc-btn-submit:hover {
    background: #62412D;
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(74,46,31,.2);
}

.mc-btn-submit:active {
    transform: translateY(0);
}

/* SIDE PANEL */

.mc-side-card {
    padding: 21px;
    border: 1px solid #EADFD1;
    border-radius: 16px;
    background: linear-gradient(155deg, #FFFDF9, #F6EFE6);
    box-shadow: 0 7px 22px rgba(49,34,23,.035);
}

.mc-side-top {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    margin-bottom: 15px;
    border-radius: 14px;
    background: #EDE0D0;
    color: var(--mc-brown);
}

.mc-side-card h3 {
    margin: 0;
    color: #493021;
    font-size: 16px;
    line-height: 1.45;
}

.mc-side-card > p {
    margin: 8px 0 19px;
    color: #8D7C6D;
    font-size: 11px;
    line-height: 1.7;
}

.mc-side-divider {
    height: 1px;
    margin: 17px 0;
    background: #EADFD2;
}

.mc-step {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-bottom: 16px;
}

.mc-step:last-child {
    margin-bottom: 0;
}

.mc-step-number {
    display: grid;
    place-items: center;
    width: 27px;
    height: 27px;
    flex-shrink: 0;
    border: 1px solid #E3D2BF;
    border-radius: 9px;
    background: #FFFEFC;
    color: #815C3D;
    font-size: 10px;
    font-weight: 700;
}

.mc-step strong {
    display: block;
    margin: 1px 0 4px;
    color: #574232;
    font-size: 11px;
}

.mc-step small {
    display: block;
    color: #9B8B7E;
    font-size: 10px;
    line-height: 1.55;
}

.mc-side-bottom {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 12px;
    border-radius: 10px;
    background: #EFE5D8;
    color: #79583D;
}

.mc-side-bottom p {
    margin: 0;
    font-size: 10px;
    line-height: 1.6;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .mc-layout {
        grid-template-columns: 1fr;
    }

    .mc-side-card {
        display: grid;
        grid-template-columns: 48px 1fr;
        column-gap: 13px;
    }

    .mc-side-top {
        grid-row: span 2;
    }

    .mc-side-card > p {
        margin-top: 3px;
    }

    .mc-side-divider,
    .mc-steps,
    .mc-side-bottom {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .member-create-page {
        padding: 7px 2px 25px;
    }

    .mc-card-heading {
        padding: 18px;
    }

    .mc-form-body {
        padding: 19px 17px;
    }

    .mc-required-info {
        font-size: 9px;
    }

    .mc-date-field {
        max-width: 100%;
    }

    .mc-actions {
        flex-direction: column-reverse;
    }

    .mc-btn {
        width: 100%;
    }

    .mc-side-card {
        padding: 17px;
    }
}
</style>

<div class="member-create-page">

    {{-- MAIN CONTENT --}}
    <div class="mc-layout">

        {{-- FORM CARD --}}
        <section class="mc-form-card">

            <div class="mc-card-heading">

                <div class="mc-heading-left">

                    <div class="mc-heading-icon">
                        <svg width="21" height="21" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M19 8v6M22 11h-6"/>
                        </svg>
                    </div>

                    <div>
                        <h2>Data Calon Member</h2>
                        <p>Lengkapi informasi pelanggan di bawah ini.</p>
                    </div>

                </div>

                <div class="mc-required-info">
                    <span>*</span> Wajib diisi
                </div>

            </div>

            <div class="mc-form-body">

                <div class="mc-section-label">
                    Informasi Pribadi
                </div>

                <form method="POST" action="{{ route('staff.customers.store') }}">

                    @csrf

                    {{-- NAMA --}}
                    <div class="mc-field">

                        <label for="nama">
                            Nama Lengkap <span>*</span>
                        </label>

                        <div class="mc-input-wrap">

                            <span class="mc-input-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                </svg>
                            </span>

                            <input
                                id="nama"
                                type="text"
                                name="nama"
                                value="{{ old('nama') }}"
                                class="mc-input @error('nama') is-invalid @enderror"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                required
                            >

                        </div>

                        @error('nama')
                            <div class="mc-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- EMAIL --}}
                    <div class="mc-field">

                        <label for="email">
                            Alamat Email <span>*</span>
                        </label>

                        <div class="mc-input-wrap">

                            <span class="mc-input-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                </svg>
                            </span>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="mc-input @error('email') is-invalid @enderror"
                                placeholder="nama@email.com"
                                autocomplete="email"
                                required
                            >

                        </div>

                        @error('email')
                            <div class="mc-error">{{ $message }}</div>
                        @enderror

                        <div class="mc-help">
                            <svg width="13" height="13" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 11v5M12 8h.01"/>
                            </svg>

                            Email digunakan sebagai username login Customer
                            dan tujuan pengiriman kode OTP. Pastikan email
                            pelanggan masih aktif dan dapat diakses.
                        </div>

                    </div>

                    {{-- TANGGAL LAHIR --}}
                    <div class="mc-field mc-date-field">

                        <label for="tanggal_lahir">
                            Tanggal Lahir
                        </label>

                        <div class="mc-input-wrap">

                            <span class="mc-input-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path d="M16 3v4M8 3v4M3 10h18"/>
                                </svg>
                            </span>

                            <input
                                id="tanggal_lahir"
                                type="date"
                                name="tanggal_lahir"
                                value="{{ old('tanggal_lahir') }}"
                                class="mc-input @error('tanggal_lahir') is-invalid @enderror"
                            >

                        </div>

                        @error('tanggal_lahir')
                            <div class="mc-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- EMAIL INFORMATION --}}
                    <div class="mc-email-note">

                        <div class="mc-email-note-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>

                        <div>
                            <strong>Verifikasi Member</strong>
                            <p>
                                Setelah data disimpan, kode OTP akan dikirim
                                ke email pelanggan untuk menyelesaikan proses
                                verifikasi pendaftaran.
                            </p>
                        </div>

                    </div>

                    {{-- ACTION --}}
                    <div class="mc-actions">

                        <a href="{{ route('staff.customers') }}"
                            class="mc-btn mc-btn-cancel">
                            Batal
                        </a>

                        <button type="submit" class="mc-btn mc-btn-submit">

                            <svg width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>

                            Simpan Member
                        </button>

                    </div>

                </form>

            </div>

        </section>

        {{-- SIDE INFORMATION --}}
        <aside class="mc-side-card">

            <div class="mc-side-top">
                <svg width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.6"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                    <circle cx="12" cy="12" r="5"/>
                </svg>
            </div>

            <h3>Mulai Keanggotaan Member</h3>

            <p>
                Pastikan setiap informasi pelanggan diisi dengan benar
                agar proses pendaftaran berjalan lancar.
            </p>

            <div class="mc-side-divider"></div>

            <div class="mc-steps">

                <div class="mc-step">
                    <div class="mc-step-number">01</div>
                    <div>
                        <strong>Lengkapi Data</strong>
                        <small>Masukkan nama, email, dan tanggal lahir pelanggan.</small>
                    </div>
                </div>

                <div class="mc-step">
                    <div class="mc-step-number">02</div>
                    <div>
                        <strong>Verifikasi Email</strong>
                        <small>Pelanggan menerima kode OTP melalui email.</small>
                    </div>
                </div>

                <div class="mc-step">
                    <div class="mc-step-number">03</div>
                    <div>
                        <strong>Aktivasi Member</strong>
                        <small>Setelah OTP benar, akun member berhasil dibuat.</small>
                    </div>
                </div>

            </div>

            <div class="mc-side-divider"></div>

            <div class="mc-side-bottom">
                <svg width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 11v5M12 8h.01"/>
                </svg>

                <p>
                    Gunakan alamat email milik pelanggan sendiri
                    agar kode verifikasi dapat diterima dengan baik.
                </p>
            </div>

        </aside>

    </div>

</div>

@endsection
