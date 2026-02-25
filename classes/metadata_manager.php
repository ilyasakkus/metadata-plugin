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
 * Metadata manager class for resource-level CRUD operations.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_coursemeta;

defined('MOODLE_INTERNAL') || die();

/**
 * Manages resource-level metadata CRUD operations and auto-population.
 */
class metadata_manager {

    /** @var string Database table name. */
    const TABLE = 'local_coursemeta';

    /**
     * Generate a UUID v4.
     *
     * @return string UUID v4 string.
     */
    public static function generate_uuid(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // Version 4.
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // Variant.
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Get all available licenses.
     *
     * @return array Associative array of license_code => display name.
     */
    public static function get_available_licenses(): array {
        return [
            ''                 => get_string('license_none', 'local_coursemeta'),
            'cc-by-4.0'       => get_string('license_cc_by_4', 'local_coursemeta'),
            'cc-by-sa-4.0'    => get_string('license_cc_by_sa_4', 'local_coursemeta'),
            'cc-by-nc-4.0'    => get_string('license_cc_by_nc_4', 'local_coursemeta'),
            'cc-by-nc-sa-4.0' => get_string('license_cc_by_nc_sa_4', 'local_coursemeta'),
            'cc-by-nd-4.0'    => get_string('license_cc_by_nd_4', 'local_coursemeta'),
            'cc-by-nc-nd-4.0' => get_string('license_cc_by_nc_nd_4', 'local_coursemeta'),
            'cc0-1.0'         => get_string('license_cc0_1', 'local_coursemeta'),
            'gfdl'            => get_string('license_gfdl', 'local_coursemeta'),
            'mit'             => get_string('license_mit', 'local_coursemeta'),
        ];
    }

    /**
     * Get license details (name, URL, icon classes, color).
     *
     * @param string $licensecode The license code.
     * @return object|null License info object.
     */
    public static function get_license_info(string $licensecode): ?object {
        $licenses = [
            'cc-by-4.0' => (object)[
                'name' => 'CC BY 4.0', 'url' => 'https://creativecommons.org/licenses/by/4.0/',
                'icons' => ['cc', 'by'], 'color' => '#4CAF50',
            ],
            'cc-by-sa-4.0' => (object)[
                'name' => 'CC BY-SA 4.0', 'url' => 'https://creativecommons.org/licenses/by-sa/4.0/',
                'icons' => ['cc', 'by', 'sa'], 'color' => '#2196F3',
            ],
            'cc-by-nc-4.0' => (object)[
                'name' => 'CC BY-NC 4.0', 'url' => 'https://creativecommons.org/licenses/by-nc/4.0/',
                'icons' => ['cc', 'by', 'nc'], 'color' => '#FF9800',
            ],
            'cc-by-nc-sa-4.0' => (object)[
                'name' => 'CC BY-NC-SA 4.0', 'url' => 'https://creativecommons.org/licenses/by-nc-sa/4.0/',
                'icons' => ['cc', 'by', 'nc', 'sa'], 'color' => '#9C27B0',
            ],
            'cc-by-nd-4.0' => (object)[
                'name' => 'CC BY-ND 4.0', 'url' => 'https://creativecommons.org/licenses/by-nd/4.0/',
                'icons' => ['cc', 'by', 'nd'], 'color' => '#F44336',
            ],
            'cc-by-nc-nd-4.0' => (object)[
                'name' => 'CC BY-NC-ND 4.0', 'url' => 'https://creativecommons.org/licenses/by-nc-nd/4.0/',
                'icons' => ['cc', 'by', 'nc', 'nd'], 'color' => '#795548',
            ],
            'cc0-1.0' => (object)[
                'name' => 'CC0 1.0', 'url' => 'https://creativecommons.org/publicdomain/zero/1.0/',
                'icons' => ['cc', 'zero'], 'color' => '#607D8B',
            ],
            'gfdl' => (object)[
                'name' => 'GNU FDL', 'url' => 'https://www.gnu.org/licenses/fdl-1.3.html',
                'icons' => [], 'color' => '#3F51B5',
            ],
            'mit' => (object)[
                'name' => 'MIT License', 'url' => 'https://opensource.org/licenses/MIT',
                'icons' => [], 'color' => '#00BCD4',
            ],
        ];
        return $licenses[$licensecode] ?? null;
    }

    /**
     * Get available learning resource types.
     *
     * @return array Associative array of type_code => display string.
     */
    public static function get_resource_types(): array {
        return [
            ''            => get_string('resource_type_none', 'local_coursemeta'),
            'pdf'         => get_string('resource_type_pdf', 'local_coursemeta'),
            'video'       => get_string('resource_type_video', 'local_coursemeta'),
            'presentation'=> get_string('resource_type_presentation', 'local_coursemeta'),
            'quiz'        => get_string('resource_type_quiz', 'local_coursemeta'),
            'assignment'  => get_string('resource_type_assignment', 'local_coursemeta'),
            'interactive' => get_string('resource_type_interactive', 'local_coursemeta'),
            'audio'       => get_string('resource_type_audio', 'local_coursemeta'),
            'image'       => get_string('resource_type_image', 'local_coursemeta'),
            'webpage'     => get_string('resource_type_webpage', 'local_coursemeta'),
            'other'       => get_string('resource_type_other', 'local_coursemeta'),
        ];
    }

    /**
     * Get metadata record for a course module.
     *
     * @param int $cmid Course module ID.
     * @return object|false The metadata record or false.
     */
    public static function get_by_cmid(int $cmid) {
        global $DB;
        return $DB->get_record(self::TABLE, ['cmid' => $cmid]);
    }

    /**
     * Get all metadata records for a course.
     *
     * @param int $courseid Course ID.
     * @return array Array of metadata records.
     */
    public static function get_by_course(int $courseid): array {
        global $DB;
        return $DB->get_records(self::TABLE, ['courseid' => $courseid]);
    }

    /**
     * Auto-detect file information for a course module.
     *
     * @param int $cmid Course module ID.
     * @return object Object with format, filesize properties.
     */
    public static function auto_detect_file_info(int $cmid): object {
        $info = (object)['format' => '', 'filesize' => 0];

        try {
            $cm = get_coursemodule_from_id('', $cmid, 0, false, IGNORE_MISSING);
            if (!$cm) {
                return $info;
            }

            $context = \context_module::instance($cmid, IGNORE_MISSING);
            if (!$context) {
                return $info;
            }

            $fs = get_file_storage();
            $files = $fs->get_area_files($context->id, 'mod_' . $cm->modname, 'content', 0, 'sortorder', false);

            if (!empty($files)) {
                $file = reset($files);
                $info->format = $file->get_mimetype();
                $info->filesize = $file->get_filesize();
            }
        } catch (\Exception $e) {
            // Silently fail - auto-detection is best-effort.
            debugging('local_coursemeta: auto-detect failed for cmid ' . $cmid . ': ' . $e->getMessage(), DEBUG_DEVELOPER);
        }

        return $info;
    }

    /**
     * Generate the URL for a course module.
     *
     * @param int $cmid Course module ID.
     * @return string The URL string.
     */
    public static function generate_resource_url(int $cmid): string {
        try {
            $cm = get_coursemodule_from_id('', $cmid, 0, false, IGNORE_MISSING);
            if ($cm) {
                $url = new \moodle_url('/mod/' . $cm->modname . '/view.php', ['id' => $cmid]);
                return $url->out(false);
            }
        } catch (\Exception $e) {
            debugging('local_coursemeta: URL generation failed for cmid ' . $cmid, DEBUG_DEVELOPER);
        }
        return '';
    }

    /**
     * Save or update metadata for a course module.
     * Auto-populates system fields on save.
     *
     * @param object $data Form data (must contain cmid, courseid, and manual fields).
     * @return int The record ID.
     */
    public static function save(object $data): int {
        global $DB, $USER;

        $now = time();
        $existing = self::get_by_cmid($data->cmid);

        // Auto-populate creator from current user.
        $data->creator = trim($USER->firstname . ' ' . $USER->lastname);

        // Auto-populate URL.
        $data->url = self::generate_resource_url($data->cmid);

        // Auto-detect file info.
        $fileinfo = self::auto_detect_file_info($data->cmid);
        $data->format = $fileinfo->format;
        $data->filesize = $fileinfo->filesize;

        if ($existing) {
            $data->id = $existing->id;
            $data->identifier = $existing->identifier;
            $data->date_created = $existing->date_created;
            $data->date_modified = $now;
            $DB->update_record(self::TABLE, $data);
            return $data->id;
        } else {
            $data->identifier = self::generate_uuid();
            $data->date_created = $now;
            $data->date_modified = $now;
            return $DB->insert_record(self::TABLE, $data);
        }
    }

    /**
     * Delete metadata for a course module.
     *
     * @param int $cmid Course module ID.
     * @return bool True on success.
     */
    public static function delete_by_cmid(int $cmid): bool {
        global $DB;
        return $DB->delete_records(self::TABLE, ['cmid' => $cmid]);
    }

    /**
     * Format file size for display.
     *
     * @param int $bytes File size in bytes.
     * @return string Human-readable file size.
     */
    public static function format_filesize(int $bytes): string {
        if ($bytes <= 0) {
            return '-';
        }
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        $size = (float)$bytes;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }
        return round($size, 1) . ' ' . $units[$i];
    }

