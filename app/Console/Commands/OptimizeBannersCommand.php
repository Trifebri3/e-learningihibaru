<?php

namespace App\Console\Commands;

use App\Services\ImageOptimizationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class OptimizeBannersCommand extends Command
{
    protected $signature = 'images:optimize-banners';
    protected $description = 'Auto-scale (Desktop <=1920px, Mobile <=768px) dan kompres banner & foto E-Learning ke WebP (<150 KB)';

    public function handle(): int
    {
        if (!ImageOptimizationService::canEncodeWebp()) {
            $this->error('Ekstensi PHP GD WebP atau Imagick tidak tersedia.');
            return self::FAILURE;
        }

        $logoPath = public_path('images/logo.webp');
        if (is_file($logoPath)) {
            $beforeKb = round(filesize($logoPath) / 1024, 1);
            $smLogo = public_path('images/logo-sm.webp');
            ImageOptimizationService::optimizeFileToWebp($logoPath, $smLogo, 400, 82, 25600);
            $afterKb = is_file($smLogo) ? round(filesize($smLogo) / 1024, 1) : 0;
            $this->info("Logo ({$beforeKb} KB) -> logo-sm.webp ({$afterKb} KB)");
        }

        $disk = Storage::disk('public');
        $directories = ['class_banners', 'speaker_photos', 'committee_photos'];
        $optimizedCount = 0;

        foreach ($directories as $dir) {
            if (!$disk->exists($dir)) {
                continue;
            }

            foreach ($disk->files($dir) as $relativePath) {
                if (str_ends_with(strtolower($relativePath), '-mobile.webp')) {
                    continue;
                }

                $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                    continue;
                }

                $sourceAbs = $disk->path($relativePath);
                $desktopRel = ImageOptimizationService::webpSiblingPath($relativePath);
                $desktopAbs = $disk->path($desktopRel);

                if ($dir === 'class_banners') {
                    ImageOptimizationService::optimizeFileToWebp($sourceAbs, $desktopAbs, ImageOptimizationService::DESKTOP_MAX_WIDTH, 82, ImageOptimizationService::MAX_BANNER_BYTES);
                    $mobileAbs = $disk->path(ImageOptimizationService::mobileVariantPath($relativePath));
                    ImageOptimizationService::optimizeFileToWebp($sourceAbs, $mobileAbs, ImageOptimizationService::MOBILE_MAX_WIDTH, 82, 92160);
                } else {
                    ImageOptimizationService::optimizeFileToWebp($sourceAbs, $desktopAbs, ImageOptimizationService::PHOTO_MAX_WIDTH, 82, ImageOptimizationService::MAX_PHOTO_BYTES);
                }

                $optimizedCount++;
            }
        }

        $this->info("Selesai mengoptimalkan {$optimizedCount} aset gambar di E-Learning.");
        return self::SUCCESS;
    }
}
