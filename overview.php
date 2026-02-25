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
 * Course-level metadata overview page.
 *
 * Shows a summary of all resource metadata for a given course.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_coursemeta\metadata_manager;

$courseid = required_param('courseid', PARAM_INT);

$course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
$context = context_course::instance($courseid);

require_login($course);
require_capability('moodle/course:update', $context);

$PAGE->set_url(new moodle_url('/local/coursemeta/overview.php', ['courseid' => $courseid]));
$PAGE->set_context($context);
$PAGE->set_course($course);
$PAGE->set_title(get_string('coursemeta_overview', 'local_coursemeta'));
$PAGE->set_heading($course->fullname);
$PAGE->set_pagelayout('incourse');

// Breadcrumb.
$PAGE->navbar->add(get_string('coursemeta_overview', 'local_coursemeta'));

// Get all metadata for this course.
$allmetadata = metadata_manager::get_by_course($courseid);

// Get all course modules for this course to map cmid -> module info.
$modinfo = get_fast_modinfo($course);

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('coursemeta_overview', 'local_coursemeta'));

if (empty($allmetadata)) {
    // No metadata yet - show info and instructions.
    echo html_writer::div(
        html_writer::tag('i', '', ['class' => 'fa fa-info-circle']) . ' ' .
        get_string('overview_no_metadata', 'local_coursemeta'),
        'alert alert-info'
    );
    echo html_writer::div(
        get_string('overview_instructions', 'local_coursemeta'),
        'alert alert-secondary mt-2'
    );
} else {
    // Build summary stats.
    $totalresources = count($allmetadata);
    $licensedcount = 0;
    foreach ($allmetadata as $meta) {
        if (!empty($meta->license)) {
            $licensedcount++;
        }
    }

    // Stats bar.
    echo html_writer::start_div('coursemeta-overview-stats d-flex flex-wrap gap-3 mb-4');

    echo html_writer::div(
        html_writer::tag('div',
            html_writer::tag('i', '', ['class' => 'fa fa-database mr-1']) .
            get_string('overview_total_resources', 'local_coursemeta'),
            ['class' => 'small text-muted']
        ) .
        html_writer::tag('div', $totalresources, ['class' => 'h4 mb-0 font-weight-bold']),
        'card p-3 flex-fill text-center'
    );

    echo html_writer::div(
        html_writer::tag('div',
            html_writer::tag('i', '', ['class' => 'fa fa-balance-scale mr-1']) .
            get_string('overview_licensed_resources', 'local_coursemeta'),
            ['class' => 'small text-muted']
        ) .
        html_writer::tag('div', $licensedcount . ' / ' . $totalresources, ['class' => 'h4 mb-0 font-weight-bold']),
        'card p-3 flex-fill text-center'
    );

    echo html_writer::end_div();

    // Table of metadata.
    $table = new html_table();
    $table->head = [
        get_string('overview_col_resource', 'local_coursemeta'),
        get_string('meta_title', 'local_coursemeta'),
        get_string('license', 'local_coursemeta'),
        get_string('learning_resource_type', 'local_coursemeta'),
        get_string('keywords', 'local_coursemeta'),
        get_string('contentdatemodified', 'local_coursemeta'),
        '', // Actions column.
    ];
    $table->attributes['class'] = 'table table-striped table-hover generaltable';

    $resourcetypes = metadata_manager::get_resource_types();
    $licenses = metadata_manager::get_available_licenses();

    foreach ($allmetadata as $meta) {
        // Try to get module name.
        $resourcename = '-';
        $resourcelink = '#';
        try {
            $cminfo = $modinfo->get_cm($meta->cmid);
            $resourcename = $cminfo->get_formatted_name();
            $resourcelink = $cminfo->url ? $cminfo->url->out(false) : '#';
        } catch (\Exception $e) {
            $resourcename = get_string('overview_deleted_resource', 'local_coursemeta') . ' (cmid: ' . $meta->cmid . ')';
        }

        // License display.
        $licensedisplay = '-';
        if (!empty($meta->license)) {
            $licenseinfo = metadata_manager::get_license_info($meta->license);
            if ($licenseinfo) {
                $licensedisplay = html_writer::tag('span', $licenseinfo->name,
                    ['class' => 'badge', 'style' => 'background-color:' . $licenseinfo->color . ';color:#fff;']);
            } else {
                $licensedisplay = $meta->license;
            }
        }

        // Resource type display.
        $typedisplay = '-';
        if (!empty($meta->learning_resource_type) && isset($resourcetypes[$meta->learning_resource_type])) {
            $typedisplay = $resourcetypes[$meta->learning_resource_type];
        }

        // Keywords display.
        $keywordsdisplay = '-';
        if (!empty($meta->keywords)) {
            $kws = array_map('trim', explode(',', $meta->keywords));
            $badges = [];
            foreach ($kws as $kw) {
                if (!empty($kw)) {
                    $badges[] = html_writer::tag('span', s($kw), ['class' => 'badge badge-secondary mr-1 mb-1']);
                }
            }
            $keywordsdisplay = implode(' ', $badges);
        }

        // Date modified.
        $datemodified = userdate($meta->date_modified, get_string('strftimedatefullshort', 'langconfig'));

        // Edit link.
        $editurl = new moodle_url('/local/coursemeta/edit.php', ['cmid' => $meta->cmid]);
        $editlink = html_writer::link($editurl,
            html_writer::tag('i', '', ['class' => 'fa fa-pencil']) . ' ' .
            get_string('edit'),
            ['class' => 'btn btn-sm btn-outline-primary']
        );

        $table->data[] = [
            html_writer::link($resourcelink, s($resourcename)),
            s($meta->title ?? '-'),
            $licensedisplay,
            $typedisplay,
            $keywordsdisplay,
            $datemodified,
            $editlink,
        ];
    }

    echo html_writer::table($table);
}

// List resources without metadata.
$allcms = $modinfo->get_cms();
$metadatacmids = [];
foreach ($allmetadata as $meta) {
    $metadatacmids[$meta->cmid] = true;
}

$missingcms = [];
foreach ($allcms as $cm) {
    if (!$cm->uservisible) {
        continue;
    }
    if (!isset($metadatacmids[$cm->id])) {
        $missingcms[] = $cm;
    }
}

if (!empty($missingcms)) {
    echo html_writer::tag('h4',
        html_writer::tag('i', '', ['class' => 'fa fa-exclamation-triangle text-warning mr-1']) .
        get_string('overview_missing_metadata', 'local_coursemeta') . ' (' . count($missingcms) . ')',
        ['class' => 'mt-4 mb-3']
    );

    echo html_writer::start_tag('ul', ['class' => 'list-group']);
    foreach ($missingcms as $cm) {
        $addurl = new moodle_url('/local/coursemeta/edit.php', ['cmid' => $cm->id]);
        $addlink = html_writer::link($addurl,
            html_writer::tag('i', '', ['class' => 'fa fa-plus']) . ' ' .
            get_string('overview_add_metadata', 'local_coursemeta'),
            ['class' => 'btn btn-sm btn-outline-success float-right']
        );
        echo html_writer::tag('li',
            html_writer::tag('span', s($cm->get_formatted_name()), ['class' => 'font-weight-bold']) .
            html_writer::tag('span', ' (' . $cm->modname . ')', ['class' => 'text-muted']) .
            $addlink,
            ['class' => 'list-group-item d-flex justify-content-between align-items-center']
        );
    }
    echo html_writer::end_tag('ul');
}

echo $OUTPUT->footer();
