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
 * English language strings for local_coursemeta.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Open Courseware Metadata';
$string['coursemeta'] = 'OER Metadata';
$string['editmetadata'] = 'Edit OER Metadata';
$string['viewmetadata'] = 'View OER Metadata';
$string['coursemeta_overview'] = 'OER Metadata Overview';

// Form headers.
$string['resource_info_header'] = 'Resource Information';

// Form fields (manual).
$string['meta_title'] = 'Title';
$string['meta_title_help'] = 'A short, descriptive title for this resource.';
$string['meta_description'] = 'Description';
$string['meta_description_help'] = 'A short description of this resource (max 200 characters).';
$string['license'] = 'License';
$string['license_help'] = 'Select the open license for this resource. CC BY-SA 4.0 is recommended.';
$string['keywords'] = 'Keywords';
$string['keywords_help'] = 'Enter 5-10 comma-separated keywords describing this resource.';
$string['learning_resource_type'] = 'Resource Type';
$string['learning_resource_type_help'] = 'Select the type of learning resource.';
$string['alan'] = 'Area';
$string['alan_help'] = 'Select one of the areas under the "Müfredat Dışı" category.';
$string['alan_select'] = '-- Select an area --';
$string['alan_invalid'] = 'Please select a valid area from the list.';
$string['difficulty_level'] = 'Difficulty Level';
$string['difficulty_level_beginner'] = 'Beginner';
$string['difficulty_level_intermediate'] = 'Intermediate';
$string['difficulty_level_advanced'] = 'Advanced';

// License names.
$string['license_none'] = '-- Select a license --';
$string['license_cc_by_4'] = 'Creative Commons Attribution 4.0 (CC BY)';
$string['license_cc_by_sa_4'] = 'Creative Commons Attribution-ShareAlike 4.0 (CC BY-SA)';
$string['license_cc_by_nc_4'] = 'Creative Commons Attribution-NonCommercial 4.0 (CC BY-NC)';
$string['license_cc_by_nc_sa_4'] = 'Creative Commons Attribution-NonCommercial-ShareAlike 4.0 (CC BY-NC-SA)';
$string['license_cc_by_nd_4'] = 'Creative Commons Attribution-NoDerivatives 4.0 (CC BY-ND)';
$string['license_cc_by_nc_nd_4'] = 'Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 (CC BY-NC-ND)';
$string['license_cc0_1'] = 'CC0 1.0 Universal (Public Domain Dedication)';
$string['license_gfdl'] = 'GNU Free Documentation License (GFDL)';
$string['license_mit'] = 'MIT License';

// Resource types.
$string['resource_type_none'] = '-- Select type --';
$string['resource_type_pdf'] = 'PDF Document';
$string['resource_type_video'] = 'Video';
$string['resource_type_presentation'] = 'Presentation';
$string['resource_type_quiz'] = 'Quiz / Exam';
$string['resource_type_assignment'] = 'Assignment';
$string['resource_type_interactive'] = 'Interactive Content';
$string['resource_type_audio'] = 'Audio Recording';
$string['resource_type_image'] = 'Image';
$string['resource_type_webpage'] = 'Web Page';
$string['resource_type_other'] = 'Other';

// Messages.
$string['metadatasaved'] = 'Resource metadata has been saved successfully.';
$string['nopermission'] = 'You do not have permission to manage resource metadata.';
$string['nometadata'] = 'No metadata has been defined for this resource yet.';
$string['description_too_long'] = 'Description must be 200 characters or fewer.';
$string['auto_fields_info'] = 'The following fields are automatically populated by the system: Identifier (UUID), Creator, Course Category, Date Created, Date Modified, Format (MIME type), File Size, and URL.';

// Badge / display labels.
$string['oer_info_title'] = 'Open Educational Resource';
$string['licensedunder'] = 'License';
$string['contentcreator'] = 'Instructor';
$string['contentformat'] = 'Format';
$string['contentfilesize'] = 'File Size';
$string['contentkeywords'] = 'Keywords';
$string['contentresourcetype'] = 'Resource Type';
$string['coursecategory'] = 'Course Category';
$string['contentdatecreated'] = 'Created';
$string['contentdatemodified'] = 'Modified';
$string['contentidentifier'] = 'License';

// Auto-fields info panel.
$string['auto_panel_title'] = 'System Information (auto-populated)';

// Overview page.
$string['overview_no_metadata'] = 'No metadata has been defined for any resource in this course yet.';
$string['overview_instructions'] = 'To add metadata, go to any resource or activity, then in the settings menu click "Edit OER Metadata".';
$string['overview_total_resources'] = 'Total Resources with Metadata';
$string['overview_licensed_resources'] = 'Licensed Resources';
$string['overview_col_resource'] = 'Resource';
$string['overview_missing_metadata'] = 'Resources Without Metadata';
$string['overview_add_metadata'] = 'Add Metadata';
$string['overview_deleted_resource'] = 'Deleted Resource';

// Settings.
$string['settings_default_license'] = 'Default license';
$string['settings_default_license_desc'] = 'The default license pre-selected when editing resource metadata.';
$string['settings_show_in_course'] = 'Show metadata badge on resource pages';
$string['settings_show_in_course_desc'] = 'When enabled, metadata and license badge will be displayed on resource pages.';

// Course-level metadata.
$string['editcoursemetadata'] = 'Edit Course Metadata';
$string['course_info_header'] = 'Course Metadata Information';
$string['course_auto_fields_info'] = 'The following fields are automatically populated: Identifier (UUID), Creator, Course Category, Date Created, and Date Modified.';
$string['coursemetadatasaved'] = 'Course metadata has been saved successfully.';
$string['coursemeta_course_title'] = 'Course Metadata';
