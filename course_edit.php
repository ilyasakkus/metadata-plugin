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
 * Edit course-level metadata page.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_coursemeta\course_metadata_manager;
use local_coursemeta\metadata_manager;
use local_coursemeta\form\course_metadata_form;

$courseid = required_param('courseid', PARAM_INT);

// Get course.
$course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
$context = context_course::instance($courseid);

require_login($course);
require_capability('moodle/course:update', $context);

$courseurl = new moodle_url('/course/view.php', ['id' => $course->id]);
$pageurl = new moodle_url('/local/coursemeta/course_edit.php', ['courseid' => $course->id]);

$PAGE->set_url($pageurl);
$PAGE->set_context($context);
$PAGE->set_course($course);
$PAGE->set_title(get_string('editcoursemetadata', 'local_coursemeta'));
$PAGE->set_heading($course->fullname);
$PAGE->set_pagelayout('incourse');

// Breadcrumb.
$PAGE->navbar->add(get_string('editcoursemetadata', 'local_coursemeta'));

// Load existing metadata.
$existing = course_metadata_manager::get_by_course($courseid);

// Prepare form.
$form = new course_metadata_form(
    $pageurl->out(false),
    ['currentalan' => (int)($existing->alan ?? 0)],
    'post',
    '',
    ['class' => 'coursemeta-form']
);

if ($existing) {
    if (empty($existing->courseid)) {
        $existing->courseid = $courseid;
    }
    $form->set_data($existing);
} else {
    $form->set_data([
        'courseid' => $course->id,
        'title' => $course->fullname,
        'description' => strip_tags($course->summary)
    ]);
}

// Handle form.
if ($form->is_cancelled()) {
    redirect($courseurl);
}

if ($data = $form->get_data()) {
    $data->courseid = $course->id;
    course_metadata_manager::save($data);
    redirect(
        $courseurl,
        get_string('coursemetadatasaved', 'local_coursemeta'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

// Render page.
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('editcoursemetadata', 'local_coursemeta'));

// Show existing auto-populated info if available.
if ($existing) {
    $autocontext = new stdClass();
    $autocontext->identifier = $existing->identifier;
    $autocontext->creator = metadata_manager::get_course_instructors_display((int)$courseid);
    if (empty($autocontext->creator) && !empty($existing->creator)) {
        $autocontext->creator = $existing->creator;
    }
    $autocontext->coursecategory = metadata_manager::get_course_category_display((int)$courseid) ?: '-';
    $autocontext->date_created = userdate($existing->date_created, get_string('strftimedatefullshort', 'langconfig'));
    $autocontext->date_modified = userdate($existing->date_modified, get_string('strftimedatefullshort', 'langconfig'));

    // Re-use template, but hide resource-specific formats.
    $autocontext->format = '-';
    $autocontext->filesize = '-';
    $autocontext->url = '-';

    echo $OUTPUT->render_from_template('local_coursemeta/auto_fields_info', $autocontext);
}

$form->display();
echo $OUTPUT->footer();
