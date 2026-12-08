<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QRCodeService
{
    /**
     * Generate a PNG base64 data URI for the given QR token.
     * Compatible with both HTML <img> tags and Dompdf PDF rendering.
     */
    public function generateDataUri(string $payload, int $scale = 6): string
    {
        $options = new QROptions([
            'outputInterface'  => QRGdImagePNG::class,
            'eccLevel'         => EccLevel::M,
            'scale'            => $scale,
            'outputBase64'     => true,
            'imageTransparent' => false,
            'quietzoneSize'    => 2,
        ]);

        return (new QRCode($options))->render($payload);
    }

    /**
     * Generate an SVG data URI for crisp browser rendering.
     */
    public function generateSvgDataUri(string $payload): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel'        => EccLevel::M,
            'outputBase64'    => true,
            'quietzoneSize'   => 2,
        ]);

        return (new QRCode($options))->render($payload);
    }
}
