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

//######################################################// Core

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

// https://www.mediawiki.org/wiki/Manual:$wgServer
$wgServer = $env('WG_SERVER', null);

// https://www.mediawiki.org/wiki/Manual:$wgJobRunRate
if ($env('STACK_NAME') === 'production-wiki') { // Only disable job runs on prod wiki setups
    $wgJobRunRate = 0;
}

//######################################################// DB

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
