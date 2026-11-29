<?php

namespace Sunnysideup\ImageClickSpots\Extension;

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
use Sunnysideup\ImageClickSpots\Model\DataPoint;

class ImageClickSpotsExtension extends Extension
{
    private static $has_one = [
        'DataPointImage' => Image::class,
    ];

    private static $has_many = [
        'DataPoints' => DataPoint::class . '.Parent',
    ];

    public function updateCMSFields(FieldList $fields)
    {
        $fields->addFieldsToTab(
            'Root.ImageWithDataPoints',
            [
                UploadField::create(
                    'DataPointImage',
                    'Image'
                )
                    ->setFolderName('data-point-images'),
                GridField::create(
                    'DataPoints',
                    'Data Points',
                    $this->getOwner()->DataPoints(),
                    GridFieldConfig_RelationEditor::create()
                )->setDescription('Please add as many datapoints as needed.'),
            ]
        );
    }
}
