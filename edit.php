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
 * Edit resource metadata page.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_coursemeta\metadata_manager;
use local_coursemeta\form\metadata_form;

$cmid = required_param('cmid', PARAM_INT);

// Get course module and course.
$cm = get_coursemodule_from_id('', $cmid, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$context = context_module::instance($cmid);

require_login($course, false, $cm);
require_capability('local/coursemeta:manage', $context);

$courseurl = new moodle_url('/course/view.php', ['id' => $course->id]);
$modurl = new moodle_url('/mod/' . $cm->modname . '/view.php', ['id' => $cmid]);

$PAGE->set_url(new moodle_url('/local/coursemeta/edit.php', ['cmid' => $cmid]));
$PAGE->set_context($context);
$PAGE->set_course($course);
$PAGE->set_title(get_string('editmetadata', 'local_coursemeta'));
$PAGE->set_heading($course->fullname);
$PAGE->set_pagelayout('incourse');

// Breadcrumb.
$PAGE->navbar->add($cm->name, $modurl);
$PAGE->navbar->add(get_string('editmetadata', 'local_coursemeta'));

// Load existing metadata.
$existing = metadata_manager::get_by_cmid($cmid);

// Prepare form.
$form = new metadata_form(null, null, 'post', '', ['class' => 'coursemeta-form']);

if ($existing) {
    $form->set_data($existing);
} else {
    $form->set_data([
        'cmid' => $cmid,
        'courseid' => $course->id,
    ]);
}

// Handle form.
if ($form->is_cancelled()) {
    redirect($modurl);
}

if ($data = $form->get_data()) {
    $data->cmid = $cmid;
    $data->courseid = $course->id;
    metadata_manager::save($data);
    redirect(
        $modurl,
        get_string('metadatasaved', 'local_coursemeta'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

// Render page.
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('editmetadata', 'local_coursemeta') . ': ' . $cm->name);

// Show existing auto-populated info if available.
if ($existing) {
    $autocontext = new stdClass();
    $autocontext->identifier = $existing->identifier;
    $autocontext->creator = metadata_manager::get_course_instructors_display((int)$course->id);
    if (empty($autocontext->creator) && !empty($existing->creator)) {
        $autocontext->creator = $existing->creator;
    }
    $autocontext->coursecategory = metadata_manager::get_course_category_display((int)$course->id) ?: '-';
    $autocontext->format = $existing->format ?: '-';
    $autocontext->filesize = metadata_manager::format_filesize((int)($existing->filesize ?? 0));
    $autocontext->url = $existing->url ?: '-';
    $autocontext->date_created = userdate($existing->date_created, get_string('strftimedatefullshort', 'langconfig'));
    $autocontext->date_modified = userdate($existing->date_modified, get_string('strftimedatefullshort', 'langconfig'));

    echo $OUTPUT->render_from_template('local_coursemeta/auto_fields_info', $autocontext);
}

$form->display();
echo $OUTPUT->footer();
