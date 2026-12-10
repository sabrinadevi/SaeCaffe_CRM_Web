
@extends('layouts.customer')

@section('title', 'Notifikasi - SAÉ CAFE ROJEL')

@section('content')
<style>
    .notification-page {
        max-width: 900px;
        margin: 0 auto;
    }

    .notification-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .notification-heading h1 {
        margin: 0;
        color: #4B2D1C;
        font-size: 25px;
        font-weight: 700;
    }

    .notification-heading p {
        margin: 6px 0 0;
        color: #8B796B;
        font-size: 13px;
    }

    .notification-read-all {
        border: 0;
        border-radius: 9px;
        padding: 10px 15px;
        background: #4B2D1C;
        color: white;
        font-size: 12px;
        cursor: pointer;
    }

    .notification-read-all:hover {
        background: #6B432A;
    }

    .notification-list {
        display: grid;
        gap: 12px;
    }

   .notification-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 18px;
    border: 1px solid #E8DDD0;
    border-radius: 14px;
    background: #FFFDF9;
    text-decoration: none;
    color: inherit;
    cursor: pointer;
    transition: .2s ease;
}

.notification-item:hover {
    border-color: #B99565;
    transform: translateY(-2px);
}

    .notification-item.unread {
        background: #FAF0DF;
        border-color: #D9A65A;
    }

    .notification-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #F0E2D1;
        color: #4B2D1C;
        font-size: 19px;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-content h3 {
        margin: 0 0 5px;
        color: #4B2D1C;
        font-size: 14px;
    }

    .notification-content p {
        margin: 0;
        color: #6F6258;
        font-size: 12px;
        line-height: 1.6;
    }

    .notification-date {
        display: block;
        margin-top: 8px;
        color: #9A8879;
        font-size: 10px;
    }



    .notification-empty {
        padding: 45px 20px;
        border: 1px dashed #D9C9B8;
        border-radius: 14px;
        background: #FFFDF9;
        text-align: center;
        color: #8B796B;
    }

    .notification-empty span {
        display: block;
        margin-bottom: 10px;
        font-size: 35px;
    }

    .notification-pagination {
        margin-top: 20px;
    }

    @media (max-width: 520px) {
        .notification-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .notification-heading h1 {
            font-size: 21px;
        }

        .notification-item {
            padding: 14px;
            gap: 10px;
        }

        .notification-icon {
            width: 36px;
            height: 36px;
        }

    }
</style>

<div class="notification-page">

    <div class="notification-heading">
        <div>
            <h1>Notifikasi</h1>
            <p>
                Kamu memiliki {{ $unreadCount }} notifikasi yang belum dibaca.
            </p>
        </div>

        @if($unreadCount > 0)
            <form method="POST" action="{{ route('customer.notifications.read-all') }}">
                @csrf
                <button type="submit" class="notification-read-all">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="notification-list">
        @forelse($notifications as $notification)
           <a href="{{ route('customer.notifications.open', $notification->id) }}"
   class="notification-item {{ is_null($notification->read_at) ? 'unread' : '' }}">

                <div class="notification-icon">
                    @switch($notification->data['jenis'] ?? '')
                        @case('poin_masuk')
                            ★
                            @break
                        @case('redeem_berhasil')
                            ✓
                            @break
                        @case('redeem_dibatalkan')
                        @case('redeem_gagal')
                            !
                            @break
                        @default
                            ♡
                    @endswitch
                </div>

                <div class="notification-content">
                    <h3>{{ $notification->data['judul'] ?? 'Notifikasi SAÉ Cafe' }}</h3>

                    <p>{{ $notification->data['pesan'] ?? '' }}</p>

                    <span class="notification-date">
                        {{ $notification->created_at->format('d M Y, H:i') }}
                    </span>

                  
                </div>

              </a>
        @empty
            <div class="notification-empty">
                <span>♧</span>
                <strong>Belum Ada Notifikasi</strong>
                <p>Notifikasi poin dan reward akan muncul di sini.</p>
            </div>
        @endforelse
    </div>

    <div class="notification-pagination">
        {{ $notifications->links() }}
    </div>

</div>
@endsection
