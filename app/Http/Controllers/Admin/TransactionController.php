<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi dan live search.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

$filterPeriod = $request->input('filter_period', 'semua');
$filterDate = $request->input('filter_date');
$filterMonth = $request->input('filter_month');
$filterYear = $request->input('filter_year');

$query = Transaction::query()
    ->with('customer');

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */
        if ($search !== '') {
            $query->where(function ($q) use ($search) {

                /*
                 * Cari berdasarkan kode transaksi
                 */
                $q->where(
                    'kode_transaksi',
                    'like',
                    '%' . $search . '%'
                );

                /*
                 * Cari berdasarkan data customer
                 */
                $q->orWhereHas('customer', function ($customerQuery) use ($search) {

                    $customerQuery
                        ->where(
                            'nama',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'member_code',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'email',
                            'like',
                            '%' . $search . '%'
                        );

                });
            });
        }


        /*
|--------------------------------------------------------------------------
| FILTER WAKTU
|--------------------------------------------------------------------------
*/

if ($filterPeriod === 'harian' && $filterDate) {

    $date = \DateTime::createFromFormat('!Y-m-d', $filterDate);

    if ($date && $date->format('Y-m-d') === $filterDate) {
        $query->whereDate('tanggal_transaksi', $filterDate);
    }

} elseif ($filterPeriod === 'bulanan' && $filterMonth) {

    if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $filterMonth)) {

        [$year, $month] = explode('-', $filterMonth);

        $query
            ->whereYear('tanggal_transaksi', $year)
            ->whereMonth('tanggal_transaksi', $month);
    }

} elseif ($filterPeriod === 'tahunan' && $filterYear) {

    if (preg_match('/^\d{4}$/', $filterYear)) {
        $query->whereYear('tanggal_transaksi', $filterYear);
    }
}

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */
        $transactions = $query
            ->orderByDesc('tanggal_transaksi')
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | AJAX REQUEST
        |--------------------------------------------------------------------------
        |
        | Live search hanya mengembalikan HTML hasil transaksi.
        |
        */
        if ($request->ajax()) {
            return view(
                'admin.transactions.partials.results',
                compact('transactions')
            )->render();
        }

        /*
        |--------------------------------------------------------------------------
        | NORMAL REQUEST
        |--------------------------------------------------------------------------
        */
        return view(
            'admin.transactions.index',
            compact('transactions')
        );
    }
}