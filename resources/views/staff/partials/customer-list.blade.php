@forelse($customers as $customer)

<tr>

    {{-- MEMBER --}}
    <td>

        <div class="staff-member-name">
            {{ $customer->nama }}
        </div>

        <div class="staff-member-code">
            {{ $customer->member_code }}
        </div>

    </td>


  {{-- EMAIL --}}
<td>
    {{ $customer->email }}
</td>


    {{-- POINT --}}
    <td class="staff-member-point">
        {{ number_format($customer->saldo_point) }}
    </td>


    {{-- STATUS --}}
    <td>

        @if($customer->status_member === 'aktif')

        <span class="staff-member-status active">
            Aktif
        </span>

        @else

        <span class="staff-member-status inactive">
            {{ $customer->status_member }}
        </span>

        @endif

    </td>



</tr>

@empty

<tr>

    <td
    colspan="{{ request('mode') === 'transaction' ? 5 : 4 }}"
    class="staff-member-empty"
>

        @if(request('search'))

        Member dengan pencarian
        "<strong>{{ request('search') }}</strong>"
        tidak ditemukan.

        @else

        Belum ada member.

        @endif

    </td>

</tr>

@endforelse