<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Library of interface functions and constants for module radiopaedia
 *
 * @package    mod_radiopaedia
 * @copyright  2024 Your Institution
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Returns the information on whether the module supports a feature
 *
 * @param string $feature FEATURE_xx constant for requested feature
 * @return mixed true if the feature is supported, null if unknown
 */
function radiopaedia_supports($feature) {
    switch($feature) {
        case FEATURE_MOD_ARCHETYPE:           return MOD_ARCHETYPE_RESOURCE;
        case FEATURE_GROUPS:                  return false;
        case FEATURE_GROUPINGS:               return false;
        case FEATURE_MOD_INTRO:               return true;
        case FEATURE_COMPLETION_TRACKS_VIEWS: return true;
        case FEATURE_GRADE_HAS_GRADE:         return false;
        case FEATURE_GRADE_OUTCOMES:          return false;
        case FEATURE_BACKUP_MOODLE2:          return true;
        case FEATURE_SHOW_DESCRIPTION:        return true;

        default: return null;
    }
}

/**
 * Saves a new instance of the radiopaedia into the database
 *
 * @param stdClass $radiopaedia An object from the form in mod_form.php
 * @param mod_radiopaedia_mod_form $mform The form instance
 * @return int The id of the newly inserted radiopaedia record
 */
function radiopaedia_add_instance(stdClass $radiopaedia, mod_radiopaedia_mod_form $mform = null) {
    global $DB;

    $radiopaedia->timecreated = time();
    $radiopaedia->timemodified = $radiopaedia->timecreated;

    // Parse URL to extract IDs
    radiopaedia_parse_url($radiopaedia);

    $radiopaedia->id = $DB->insert_record('radiopaedia', $radiopaedia);

    radiopaedia_grade_item_update($radiopaedia);

    return $radiopaedia->id;
}

/**
 * Updates an instance of the radiopaedia in the database
 *
 * @param stdClass $radiopaedia An object from the form in mod_form.php
 * @param mod_radiopaedia_mod_form $mform The form instance
 * @return boolean Success/Fail
 */
function radiopaedia_update_instance(stdClass $radiopaedia, mod_radiopaedia_mod_form $mform = null) {
    global $DB;

    $radiopaedia->timemodified = time();
    $radiopaedia->id = $radiopaedia->instance;

    // Parse URL to extract IDs
    radiopaedia_parse_url($radiopaedia);

    $result = $DB->update_record('radiopaedia', $radiopaedia);

    radiopaedia_grade_item_update($radiopaedia);

    return $result;
}

/**
 * Removes an instance of the radiopaedia from the database
 *
 * @param int $id Id of the module instance
 * @return boolean Success/Failure
 */
function radiopaedia_delete_instance($id) {
    global $DB;

    if (! $radiopaedia = $DB->get_record('radiopaedia', array('id' => $id))) {
        return false;
    }

    $DB->delete_records('radiopaedia', array('id' => $radiopaedia->id));

    radiopaedia_grade_item_delete($radiopaedia);

    return true;
}

/**
 * Parse Radiopaedia URL and extract IDs
 *
 * @param stdClass $radiopaedia The radiopaedia object
 */
function radiopaedia_parse_url(&$radiopaedia) {
    $url = $radiopaedia->caseurl;
    
    // Extract playlist ID
    if (preg_match('/play\/(\d+)/', $url, $matches)) {
        $radiopaedia->playlistid = $matches[1];
    }
    
    // Extract entry ID
    if (preg_match('/entry\/(\d+)/', $url, $matches)) {
        $radiopaedia->entryid = $matches[1];
    }
    
    // Extract case ID
    if (preg_match('/case\/(\d+)/', $url, $matches)) {
        $radiopaedia->caseid = $matches[1];
    } else if (preg_match('/cases\/(\d+)/', $url, $matches)) {
        $radiopaedia->caseid = $matches[1];
    }
    
    // Extract study ID
    if (preg_match('/studies\/(\d+)/', $url, $matches)) {
        $radiopaedia->studyid = $matches[1];
    }
}

/**
 * Get the embedded URL for displaying the case
 *
 * @param stdClass $radiopaedia The radiopaedia instance
 * @return string The embeddable URL
 */
function radiopaedia_get_embed_url($radiopaedia) {
    $url = $radiopaedia->caseurl;
    
    // Ensure we have the full screen viewer parameter
    if (strpos($url, '?') === false) {
        $url .= '?new_full_screen_viewer=true';
    } else if (strpos($url, 'new_full_screen_viewer') === false) {
        $url .= '&new_full_screen_viewer=true';
    }
    
    return $url;
}

/**
 * Create grade item for given radiopaedia instance
 *
 * @param stdClass $radiopaedia Instance object with extra cmidnumber and modname property
 * @return int 0 if ok
 */
function radiopaedia_grade_item_update($radiopaedia) {
    return GRADE_UPDATE_OK;
}

/**
 * Delete grade item for given radiopaedia instance
 *
 * @param stdClass $radiopaedia Instance object
 * @return int 0 if ok
 */
function radiopaedia_grade_item_delete($radiopaedia) {
    return GRADE_UPDATE_OK;
}

/**
 * Return a list of page types
 *
 * @param string $pagetype current page type
 * @param stdClass $parentcontext Block's parent context
 * @param stdClass $currentcontext Current context of block
 * @return array array of page types
 */
function radiopaedia_page_type_list($pagetype, $parentcontext, $currentcontext) {
    $module_pagetype = array('mod-radiopaedia-*'=>get_string('page-mod-radiopaedia-x', 'radiopaedia'));
    return $module_pagetype;
}

/**
 * Export this data so it can be used as the context for a mustache template.
 *
 * @param stdClass $radiopaedia The radiopaedia instance
 * @param context $context The context of the module
 * @return stdClass
 */
function radiopaedia_export_for_template($radiopaedia, $context) {
    global $OUTPUT;
    
    $data = new stdClass();
    $data->name = format_string($radiopaedia->name, true, array('context' => $context));
    $data->intro = format_module_intro('radiopaedia', $radiopaedia, $context->instanceid);
    $data->embedurl = radiopaedia_get_embed_url($radiopaedia);
    $data->width = $radiopaedia->width;
    $data->height = $radiopaedia->height;
    $data->caseurl = $radiopaedia->caseurl;
    $data->caseid = $radiopaedia->caseid;
    
    return $data;
}
