@forelse($transactions as $transaction)

<tr>

    <td class="staff-transaction-code">
        {{ $transaction->kode_transaksi }}
    </td>

   <td>
    <div class="font-semibold text-gray-800">
        {{ $transaction->customer?->nama ?? '-' }}
    </div>

    <div class="mt-1 text-xs font-normal text-gray-400">
        {{ $transaction->customer?->member_code ?? '-' }}
    </div>
</td>

    <td>
        Rp {{ number_format(
                $transaction->total_belanja,
                0,
                ',',
                '.'
            ) }}
    </td>

    <td class="staff-transaction-point">
        +{{ number_format($transaction->point_didapat) }}
    </td>
    
<td>
    <span class="staff-transaction-status-badge">
        {{ ucfirst($transaction->status ?? '-') }}
    </span>
</td>

    <td>
        {{ $transaction->tanggal_transaksi?->format('d M Y H:i') ?? '-' }}
    </td>

</tr>

@empty

<tr>
    <td colspan="6" class="staff-transaction-empty">

        @if(request('search'))

            Transaksi dengan pencarian
            "<strong>{{ request('search') }}</strong>"
            tidak ditemukan hari ini.

        @else

            Belum ada transaksi member hari ini.

        @endif

    </td>
</tr>

@endforelse
