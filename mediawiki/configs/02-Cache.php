<?php

/**
 * Wiki Caching Configurations
 *
 * PHP version 8.5
 *
 * @category Configuration
 * @package  FOSS-Wiki
 * @author   atmois <info@atmois.com>
 * @license  https://www.apache.org/licenses/LICENSE-2.0 Apache-2.0
 * @link     https://foss.wiki
 */

// https://www.mediawiki.org/wiki/Manual:$wgCacheDirectory
$wgCacheDirectory = "/var/www/wiki/cache";

// https://www.mediawiki.org/wiki/Manual:$wgGitInfoCacheDirectory
$wgGitInfoCacheDirectory = "/var/www/wiki/cache/gitinfo";

// https://www.mediawiki.org/wiki/Manual:$wgObjectCaches
$wgObjectCaches['redis'] = [
  'class'                => 'RedisBagOStuff',
  'servers'              => [ 'valkey:6379' ],
  'persistent'           => false,
  'automaticFailOver'    => false,
];

// https://www.mediawiki.org/wiki/Manual:$wgMainStash
$wgMainStash = 'redis';

// https://www.mediawiki.org/wiki/Manual:$wgMainCacheType
$wgMainCacheType = 'redis';

// https://www.mediawiki.org/wiki/Manual:$wgParserCacheType
$wgParserCacheType = CACHE_DB;

// https://www.mediawiki.org/wiki/Manual:$wgSessionCacheType
$wgSessionCacheType = 'redis';

// https://www.mediawiki.org/wiki/Manual:$wgUseLocalMessageCache
$wgUseLocalMessageCache = true;

// https://www.mediawiki.org/wiki/Special:MyLanguage/Manual:$wgEnableSidebarCache
$wgEnableSidebarCache = true;

// https://www.mediawiki.org/wiki/Manual:$wgParserCacheExpireTime
$wgParserCacheExpireTime = 259200;

// https://www.mediawiki.org/wiki/Manual:$wgSearchSuggestCacheExpiry
$wgSearchSuggestCacheExpiry = 10800;
