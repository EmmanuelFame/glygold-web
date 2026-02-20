<?php

namespace App\Support;

class GgStatus
{
    public static function badge(string $status): string
    {
        $s = strtolower($status);

        return match ($s) {
            'paid', 'succeeded', 'completed', 'delivered' =>
                'gg-badge-ok',

            'pending', 'processing', 'in_review' =>
                'gg-badge-warn',

            'failed', 'cancelled', 'rejected' =>
                'gg-badge-bad',

            default => 'gg-badge',
        };
    }
}
