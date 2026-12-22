<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    /**
     * Password fields that must never be trimmed or altered.
     */
    private const EXCEPT = [
        'password',
        'password_confirmation',
        'confirm',
        'current_password',
        'new_password',
        'confirm_password',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();
        if ($input) {
            $request->merge($this->cleanArray($input));
        }

        return $next($request);
    }

    private function cleanArray(array $data): array
    {
        foreach ($data as $key => $value) {
            if (in_array((string) $key, self::EXCEPT, true)) {
                continue;
            }
            if (is_array($value)) {
                $data[$key] = $this->cleanArray($value);
            } elseif (is_string($value)) {
                // Strip null bytes and non-printable control chars (preserve \t, \n, \r)
                $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value);
                $data[$key] = trim($cleaned ?? $value);
            }
        }

        return $data;
    }
}
