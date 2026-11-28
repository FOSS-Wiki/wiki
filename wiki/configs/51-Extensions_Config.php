<?php

/**
 * Extension Configuring
 *
 * PHP version 8.5
 *
 * @category Configuration
 * @package  FOSS-Wiki
 * @author   atmois <info@atmois.com>
 * @license  https://www.apache.org/licenses/LICENSE-2.0 Apache-2.0
 * @link     https://foss.wiki
 */

/*
 * Helper reads to avoid undefined index warnings when env vars are empty.
 */
$env = static function (string $key, string $default = ''): string {
    return isset($_ENV[$key]) && $_ENV[$key] !== '' ? (string)$_ENV[$key] : $default;
};

//#################################################################// TextExtracts
// https://www.mediawiki.org/wiki/Extension:TextExtracts

$wgExtractsRemoveClasses = [
    'ul.gallery',
    'gallery',
    'code',
    '.metadata'
];

//######################################################// VisualEditor
// https://www.mediawiki.org/wiki/Extension:VisualEditor

$wgVisualEditorAvailableNamespaces = [
    'Guides' => true,
    'Project' => true
];
$wgVisualEditorEnableDiffPageBetaFeature = true;
$wgVisualEditorUseSingleEditTab = true;
$wgDefaultUserOptions['visualeditor-enable'] = 1;
$wgDefaultUserOptions['visualeditor-editor'] = 'visualeditor';

//######################################################// ConfirmEdit
// https://www.mediawiki.org/wiki/Extension:ConfirmEdit

$turnstileSiteKey = $env('TURNSTILE_SITE_KEY');
$turnstileSecretKey = $env('TURNSTILE_SECRET_KEY');

if ($turnstileSiteKey !== '' && $turnstileSecretKey !== '') {
    $wgCaptchaClass = MediaWiki\Extension\ConfirmEdit\Turnstile\Turnstile::class;
    $wgTurnstileSiteKey = $turnstileSiteKey;
    $wgTurnstileSecretKey = $turnstileSecretKey;
}

//######################################################// AWS
// https://www.mediawiki.org/wiki/Extension:AWS

$s3BucketName = $env('S3_BUCKET_NAME');
$s3AccessKey = $env('S3_ACCESS_KEY_ID');
$s3SecretKey = $env('S3_SECRET_ACCESS_KEY');
$s3Endpoint = $env('S3_ENDPOINT');
$s3BucketDomain = $env('S3_BUCKET_DOMAIN');

if (
    $s3BucketName !== '' && $s3AccessKey !== '' && $s3SecretKey !== ''
    && $s3Endpoint !== '' && $s3BucketDomain !== ''
) {
    $wgAWSRegion = 'auto';
    $wgAWSBucketName = $s3BucketName;
    $wgAWSBucketDomain = $s3BucketDomain;
    $wgAWSCredentials = [
        'key' => $s3AccessKey,
        'secret' => $s3SecretKey,
    ];

    if (!isset($wgFileBackends) || !is_array($wgFileBackends)) {
        $wgFileBackends = [];
    }

    $wgFileBackends['s3'] = [
        'class' => 'AmazonS3FileBackend',
        'bucket' => $wgAWSBucketName,
        'region' => 'auto',
        'endpoint' => $s3Endpoint,
        'use_path_style_endpoint' => true,
    ];
}

//######################################################// Discord
// https://www.mediawiki.org/wiki/Extension:Discord

$discordWebhook = $env('DISCORD_WEBHOOK_URL');
if ($discordWebhook !== '') {
    $wgDiscordWebhookURL = [ $discordWebhook ];
    $wgDiscordUseEmojis = true;
    $wgDiscordDisabledHooks = [
        'BlockIpComplete',
        'UnblockUserComplete',
        'FileDeleteComplete',
        'FileUndeleteComplete',
        'ArticleRevisionVisibilitySet',
    ];
}

//######################################################// CheckUser
// https://www.mediawiki.org/wiki/Extension:CheckUser

$wgCheckUserLogSuccessfulBotLogins = false;
$wgCheckUserLogLogins = true;
$wgCUDMaxAge = 5184000; // 60 Days

//######################################################// Description2
// https://www.mediawiki.org/wiki/Extension:Description2

$wgEnableMetaDescriptionFunctions = true;

//######################################################// CodeMirror
// https://www.mediawiki.org/wiki/Extension:CodeMirror

$wgDefaultUserOptions['usecodemirror'] = true;

//######################################################// Drafts
// https://www.mediawiki.org/wiki/Extension:Drafts

$egDraftsAutoSaveInputBased = true;
$egDraftsAutoSaveWait = 15;

//######################################################// Scribunto
// https://www.mediawiki.org/wiki/Extension:Scribunto

$wgScribuntoDefaultEngine = 'luasandbox';

//######################################################// SimpleBatchUpload
// https://www.mediawiki.org/wiki/Extension:SimpleBatchUpload

$wgSimpleBatchUploadMaxFilesPerBatch = [
    '*' => 10,
];

//######################################################// CirrusSearch
// https://www.mediawiki.org/wiki/Extension:CirrusSearch

$wgSearchType = 'CirrusSearch';
$wgCirrusSearchUseCompletionSuggester = 'yes';
$wgCirrusSearchServers = [
    [ 'host' => 'opensearch', 'port' => 9200 ],
];

// Keep search updates enabled so the job queue can index new edits.
$wgDisableSearchUpdate = false;

//######################################################// NewSignupPage
// https://www.mediawiki.org/wiki/Extension:NewSignupPage

$wgNewSignupPageToSURL = 'https://foss.wiki/FW:Code_of_Conduct';

$wgNewSignupPagePPURL = 'https://foss.wiki/FW:Privacy_policy';

//######################################################//  MultiPurge
// https://www.mediawiki.org/wiki/Extension:MultiPurge

$wgMultiPurgeCloudFlareZoneId = $env('CLOUDFLARE_ZONE_ID');
$wgMultiPurgeCloudFlareApiToken = $env('CLOUDFLARE_PURGE_TOKEN');
$wgMultiPurgeEnabledServices = [ 'Cloudflare' ];
$wgMultiPurgeServiceOrder = [ 'Cloudflare' ];
$wgMultiPurgeRunInQueue = true;

//######################################################// OAuth
// https://www.mediawiki.org/wiki/Extension:OAuth

// Has to exist or else load.php breaks?
$wgMWOAuthSharedUserIDs = true;
$wgMWOAuthSharedUserSource = 'local';

//#####################################################// SearchDigest
// https://www.mediawiki.org/wiki/Extension:SearchDigest

$wgSearchDigestMinimumMisses = 1;
$wgSearchDigestDateThreshold = 6048001; // 2 Weeks

//######################################################// DiscordEmbed
// https://github.com/FOSS-Wiki/DiscordEmbed

$wgDiscordServerInvite = $env('DISCORD_INVITE_URL');

//######################################################// WikiSEO
//https://www.mediawiki.org/wiki/Extension:WikiSEO

$wgWikiSeoDefaultLanguage = 'en';
$wgWikiSeoDisableLogoFallbackImage = true;
$wgWikiSeoEnableAutoDescription = true;
$wgWikiSeoTryCleanAutoDescription = true;
$wgWikiSeoEnableSocialImages = false;
