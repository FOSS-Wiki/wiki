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

// Load environment variables from .env file using phpdotenv
require_once '/var/www/wiki/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable('/var/www/wiki');
$dotenv->load();
$env = static function (string $key, ?string $default = ''): string {
    $value = $_ENV[$key] ?? '';
    if ($value !== '') {
        return (string)$value;
    }
    if ($default === null) {
        throw new RuntimeException("Missing required environment variable: $key");
    }
    return $default;
};

//######################################################// URL and CDN
// https://www.mediawiki.org/wiki/Manual:Short_URL1

// https://www.mediawiki.org/wiki/Manual:$wgSitename
$wgSitename = $env('SITENAME', 'Mediawiki');

// https://www.mediawiki.org/wiki/Manual:$wgMetaNamespace
$wgMetaNamespace = "FW";

// https://www.mediawiki.org/wiki/Manual:$wgUpgradeKey
$wgUpgradeKey = false;

// https://www.mediawiki.org/wiki/Manual:$wgSecretKey
$wgSecretKey = $env('SECRET_KEY', null);

// https://www.mediawiki.org/wiki/Manual:$wgAuthenticationTokenVersion
$wgAuthenticationTokenVersion = "1"; // Changing this will log out all sessions

//######################################################// URL and CDN

// https://www.mediawiki.org/wiki/Manual:$wgServer
$wgServer = $env('WG_SERVER', null);

// https://www.mediawiki.org/wiki/Manual:$wgMainPageIsDomainRoot
$wgMainPageIsDomainRoot = true;

// https://www.mediawiki.org/wiki/Manual:$wgUseCdn
$wgUseCdn = true;

// https://www.mediawiki.org/wiki/Manual:$wgCdnMaxAge
$wgCdnMaxAge = 86400;

// https://www.mediawiki.org/wiki/Manual:$wgCdnMatchParameterOrder
$wgCdnMatchParameterOrder = false;

// https://www.mediawiki.org/wiki/Manual:$wgCdnServersNoPurge
$wgCdnServersNoPurge = [
  // Cloudflare IP Ranges
  '173.245.48.0/20',
  '103.21.244.0/22',
  '103.22.200.0/22',
  '103.31.4.0/22',
  '141.101.64.0/18',
  '108.162.192.0/18',
  '190.93.240.0/20',
  '188.114.96.0/20',
  '197.234.240.0/22',
  '198.41.128.0/17',
  '162.158.0.0/15',
  '104.16.0.0/13',
  '104.24.0.0/14',
  '172.64.0.0/13',
  '131.0.72.0/22',
  '2400:cb00::/32',
  '2606:4700::/32',
  '2803:f800::/32',
  '2405:b500::/32',
  '2405:8100::/32',
  '2a06:98c0::/29',
  '2c0f:f248::/32',
  // NPM Production
  '172.20.0.5'
];

// https://www.mediawiki.org/wiki/Manual:$wgCookieSameSite
$wgCookieSameSite = 'Lax';

// https://www.mediawiki.org/wiki/Manual:$wgCookieSecure
// Only use secure cookies if HTTPS is enabled
$wgCookieSecure = str_starts_with($wgServer, 'https://');

// https://www.mediawiki.org/wiki/Manual:$wgExternalLinkTarget
$wgExternalLinkTarget = '_blank';

// https://www.mediawiki.org/wiki/Manual:$wgUsePathInfo
$wgUsePathInfo = true;

// https://www.mediawiki.org/wiki/Manual:$wgScript
$wgScript = "/";

// https://www.mediawiki.org/wiki/Manual:$wgScriptPath
$wgScriptPath = "";

// https://www.mediawiki.org/wiki/Manual:$wgArticlePath
$wgArticlePath = "/$1";

