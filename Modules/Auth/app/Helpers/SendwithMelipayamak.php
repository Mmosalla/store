<?php

namespace Modules\Auth\Helpers;

use Illuminate\Support\Facades\Log;
use Melipayamak\MelipayamakApi;
use RuntimeException;
use Throwable;

class SendwithMelipayamak
{
    public static function sendMessage(string $mobile, string $code): string|false
    {
        try {
            $username = config('services.melipayamak.username');
            $password = config('services.melipayamak.password');
            $bodyId = config('services.melipayamak.body_id');

            if (!$username || !$password || !$bodyId) {
                throw new RuntimeException('Melipayamak configuration is incomplete.');
            }

            $api = new MelipayamakApi($username, $password);

            // استفاده از REST به‌جای SOAP
            $sms = $api->sms();

            // ارسال پیامک الگویی
            return $sms->sendByBaseNumber(
                $code,
                $mobile,
                $bodyId
            );

        } catch (Throwable $e) {
            Log::error('Melipayamak SMS Error', [
                'mobile' => $mobile,
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
