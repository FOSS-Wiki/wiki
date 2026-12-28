<?php

/**
 * Skin Configuration
 *
 * PHP version 8.5
 *
 * @category Configuration
 * @package  FOSS-Wiki
 * @author   atmois <info@atmois.com>
 * @license  https://www.apache.org/licenses/LICENSE-2.0 Apache-2.0
 * @link     https://foss.wiki
 */

// https://www.mediawiki.org/wiki/Skin:Citizen
wfLoadSkin('Citizen');
$wgCitizenEnablePreferences = true;
$wgCitizenSearchDescriptionSource = "wikidata";
$wgCitizenEnableManifest = false;

// https://www.mediawiki.org/wiki/Manual:$wgDefaultSkin
$wgDefaultSkin = "Citizen";

// https://www.mediawiki.org/wiki/Manual:$wgEdititis
$wgEdititis = true;

// https://www.mediawiki.org/wiki/Manual:$wgAllowUserCss
$wgAllowUserCss = true;

// https://www.mediawiki.org/wiki/Manual:$wgAllowSiteCSSOnRestrictedPages
$wgAllowSiteCSSOnRestrictedPages = true;
