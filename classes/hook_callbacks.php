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
 * Output hook callbacks for metadata badges.
 *
 * @package   local_coursemeta
 * @copyright 2026 Açıkders Portal
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_coursemeta;

use core\hook\output\before_standard_top_of_body_html_generation;

/**
 * Render course and activity metadata badges.
 */
final class hook_callbacks {

    /**
     * Add the metadata badge to the page body when appropriate.
     *
     * @param before_standard_top_of_body_html_generation $hook Output hook.
     */
    public static function render_metadata_badge(before_standard_top_of_body_html_generation $hook): void {
        $config = get_config('local_coursemeta');
        if (empty($config->version) || ($config->show_in_course ?? null) === '0') {
            return;
        }

        $renderer = $hook->renderer;
        $page = $renderer->get_page();
        $context = $page->context;
        $badge = null;

        if ($context->contextlevel === CONTEXT_MODULE && has_capability('local/coursemeta:view', $context)) {
            $badge = metadata_manager::get_badge_context($context->instanceid);
        } else if ($context->contextlevel === CONTEXT_COURSE && $page->pagelayout === 'course' &&
                (int)$context->instanceid !== SITEID) {
            $badge = course_metadata_manager::get_badge_context($context->instanceid);
        }

        if ($badge) {
            $hook->add_html($renderer->render_from_template('local_coursemeta/metadata_badge', $badge));
        }
    }
}
