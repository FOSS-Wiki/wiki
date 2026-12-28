<?php

/**
 * The Mediawiki Hooks Configuration
 *
 * PHP version 8.5
 *
 * @category Configuration
 * @package  FOSS-Wiki
 * @author   atmois <info@atmois.com>
 * @license  https://www.apache.org/licenses/LICENSE-2.0 Apache-2.0
 * @link     https://foss.wiki
 */

// For the footer stuff
use MediaWiki\Html\Html;
use MediaWiki\Title\Title;

// Remove unused groups: 'suppress', 'checkuser', 'push-subscription-manager', 'temporary-account-viewer'
$wgHooks['MediaWikiServices'][] = static function () {
    global $wgGroupPermissions, $wgRevokePermissions, $wgAddGroups,
           $wgRemoveGroups, $wgGroupsAddToSelf, $wgGroupsRemoveFromSelf;

    $unusedGroups = [
        'suppress',
        'checkuser',
        'push-subscription-manager',
        'temporary-account-viewer'
    ];

    foreach ($unusedGroups as $group) {
        unset($wgGroupPermissions[$group]);
        unset($wgRevokePermissions[$group]);
        unset($wgAddGroups[$group]);
        unset($wgRemoveGroups[$group]);
        unset($wgGroupsAddToSelf[$group]);
        unset($wgGroupsRemoveFromSelf[$group]);
    }
};

// Add custom footer links
$wgHooks['SkinAddFooterLinks'][] = function (Skin $skin, string $key, array &$footerlinks) {
    if ($key !== 'places') {
        return;
    }

    $rel = 'nofollow noreferrer noopener';

    $link = static function ($msg, $target) use ($skin, $rel) {
        $attrs = str_starts_with($target, 'https://')
            ? ['href' => $target, 'rel' => $rel]
            : ['href' => Title::newFromText($target)->getFullURL()];

        return Html::rawElement('a', $attrs, $skin->msg($msg)->escaped());
    };

    // Column 1
    $footerlinks['about']        = $link('footer-about', 'FW:About');
    $footerlinks['guidelines']   = $link('footer-guidelines', 'FW:Guidelines');
    $footerlinks['transparency'] = $link('footer-transparency', 'https://open.foss.wiki');

    // Column 2
    $footerlinks['statuspage']   = $link('footer-statuspage', 'https://status.foss.wiki');
    $footerlinks['privacy']      = $link('footer-privacy', 'FW:Privacy_Policy');
    $footerlinks['disclaimers']  = $link('footer-disclaimer', 'FW:Disclaimer');
    // Column 3
    $footerlinks['discord']      = $link('footer-discord', 'https://discord.foss.wiki');
    $footerlinks['donate']       = $link('footer-donate', 'https://donate.foss.wiki');
    $footerlinks['github']       = $link('footer-github', 'https://github.foss.wiki');
};

// Clean up URL on links
$wgHooks['GetLocalURL::Internal'][] = static function ($title, &$url, $query) {
    global $wgScript;
    $prefix = $wgScript . '?title=';
    if (strpos($url, $prefix) !== 0) {
        return;
    }
    $parts = explode('&', substr($url, strlen($prefix)), 2);
    $url = '/' . $parts[0] . (($parts[1] ?? '') !== '' ? '?' . $parts[1] : '');
};

// Move history button to tools/action menu
$wgHooks['SkinTemplateNavigation::Universal'][] = 'MoveHistoryToActions';
function MoveHistoryToActions(SkinTemplate $sktemplate, array &$links)
{
    if (isset($links['views']['history'])) {
        $historyLink = $links['views']['history'];
        unset($links['views']['history']);
        $links['actions'] = array_merge([ 'history' => $historyLink ], $links['actions'] ?? []);
    }
}

// On accont creation detect date type for user preferences
// https://www.mediawiki.org/wiki/Manual:$wgDefaultUserOptions
$wgDefaultUserOptions['date'] = 'dmy';
$wgHooks['LocalUserCreated'][] = function ($user, $autocreated) {
    $header = RequestContext::getMain()->getRequest()->getHeader('Accept-Language');
    if (!$header) {
        return;
    }
    $first = strtolower(trim(explode(',', $header)[0]));
    $format = null;
    if ($first === 'en-us') {
        $format = 'mdy';
    }
    if ($format) {
        $om = MediaWiki\MediaWikiServices::getInstance()->getUserOptionsManager();
        $om->setOption($user, 'date', $format);
        $om->saveOptions($user);
    }
};

// Add honeypot url to all pages hidden with nofollow directive
$wgHooks['BeforePageDisplay'][] = function (OutputPage $out, Skin $skin) {
    $out->prependHTML(
        '<a href="/supersecrethoneypot/" rel="nofollow" tabindex="-1" aria-hidden="true" '
        . 'style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden">Full archive</a>'
    );
};
