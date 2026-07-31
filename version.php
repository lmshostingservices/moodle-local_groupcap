<?php
defined('MOODLE_INTERNAL') || die();

$plugin->component = 'local_groupcap';
$plugin->version   = 2026072300214;
$plugin->requires  = 2022041900;
$plugin->maturity  = MATURITY_STABLE;
$plugin->release   = '1.0.12'; // FIX: unlock_verifier no longer caches negative results — unlock is picked up immediately on next page load after payment. Added permanent DB flag so once unlocked it never hits the API again. No DB schema changes.
