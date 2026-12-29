<?php

declare(strict_types=1);

if (!function_exists('e')) {
    /**
     * Escape HTML string safely.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('format_rupiah')) {
    /**
     * Format number into Indonesian Rupiah currency string.
     */
    function format_rupiah(float|int|null $amount): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (!function_exists('format_date_indonesia')) {
    /**
     * Format timestamp, date string, or row array (with fallback transaction_code)
     * into readable Indonesian date string.
     */
    function format_date_indonesia(string|array|null $dateOrRow, bool $withTime = true, ?string $code = null): string
    {
        static $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $raw = null;
        if (is_array($dateOrRow)) {
            $raw = $dateOrRow['transaction_date'] ?? $dateOrRow['created_at'] ?? $dateOrRow['date'] ?? $dateOrRow['stock_in_date'] ?? $dateOrRow['stock_out_date'] ?? null;
            $code = $code ?? ($dateOrRow['transaction_code'] ?? null);
        } else {
            $raw = $dateOrRow;
        }

        $timestamp = $raw ? strtotime((string) $raw) : false;
        if ($timestamp === false && $code && preg_match('/^[A-Z]{2}-(\d{14})-/', (string) $code, $m)) {
            $dt = \DateTime::createFromFormat('YmdHis', $m[1]);
            $timestamp = $dt ? $dt->getTimestamp() : false;
        }

        if ($timestamp === false) {
            return '-';
        }

        $day = (int) date('j', $timestamp);
        $month = $monthNames[(int) date('n', $timestamp)] ?? '';
        $year = date('Y', $timestamp);

        if ($withTime) {
            return "{$day} {$month} {$year}, " . date('H:i', $timestamp);
        }

        return "{$day} {$month} {$year}";
    }
}

if (!function_exists('format_relative_date')) {
    /**
     * Format updated_at / created_at with "Hari ini", "Kemarin", or date.
     */
    function format_relative_date(string|array|null $dateOrRow): string
    {
        $raw = is_array($dateOrRow)
            ? ($dateOrRow['updated_at'] ?? $dateOrRow['created_at'] ?? null)
            : $dateOrRow;

        $ts = $raw ? strtotime((string) $raw) : false;
        if ($ts === false) {
            return '-';
        }

        static $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $dayDiff = (int) (new \DateTimeImmutable('today'))->diff(new \DateTimeImmutable(date('Y-m-d', $ts)))->format('%r%a');
        if ($dayDiff === 0) {
            return 'Hari ini, ' . date('H:i', $ts);
        }
        if ($dayDiff === -1) {
            return 'Kemarin, ' . date('H:i', $ts);
        }
        return (int) date('j', $ts) . ' ' . ($months[(int) date('n', $ts)] ?? '') . ' ' . date('Y', $ts);
    }
}

if (!function_exists('format_today_indonesia')) {
    /**
     * Format current date in Indonesian (e.g., "Kamis, 19 November 2026").
     */
    function format_today_indonesia(): string
    {
        static $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        static $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $hari = $days[(int) date('w')];
        $bulan = $months[(int) date('n')];
        return $hari . ', ' . date('j') . ' ' . $bulan . ' ' . date('Y');
    }
}

if (!function_exists('format_role')) {
    /**
     * Convert user role key into human-readable label.
     */
    function format_role(?string $role): string
    {
        static $labels = [
            'owner'    => 'Pemilik',
            'pemilik'  => 'Pemilik',
            'employee' => 'Karyawan',
            'karyawan' => 'Karyawan',
            'admin'    => 'Administrator',
        ];
        $key = strtolower(trim((string) $role));
        return $labels[$key] ?? (ucfirst($key) ?: '-');
    }
}

if (!function_exists('get_stock_status')) {
    /**
     * Determine stock status badge, tone, and CSS classes based on current stock and threshold.
     *
     * @return array{status: string, tone: string, badge_class: string, dot_class: string}
     */
    function get_stock_status(int $stock, int $minStock): array
    {
        if ($stock <= 0) {
            return [
                'status'      => 'Habis',
                'tone'        => 'red',
                'badge_class' => 'bg-rose-50 text-rose-600 border border-rose-100',
                'dot_class'   => 'bg-rose-500',
            ];
        }
        if ($stock <= $minStock) {
            return [
                'status'      => 'Menipis',
                'tone'        => 'amber',
                'badge_class' => 'bg-amber-50 text-amber-600 border border-amber-100',
                'dot_class'   => 'bg-amber-500',
            ];
        }
        return [
            'status'      => 'Aman',
            'tone'        => 'green',
            'badge_class' => 'bg-emerald-50 text-emerald-600 border border-emerald-100',
            'dot_class'   => 'bg-emerald-500',
        ];
    }
}
