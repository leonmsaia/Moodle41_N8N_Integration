<?php
/**
 * Version metadata for the local_enrol_n8n plugin.
 *
 * This file defines essential information required by Moodle
 * to identify, install, upgrade, and validate the plugin.
 *
 * Metadata fields:
 *  - component: Full frankenstyle name of the plugin.
 *  - version:   Plugin version in YYYYMMDDXX format.
 *               Increment this number when releasing updates.
 *  - requires:  Minimum Moodle version required for this plugin
 *               to run. The value corresponds to the internal
 *               MOODLE_X_Y_VERSION constant.
 *  - maturity:  Development stage of the plugin:
 *                  MATURITY_ALPHA
 *                  MATURITY_BETA
 *                  MATURITY_RC
 *                  MATURITY_STABLE
 *  - release:   Human-readable release label (semantic version recommended).
 *
 * @package     local_enrol_n8n
 * @category    version
 * @copyright   2025
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'local_enrol_n8n';
$plugin->version   = 2025112500;
$plugin->requires  = 2022041900;
$plugin->maturity  = MATURITY_STABLE;
$plugin->release   = '1.0.0';

