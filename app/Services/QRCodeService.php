<?php

namespace App\Services;

class QRCodeService
{
    public static function generate($token)
    {
        // For now, return a placeholder URL since QR code package requires GD extension
        // In production, you would use simplesoftwareio/simple-qrcode package
        return url("/shared/{$token}");
    }
}
