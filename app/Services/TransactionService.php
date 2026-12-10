<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use App\Notifications\CustomerNotification;

class TransactionService
{
    public function __construct(protected PointService $pointService) {}

    /**
     * Membuat transaksi manual untuk customer.
     */
    public function createManualTransaction(Customer $customer, array $data): Transaction
    {
        if ($customer->status_member !== 'aktif') {
            throw new RuntimeException('Customer tidak aktif.');
        }

        $total = (int) ($data['total_belanja'] ?? 0);

        if ($total <= 0) {
            throw new RuntimeException('Total belanja harus lebih dari 0.');
        }

        return DB::transaction(function () use ($customer, $data, $total) {
            $lockedCustomer = Customer::whereKey($customer->id_customer)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCustomer->status_member !== 'aktif') {
                throw new RuntimeException('Customer tidak aktif.');
            }

            $point = $this->pointService->calculatePoint($total);

            // Simpan transaksi manual.
            $transaction = Transaction::create([
                'id_customer' => $lockedCustomer->id_customer,
                'kode_transaksi' => $data['kode_transaksi'],
                'tanggal_transaksi' => now(),
                'total_belanja' => $total,
                'point_didapat' => $point,
                'status' => 'selesai',
            ]);

            // Tambahkan saldo poin customer.
            $lockedCustomer->saldo_point += $point;
            $lockedCustomer->save();

            // Simpan riwayat dan kirim notifikasi jika poin bertambah.
            if ($point > 0) {
                \App\Models\PointHistory::create([
                    'id_customer' => $lockedCustomer->id_customer,
                    'point' => $point,
                    'type' => 'tambah',
                    'keterangan' => 'Transaksi ' . $transaction->kode_transaksi,
                ]);

                $lockedCustomer->user?->notify(
                    new CustomerNotification(
                        'Poin Berhasil Ditambahkan',
                        'Kamu mendapatkan ' . $point . ' poin dari transaksi ' . $transaction->kode_transaksi . '.',
                        'poin_masuk',
                        [
                            'kode_transaksi' => $transaction->kode_transaksi,
                            'point' => $point,
                        ]
                    )
                );
            }

            $transaction->duplicate = false;

            return $transaction;
        });
    }
}
