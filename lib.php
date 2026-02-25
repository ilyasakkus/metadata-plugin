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
 * Lib functions for local_coursemeta.
 *
 * Hooks into the course module edit form to inject metadata fields
 * directly into any activity/resource settings page.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Inject metadata fields directly into the course module edit form.
 *
 * This is called by Moodle core when building any activity/resource settings form.
 * The fields appear as a new section (header) at the bottom of the form.
 *
 * @param moodleform_mod $formwrapper The form wrapper (moodleform_mod instance).
 * @param MoodleQuickForm $mform The actual form object.
 */
function local_coursemeta_coursemodule_standard_elements($formwrapper, $mform) {
    global $COURSE;

    $cm = $formwrapper->get_coursemodule();

    // ---- Section Header ----
    $mform->addElement('header', 'coursemetaheader',
        get_string('coursemeta', 'local_coursemeta'));
    $mform->setExpanded('coursemetaheader', true);

    // ---- Title ----
    $mform->addElement('text', 'coursemeta_title',
        get_string('meta_title', 'local_coursemeta'),
        ['size' => 60, 'maxlength' => 255]);
    $mform->setType('coursemeta_title', PARAM_TEXT);
    $mform->addHelpButton('coursemeta_title', 'meta_title', 'local_coursemeta');

    // ---- Description ----
    $mform->addElement('textarea', 'coursemeta_description',
        get_string('meta_description', 'local_coursemeta'),
        ['rows' => 3, 'cols' => 60, 'maxlength' => 200]);
    $mform->setType('coursemeta_description', PARAM_TEXT);
    $mform->addHelpButton('coursemeta_description', 'meta_description', 'local_coursemeta');

    // ---- License ----
    $licenses = \local_coursemeta\metadata_manager::get_available_licenses();
    $mform->addElement('select', 'coursemeta_license',
        get_string('license', 'local_coursemeta'), $licenses);
    $mform->addHelpButton('coursemeta_license', 'license', 'local_coursemeta');
    $mform->setType('coursemeta_license', PARAM_ALPHANUMEXT);

    // Default license from plugin settings.
    $defaultlicense = get_config('local_coursemeta', 'default_license');
    $mform->setDefault('coursemeta_license', $defaultlicense ?: 'cc-by-sa-4.0');

    // ---- Keywords ----
    $mform->addElement('textarea', 'coursemeta_keywords',
        get_string('keywords', 'local_coursemeta'),
        ['rows' => 2, 'cols' => 60]);
    $mform->setType('coursemeta_keywords', PARAM_TEXT);
    $mform->addHelpButton('coursemeta_keywords', 'keywords', 'local_coursemeta');

    // ---- Learning Resource Type ----
    $types = \local_coursemeta\metadata_manager::get_resource_types();
    $mform->addElement('select', 'coursemeta_learning_resource_type',
        get_string('learning_resource_type', 'local_coursemeta'), $types);
    $mform->addHelpButton('coursemeta_learning_resource_type', 'learning_resource_type', 'local_coursemeta');
    $mform->setType('coursemeta_learning_resource_type', PARAM_ALPHANUMEXT);

    // ---- Info box ----
    $mform->addElement('static', 'coursemeta_auto_info', '',
        '<div class="alert alert-info mt-2">' .
        '<i class="fa fa-info-circle"></i> ' .
        get_string('auto_fields_info', 'local_coursemeta') .
        '</div>'
    );

    // ---- Load existing data when editing ----
    if ($cm) {
        $existing = \local_coursemeta\metadata_manager::get_by_cmid($cm->id);
        if ($existing) {
            $mform->setDefault('coursemeta_title', $existing->title);
            $mform->setDefault('coursemeta_description', $existing->description);
            $mform->setDefault('coursemeta_license', $existing->license);
            $mform->setDefault('coursemeta_keywords', $existing->keywords);
            $mform->setDefault('coursemeta_learning_resource_type', $existing->learning_resource_type);
        }
    }
}

/**
 * Validate metadata fields in the module form.
 *
 * @param array $data Form data.
 * @param array $files Form files.
 * @return array Validation errors.
 */
function local_coursemeta_coursemodule_validation($data, $files) {
    // Moodle's coursemodule_validation callback actually passes 3 arguments:
    // 1. $mform
    // 2. $data
    // 3. $files
    // We handle the function signature dynamically to be safe depending on Moodle version,
    // but standard behavior is 3 arguments for this specific callback.
    if (func_num_args() >= 3) {
        $data = func_get_arg(1);
    }
    
    $errors = [];

    // Description max 200 characters.
    if (is_array($data) && !empty($data['coursemeta_description']) && \core_text::strlen($data['coursemeta_description']) > 200) {
        $errors['coursemeta_description'] = get_string('description_too_long', 'local_coursemeta');
    }

    return $errors;
}

