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
 * Admin settings for local_coursemeta.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_coursemeta', get_string('pluginname', 'local_coursemeta'));

    // Default license.
    $licenses = [
        ''                 => get_string('license_none', 'local_coursemeta'),
        'cc-by-4.0'       => 'CC BY 4.0',
        'cc-by-sa-4.0'    => 'CC BY-SA 4.0',
        'cc-by-nc-4.0'    => 'CC BY-NC 4.0',
        'cc-by-nc-sa-4.0' => 'CC BY-NC-SA 4.0',
        'cc-by-nd-4.0'    => 'CC BY-ND 4.0',
        'cc-by-nc-nd-4.0' => 'CC BY-NC-ND 4.0',
        'cc0-1.0'         => 'CC0 1.0',
        'gfdl'            => 'GNU FDL',
        'mit'             => 'MIT',
    ];

    $settings->add(new admin_setting_configselect(
        'local_coursemeta/default_license',
        get_string('settings_default_license', 'local_coursemeta'),
        get_string('settings_default_license_desc', 'local_coursemeta'),
        'cc-by-sa-4.0',
        $licenses
    ));

    // Show metadata badge on resource pages.
    $settings->add(new admin_setting_configcheckbox(
        'local_coursemeta/show_in_course',
        get_string('settings_show_in_course', 'local_coursemeta'),
        get_string('settings_show_in_course_desc', 'local_coursemeta'),
        1
    ));

    $ADMIN->add('localplugins', $settings);
}
