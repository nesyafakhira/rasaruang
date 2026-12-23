<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Preparing = 'preparing';
    case Ready = 'ready';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /** Transisi yang diizinkan (state machine sederhana). */
    public function next(): array
    {
        return match ($this) {
            self::Pending => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::Preparing, self::Cancelled],
            self::Preparing => [self::Ready, self::Cancelled],
            self::Ready => [self::Completed, self::Cancelled],
            default => [],
        };
    }

    public function canTransitionTo(self $to): bool
    {
        return in_array($to, $this->next(), true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu konfirmasi',
            self::Confirmed => 'Dikonfirmasi',
            self::Preparing => 'Sedang disiapkan',
            self::Ready => 'Siap diambil',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'text-bg-warning',
            self::Confirmed => 'text-bg-info',
            self::Preparing => 'text-bg-primary',
            self::Ready => 'text-bg-success',
            self::Completed => 'text-bg-secondary',
            self::Cancelled => 'text-bg-danger',
        };
    }

    /** Status yang sudah memotong stok. */
    public function holdsStock(): bool
    {
        return in_array($this, [self::Confirmed, self::Preparing, self::Ready, self::Completed], true);
    }
}
