<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Displays a single radiopaedia case
 *
 * @package    mod_radiopaedia
 * @copyright  2024 Your Institution
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');

// Course module ID.
$id = optional_param('id', 0, PARAM_INT);

// Activity instance ID.
$r  = optional_param('r', 0, PARAM_INT);

if ($id) {
    $cm             = get_coursemodule_from_id('radiopaedia', $id, 0, false, MUST_EXIST);
    $course         = $DB->get_record('course', array('id' => $cm->course), '*', MUST_EXIST);
    $radiopaedia    = $DB->get_record('radiopaedia', array('id' => $cm->instance), '*', MUST_EXIST);
} else if ($r) {
    $radiopaedia    = $DB->get_record('radiopaedia', array('id' => $r), '*', MUST_EXIST);
    $course         = $DB->get_record('course', array('id' => $radiopaedia->course), '*', MUST_EXIST);
    $cm             = get_coursemodule_from_instance('radiopaedia', $radiopaedia->id, $course->id, false, MUST_EXIST);
} else {
    print_error('missingidandcmid', 'radiopaedia');
}

require_login($course, true, $cm);

$context = context_module::instance($cm->id);

require_capability('mod/radiopaedia:view', $context);

// Completion and trigger events.
radiopaedia_view($radiopaedia, $course, $cm, $context);

$PAGE->set_url('/mod/radiopaedia/view.php', array('id' => $cm->id));
$PAGE->set_title(format_string($radiopaedia->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);

// Output starts here.
echo $OUTPUT->header();

// Display the radiopaedia name.
echo $OUTPUT->heading(format_string($radiopaedia->name), 2);

// Display intro if it exists.
if (trim(strip_tags($radiopaedia->intro))) {
    echo $OUTPUT->box_start('mod_introbox', 'radiopaediaintro');
    echo format_module_intro('radiopaedia', $radiopaedia, $cm->id);
    echo $OUTPUT->box_end();
}

// Get the embed URL.
$embedurl = radiopaedia_get_embed_url($radiopaedia);

// Display the case information.
echo html_writer::start_div('radiopaedia-case-container');

// Add link to open in new tab.
echo html_writer::start_div('radiopaedia-links', array('style' => 'margin-bottom: 15px;'));
echo html_writer::link(
    $radiopaedia->caseurl,
    get_string('viewcase', 'radiopaedia'),
    array(
        'target' => '_blank',
        'class' => 'btn btn-primary',
        'title' => get_string('openinfullscreen', 'radiopaedia')
    )
);
echo ' ';
echo html_writer::tag('span', get_string('radiopaediasource', 'radiopaedia'), array('class' => 'text-muted small'));
echo html_writer::end_div();

// Display the embedded iframe.
$iframeattrs = array(
    'src' => $embedurl,
    'width' => $radiopaedia->width . '%',
    'height' => $radiopaedia->height . 'px',
    'frameborder' => '0',
    'allowfullscreen' => 'true',
    'class' => 'radiopaedia-iframe',
    'title' => format_string($radiopaedia->name)
);

echo html_writer::tag('iframe', '', $iframeattrs);

echo html_writer::end_div();

// Add some styling.
echo html_writer::start_tag('style');
echo "
.radiopaedia-case-container {
    margin: 20px 0;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    background: #f9f9f9;
}

.radiopaedia-iframe {
    display: block;
    margin: 0 auto;
    border: 2px solid #333;
    border-radius: 4px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    background: #fff;
}

.radiopaedia-links {
    display: flex;
    align-items: center;
    gap: 10px;
}

@media (max-width: 768px) {
    .radiopaedia-iframe {
        width: 100% !important;
        height: 500px !important;
    }
}
";
echo html_writer::end_tag('style');

// Finish the page.
echo $OUTPUT->footer();

/**
 * Mark the activity completed (if required) and trigger the course_module_viewed event.
 *
 * @param stdClass $radiopaedia     The radiopaedia object
 * @param stdClass $course          The course object
 * @param stdClass $cm              The course module object
 * @param stdClass $context         The context object
 */
function radiopaedia_view($radiopaedia, $course, $cm, $context) {

    // Trigger course_module_viewed event.
    $params = array(
        'context' => $context,
        'objectid' => $radiopaedia->id
    );

    $event = \mod_radiopaedia\event\course_module_viewed::create($params);
    $event->add_record_snapshot('course_modules', $cm);
    $event->add_record_snapshot('course', $course);
    $event->add_record_snapshot('radiopaedia', $radiopaedia);
    $event->trigger();

    // Completion.
    $completion = new completion_info($course);
    $completion->set_module_viewed($cm);
}
