<?php

namespace App\Services;

use App\Models\Page;
use App\Models\QrCode;
use BaconQrCode\Renderer\Image\Svg;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Storage;

class QrCodeService
{
    public function generateForPage(Page $page): QrCode
    {
        $url = $page->public_url;
        $filename = 'qr/page-'.$page->id.'.svg';
        $disk = Storage::disk('public');

        if ($page->qrCode && $disk->exists($page->qrCode->image_path)) {
            $disk->delete($page->qrCode->image_path);
        }

        $renderer = new Svg;
        $renderer->setWidth(400);
        $renderer->setHeight(400);

        $writer = new Writer($renderer);
        $svg = $writer->writeString($url);

        $disk->put($filename, $svg);

        return QrCode::updateOrCreate(
            ['page_id' => $page->id],
            ['image_path' => $filename]
        );
    }
}
