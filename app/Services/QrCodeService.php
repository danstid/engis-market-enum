<?php

namespace App\Services;

use App\Models\Shop;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QrCodeService
{
    public function generateForShop(Shop $shop): Shop
    {
        $token = Str::uuid()->toString();
        $verifyUrl = route('shops.verify', ['token' => $token]);

        $result = Builder::create()
            ->writer(new PngWriter())
            ->data($verifyUrl)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::High)
            ->size(300)
            ->margin(10)
            ->build();

        $path = "qrcodes/shops/{$shop->id}.png";
        Storage::disk('public')->put($path, $result->getString());

        $shop->update([
            'qr_code'      => $token,
            'qr_code_path' => $path,
        ]);

        return $shop->fresh();
    }
}
