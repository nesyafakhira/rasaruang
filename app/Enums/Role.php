<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'administrator';
    case Manager = 'manager';
    case Cashier = 'cashier';
    case Kitchen = 'kitchen_staff';
    case Customer = 'customer';

    /** Halaman tujuan setelah login. */
    public function home(): string
    {
        return match ($this) {
            self::Admin => '/admin',
            self::Manager => '/manager',
            self::Cashier => '/cashier',
            self::Kitchen => '/kitchen',
            self::Customer => '/',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Manager => 'Manager',
            self::Cashier => 'Kasir',
            self::Kitchen => 'Kitchen Staff',
            self::Customer => 'Customer',
        };
    }

    /** Status tujuan yang boleh diubah oleh role ini lewat OrderService::transition. */
    public function allowedTargets(): array
    {
        return match ($this) {
            self::Cashier => [OrderStatus::Confirmed, OrderStatus::Completed, OrderStatus::Cancelled],
            self::Kitchen => [OrderStatus::Preparing, OrderStatus::Ready],
            self::Manager => [OrderStatus::Cancelled], // koreksi, wajib alasan
            self::Customer => [OrderStatus::Cancelled], // hanya saat Pending & milik sendiri
            default => [],
        };
    }
}
