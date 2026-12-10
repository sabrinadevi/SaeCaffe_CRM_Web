<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redemption;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function transactions(Request $request)
    {
       $transactions = Transaction::with('customer')
    ->when($request->status, fn ($q, $status) => $q->where('status', $status))
    ->latest('tanggal_transaksi')
    ->paginate(15)
    ->withQueryString();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function redemptions(Request $request)
{
    $search = trim((string) $request->input('search', ''));

    $query = Redemption::query()
        ->with(['customer', 'reward']);

    if ($search !== '') {
        $query->where(function ($q) use ($search) {

            $q->where(
                'redemption_code',
                'like',
                '%' . $search . '%'
            );

           $q->orWhereHas('customer', function ($customerQuery) use ($search) {
    $customerQuery
        ->where('nama', 'like', '%' . $search . '%')
        ->orWhere('member_code', 'like', '%' . $search . '%')
        ->orWhere('email', 'like', '%' . $search . '%');
});

            $q->orWhereHas('reward', function ($rewardQuery) use ($search) {
                $rewardQuery->where(
                    'reward_name',
                    'like',
                    '%' . $search . '%'
                );
            });
        });
    }


        /*
    |--------------------------------------------------------------------------
    | FILTER WAKTU REDEMPTION
    |--------------------------------------------------------------------------
    */

    $filterPeriod = $request->input('filter_period', 'semua');

    if ($filterPeriod === 'harian') {

        $filterDate = $request->input('filter_date');

        $date = \DateTime::createFromFormat(
            '!Y-m-d',
            (string) $filterDate
        );

        if (
            $date &&
            $date->format('Y-m-d') === $filterDate
        ) {
            $query->whereDate('created_at', $filterDate);
        }

    } elseif ($filterPeriod === 'bulanan') {

        $filterMonth = $request->input('filter_month');

        if (
            is_string($filterMonth) &&
            preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $filterMonth)
        ) {
            [$year, $month] = explode('-', $filterMonth);

            $query
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month);
        }

    } elseif ($filterPeriod === 'tahunan') {

        $filterYear = $request->input('filter_year');

        if (
            is_string($filterYear) &&
            preg_match('/^\d{4}$/', $filterYear)
        ) {
            $query->whereYear('created_at', $filterYear);
        }
    }
    
    $redemptions = $query
        ->latest('created_at')
        ->paginate(10)
        ->withQueryString();

    if ($request->ajax()) {
        return view(
            'admin.redemptions.partials.results',
            compact('redemptions')
        )->render();
    }

    return view(
        'admin.redemptions.index',
        compact('redemptions')
    );
}
}