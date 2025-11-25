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
 * Event observer for local_enrol_n8n plugin.
 *
 * Captures enrolment events and sends data to N8N webhook endpoint.
 *
 * @package     local_enrol_n8n
 * @category    event
 * @copyright   2025
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Event observer class for local_enrol_n8n.
 */
class local_enrol_n8n_observer {

    /**
     * Triggered when a user is enrolled in a course.
     *
     * Collects all relevant enrolment data and sends it to the N8N endpoint.
     *
     * @param \core\event\user_enrolment_created $event The enrolment event
     * @return bool true on success
     */
    public static function user_enrolment_created(\core\event\user_enrolment_created $event) {
        global $CFG, $DB;

        // Get the N8N endpoint URL from plugin settings.
        $endpointurl = get_config('local_enrol_n8n', 'endpointurl');

        // If endpoint is not configured, skip sending data.
        if (empty($endpointurl)) {
            return true;
        }

        try {
            // Get user enrolment record.
            $userenrolment = $DB->get_record('user_enrolments', ['id' => $event->objectid], '*', MUST_EXIST);

            // Get enrolment instance.
            $enrolinstance = $DB->get_record('enrol', ['id' => $userenrolment->enrolid], '*', MUST_EXIST);

            // Get user data.
            $user = $DB->get_record('user', ['id' => $event->relateduserid], '*', MUST_EXIST);

            // Get course data.
            $course = $DB->get_record('course', ['id' => $event->courseid], '*', MUST_EXIST);

            // Get user roles in the course.
            $context = context_course::instance($event->courseid);
            $roles = get_user_roles($context, $user->id, false);
            $rolenames = [];
            foreach ($roles as $role) {
                $rolenames[] = $role->shortname;
            }

            // Prepare data payload for N8N.
            $payload = array(
                'event_type' => 'user_enrolment_created',
                'timestamp' => date('c', $event->timecreated),
                'user' => array(
                    'id' => $user->id,
                    'username' => $user->username,
                    'firstname' => $user->firstname,
                    'lastname' => $user->lastname,
                    'email' => $user->email,
                    'idnumber' => $user->idnumber,
                ),
                'course' => array(
                    'id' => $course->id,
                    'shortname' => $course->shortname,
                    'fullname' => $course->fullname,
                    'idnumber' => $course->idnumber,
                    'category' => $course->category,
                ),
                'enrolment' => array(
                    'id' => $userenrolment->id,
                    'status' => $userenrolment->status,
                    'timestart' => date('c', $userenrolment->timestart),
                    'timeend' => $userenrolment->timeend ? date('c', $userenrolment->timeend) : null,
                    'timecreated' => date('c', $userenrolment->timecreated),
                    'timemodified' => date('c', $userenrolment->timemodified),
                    'modifierid' => $userenrolment->modifierid,
                ),
                'enrol_instance' => array(
                    'id' => $enrolinstance->id,
                    'enrol' => $enrolinstance->enrol,
                    'name' => $enrolinstance->name,
                    'status' => $enrolinstance->status,
                    'enrolperiod' => $enrolinstance->enrolperiod,
                ),
                'roles' => $rolenames,
                'moodle_site' => array(
                    'url' => $CFG->wwwroot,
                    'site_name' => $CFG->fullname,
                ),
            );

            // Prepare headers.
            $headers = array('Content-Type: application/json');
            
            // Optional: Add authentication if configured.
            $authheader = get_config('local_enrol_n8n', 'authheader');
            if (!empty($authheader)) {
                $headers[] = $authheader;
            }

            // Send data to N8N endpoint using cURL.
            $jsonpayload = json_encode($payload);
            $ch = curl_init($endpointurl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonpayload);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // 10 seconds timeout.
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // 5 seconds connection timeout.

            $response = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlerror = curl_error($ch);
            curl_close($ch);

            // Log result if there was an error (but don't fail the enrolment).
            if ($curlerror || ($httpcode < 200 || $httpcode >= 300)) {
                debugging(
                    'local_enrol_n8n: Error sending enrolment data to N8N. ' .
                    'HTTP Code: ' . $httpcode . ', Error: ' . $curlerror,
                    DEBUG_DEVELOPER
                );
            }

        } catch (Exception $e) {
            // Log error but don't fail the enrolment process.
            debugging(
                'local_enrol_n8n: Exception while processing enrolment event: ' . $e->getMessage(),
                DEBUG_DEVELOPER
            );
        }

        return true;
    }
}

