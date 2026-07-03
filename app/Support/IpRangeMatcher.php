<?php

namespace App\Support;

final class IpRangeMatcher
{
    /**
     * @param array<int, string>|null $ranges
     */
    public static function matches(?string $ip, ?array $ranges): bool
    {
        if (! $ip || ! $ranges) {
            return false;
        }

        foreach ($ranges as $range) {
            if (! is_string($range) || $range === '') {
                continue;
            }

            if ($ip === $range) {
                return true;
            }

            if (str_contains($range, '/') && self::matchesCidr($ip, $range)) {
                return true;
            }
        }

        return false;
    }

    private static function matchesCidr(string $ip, string $cidr): bool
    {
        [$subnet, $bits] = array_pad(explode('/', $cidr, 2), 2, null);

        if ($bits === null || ! ctype_digit($bits)) {
            return false;
        }

        $bits = (int) $bits;
        $ipBinary = @inet_pton($ip);
        $subnetBinary = @inet_pton($subnet);

        if ($ipBinary === false || $subnetBinary === false || strlen($ipBinary) !== strlen($subnetBinary)) {
            return false;
        }

        if ($bits > strlen($ipBinary) * 8) {
            return false;
        }

        $bytes = intdiv($bits, 8);
        $remainder = $bits % 8;

        if ($bytes > 0 && substr($ipBinary, 0, $bytes) !== substr($subnetBinary, 0, $bytes)) {
            return false;
        }

        if ($remainder === 0) {
            return true;
        }

        $mask = (0xff << (8 - $remainder)) & 0xff;

        return (ord($ipBinary[$bytes]) & $mask) === (ord($subnetBinary[$bytes]) & $mask);
    }
}
