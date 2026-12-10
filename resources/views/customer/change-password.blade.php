
@extends('layouts.customer')

@section('title', 'Ubah Password - SAÉ CAFE ROJEL')
@section('mobile_title', 'Ubah Password')

@section('content')

<style>
    .forgot-password-card {
        width: calc(100% - 32px);
        max-width: 520px;
        margin: 35px auto;
        padding: 26px;
        background: #fffdf9;
        border: 1px solid #e9ded1;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(75, 45, 28, .06);
        box-sizing: border-box;
    }

    .forgot-password-title {
        margin: 0;
        color: #4b2d1c;
        font-size: 24px;
        font-weight: 700;
    }

    .forgot-password-subtitle {
        margin-top: 7px;
        color: #8b796b;
        font-size: 12px;
        line-height: 1.7;
    }

    .forgot-password-form {
        display: grid;
        gap: 16px;
        margin-top: 24px;
    }

    .forgot-password-field {
        display: block;
        color: #4b2d1c;
        font-size: 12px;
        font-weight: 700;
    }

    .forgot-password-input-wrap {
        position: relative;
        margin-top: 7px;
    }

    .forgot-password-input {
        display: block;
        width: 100%;
        height: 47px;
        padding: 0 14px;
        border: 1px solid #e9ded1;
        border-radius: 10px;
        background: #fff;
        color: #33251d;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
        transition: border-color .2s, box-shadow .2s;
    }

    .forgot-password-input:focus {
        border-color: #70462f;
        box-shadow: 0 0 0 3px rgba(84, 44, 24, .08);
    }

    .forgot-password-input::placeholder {
        color: #b2a59a;
    }

    .forgot-password-input.has-toggle {
        padding-right: 48px;
    }

    .forgot-password-toggle {
        position: absolute;
        top: 50%;
        right: 7px;
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        transform: translateY(-50%);
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #89776a;
        cursor: pointer;
        font-size: 17px;
    }

    .forgot-password-toggle:hover {
        background: #f8f1e9;
        color: #4b2d1c;
    }

    .forgot-password-error {
        margin-top: 7px;
        color: #b84444;
        font-size: 11px;
        font-weight: 400;
    }

    .forgot-password-alert {
        margin-top: 16px;
        padding: 12px;
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.6;
    }

    .forgot-password-alert.error {
        border: 1px solid #f0c8c5;
        background: #fff0ef;
        color: #b84444;
    }

    .forgot-password-alert.success {
        border: 1px solid #d7ecd9;
        background: #eef9ef;
        color: #2d7c49;
    }

    .forgot-password-info {
        padding: 13px 14px;
        border-radius: 10px;
        background: #f8f4ef;
        color: #827468;
        font-size: 11px;
        line-height: 1.7;
    }

    .forgot-password-actions {
        display: flex;
        gap: 10px;
        margin-top: 5px;
    }

    .forgot-password-button {
        flex: 1;
        min-height: 45px;
        padding: 11px 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        box-sizing: border-box;
        transition: background .2s, border-color .2s;
    }

    .forgot-password-cancel {
        border: 1px solid #e9ded1;
        background: #fff;
        color: #6e6258;
    }

    .forgot-password-cancel:hover {
        background: #f8f4ef;
    }

    .forgot-password-submit {
        border: 0;
        background: #4b2d1c;
        color: #fff;
    }

    .forgot-password-submit:hover {
        background: #362014;
    }

    @media (max-width: 600px) {
        .forgot-password-card {
            margin: 22px auto;
            padding: 22px 18px;
            border-radius: 15px;
        }

        .forgot-password-title {
            font-size: 22px;
        }

        .forgot-password-actions {
            flex-direction: column-reverse;
        }

        .forgot-password-button {
            width: 100%;
        }
    }

/* KHUSUS HALAMAN LUPA PASSWORD */
body.forgot-password-mode {
    min-height: 100vh;
    background: #F7F2EA;
}

body.forgot-password-mode .cc-header,
body.forgot-password-mode .cc-overlay,
body.forgot-password-mode .cc-drawer,
body.forgot-password-mode .customer-logout-overlay {
    display: none !important;
}

body.forgot-password-mode .cc-main {
    width: 100%;
    max-width: none;
    min-height: 100vh;
    margin: 0;
    padding: 0;
}


/* =====================================================
   BACKGROUND HALAMAN LUPA PASSWORD
===================================================== */

.forgot-password-page {
    position: relative;
    isolation: isolate;
    min-height: 100vh;
    width: 100%;
    overflow: hidden;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    padding: 35px 20px 24px;

    background:
        radial-gradient(
            circle at 8% 15%,
            rgba(217, 166, 90, .17),
            transparent 25%
        ),
        radial-gradient(
            circle at 92% 85%,
            rgba(75, 45, 28, .10),
            transparent 28%
        ),
        #F7F2EA;
}

/* Dekorasi lingkaran */
.forgot-password-page::before {
    content: "";
    position: absolute;
    z-index: -1;

    width: 340px;
    height: 340px;

    top: -160px;
    right: -100px;

    border: 1px solid rgba(139, 105, 75, .18);
    border-radius: 50%;
}

