<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * The main radiopaedia configuration form
 *
 * @package    mod_radiopaedia
 * @copyright  2024 Your Institution
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot.'/course/moodleform_mod.php');

/**
 * Module instance settings form
 */
class mod_radiopaedia_mod_form extends moodleform_mod {

    /**
     * Defines forms elements
     */
    public function definition() {
        global $CFG;

        $mform = $this->_form;

        // Adding the "general" fieldset, where all the common settings are showed.
        $mform->addElement('header', 'general', get_string('general', 'form'));

        // Adding the standard "name" field.
        $mform->addElement('text', 'name', get_string('radiopaedianame', 'radiopaedia'), array('size' => '64'));
        if (!empty($CFG->formatstringstriptags)) {
            $mform->setType('name', PARAM_TEXT);
        } else {
            $mform->setType('name', PARAM_CLEANHTML);
        }
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');
        $mform->addHelpButton('name', 'radiopaedianame', 'radiopaedia');

        // Adding the standard "intro" and "introformat" fields.
        $this->standard_intro_elements();

        // Adding the Radiopaedia URL field.
        $mform->addElement('text', 'caseurl', get_string('caseurl', 'radiopaedia'), array('size' => '64'));
        $mform->setType('caseurl', PARAM_URL);
        $mform->addRule('caseurl', get_string('required'), 'required', null, 'client');
        $mform->addHelpButton('caseurl', 'caseurl', 'radiopaedia');

        // Display options fieldset.
        $mform->addElement('header', 'displayoptions', get_string('displayoptions', 'radiopaedia'));

        // Width percentage.
        $mform->addElement('text', 'width', get_string('width', 'radiopaedia'), array('size' => '10'));
        $mform->setType('width', PARAM_INT);
        $mform->setDefault('width', 100);
        $mform->addRule('width', null, 'numeric', null, 'client');
        $mform->addRule('width', null, 'required', null, 'client');
        $mform->addHelpButton('width', 'width', 'radiopaedia');

        // Height in pixels.
        $mform->addElement('text', 'height', get_string('height', 'radiopaedia'), array('size' => '10'));
        $mform->setType('height', PARAM_INT);
        $mform->setDefault('height', 700);
        $mform->addRule('height', null, 'numeric', null, 'client');
        $mform->addRule('height', null, 'required', null, 'client');
        $mform->addHelpButton('height', 'height', 'radiopaedia');

        // Fullscreen viewer option.
        $mform->addElement('advcheckbox', 'fullscreen', get_string('fullscreen', 'radiopaedia'));
        $mform->setDefault('fullscreen', 1);
        $mform->addHelpButton('fullscreen', 'fullscreen', 'radiopaedia');

        // Add standard elements, common to all modules.
        $this->standard_coursemodule_elements();

        // Add standard buttons, common to all modules.
        $this->add_action_buttons();
    }

    /**
     * Enforce validation rules
     *
     * @param array $data array of ("fieldname"=>value) of submitted data
     * @param array $files array of uploaded files "element_name"=>tmp_file_path
     * @return array of "element_name"=>"error_description" if there are errors,
     *         or an empty array if everything is OK (true allowed for backwards compatibility too).
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if (empty($data['caseurl'])) {
            $errors['caseurl'] = get_string('urlempty', 'radiopaedia');
        } else {
            // Validate that the URL is from radiopaedia.org
            $url = $data['caseurl'];
            if (strpos($url, 'radiopaedia.org') === false) {
                $errors['caseurl'] = get_string('urlnotradiopaedia', 'radiopaedia');
            }
            
            // Validate URL format
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                $errors['caseurl'] = get_string('invalidurl', 'radiopaedia');
            }
        }

        // Validate width
        if (isset($data['width'])) {
            if ($data['width'] < 1 || $data['width'] > 100) {
                $errors['width'] = 'El ancho debe estar entre 1 y 100 por ciento';
            }
        }

        // Validate height
        if (isset($data['height'])) {
            if ($data['height'] < 100 || $data['height'] > 2000) {
                $errors['height'] = 'La altura debe estar entre 100 y 2000 píxeles';
            }
        }

        return $errors;
    }
}
