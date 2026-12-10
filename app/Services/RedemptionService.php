<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\PointHistory;
use App\Models\Redemption;
use App\Models\Reward;
use App\Notifications\CustomerNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class RedemptionService
{
    public function createPending(Customer $customer, Reward $reward): Redemption
    {
        return DB::transaction(function () use ($customer, $reward) {

            // Kunci customer dan reward agar tidak diproses bersamaan.
            $customer = Customer::whereKey($customer->id_customer)
                ->lockForUpdate()
                ->firstOrFail();

            $reward = Reward::whereKey($reward->id_reward)
                ->lockForUpdate()
                ->firstOrFail();

            if ($customer->status_member !== 'aktif') {
                throw new RuntimeException('Member tidak aktif.');
            }

            if ($reward->status !== 'tersedia' || $reward->stock < 1) {
                throw new RuntimeException('Reward tidak tersedia.');
            }

            // Hitung poin yang sudah dicadangkan oleh redemption pending.
            $pendingPoint = Redemption::where(
                'id_customer',
                $customer->id_customer
            )
                ->where('status', 'pending')
                ->sum('point_used');

            $availablePoint =
                (int) $customer->saldo_point - (int) $pendingPoint;

            if ($availablePoint < (int) $reward->point_required) {
                throw new RuntimeException(
                    'Point tidak mencukupi untuk redemption ini.'
                );
            }

            return Redemption::create([
                'id_customer' => $customer->id_customer,
                'id_reward' => $reward->id_reward,
                'redeem_date' => now(),
                'point_used' => $reward->point_required,
                'status' => 'pending',
                'redemption_code' => 'RED-' . strtoupper(Str::random(10)),
            ]);
        });
    }

    public function reconcilePending(Customer $customer): void
    {
        DB::transaction(function () use ($customer) {

            $customer = Customer::whereKey($customer->id_customer)
                ->lockForUpdate()
                ->firstOrFail();

            $pendingRedemptions = Redemption::where(
                'id_customer',
                $customer->id_customer
            )
                ->where('status', 'pending')
                ->orderBy('created_at')
                ->orderBy('id_redemption')
                ->lockForUpdate()
                ->get();

            $availablePoint = (int) $customer->saldo_point;

            foreach ($pendingRedemptions as $redemption) {

                $pointUsed = (int) $redemption->point_used;

                if ($pointUsed <= $availablePoint) {
                    $availablePoint -= $pointUsed;
                    continue;
                }

                // Ubah status hanya jika masih pending.
                $redemption->status = 'gagal';
                $redemption->save();

                $reward = Reward::find($redemption->id_reward);

                // Beri tahu customer bahwa redemption gagal.
                $customer->user?->notify(
                    new CustomerNotification(
                        'Penukaran Reward Gagal',
                        'Penukaran reward ' .
                            ($reward?->reward_name ?? '') .
                            ' gagal karena poin tidak mencukupi.',
                        'redeem_gagal',
                        [
                            'id_redemption' => $redemption->id_redemption,
                            'point_used' => $pointUsed,
                        ]
                    )
                );
            }
        });
    }

    public function expirePendingRedemptions(): int
{
    $cutoff = now()->subHours(24);

    $expiredRedemptions = Redemption::query()
        ->where('status', 'pending')
        ->where('created_at', '<=', $cutoff)
        ->orderBy('id_redemption')
        ->get(['id_redemption', 'id_customer']);

    $expiredCount = 0;

    foreach ($expiredRedemptions as $item) {
        $expired = DB::transaction(function () use ($item, $cutoff) {

            $customer = Customer::whereKey($item->id_customer)
                ->lockForUpdate()
                ->first();

            if (!$customer) {
                return false;
            }

            $redemption = Redemption::whereKey($item->id_redemption)
                ->lockForUpdate()
                ->first();

            if (
                !$redemption ||
                $redemption->status !== 'pending' ||
                !$redemption->created_at ||
                $redemption->created_at->gt($cutoff)
            ) {
                return false;
            }

            $redemption->status = 'gagal';
            $redemption->save();

            $reward = Reward::find($redemption->id_reward);

            $customer->user?->notify(
                new CustomerNotification(
                    'Penukaran Reward Kedaluwarsa',
                    'Penukaran reward ' .
                        ($reward?->reward_name ?? '') .
                        ' gagal karena melewati batas waktu 24 jam. ' .
                        'Poin Anda tidak dipotong dan dapat digunakan kembali.',
                    'redeem_gagal',
                    [
                        'id_redemption' => $redemption->id_redemption,
                        'point_used' => $redemption->point_used,
                    ]
                )
            );

            return true;
        });

        if ($expired) {
            $expiredCount++;
        }
    }

    return $expiredCount;
}

  public function confirm(string $code): Redemption
{
    // Kedaluwarsakan penukaran yang sudah melewati 24 jam.
    $this->expirePendingRedemptions();

    return DB::transaction(function () use ($code) {

            // Cari data awal untuk mengetahui pemilik redemption.
            $initialRedemption = Redemption::where(
                'redemption_code',
                $code
            )->firstOrFail();

            // Gunakan urutan penguncian customer -> redemption -> reward.
            $customer = Customer::whereKey(
                $initialRedemption->id_customer
            )
                ->lockForUpdate()
                ->firstOrFail();

            $redemption = Redemption::where(
                'redemption_code',
                $code
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $redemption->id_customer !== (int) $customer->id_customer) {
                throw new RuntimeException('Data redemption tidak valid.');
            }

            if ($redemption->status !== 'pending') {
                throw new RuntimeException(
                    'Redemption ini sudah diproses.'
                );
            }

            $reward = Reward::whereKey($redemption->id_reward)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan redemption diproses sesuai urutan.
            $nextPending = Redemption::query()
                ->where('id_customer', $customer->id_customer)
                ->where('status', 'pending')
                ->orderBy('created_at', 'asc')
                ->orderBy('id_redemption', 'asc')
                ->lockForUpdate()
                ->first();

            if (
                !$nextPending ||
                (int) $nextPending->id_redemption !==
                    (int) $redemption->id_redemption
            ) {
                throw new RuntimeException(
                    'Redemption belum dapat dikonfirmasi. ' .
                    'Selesaikan redemption sebelumnya terlebih dahulu.'
                );
            }

            // Validasi poin redemption dan konfigurasi reward.
            if (
                (int) $redemption->point_used <= 0 ||
                (int) $reward->point_required <= 0 ||
                (int) $redemption->point_used !==
                    (int) $reward->point_required
            ) {
                throw new RuntimeException(
                    'Data penukaran atau konfigurasi poin reward tidak valid.'
                );
            }

            if ($reward->status !== 'tersedia' || $reward->stock < 1) {
                throw new RuntimeException('Reward sudah tidak tersedia.');
            }

            if ((int) $customer->saldo_point < (int) $redemption->point_used) {
                throw new RuntimeException('Point customer tidak mencukupi.');
            }

            // Kurangi saldo poin.
            $customer->saldo_point -= $redemption->point_used;
            $customer->save();

            // Kurangi stok reward.
            $reward->stock -= 1;

            if ($reward->stock === 0) {
                $reward->status = 'tidak_tersedia';
            }

            $reward->save();

            // Ubah status redemption.
            $redemption->status = 'berhasil';
            $redemption->redeem_date = now();
            $redemption->save();

            // Simpan riwayat pengurangan poin.
            PointHistory::create([
                'id_customer' => $customer->id_customer,
                'point' => $redemption->point_used,
                'type' => 'kurang',
                'keterangan' => 'Redeem ' . $reward->reward_name,
            ]);

            // Kirim notifikasi keberhasilan kepada customer.
            $customer->user?->notify(
                new CustomerNotification(
                    'Penukaran Reward Berhasil',
                    'Penukaran reward ' . $reward->reward_name .
                        ' berhasil. Sebanyak ' .
                        $redemption->point_used . ' poin telah digunakan.',
                    'redeem_berhasil',
                    [
                        'id_redemption' => $redemption->id_redemption,
                        'reward_name' => $reward->reward_name,
                        'point_used' => $redemption->point_used,
                    ]
                )
            );

            return $redemption->fresh(['customer', 'reward']);
        });
    }

    public function cancel(string $code): Redemption
    {
        return DB::transaction(function () use ($code) {

            // Cari customer pemilik redemption.
            $initialRedemption = Redemption::where(
                'redemption_code',
                $code
            )->firstOrFail();

            // Kunci customer terlebih dahulu.
            $customer = Customer::whereKey(
                $initialRedemption->id_customer
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Kemudian kunci redemption.
            $redemption = Redemption::where(
                'redemption_code',
                $code
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $redemption->id_customer !== (int) $customer->id_customer) {
                throw new RuntimeException('Data redemption tidak valid.');
            }

            if ($redemption->status !== 'pending') {
                throw new RuntimeException(
                    'Redemption ini sudah diproses.'
                );
            }

            $redemption->status = 'gagal';
            $redemption->save();

            $reward = Reward::find($redemption->id_reward);

            // Beri tahu customer bahwa penukaran dibatalkan.
            $customer->user?->notify(
                new CustomerNotification(
                    'Penukaran Reward Dibatalkan',
                    'Penukaran reward ' .
                        ($reward?->reward_name ?? '') .
                        ' telah dibatalkan oleh Staff.',
                    'redeem_dibatalkan',
                    [
                        'id_redemption' => $redemption->id_redemption,
                        'point_used' => $redemption->point_used,
                    ]
                )
            );

            return $redemption->fresh([
                'customer',
                'reward',
            ]);
        });
    }
}
