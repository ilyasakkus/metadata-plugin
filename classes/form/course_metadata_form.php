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
 * Course-level metadata edit form.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_coursemeta\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

use local_coursemeta\course_metadata_manager;
use local_coursemeta\metadata_manager;

/**
 * Form for editing course-level metadata.
 */
class course_metadata_form extends \moodleform {

    /** @var array Category options available for the Alan field. */
    private array $alanoptions = [];

    /**
     * Define the form elements.
     */
    protected function definition() {
        $mform = $this->_form;
        $currentalan = (int)($this->_customdata['currentalan'] ?? 0);

        // Hidden fields.
        $mform->addElement('hidden', 'courseid');
        $mform->setType('courseid', PARAM_INT);

        // --- Teacher fills these ---

        // Title.
        $mform->addElement('header', 'courseheader', get_string('course_info_header', 'local_coursemeta'));
        $mform->setExpanded('courseheader', true);

        $mform->addElement('text', 'title', get_string('meta_title', 'local_coursemeta'), ['size' => 60, 'maxlength' => 255]);
        $mform->setType('title', PARAM_TEXT);
        $mform->addHelpButton('title', 'meta_title', 'local_coursemeta');
        $mform->addRule('title', get_string('required'), 'required', null, 'client');

        // Description.
        $mform->addElement('textarea', 'description', get_string('meta_description', 'local_coursemeta'),
            ['rows' => 5, 'cols' => 60]);
        $mform->setType('description', PARAM_TEXT);
        $mform->addHelpButton('description', 'meta_description', 'local_coursemeta');

        // License.
        $mform->addElement('header', 'licenseheader', get_string('license', 'local_coursemeta'));
        $mform->setExpanded('licenseheader', true);

        $licenses = metadata_manager::get_available_licenses();
        $mform->addElement('select', 'license', get_string('license', 'local_coursemeta'), $licenses);
        $mform->addHelpButton('license', 'license', 'local_coursemeta');
        $mform->setType('license', PARAM_TEXT);

        // Default.
        $defaultlicense = get_config('local_coursemeta', 'default_license');
        $mform->setDefault('license', $defaultlicense ?: 'cc-by-sa-4.0');

        // Keywords.
        $mform->addElement('header', 'keywordsheader', get_string('keywords', 'local_coursemeta'));
        $mform->setExpanded('keywordsheader', true);

        $mform->addElement('textarea', 'keywords', get_string('keywords', 'local_coursemeta'),
            ['rows' => 3, 'cols' => 60]);
        $mform->setType('keywords', PARAM_TEXT);
        $mform->addHelpButton('keywords', 'keywords', 'local_coursemeta');

        // Alan.
        $this->alanoptions = course_metadata_manager::get_alan_options($currentalan);
        $mform->addElement('select', 'alan', get_string('alan', 'local_coursemeta'), $this->alanoptions);
        $mform->setType('alan', PARAM_INT);
        $mform->addHelpButton('alan', 'alan', 'local_coursemeta');

        // Difficulty level.
        $difficultylevels = course_metadata_manager::get_difficulty_levels();
        $mform->addElement('select', 'difficulty_level', get_string('difficulty_level', 'local_coursemeta'), $difficultylevels);
        $mform->setType('difficulty_level', PARAM_ALPHANUMEXT);

        // Info box.
        $mform->addElement('static', 'auto_info', '',
            '<div class="alert alert-info mt-3">' .
            '<i class="fa fa-info-circle"></i> ' .
            get_string('course_auto_fields_info', 'local_coursemeta') .
            '</div>'
        );

        // Buttons.
        $this->add_action_buttons(true, get_string('savechanges'));
    }

    /**
     * Validate course-level metadata form values.
     *
     * @param array $data Form data.
     * @param array $files Uploaded files.
     * @return array Validation errors.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        // QuickForm can omit unavailable select values from the exported data.
        $alan = $this->_form->getSubmitValue('alan') ?? $data['alan'] ?? 0;
        if ((!is_int($alan) && !is_string($alan)) || ($alan !== '' && !isset($this->alanoptions[$alan]))) {
            $errors['alan'] = get_string('alan_invalid', 'local_coursemeta');
        }

        return $errors;
    }
}
