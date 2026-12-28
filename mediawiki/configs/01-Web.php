<?php

/**
 * Wiki Web Configurations
 *
 * PHP version 8.5
 *
 * @category Configuration
 * @package  FOSS-Wiki
 * @author   atmois <info@atmois.com>
 * @license  https://www.apache.org/licenses/LICENSE-2.0 Apache-2.0
 * @link     https://foss.wiki
 */

//######################################################// URL

// https://www.mediawiki.org/wiki/Manual:$wgMainPageIsDomainRoot
$wgMainPageIsDomainRoot = true;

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

// https://www.mediawiki.org/wiki/Manual:$wgEnableCanonicalServerLink
$wgEnableCanonicalServerLink = true;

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

//######################################################// CDN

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

//######################################################// Security

// https://www.mediawiki.org/wiki/Manual:$wgCSPHeader
$wgCSPHeader = [
    'default-src' => [
        'https://images.foss.wiki', // Our images S3
        'https://upload.wikimedia.org', // Wikimedia Commons
        'https://thumb.wikimedia.org', // Wikimedia Commons
        'https://challenges.cloudflare.com' // Cloudflare Turnstile
    ],
    'script-src' => [ 'https://challenges.cloudflare.com' ],
    'includeCORS'    => true,
    'unsafeFallback' => true,
    'useNonces'      => false,
];

// https://www.mediawiki.org/wiki/Manual:$wgForceHTTPS
// Only force HTTPS if the server URL uses HTTPS
$wgForceHTTPS = str_starts_with($wgServer, 'https://');

// https://www.mediawiki.org/wiki/Manual:$wgCookieSecure
// Only use secure cookies if HTTPS is enabled
$wgCookieSecure = str_starts_with($wgServer, 'https://');

// https://www.mediawiki.org/wiki/Manual:$wgCookieSameSite
$wgCookieSameSite = 'Lax';
