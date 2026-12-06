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
 * Manager class for course-level metadata operations.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_coursemeta;

defined('MOODLE_INTERNAL') || die();

/**
 * Manages course-level metadata CRUD operations and template context generation.
 */
class course_metadata_manager {

    /** @var string Database table name for course metadata. */
    const TABLE = 'local_coursecore_meta';

    /**
     * Get available course difficulty levels.
     *
     * @return array Difficulty code => display label.
     */
    public static function get_difficulty_levels(): array {
        return [
            'beginner' => get_string('difficulty_level_beginner', 'local_coursemeta'),
            'intermediate' => get_string('difficulty_level_intermediate', 'local_coursemeta'),
            'advanced' => get_string('difficulty_level_advanced', 'local_coursemeta'),
        ];
    }

    /**
     * Defaults shared by the first edit and the course card before its first save.
     *
     * @param \stdClass $course Moodle course record.
     * @return \stdClass Course metadata defaults.
     */
    public static function get_defaults(\stdClass $course): \stdClass {
        $license = get_config('local_coursemeta', 'default_license');
        return (object)[
            'courseid' => $course->id,
            'title' => $course->fullname,
            'description' => html_entity_decode(strip_tags((string)$course->summary), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'license' => $license === false ? 'cc-by-sa-4.0' : $license,
            'difficulty_level' => 'beginner',
            'date_created' => $course->timecreated,
            'date_modified' => $course->timemodified,
        ];
    }

    /**
     * Get metadata record for a course.
     *
     * @param int $courseid Course ID.
     * @return object|false The metadata record or false if not found.
     */
    public static function get_by_course(int $courseid) {
        global $DB;
        return $DB->get_record(self::TABLE, ['courseid' => $courseid]);
    }

    /**
     * Save or update course-level metadata.
     * Auto-populates system fields like dates, UUID, and creator on save.
     *
     * @param object $data Form data (must contain courseid and manual fields).
     * @return int The record ID.
     */
    public static function save(object $data): int {
        global $DB;

        $now = time();
        $existing = self::get_by_course($data->courseid);

        // Auto-populate creator from active instructors in course participants.
        $data->creator = metadata_manager::get_course_instructors_display((int)$data->courseid, $existing->creator ?? '');

        if ($existing) {
            $data->id = $existing->id;
            $data->identifier = $existing->identifier;
            $data->date_created = $existing->date_created;
            $data->date_modified = $now;
            $DB->update_record(self::TABLE, $data);
            return $data->id;
        } else {
            $data->identifier = metadata_manager::generate_uuid();
            $data->date_created = $now;
            $data->date_modified = $now;
            return $DB->insert_record(self::TABLE, $data);
        }
    }

    /**
     * Delete course metadata for a specific course.
     *
     * @param int $courseid Course ID.
     * @return bool True on success.
     */
    public static function delete_by_course(int $courseid): bool {
        global $DB;
        return $DB->delete_records(self::TABLE, ['courseid' => $courseid]);
    }

    /**
     * Build template context for the course metadata badge display.
     *
     * @param int $courseid Course ID.
     * @return object|null Template context or null if the course does not exist.
     */
    public static function get_badge_context(int $courseid): ?object {
        global $DB;

        $meta = self::get_by_course($courseid);
        if (!$meta) {
            $course = $DB->get_record('course', ['id' => $courseid], 'id, fullname, summary, timecreated, timemodified');
            if (!$course) {
                return null;
            }
            $meta = self::get_defaults($course);
        }

        $context = new \stdClass();
        $context->has_metadata = true;
        $context->is_course_meta = true; // Flag for template display differences if needed
        $context->identifier = $meta->identifier ?? '';

        // Title.
        if (!empty($meta->title)) {
            $context->has_title = true;
            $context->title = $meta->title;
        }

        // Description.
        if (!empty($meta->description)) {
            $context->has_description = true;
            $context->description = $meta->description;
        }

        // License.
        if (!empty($meta->license)) {
            $licenseinfo = metadata_manager::get_license_info($meta->license);
            if ($licenseinfo) {
                $context->has_license = true;
                $context->license_name = $licenseinfo->name;
                $context->license_url = $licenseinfo->url;
                $context->license_color = $licenseinfo->color;
                $context->license_icons = [];
                foreach ($licenseinfo->icons as $icon) {
                    $context->license_icons[] = ['icon' => $icon];
                }
            }
        }

        // Keywords.
        if (!empty($meta->keywords)) {
            $context->has_keywords = true;
            $kws = array_map('trim', explode(',', $meta->keywords));
            $context->keywords = [];
            foreach ($kws as $kw) {
                if (!empty($kw)) {
                    $context->keywords[] = ['keyword' => $kw];
                }
            }
        }

        // Difficulty level.
        if (!empty($meta->difficulty_level)) {
            $context->has_difficulty_level = true;
            $levels = self::get_difficulty_levels();
            $context->difficulty_level = $levels[$meta->difficulty_level] ?? $meta->difficulty_level;
        }

        // Auto-populated fields.
        $creatorinfo = metadata_manager::get_course_instructors_profiled_display($courseid);
        $creator = $creatorinfo->html;
        if (empty($creator) && !empty($meta->creator)) {
            $creator = s($meta->creator); // Backward-compatible fallback.
        }

        if (!empty($creator)) {
            $context->has_creator = true;
            $context->creator = $creator;
        }

        if (!empty($creatorinfo->avatarurl)) {
            $context->has_creator_avatar = true;
            $context->creator_avatar_url = $creatorinfo->avatarurl;
            $context->creator_avatar_alt = $creatorinfo->avataralt;
        }

        if (!empty($creatorinfo->profiles)) {
            $context->has_creator_profiles = true;
            $context->creator_profiles = $creatorinfo->profiles;
            $context->creator_profile_api_url = metadata_manager::ACADEMIC_PROFILE_API_URL;
        }

        $coursecategory = metadata_manager::get_course_category_display($courseid);
        if (!empty($coursecategory)) {
            $context->has_course_category = true;
            $context->course_category = $coursecategory;
        }

        if (!empty($meta->date_created)) {
            $context->date_created = userdate($meta->date_created, get_string('strftimedatefullshort', 'langconfig'));
        }
        if (!empty($meta->date_modified)) {
            $context->date_modified = userdate($meta->date_modified, get_string('strftimedatefullshort', 'langconfig'));
        }

        // Strings for template.
        $context->str_title = get_string('coursemeta_course_title', 'local_coursemeta');
        $context->str_license = get_string('licensedunder', 'local_coursemeta');
        $context->str_creator = get_string('contentcreator', 'local_coursemeta');
        $context->str_keywords = get_string('contentkeywords', 'local_coursemeta');
        $context->str_course_category = get_string('coursecategory', 'local_coursemeta');
        $context->str_difficulty_level = get_string('difficulty_level', 'local_coursemeta');
        $context->str_date_created = get_string('contentdatecreated', 'local_coursemeta');
        $context->str_date_modified = get_string('contentdatemodified', 'local_coursemeta');
        $context->str_identifier = get_string('contentidentifier', 'local_coursemeta');

        return $context;
    }
}