// https://www.mediawiki.org/wiki/Manual:$wgActionPaths
$wgActionPaths = [
  'view'          => '/$1',
  'edit'          => '/$1?action=edit',
  'watch'         => '/$1?action=watch',
  'unwatch'       => '/$1?action=unwatch',
  'delete'        => '/$1?action=delete',
  'revert'        => '/$1?action=revert',
  'rollback'      => '/$1?action=rollback',
  'protect'       => '/$1?action=protect',
  'unprotect'     => '/$1?action=unprotect',
  'markpatrolled' => '/$1?action=markpatrolled',
  'raw'           => '/$1?action=raw',
  'render'        => '/$1?action=render',
  'submit'        => '/$1?action=submit',
  'history'       => '/$1?action=history',
  'purge'         => '/$1?action=purge',
  'info'          => '/$1?action=info'
];

// https://www.mediawiki.org/wiki/Manual:$wgForceHTTPS
// Only force HTTPS if the server URL uses HTTPS
$wgForceHTTPS = str_starts_with($wgServer, 'https://');

//######################################################// DB Config

// https://www.mediawiki.org/wiki/Manual:$wgDBtype
$wgDBtype = "mysql";

// https://www.mediawiki.org/wiki/Manual:$wgDBprefix
$wgDBprefix = "mw_";

// https://www.mediawiki.org/wiki/Manual:$wgDBssl
$wgDBssl = false;

// https://www.mediawiki.org/wiki/Manual:$wgDBTableOptions
$wgDBTableOptions = "ENGINE=InnoDB, DEFAULT CHARSET=binary";

$wgDBserver = $env('DB_SERVER', null);
$wgDBname = $env('DB_NAME', null);
$wgDBuser = $env('DB_USER', null);
$wgDBpassword = $env('DB_PASSWORD', null);

//######################################################// SMTP

$wgSMTP = [
  "host"      => $env('SMTP_HOST', ''),
  "IDHost"    => $env('SMTP_DOMAIN', ''),
  "localhost" => $env('SMTP_DOMAIN', ''),
  "port"      => (int)$env('SMTP_PORT', '587'),
  "auth"      => true,
  "username"  => $env('SMTP_USERNAME', ''),
  "password"  => $env('SMTP_PASSWORD', ''),
];

//######################################################// Caching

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

//######################################################// Misc

// https://www.mediawiki.org/wiki/Manual:$wgPingback
$wgPingback = true;

// https://www.mediawiki.org/wiki/Manual:$wgLanguageCode
$wgLanguageCode = "en";

// https://www.mediawiki.org/wiki/Manual:$wgLocaltimezone
$wgLocaltimezone = "UTC";

// https://www.mediawiki.org/wiki/Manual:$wgDiffEngine
$wgDiffEngine = 'wikidiff2';

// https://www.mediawiki.org/wiki/Manual:$wgEnableCanonicalServerLink
$wgEnableCanonicalServerLink = true;

// https://www.mediawiki.org/wiki/Manual:$wgEnableEditRecovery
$wgEnableEditRecovery = true;

// https://www.mediawiki.org/wiki/Manual:$wgEditRecoveryExpiry
$wgEditRecoveryExpiry = 604800; // 7 Days

// https://www.mediawiki.org/wiki/Manual:$wgPasswordDefault
$wgPasswordDefault = 'argon2';

// https://www.mediawiki.org/wiki/Manual:$wgHiddenPrefs
$wgHiddenPrefs[] = "realname";

// https://www.mediawiki.org/wiki/Manual:$wgAllowSiteCSSOnRestrictedPages
$wgAllowSiteCSSOnRestrictedPages = true;

// https://www.mediawiki.org/wiki/Manual:$wgRestrictUserPageEditing
$wgRestrictUserPageEditing = true;

// https://www.mediawiki.org/wiki/Manual:$wgJobRunRate
// Only disable job runs on prod wiki setups
if ($env('STACK_NAME') === 'production-wiki') {
    $wgJobRunRate = 0;
}

//######################################################// CSP

// https://www.mediawiki.org/wiki/Manual:$wgCSPHeader
$wgCSPHeader = [
    'default-src' => [
        'images.foss.wiki', // Our images S3
        'upload.wikimedia.org', // Wikimedia Commons
        'thumb.wikimedia.org', // Wikimedia Commons
        'challenges.cloudflare.com' // Cloudflare Turnstile
    ],
    'script-src' => [ 'challenges.cloudflare.com' ],
    'includeCORS'    => true,
    'unsafeFallback' => true,
    'useNonces'      => false,
];
