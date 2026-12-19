<?php

namespace App\Services;

class CaptchaService
{
    private const SESSION_KEY = 'captcha_answer';

    public function generate(): string
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);

        session([self::SESSION_KEY => $a + $b]);

        return "$a + $b";
    }

    public function verify(?string $input): bool
    {
        // pull = ambil lalu hapus, jadi jawaban hanya berlaku sekali
        $answer = session()->pull(self::SESSION_KEY);

        return $answer !== null && trim((string) $input) === (string) $answer;
    }
}