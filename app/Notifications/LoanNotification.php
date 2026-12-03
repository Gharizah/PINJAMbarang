<?php

namespace App\Notifications;

use App\Models\Loan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Notifikasi peminjaman (channel 'database').
 * Dikirim synchronous via notifyNow() di dalam DB::transaction agar ikut rollback.
 */
class LoanNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Loan $loan,
        public string $event,
        public string $message,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title(),
            'message' => $this->message,
            'event' => $this->event,
            'loan_id' => $this->loan->id,
            'loan_code' => $this->loan->loan_code,
            'item_id' => $this->loan->item_id,
            'status' => $this->loan->status,
            'actor_id' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }

    private function title(): string
    {
        return match ($this->event) {
            'loan.approved' => 'Peminjaman disetujui',
            'loan.returned' => 'Pengembalian diproses',
            default => 'Peminjaman',
        };
    }
}