/**
 * Save metadata after module form is submitted.
 *
 * Called by Moodle core after a course module is created or updated.
 * $data->coursemodule contains the cmid.
 *
 * @param stdClass $data The form data (includes coursemodule id).
 * @param stdClass $course The course object.
 * @return stdClass The (possibly modified) data object.
 */
function local_coursemeta_coursemodule_edit_post_actions($data, $course) {

    // coursemodule is the cmid assigned by Moodle after insert/update.
    if (empty($data->coursemodule)) {
        return $data;
    }

    $cmid = $data->coursemodule;

    // Build the metadata object.
    $meta = new stdClass();
    $meta->cmid = $cmid;
    $meta->courseid = $course->id;
    $meta->title = $data->coursemeta_title ?? '';
    $meta->description = $data->coursemeta_description ?? '';
    $meta->license = $data->coursemeta_license ?? '';
    $meta->keywords = $data->coursemeta_keywords ?? '';
    $meta->learning_resource_type = $data->coursemeta_learning_resource_type ?? '';

    // Only save if at least a title is provided.
    if (!empty(trim($meta->title))) {
        \local_coursemeta\metadata_manager::save($meta);
    }

    return $data;
}

// =========================================================================
// Navigation hooks (kept for convenience links).
// =========================================================================

/**
 * Extend module settings navigation with a direct metadata edit link.
 *
 * @param settings_navigation $settingsnav
 * @param context $context
 */
function local_coursemeta_extend_settings_navigation(settings_navigation $settingsnav, context $context) {
    if ($context->contextlevel !== CONTEXT_MODULE) {
        return;
    }

    if (!has_capability('local/coursemeta:manage', $context)) {
        return;
    }

    $modulesettings = $settingsnav->find('modulesettings', navigation_node::TYPE_SETTING);
    if (!$modulesettings) {
        return;
    }

    $cmid = $context->instanceid;
    $url = new moodle_url('/local/coursemeta/edit.php', ['cmid' => $cmid]);

    $modulesettings->add(
        get_string('editmetadata', 'local_coursemeta'),
        $url,
        navigation_node::TYPE_SETTING,
        null,
        'local_coursemeta_edit',
        new pix_icon('i/settings', '')
    );
}

/**
 * Add links to the course navigation.
 *
 * @param navigation_node $parentnode
 * @param stdClass $course
 * @param context_course $context
 */
function local_coursemeta_extend_navigation_course(navigation_node $parentnode, stdClass $course, context_course $context) {
    if (has_capability('moodle/course:update', $context)) {
        // Link to edit course-level metadata.
        $editurl = new moodle_url('/local/coursemeta/course_edit.php', ['courseid' => $course->id]);
        $parentnode->add(
            get_string('editcoursemetadata', 'local_coursemeta'),
            $editurl,
            navigation_node::TYPE_SETTING,
            null,
            'local_coursemeta_course_edit',
            new pix_icon('i/settings', '')
        );

        // Link to resource metadata overview.
        $overviewurl = new moodle_url('/local/coursemeta/overview.php', ['courseid' => $course->id]);
        $parentnode->add(
            get_string('coursemeta_overview', 'local_coursemeta'),
            $overviewurl,
            navigation_node::TYPE_SETTING,
            null,
            'local_coursemeta_overview',
            new pix_icon('i/settings', '')
        );
    }
}

// =========================================================================
// Badge display on resource and course pages.
// =========================================================================

/**
 * Show metadata badge on module and course pages.
 *
 * @return string HTML content.
 */
function local_coursemeta_before_standard_top_of_body_html() {
    global $PAGE, $OUTPUT;

    $showincourse = get_config('local_coursemeta', 'show_in_course');
    if ($showincourse === '0') {
        return '';
    }

    // 1. Course Module context (Resource/Activity)
    if ($PAGE->context->contextlevel === CONTEXT_MODULE) {
        if (!has_capability('local/coursemeta:view', $PAGE->context)) {
            return '';
        }
        $cmid = $PAGE->context->instanceid;
        $context = \local_coursemeta\metadata_manager::get_badge_context($cmid);
        if (!$context) {
            return '';
        }
        return $OUTPUT->render_from_template('local_coursemeta/metadata_badge', $context);
    }

    // 2. Course context (Main Course Page)
    if ($PAGE->context->contextlevel === CONTEXT_COURSE && $PAGE->pagelayout === 'course') {
        // Only show on the main course page (view.php).
        $courseid = $PAGE->context->instanceid;
        $context = \local_coursemeta\course_metadata_manager::get_badge_context($courseid);
        if (!$context) {
            return '';
        }
        return $OUTPUT->render_from_template('local_coursemeta/metadata_badge', $context);
    }

    return '';
}
