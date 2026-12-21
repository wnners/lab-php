<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiFormat
{
    public static function success(mixed $data, int $status = 200, array $extra = []): JsonResponse
    {
        return response()->json([
            'code' => $status,
            'payload' => $data,
            'timestamp' => now()->toIso8601String(),
            'sign' => config('lab.slug').'/'.config('lab.code'),
            ...$extra,
        ], $status, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function error(string $message, int $status, array $fields = []): JsonResponse
    {
        $body = [
            'code' => $status,
            'payload' => null,
            'error' => $message,
        ];

        if ($status === 422) {
            $body['invalid'] = $fields;
        }

        $body['timestamp'] = now()->toIso8601String();
        $body['sign'] = config('lab.slug').'/'.config('lab.code');

        return response()->json($body, $status, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
