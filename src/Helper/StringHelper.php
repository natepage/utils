<?php
declare(strict_types=1);

namespace NatePage\Utils\Helper;

final readonly class StringHelper
{
    public static function isEmpty(?string $value): bool
    {
        return $value === null || $value === '';
    }

    public static function isNotEmpty(?string $value): bool
    {
        return self::isEmpty($value) === false;
    }

    public static function truncateMiddle(string $value, int $maxLength, ?string $ellipsis = null): string
    {
        if (\strlen($value) <= $maxLength) {
            return $value;
        }

        $ellipsis ??= '[...]';
        $halfLeft = \substr($value, 0, (int)(\floor($maxLength / 2) - \strlen($ellipsis)));
        $halfRight = \substr($value, -((int)\ceil($maxLength / 2)));

        if (\str_ends_with($halfLeft, '.')) {
            $halfLeft = \rtrim($halfLeft, '.');
        }

        if (\str_starts_with($halfRight, '.')) {
            $halfRight = \ltrim($halfRight, '.');
        }

        return \sprintf('%s%s%s', $halfLeft, $ellipsis, $halfRight);
    }

    public static function urlSafeBase64Decode(string $input): string
    {
        $remainder = \strlen($input) % 4;

        if ($remainder) {
            $padLen = 4 - $remainder;
            $input .= \str_repeat('=', $padLen);
        }

        return \base64_decode(\strtr($input, '-_', '+/'));
    }

    public static function urlSafeBase64Encode(string $input): string
    {
        return \str_replace('=', '', \strtr(\base64_encode($input), '+/', '-_'));
    }
}
