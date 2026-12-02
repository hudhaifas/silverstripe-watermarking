<?php

namespace HudhaifaS\Watermarking\Extension;

use SilverStripe\Assets\Image_Backend;
use SilverStripe\Core\Extension;
use SilverStripe\SiteConfig\SiteConfig;

/**
 * Adds Watermark() to images (Image and DBFile).
 */
class ImageExtension
    extends Extension {

    /**
     * Numpad positions (1-9) mapped to Intervention Image positions
     */
    private static $positions = [
        1 => 'bottom-left',
        2 => 'bottom',
        3 => 'bottom-right',
        4 => 'left',
        5 => 'center',
        6 => 'right',
        7 => 'top-left',
        8 => 'top',
        9 => 'top-right',
    ];

    public function Watermark($position = null, $transparency = null) {
        $config = SiteConfig::current_site_config();

        $watermark = $config->Watermark();
        if (!$watermark || !$watermark->exists()) {
            return null;
        }

        if (!$transparency) {
            $transparency = $config->WatermarkTransparency;
        }
        if (!$position) {
            $position = $config->WatermarkPosition;
        }

        $position = (int) $position;
        if (!isset(self::$positions[$position])) {
            $position = 3;
        }
        $transparency = max(0, min(100, (int) ceil((float) $transparency)));

        $variant = $this->owner->variantName(__FUNCTION__, $position, $transparency, $watermark->getHash());
        return $this->owner->manipulateImage($variant, function (Image_Backend $backend) use ($watermark, $position, $transparency) {
            $clone = clone $backend;
            $resource = clone $backend->getImageResource();

            // watermark should not cover more than half of the original image on either side
            $mark = $backend->getImageManager()->read($watermark->getString());
            $mark->scaleDown((int) ceil($resource->width() / 2), (int) ceil($resource->height() / 2));

            $resource->place($mark, self::$positions[$position], 0, 0, $transparency);
            $clone->setImageResource($resource);
            return $clone;
        });
    }

}
