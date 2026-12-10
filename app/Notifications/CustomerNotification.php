<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CustomerNotification extends Notification
{
    use Queueable;

    protected string $judul;
    protected string $pesan;
    protected string $jenis;
    protected array $dataTambahan;

    public function __construct(
        string $judul,
        string $pesan,
        string $jenis,
        array $dataTambahan = []
    ) {
        $this->judul = $judul;
        $this->pesan = $pesan;
        $this->jenis = $jenis;
        $this->dataTambahan = $dataTambahan;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'jenis' => $this->jenis,
            'data' => $this->dataTambahan,
        ];
    }
}