<?php

/**
 * Upload Configuration
 * https://www.mediawiki.org/wiki/Manual:Configuring_file_uploads#Configuring_file_types
 *
 * PHP version 8.5
 *
 * @category Configuration
 * @package  FOSS-Wiki
 * @author   atmois <info@atmois.com>
 * @license  https://www.apache.org/licenses/LICENSE-2.0 Apache-2.0
 * @link     https://foss.wiki
 */

// https://www.mediawiki.org/wiki/Manual:$wgEnableUploads
$wgEnableUploads = true;

// https://www.mediawiki.org/wiki/Manual:$wgUseImageMagick
$wgUseImageMagick = true;

// https://www.mediawiki.org/wiki/Manual:$wgImageMagickConvertCommand
$wgImageMagickConvertCommand = "/usr/bin/convert";

// https://www.mediawiki.org/wiki/Manual:$wgHashedUploadDirectory
$wgHashedUploadDirectory = false;

// https://www.mediawiki.org/wiki/Manual:$wgUseInstantCommons
$wgUseInstantCommons = true;

// https://www.mediawiki.org/wiki/Manual:$wgFileExtensions
$wgFileExtensions = array_merge(
    $wgFileExtensions = [ 'gif', 'jpeg', 'jpg', 'png', 'svg', 'webp' ]
);

// https://www.mediawiki.org/wiki/Manual:$wgTrustedMediaFormats
$wgTrustedMediaFormats = [
    MEDIATYPE_BITMAP, // All bitmap formats
    MEDIATYPE_AUDIO, // All audio formats
    MEDIATYPE_VIDEO, // All plain video formats
    "image/svg+xml" // svg
];

// https://www.mediawiki.org/wiki/Manual:$wgSVGConverters
$wgSVGConverters = ['rsvg' => '/usr/bin/rsvg-convert -w $width -h $height -o $output $input'];

// https://www.mediawiki.org/wiki/Manual:$wgSVGConverter
$wgSVGConverter = 'rsvg';

// https://www.mediawiki.org/wiki/Manual:$wgMaxShellMemory
$wgMaxShellMemory = 524288;

// https://www.mediawiki.org/wiki/Manual:$wgNativeImageLazyLoading
$wgNativeImageLazyLoading = false;

// https://www.mediawiki.org/wiki/Manual:$wgSVGNativeRendering
$wgSVGNativeRendering = false;

// https://www.mediawiki.org/wiki/Manual:$wgMaxUploadSize
$wgMaxUploadSize = 67108864; // 64MB

// https://www.mediawiki.org/wiki/Manual:$wgUploadPath
$uploadDomain = $env('S3_BUCKET_DOMAIN');
$wgUploadPath = 'https://' . $uploadDomain;
