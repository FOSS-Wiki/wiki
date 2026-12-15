<?php

/**
 * Wiki Branding Configuration
 *
 * PHP version 8.5
 *
 * @category Configuration
 * @package  FOSS-Wiki
 * @author   atmois <info@atmois.com>
 * @license  https://www.apache.org/licenses/LICENSE-2.0 Apache-2.0
 * @link     https://foss.wiki
 */

//######################################################// Logos and Icons

// https://www.mediawiki.org/wiki/Special:MyLanguage/Manual:$wgLogos
$wgLogos = [
    '1x' => "https://images.foss.wiki/Logo-135.png",
    'icon' => "https://images.foss.wiki/Logo.svg",
];

// https://www.mediawiki.org/wiki/Manual:$wgFavicon
$wgFavicon = "https://images.foss.wiki/Logo.svg";

// https://www.mediawiki.org/wiki/Manual:$wgAppleTouchIcon
$wgAppleTouchIcon = "https://images.foss.wiki/Apple-touch-icon.png";

// https://www.mediawiki.org/wiki/Manual:$wgFooterIcons
$wgFooterIcons = [
    "copyright" => [
        "ccbysa" => [
            "src" => "https://images.foss.wiki/Badge-ccbysa.svg",
            "url" => "https://creativecommons.org/licenses/by-sa/4.0/",
            "alt" => "Content licensed under Creative Commons Attribution-ShareAlike 4.0 International"
        ],
    ],
    "poweredby" => [
        "mediawiki" => [
            "src" => "https://images.foss.wiki/Badge-mediawiki.svg",
            "url" => "https://www.mediawiki.org/",
            "alt" => "Powered by MediaWiki",
        ]
    ],
    "hostingprovided" => [
        "fyrastack" => [
            "src" => "https://images.foss.wiki/Badge-fyrastack.svg",
            "url" => "https://fyrastack.com",
            "alt" => "Hosting Provided by Fyra Stack",
        ]
    ],
    "supportedby" => [
        "cloudflare" => [
            "src" => "https://images.foss.wiki/Badge-cloudflare.svg",
            "url" => "https://cloudflare.com",
            "alt" => "Supported by Cloudflare Project Alexandria",
        ]
    ]
];

//######################################################// CC License

// https://www.mediawiki.org/wiki/Manual:$wgRightsUrl
$wgRightsUrl = "https://creativecommons.org/licenses/by-sa/4.0/";

// https://www.mediawiki.org/wiki/Manual:$wgRightsText
$wgRightsText = "CC BY-SA 4.0";
