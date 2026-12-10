<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class CustomerNotificationController extends Controller
{
    /**
     * Menampilkan daftar notifikasi milik customer yang login.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate(10);

        $unreadCount = $user->unreadNotifications()->count();

       return view('customer.notification', compact(
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(Request $request, string $id)
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return back()->with('success', 'Notifikasi telah dibaca.');
    }

    /**
     * Menandai semua notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead(Request $request)
    {
        $request->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi telah dibaca.');
    }


    public function open(Request $request, string $id)
{
    $notification = $request->user()
        ->notifications()
        ->where('id', $id)
        ->firstOrFail();

    // Otomatis tandai sudah dibaca
    $notification->markAsRead();

    $jenis = $notification->data['jenis'] ?? '';

    // Arahkan sesuai jenis notifikasi
 return match ($jenis) {
    'poin_masuk' => redirect()->route('customer.transaction'),

    'redeem_berhasil',
    'redeem_dibatalkan',
    'redeem_gagal' => redirect()->route('customer.reward', [
        'tab' => 'history'
    ]),

    default => redirect()->route('customer.notifications.index'),
};
}

public function check(Request $request)
{
    $user = $request->user();

    return response()->json([
        'unread_count' => $user->unreadNotifications()->count(),
    ]);
}
}
