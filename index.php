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
 * GuDemo index page
 *
 * @package    local_gudemo
 * @copyright  2025
 * @author     Howard Miller
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(dirname(__FILE__) . '/../../config.php');

$url = new moodle_url('/local/gudemo/index.php');
$PAGE->set_url($url);
$PAGE->add_body_class("gudemo");

// Set docroot to our own location
//$helpurl = get_config('local_gugrades', 'helpurl');
//$helptext = get_config('local_gugrades', 'helptext');
//$CFG->docroot = $helpurl;

// Stuff to include.
//$PAGE->requires->js_call_amd('local_gugrades/interface', 'init', [['courseid' => $courseid]]);
//$PAGE->requires->css('/local/gugrades/ui/dist/assets/style.css');

echo '<script type="module" crossorigin src="' . $CFG->wwwroot . '/local/gudemo/vue/dist/vue.js"></script>';

// Security.
require_login();
$context = context_system::instance();
$PAGE->set_context($context);
require_capability('local/gudemo:view', $context);

// VueJS stuff gets injected here.
echo $OUTPUT->header();

echo "<div id=\"app\"></div>";

echo $OUTPUT->footer();

