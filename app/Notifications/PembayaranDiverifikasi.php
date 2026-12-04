<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PembayaranDiverifikasi extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    // app/Notifications/PembayaranDiverifikasi.php
    public function __construct(public \App\Models\Pembayaran $pembayaran) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        $periode = $this->pembayaran->tagihan->periode->translatedFormat('F Y');
        $mail = (new \Illuminate\Notifications\Messages\MailMessage)->subject("Pembayaran {$periode}");

        return $this->pembayaran->status === 'diterima'
            ? $mail->line("Pembayaran kos periode {$periode} sudah diterima. Terima kasih.")
            : $mail->line("Pembayaran periode {$periode} ditolak.")
            ->line("Alasan: {$this->pembayaran->catatan}")
            ->action('Upload ulang bukti', route('tagihan.show', $this->pembayaran->tagihan));
    }
}
