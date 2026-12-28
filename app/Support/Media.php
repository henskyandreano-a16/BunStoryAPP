<?php

namespace App\Support;

// Logo & QRIS disimpan sebagai public/uploads/logo.* dan qris.*
class Media
{
    public static function url(string $name): ?string
    {
        $files = glob(public_path("uploads/{$name}.*"));

        return $files ? asset('uploads/' . basename($files[0])) . '?v=' . filemtime($files[0]) : null;
    }
}
