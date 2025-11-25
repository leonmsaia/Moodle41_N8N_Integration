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
$string['integrations_category'] = 'Integraciones y automatizaciones';
$string['general_info'] = 'Información General';
$string['general_info_desc'] = '<p>Este módulo local captura automáticamente los eventos de inscripción (enrol) en cursos y envía toda la información relevante a un endpoint de N8N mediante webhook.</p>
<p><strong>¿Cómo funciona?</strong></p>
<ul>
<li>Cuando un usuario es inscrito en cualquier curso de Moodle, se dispara automáticamente el evento <code>user_enrolment_created</code></li>
<li>Este módulo intercepta ese evento y recopila toda la información relacionada: datos del usuario, curso, inscripción, roles, etc.</li>
<li>Los datos se envían como un JSON mediante una petición HTTP POST al endpoint de N8N configurado</li>
<li>El proceso es asíncrono y no bloquea la inscripción si hay algún error de conexión</li>
</ul>
<p><strong>Configuración requerida:</strong></p>
<ol>
<li>Configure la URL del webhook de N8N en el campo inferior</li>
<li>Opcionalmente, configure un header de autenticación si su endpoint lo requiere</li>
<li>Guarde los cambios</li>
</ol>
<p>Una vez configurado, todas las inscripciones futuras enviarán automáticamente los datos a N8N.</p>';

$string['endpointurl'] = 'URL del Endpoint de N8N';
$string['endpointurl_desc'] = '<p>Ingrese la URL completa del webhook de N8N que recibirá los datos de inscripción.</p>
<p><strong>Ejemplo de formato:</strong></p>
<ul>
<li><code>https://tu-n8n.example.com/webhook/enrol</code></li>
<li><code>https://n8n.midominio.com/webhook/moodle-enrol</code></li>
</ul>
<p><strong>Nota:</strong> Debe ser una URL válida comenzando con http:// o https://. Si este campo está vacío, el módulo no enviará datos pero tampoco generará errores.</p>
<p>Para obtener la URL del webhook en N8N:</p>
<ol>
<li>Cree un nodo "Webhook" en su workflow de N8N</li>
<li>Configure el método HTTP como POST</li>
<li>Copie la URL del webhook generada</li>
<li>Péguela en este campo</li>
</ol>';

$string['authheader'] = 'Encabezado de Autenticación (Opcional)';
$string['authheader_desc'] = '<p>Si su endpoint de N8N requiere autenticación, configure aquí el header HTTP correspondiente.</p>
<p><strong>Ejemplos de formato:</strong></p>
<ul>
<li><strong>Bearer Token:</strong> <code>Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...</code></li>
<li><strong>API Key:</strong> <code>X-API-Key: abc123def456ghi789</code></li>
<li><strong>Custom Header:</strong> <code>Authorization: Basic dXNlcm5hbWU6cGFzc3dvcmQ=</code></li>
</ul>
<p><strong>Importante:</strong> Incluya el nombre completo del header y su valor. Si usa Bearer, incluya la palabra "Bearer" seguida del token.</p>
<p>Si su endpoint no requiere autenticación, puede dejar este campo vacío.</p>';

$string['data_format_info'] = 'Formato de Datos';
$string['data_format_info_desc'] = '<p>Los datos se envían en formato JSON con la siguiente estructura:</p>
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
<p><strong>Campos incluidos:</strong></p>
<ul>
<li><strong>event_type:</strong> Tipo de evento (siempre "user_enrolment_created")</li>
<li><strong>timestamp:</strong> Fecha y hora del evento en formato ISO 8601</li>
<li><strong>user:</strong> Información completa del usuario inscrito</li>
<li><strong>course:</strong> Datos del curso donde se realiza la inscripción</li>
<li><strong>enrolment:</strong> Detalles de la inscripción (estado, fechas, etc.)</li>
<li><strong>enrol_instance:</strong> Información del método de inscripción utilizado</li>
<li><strong>roles:</strong> Lista de roles asignados al usuario en el curso</li>
<li><strong>moodle_site:</strong> Información del sitio Moodle</li>
</ul>';

$string['test_info'] = 'Prueba y Depuración';
$string['test_info_desc'] = '<p><strong>Para probar la configuración:</strong></p>
<ol>
<li>Guarde la configuración anterior</li>
<li>Realice una inscripción de prueba en cualquier curso</li>
<li>Revise en N8N si el webhook recibió los datos</li>
<li>Si hay problemas, revise los logs de Moodle en <strong>Configuración del sitio > Informes > Depuración</strong></li>
</ol>
<p><strong>Notas importantes:</strong></p>
<ul>
<li>El módulo tiene un timeout de 10 segundos para evitar bloqueos</li>
<li>Los errores de conexión se registran en el log de debugging pero no interrumpen el proceso de inscripción</li>
<li>Si el endpoint no está configurado, el módulo simplemente no enviará datos</li>
<li>Asegúrese de que su servidor Moodle tenga acceso de red al servidor de N8N</li>
</ul>';

