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
 * Language strings for local_enrol_n8n plugin.
 *
 * @package     local_enrol_n8n
 * @category    string
 * @copyright   2025
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Enrol N8N';
$string['integrations_category'] = 'Integrations and Automations';
$string['general_info'] = 'General Information';
$string['general_info_desc'] = '<p>This local module automatically captures enrolment (enrol) events in courses and sends all relevant information to an N8N endpoint via webhook.</p>
<p><strong>How does it work?</strong></p>
<ul>
<li>When a user is enrolled in any Moodle course, the <code>user_enrolment_created</code> event is automatically triggered</li>
<li>This module intercepts that event and collects all related information: user data, course, enrolment, roles, etc.</li>
<li>Data is sent as JSON via an HTTP POST request to the configured N8N endpoint</li>
<li>The process is asynchronous and does not block the enrolment if there is a connection error</li>
</ul>
<p><strong>Required configuration:</strong></p>
<ol>
<li>Configure the N8N webhook URL in the field below</li>
<li>Optionally, configure an authentication header if your endpoint requires it</li>
<li>Save the changes</li>
</ol>
<p>Once configured, all future enrolments will automatically send data to N8N.</p>';

$string['endpointurl'] = 'N8N Endpoint URL';
$string['endpointurl_desc'] = '<p>Enter the full URL of the N8N webhook that will receive enrolment data.</p>
<p><strong>Format example:</strong></p>
<ul>
<li><code>https://your-n8n.example.com/webhook/enrol</code></li>
<li><code>https://n8n.yourdomain.com/webhook/moodle-enrol</code></li>
</ul>
<p><strong>Note:</strong> Must be a valid URL starting with http:// or https://. If this field is empty, the module will not send data but will not generate errors either.</p>
<p>To get the webhook URL in N8N:</p>
<ol>
<li>Create a "Webhook" node in your N8N workflow</li>
<li>Configure the HTTP method as POST</li>
<li>Copy the generated webhook URL</li>
<li>Paste it in this field</li>
</ol>';

$string['authheader'] = 'Authentication Header (Optional)';
$string['authheader_desc'] = '<p>If your N8N endpoint requires authentication, configure the corresponding HTTP header here.</p>
<p><strong>Format examples:</strong></p>
<ul>
<li><strong>Bearer Token:</strong> <code>Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...</code></li>
<li><strong>API Key:</strong> <code>X-API-Key: abc123def456ghi789</code></li>
<li><strong>Custom Header:</strong> <code>Authorization: Basic dXNlcm5hbWU6cGFzc3dvcmQ=</code></li>
</ul>
<p><strong>Important:</strong> Include the full header name and its value. If using Bearer, include the word "Bearer" followed by the token.</p>
<p>If your endpoint does not require authentication, you can leave this field empty.</p>';

$string['data_format_info'] = 'Data Format';
$string['data_format_info_desc'] = '<p>Data is sent in JSON format with the following structure:</p>
<pre style="background-color: #f4f4f4; padding: 10px; border-radius: 4px; overflow-x: auto;">
{
  "event_type": "user_enrolment_created",
  "timestamp": "2025-11-25T18:28:00+00:00",
  "user": {
    "id": 123,
    "username": "usuario1",
    "firstname": "Juan",
    "lastname": "Pérez",
    "email": "juan@example.com",
    "idnumber": "ID123"
  },
  "course": {
    "id": 456,
    "shortname": "CURSO1",
    "fullname": "Curso de Ejemplo",
    "idnumber": "CURSO123",
    "category": 5
  },
  "enrolment": {
    "id": 789,
    "status": 0,
    "timestart": "2025-11-25T18:28:00+00:00",
    "timeend": null,
    "timecreated": "2025-11-25T18:28:00+00:00",
    "timemodified": "2025-11-25T18:28:00+00:00",
    "modifierid": 1
  },
  "enrol_instance": {
    "id": 101,
    "enrol": "manual",
    "name": "Inscripción manual",
    "status": 0,
    "enrolperiod": 0
  },
  "roles": ["student"],
  "moodle_site": {
    "url": "https://tu-moodle.example.com",
    "site_name": "Tu sitio Moodle"
  }
}
</pre>
<p><strong>Included fields:</strong></p>
<ul>
<li><strong>event_type:</strong> Event type (always "user_enrolment_created")</li>
<li><strong>timestamp:</strong> Event date and time in ISO 8601 format</li>
<li><strong>user:</strong> Complete information of the enrolled user</li>
<li><strong>course:</strong> Data of the course where enrolment occurs</li>
<li><strong>enrolment:</strong> Enrolment details (status, dates, etc.)</li>
<li><strong>enrol_instance:</strong> Information about the enrolment method used</li>
<li><strong>roles:</strong> List of roles assigned to the user in the course</li>
<li><strong>moodle_site:</strong> Moodle site information</li>
</ul>';

$string['test_info'] = 'Testing and Debugging';
$string['test_info_desc'] = '<p><strong>To test the configuration:</strong></p>
<ol>
<li>Save the configuration above</li>
<li>Perform a test enrolment in any course</li>
<li>Check in N8N if the webhook received the data</li>
<li>If there are issues, review Moodle logs in <strong>Site administration > Reports > Debugging</strong></li>
</ol>
<p><strong>Important notes:</strong></p>
<ul>
<li>The module has a 10-second timeout to avoid blocking</li>
<li>Connection errors are logged in the debugging log but do not interrupt the enrolment process</li>
<li>If the endpoint is not configured, the module simply will not send data</li>
<li>Make sure your Moodle server has network access to the N8N server</li>
</ul>';

