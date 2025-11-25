# Módulo Local Enrol N8N

Este módulo local de Moodle captura eventos de inscripción (enrol) y envía automáticamente todos los datos relevantes a un endpoint de N8N mediante webhook.

## Características

- Captura automática de eventos de inscripción en cursos
- Envío de datos completos a endpoint N8N configurable
- Soporte para autenticación opcional mediante headers HTTP
- Manejo de errores robusto que no interrumpe el proceso de inscripción
- Configuración sencilla desde el panel de administración de Moodle

## Instalación

1. Copiar el directorio `enrol_n8n` en `moodle/local/`
2. Acceder a Administración del sitio > Notificaciones
3. Moodle detectará el nuevo módulo y pedirá actualizar la base de datos
4. Confirmar la actualización

## Configuración

1. Ir a **Administración del sitio > Plugins > Plugins locales > Enrol N8N**
2. Configurar los siguientes parámetros:
   - **URL del endpoint de N8N**: URL completa del webhook de N8N (ej: `https://tu-n8n.example.com/webhook/enrol`)
   - **Encabezado de autenticación** (opcional): Header de autenticación si el endpoint lo requiere (ej: `Bearer token123` o `X-API-Key: abc123`)

## Formato de Datos Enviados

Cuando se realiza una inscripción, el módulo envía un JSON con la siguiente estructura:

```json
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
```

## Requisitos

- Moodle 4.0 o superior
- Extensión cURL de PHP habilitada
- Acceso de red al servidor de N8N

## Notas

- Si el endpoint no está configurado, el módulo no enviará datos pero tampoco generará errores
- Los errores de conexión se registran en el log de debugging de Moodle pero no interrumpen el proceso de inscripción
- El timeout de conexión está configurado en 10 segundos para evitar bloqueos

## Autor

Módulo desarrollado para integración con N8N.

## Licencia

GPL v3 o posterior

