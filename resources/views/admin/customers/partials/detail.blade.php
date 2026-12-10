
<div class="customer-detail-card"
    data-customer-id="{{ $customer->id_customer }}"
    data-status-url="{{ route('admin.customers.status', $customer->id_customer) }}"
    data-delete-url="{{ route('admin.customers.destroy', $customer->id_customer) }}">

    {{-- HEADER --}}
    <div class="customer-detail-header">

        <div class="customer-detail-profile">

            <div class="customer-detail-avatar">
                {{ strtoupper(substr($customer->nama, 0, 1)) }}
            </div>

            <div class="customer-detail-identity">
                <h3>{{ $customer->nama }}</h3>

                <p>
                    {{ $customer->member_code }} · Member Saé Cafe
                </p>
            </div>

        </div>

        <button type="button"
            class="customer-detail-close"
            id="close-customer-detail"
            aria-label="Tutup detail">
            &times;
        </button>

    </div>


    {{-- INFORMASI PRIBADI --}}
    <div class="customer-detail-section">

        <h4>Informasi Pribadi</h4>

        <div class="customer-detail-table">

            <div class="customer-detail-item">
                <span>Nama</span>
                <strong>{{ $customer->nama }}</strong>
            </div>

            <div class="customer-detail-item">
                <span>Email</span>
                <strong>{{ $customer->email ?: '-' }}</strong>
            </div>

            <div class="customer-detail-item">
                <span>Tanggal Lahir</span>
                <strong>
                    {{ $customer->tanggal_lahir
                        ? $customer->tanggal_lahir->translatedFormat('d F Y')
                        : '-' }}
                </strong>
            </div>

            <div class="customer-detail-item">
                <span>Tanggal Daftar</span>
                <strong>
                    {{ $customer->tanggal_daftar
                        ? $customer->tanggal_daftar->translatedFormat('d F Y')
                        : '-' }}
                </strong>
            </div>

        </div>

    </div>


    {{-- INFORMASI MEMBER --}}
    <div class="customer-detail-section">

        <h4>Informasi Member</h4>

        <div class="customer-detail-table">

            <div class="customer-detail-item">
                <span>Saldo Poin</span>
                <strong>
                    {{ number_format($customer->saldo_point) }} Poin
                </strong>
            </div>

            <div class="customer-detail-item customer-detail-status-item">

                <span>Status Member</span>

                <div class="customer-detail-status-control">

                    <select
                        id="customer-status-select"
                        class="customer-status-select"
                        data-original-status="{{ $customer->status_member }}">

                        <option value="aktif"
                            {{ $customer->status_member === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            {{ $customer->status_member === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                    <span
                        class="customer-status-indicator {{ $customer->status_member === 'aktif' ? 'active' : 'inactive' }}">
                        {{ ucfirst($customer->status_member) }}
                    </span>

                </div>

            </div>

        </div>

        {{-- TOMBOL SIMPAN --}}
        <div class="customer-detail-save-wrapper"
            id="customer-save-wrapper"
            hidden>

            <button type="button"
                id="save-customer-status"
                class="customer-save-status-btn">

                Simpan Perubahan

            </button>

        </div>

    </div>


    {{-- FOOTER --}}
    <div class="customer-detail-footer">

        <button type="button"
            id="delete-customer-btn"
            class="customer-delete-btn">

            <span aria-hidden="true">🗑</span>
            Delete Customer

        </button>

    </div>

</div>
