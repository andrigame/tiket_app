<?php

namespace App\Services;

use App\Models\TicketPass;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QROutputInterface;
use Illuminate\Support\Str;

class TicketQrService
{
    public function generate(TicketPass $ticketPass): string
    {
        $directory = storage_path('app/temp/qrcodes');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $path = $directory . '/ticket-' .
            $ticketPass->id . '-' . Str::random(8) . '.png';

        $options = new QROptions([
            'outputType' => QROutputInterface::GDIMAGE_PNG,
            'scale' => 10,
            'addQuietzone' => true,
            'outputBase64' => false,
        ]);

        $url = route('tickets.validate', [
            'token' => $ticketPass->token,
        ]);

        (new QRCode($options))->render($url, $path);

        return $path;
    }
}