    /**
     * Build template context for the metadata badge display.
     *
     * @param int $cmid Course module ID.
     * @return object|null Template context or null if no metadata.
     */
    public static function get_badge_context(int $cmid): ?object {
        $meta = self::get_by_cmid($cmid);
        if (!$meta) {
            return null;
        }

        $context = new \stdClass();
        $context->has_metadata = true;
        $context->identifier = $meta->identifier;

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
            $licenseinfo = self::get_license_info($meta->license);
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

        // Learning resource type.
        if (!empty($meta->learning_resource_type)) {
            $context->has_resource_type = true;
            $types = self::get_resource_types();
            $context->resource_type = $types[$meta->learning_resource_type] ?? $meta->learning_resource_type;
        }

        // Auto-populated fields.
        if (!empty($meta->creator)) {
            $context->has_creator = true;
            $context->creator = $meta->creator;
        }

        if (!empty($meta->format)) {
            $context->has_format = true;
            $context->format = $meta->format;
        }

        if (!empty($meta->filesize) && $meta->filesize > 0) {
            $context->has_filesize = true;
            $context->filesize = self::format_filesize((int)$meta->filesize);
        }

        if (!empty($meta->url)) {
            $context->has_url = true;
            $context->url = $meta->url;
        }

        $context->date_created = userdate($meta->date_created, get_string('strftimedatefullshort', 'langconfig'));
        $context->date_modified = userdate($meta->date_modified, get_string('strftimedatefullshort', 'langconfig'));

        // Strings for template.
        $context->str_title = get_string('oer_info_title', 'local_coursemeta');
        $context->str_license = get_string('licensedunder', 'local_coursemeta');
        $context->str_creator = get_string('contentcreator', 'local_coursemeta');
        $context->str_format = get_string('contentformat', 'local_coursemeta');
        $context->str_filesize = get_string('contentfilesize', 'local_coursemeta');
        $context->str_keywords = get_string('contentkeywords', 'local_coursemeta');
        $context->str_resource_type = get_string('contentresourcetype', 'local_coursemeta');
        $context->str_date_created = get_string('contentdatecreated', 'local_coursemeta');
        $context->str_date_modified = get_string('contentdatemodified', 'local_coursemeta');
        $context->str_identifier = get_string('contentidentifier', 'local_coursemeta');

        return $context;
    }
}
