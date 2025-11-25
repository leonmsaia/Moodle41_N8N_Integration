<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Plugin settings for local_enrol_n8n.
 *
 * @package     local_enrol_n8n
 * @category    admin
 * @copyright   2025
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    // Create "Integrations and Automations" category if it doesn't exist.
    $categoryname = 'integrations';
    
    // Check if category already exists, if not create it.
    if (!$ADMIN->locate($categoryname)) {
        $ADMIN->add('root', new admin_category($categoryname, new lang_string('integrations_category', 'local_enrol_n8n')));
    }

    // Create the settings page.
    $settings = new admin_settingpage('local_enrol_n8n', get_string('pluginname', 'local_enrol_n8n'));

    // General information heading.
    $name = 'local_enrol_n8n/general_info';
    $heading = get_string('general_info', 'local_enrol_n8n');
    $information = get_string('general_info_desc', 'local_enrol_n8n');
    $setting = new admin_setting_heading($name, $heading, $information);
    $settings->add($setting);

    // Endpoint URL setting.
    $name = 'local_enrol_n8n/endpointurl';
    $title = get_string('endpointurl', 'local_enrol_n8n');
    $description = get_string('endpointurl_desc', 'local_enrol_n8n');
    $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_URL);
    $settings->add($setting);

    // Optional authentication header.
    $name = 'local_enrol_n8n/authheader';
    $title = get_string('authheader', 'local_enrol_n8n');
    $description = get_string('authheader_desc', 'local_enrol_n8n');
    $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_TEXT);
    $settings->add($setting);

    // Data format heading.
    $name = 'local_enrol_n8n/data_format_info';
    $heading = get_string('data_format_info', 'local_enrol_n8n');
    $information = get_string('data_format_info_desc', 'local_enrol_n8n');
    $setting = new admin_setting_heading($name, $heading, $information);
    $settings->add($setting);

    // Test connection button (informational).
    $name = 'local_enrol_n8n/test_info';
    $heading = get_string('test_info', 'local_enrol_n8n');
    $information = get_string('test_info_desc', 'local_enrol_n8n');
    $setting = new admin_setting_heading($name, $heading, $information);
    $settings->add($setting);

    // Add settings page to the integrations category.
    $ADMIN->add($categoryname, $settings);
}

