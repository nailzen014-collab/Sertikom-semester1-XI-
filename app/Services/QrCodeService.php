<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    public function dataUri(string $kode): string
    {
        $hasil = QrCode::format('svg')
            ->size(300)
            ->margin(10)
            ->generate($kode);

        return 'data:image/svg+xml;base64,'.base64_encode((string) $hasil);
    }
}
