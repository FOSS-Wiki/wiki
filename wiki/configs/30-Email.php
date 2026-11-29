<?php

/**
 * Email System Configuration
 *
 * PHP version 8.5
 *
 * @category Configuration
 * @package  FOSS-Wiki
 * @author   atmois <info@atmois.com>
 * @license  https://www.apache.org/licenses/LICENSE-2.0 Apache-2.0
 * @link     https://foss.wiki
 */

// https://www.mediawiki.org/wiki/Manual:$wgEnableEmail
$wgEnableEmail = true;

// https://www.mediawiki.org/wiki/Manual:$wgEnableUserEmail
$wgEnableUserEmail = true;

// https://www.mediawiki.org/wiki/Manual:$wgEmergencyContact
$wgEmergencyContact = $env('EMERGENCY_EMAIL', 'noreply@invalid.invalid');

// https://www.mediawiki.org/wiki/Manual:$wgPasswordSender
$wgPasswordSender = $env('SMTP_SENDER', 'noreply@invalid.invalid');

// https://www.mediawiki.org/wiki/Manual:$wgEmailAuthentication
$wgEmailAuthentication = true;

// https://www.mediawiki.org/wiki/Manual:$wgEmailConfirmToEdit
$wgEmailConfirmToEdit = false;

$wgSMTP = [
  "host"      => $env('SMTP_HOST', ''),
  "IDHost"    => $env('SMTP_DOMAIN', ''),
  "localhost" => $env('SMTP_DOMAIN', ''),
  "port"      => (int)$env('SMTP_PORT', '587'),
  "auth"      => true,
  "username"  => $env('SMTP_USERNAME', ''),
  "password"  => $env('SMTP_PASSWORD', ''),
];
