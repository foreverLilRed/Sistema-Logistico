<?php

namespace App\Services;

use App\Models\Item;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Renderer\Image\ImagickImageBackEnd;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class QRService
{
    public function generateQRCode(Model $model, int $size = 100): string
    {
        $url = route('items.qr.show', $model->id);

        $renderer = new ImageRenderer(
            new RendererStyle($size),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        return $writer->writeString($url);
    }

    public function generarQRaPNG(int $id, int $size = 100)
    {

        try {
            $url = route('items.qr.show', $id);

            $renderer = new GDLibRenderer($size);
            $writer   = new Writer($renderer);

            return $writer->writeString($url);
        } catch (Exception $e) {
            Log::error('Error al generar el QR: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'id' => $id,
            ]);
            throw new Exception('Error al generar el QR: ' . $e->getMessage());
        }

    }
}