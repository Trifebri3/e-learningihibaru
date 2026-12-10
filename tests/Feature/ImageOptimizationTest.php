<?php

namespace Tests\Feature;

use App\Services\ImageOptimizationService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageOptimizationTest extends TestCase
{
    public function test_elearning_class_banner_auto_scaling_and_webp_compression_under_150kb(): void
    {
        if (!ImageOptimizationService::canEncodeWebp()) {
            $this->markTestSkipped('GD WebP / Imagick tidak tersedia.');
        }

        Storage::fake('public');

        $tmpPng = tempnam(sys_get_temp_dir(), 'lms_banner_') . '.png';
        $img = imagecreatetruecolor(2200, 1200);
        for ($y = 0; $y < 1200; $y += 10) {
            $color = imagecolorallocate($img, ($y * 2) % 255, 160, 255 - ($y % 255));
            imagefilledrectangle($img, 0, $y, 2200, $y + 10, $color);
        }
        imagepng($img, $tmpPng);
        imagedestroy($img);

        $uploaded = new UploadedFile($tmpPng, 'class-banner.png', 'image/png', null, true);

        $desktopRel = ImageOptimizationService::storeOptimizedBanner($uploaded, 'class_banners');
        $mobileRel = ImageOptimizationService::mobileVariantPath($desktopRel);

        Storage::disk('public')->assertExists($desktopRel);
        Storage::disk('public')->assertExists($mobileRel);

        $desktopAbs = Storage::disk('public')->path($desktopRel);
        $mobileAbs = Storage::disk('public')->path($mobileRel);

        $desktopSize = getimagesize($desktopAbs);
        $mobileSize = getimagesize($mobileAbs);

        $this->assertLessThanOrEqual(1920, $desktopSize[0]);
        $this->assertSame('image/webp', $desktopSize['mime']);
        $this->assertLessThanOrEqual(768, $mobileSize[0]);
        $this->assertSame('image/webp', $mobileSize['mime']);
        $this->assertLessThanOrEqual(153600, filesize($desktopAbs));
        $this->assertLessThanOrEqual(153600, filesize($mobileAbs));

        ImageOptimizationService::deleteWithVariants($desktopRel);
        Storage::disk('public')->assertMissing($desktopRel);
        Storage::disk('public')->assertMissing($mobileRel);

        @unlink($tmpPng);
    }

    public function test_login_page_serves_lightweight_optimized_logo_and_anti_cls_attributes(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('logo-sm.webp', false);
        $response->assertSee('fetchpriority="high"', false);
        $response->assertSee('decoding="async"', false);
    }
}
