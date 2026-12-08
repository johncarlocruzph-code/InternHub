<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

class StudentId
{
    public static function hash(string $id): string
    {
        return hash_hmac('sha256', $id, (string) config('app.key'));
    }

    public static function encrypt(string $id): string
    {
        return Crypt::encryptString($id);
    }

    public static function reveal(?string $encrypted): ?string
    {
        if (! $encrypted) {
            return null;
        }

        try {
            return Crypt::decryptString($encrypted);
        } catch (DecryptException $e) {
            return null;
        }
    }

    public static function mask(?string $encrypted): string
    {
        $plain = self::reveal($encrypted);

        if ($plain === null) {
            return '-';
        }

        return '****-**' . substr($plain, -3);
    }

    public static function display(?string $encrypted, ?User $viewer): string
    {
        if ($viewer && $viewer->role === 'admin') {
            return self::reveal($encrypted) ?? '-';
        }

        return self::mask($encrypted);
    }
}
