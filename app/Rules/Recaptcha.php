<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Throwable;

class Recaptcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secret = config('services.recaptcha.secret_key');

        if (empty($secret)) {
            $fail('Konfigurasi reCAPTCHA belum lengkap.');

            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => (string) $value,
                    'remoteip' => request()->ip(),
                ]);

            if (! $response->successful() || ! data_get($response->json(), 'success')) {
                $fail('Verifikasi reCAPTCHA gagal. Silakan centang "Saya bukan robot" dan coba lagi.');
            }
        } catch (Throwable) {
            $fail('Tidak dapat terhubung ke layanan reCAPTCHA. Silakan coba lagi.');
        }
    }
}