.forgot-password-page::after {
    content: "";
    position: absolute;
    z-index: -1;

    width: 260px;
    height: 260px;

    bottom: -130px;
    left: -90px;

    border: 1px solid rgba(139, 105, 75, .18);
    border-radius: 50%;
}

/* BRAND */
.forgot-password-brand {
    display: flex;
    align-items: center;
    gap: 11px;

    margin-bottom: 22px;

    position: relative;
    z-index: 1;
}

.forgot-password-brand img {
    width: 43px;
    height: 43px;

    object-fit: contain;
    border-radius: 50%;
    background: #FFFFFF;
}

.forgot-password-brand-name {
    color: #4B2D1C;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .02em;
}

.forgot-password-brand-subtitle {
    margin-top: 3px;
    color: #968476;
    font-size: 9px;
    letter-spacing: .12em;
}

/* CARD */
.forgot-password-card {
    position: relative;
    z-index: 1;

    margin: 0 auto;

    background: #FFFDF9;

    border: 1px solid #E9DED1;
    box-shadow: 0 18px 55px rgba(75, 45, 28, .09);
}

/* FOOTER */
.forgot-password-footer {
    margin: 20px 0 0;

    color: #9A8779;
    font-size: 10px;
    text-align: center;
    letter-spacing: .04em;
}

@media (max-width: 600px) {
    .forgot-password-page {
        padding: 25px 14px 20px;
    }

    .forgot-password-brand {
        margin-bottom: 17px;
    }

    .forgot-password-footer {
        margin-top: 16px;
    }
}


    
</style>



<div class="forgot-password-page">

  <div class="forgot-password-card">

    <h1 class="forgot-password-title">
        Ubah Password
    </h1>

    <p class="forgot-password-subtitle">
        Masukkan email yang terdaftar dan password baru.
        Kami akan mengirim kode OTP ke email untuk memverifikasi
        perubahan password kamu.
    </p>

  

    @if (session('success'))
        <div class="forgot-password-alert success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('password.forgot.send') }}"
        class="forgot-password-form"
    >
        @csrf

        {{-- EMAIL --}}
        <div>
            <label for="reset_email" class="forgot-password-field">
                Email Terdaftar
            </label>

            <div class="forgot-password-input-wrap">
                <input
                    id="reset_email"
                    name="email"
                    type="email"
                    class="forgot-password-input"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email terdaftar"
                    autocomplete="email"
                    maxlength="255"
                    required
                >
            </div>

            @error('email')
                <div class="forgot-password-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- PASSWORD BARU --}}
        <div>
            <label for="reset_password" class="forgot-password-field">
                Password Baru
            </label>

            <div class="forgot-password-input-wrap">
                <input
                    id="reset_password"
                    name="password"
                    type="password"
                    class="forgot-password-input has-toggle"
                    placeholder="Masukkan password baru"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

               <button
    type="button"
    class="forgot-password-toggle"
    onclick="toggleResetPassword('reset_password', this)"
    aria-label="Tampilkan password"
>
    <svg viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
</button>
            </div>

            @error('password')
                <div class="forgot-password-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- KONFIRMASI PASSWORD --}}
        <div>
            <label
                for="reset_password_confirmation"
                class="forgot-password-field"
            >
                Konfirmasi Password Baru
            </label>

            <div class="forgot-password-input-wrap">
                <input
                    id="reset_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="forgot-password-input has-toggle"
                    placeholder="Masukkan kembali password baru"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

              <button
    type="button"
    class="forgot-password-toggle"
    onclick="toggleResetPassword('reset_password_confirmation', this)"
    aria-label="Tampilkan password"
>
    <svg viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
</button>
            </div>

            @error('password_confirmation')
                <div class="forgot-password-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="forgot-password-info">
            Password baru minimal <strong>8 karakter</strong>.
            Pastikan password dan konfirmasinya sama.
            Password lama tetap berlaku sampai kode OTP berhasil diverifikasi.
        </div>

        <div class="forgot-password-actions">
            <a
                href="{{ route('login') }}"
                class="forgot-password-button forgot-password-cancel"
            >
                Batal
            </a>

            <button
                type="submit"
                class="forgot-password-button forgot-password-submit"
            >
                Kirim Kode OTP
            </button>
        </div>
    </form>
</div>

<script>

function toggleResetPassword(inputId, button) {

    const input = document.getElementById(inputId);

    if (!input) {
        return;
    }

    const eyeOpen = `
        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">
            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
    `;

    const eyeClosed = `
        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">
            <path d="M3 3l18 18"/>
            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-4.1 4.8"/>
            <path d="M6.6 6.6C3.7 8.4 2 12 2 12s3.6 7 10 7c1.3 0 2.5-.3 3.6-.8"/>
        </svg>
    `;

    const showPassword = input.type === 'password';

    input.type = showPassword ? 'text' : 'password';

    button.innerHTML = showPassword ? eyeClosed : eyeOpen;

    button.setAttribute(
        'aria-label',
        showPassword ? 'Sembunyikan password' : 'Tampilkan password'
    );

    button.setAttribute('aria-pressed', String(showPassword));
}
</script>

@endsection
