<?php

namespace HudhaifaS\Watermarking\Extension;

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Core\Extension;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;

class SiteConfigExtension
    extends Extension {

    private static $db = [
        "WatermarkTransparency" => "Int",
        "WatermarkPosition" => "Enum('1, 2, 3, 4, 5, 6, 7, 8, 9')"
    ];

    private static $has_one = [
        "Watermark" => Image::class
    ];

    public function updateCMSFields(FieldList $fields) {

        $transparency_options = array_combine(range(10, 100, 10), range(10, 100, 10));
        array_walk($transparency_options, function (&$value, $key) {
            $value .= "%";
        });

        $position_names = [
            "Bottom left",
            "Bottom",
            "Bottom right",
            "Left",
            "Center",
            "Right",
            "Top left",
            "Top",
            "Top right"
        ];
        $position_options = array_combine($this->owner->dbObject('WatermarkPosition')->enumValues(), $position_names);

        $fields->addFieldsToTab("Root.Watermarking", [
            UploadField::create("Watermark")
                ->setFolderName("watermarks"),
            DropdownField::create("WatermarkTransparency", "Watermark transparency", $transparency_options),
            DropdownField::create("WatermarkPosition", "Watermark position", $position_options)
        ]);
    }

}
