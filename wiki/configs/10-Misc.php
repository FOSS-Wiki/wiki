<?php

/**
 * Core Wiki Configuration
 *
 * PHP version 8.5
 *
 * @category Configuration
 * @package  FOSS-Wiki
 * @author   atmois <info@atmois.com>
 * @license  https://www.apache.org/licenses/LICENSE-2.0 Apache-2.0
 * @link     https://foss.wiki
 */

// https://www.mediawiki.org/wiki/Manual:$wgPasswordDefault
$wgPasswordDefault = 'argon2';

// https://www.mediawiki.org/wiki/Manual:$wgPingback
$wgPingback = true;

// https://www.mediawiki.org/wiki/Manual:$wgLanguageCode
$wgLanguageCode = "en";

// https://www.mediawiki.org/wiki/Manual:$wgLocaltimezone
$wgLocaltimezone = "UTC";

// https://www.mediawiki.org/wiki/Manual:$wgDiffEngine
$wgDiffEngine = 'wikidiff2';

// https://www.mediawiki.org/wiki/Manual:$wgEnableEditRecovery
$wgEnableEditRecovery = true;

// https://www.mediawiki.org/wiki/Manual:$wgEditRecoveryExpiry
$wgEditRecoveryExpiry = 604800; // 7 Days

// https://www.mediawiki.org/wiki/Manual:$wgHiddenPrefs
$wgHiddenPrefs[] = "realname";

// https://www.mediawiki.org/wiki/Manual:$wgRestrictUserPageEditing
$wgRestrictUserPageEditing = true;

// https://www.mediawiki.org/wiki/Manual:$wgExtraNamespaces
define("NS_GUIDES", 3000);
define("NS_GUIDES_TALK", 3001);
$wgExtraNamespaces[NS_GUIDES] = "Guides";
$wgExtraNamespaces[NS_GUIDES_TALK] = "Guides_talk";

// https://www.mediawiki.org/wiki/Manual:$wgNamespacesToBeSearchedDefault
$wgNamespacesToBeSearchedDefault = [
    NS_MAIN => true,
    NS_GUIDES => true
];
