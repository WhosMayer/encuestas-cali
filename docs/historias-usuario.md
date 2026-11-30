# Historias de usuario - Encuestas Cali

## HU-01 - Acceso por perfiles

Como integrante de la operación quiero iniciar sesión con mi perfil para acceder únicamente a las funciones autorizadas.

**Criterios de aceptación:** existen los perfiles administrador, ventanilla, encuestador, calidad y enrutador; una URL no autorizada responde 403; las contraseñas se almacenan con hash.

## HU-02 - Radicación en ventanilla

Como usuario de ventanilla quiero registrar los datos del solicitante para iniciar el proceso de encuesta.

**Criterios de aceptación:** guarda nombres, apellidos, celular, dirección, zona y sector; conserva los datos ante errores; impide direcciones duplicadas.

## HU-03 - Georreferenciación

Como usuario de ventanilla quiero ubicar la solicitud en un mapa para que el recorrido use coordenadas confiables.

**Criterios de aceptación:** ubica barrio o corregimiento, permite ajustar el marcador y guarda latitud y longitud.

## HU-04 - Bitácora diaria

Como enrutador quiero consultar las solicitudes de todos los puntos por fecha para preparar las cargas de trabajo.

**Criterios de aceptación:** consolida todos los puntos, permite abrir el detalle y valida fechas inexistentes.

## HU-05 - Puntos fijos de atención

Como integrante de la operación quiero visualizar los puntos de las comunas 1, 6, 7, 13, 14, 20, 21 y 17 para reconocer la cobertura urbana.

**Criterios de aceptación:** muestra ocho marcadores estáticos, identifica la oficina principal en la comuna 17 y presenta coordenadas.

## HU-06 - Generación de hoja de ruta

Como enrutador quiero agrupar hasta 20 solicitudes pendientes para asignar una carga controlada a un encuestador.

**Criterios de aceptación:** selecciona máximo 20 solicitudes no asignadas, encuestador, fecha y punto; muestra cuántas solicitudes lleva seleccionadas; impide asignaciones duplicadas; genera orden e identificador de hoja.

## HU-07 - Entrega y consulta de ruta

Como usuario de ventanilla quiero entregar la hoja programada en mi punto y como encuestador quiero consultarla para iniciar el recorrido.

**Criterios de aceptación:** ventanilla solo ve rutas de su punto, registra fecha de entrega, el encuestador solo ve sus rutas y ambos pueden abrir el PDF.

## HU-08 - Informe administrativo en PDF

Como administrador quiero descargar un informe PDF para conservar evidencia de los indicadores operativos.

**Criterios de aceptación:** el PDF incluye fecha, solicitudes, pendientes, vencidas, rutas, entregas, encuestadores y distribución por punto.

## HU-09 - Dashboard

Como administrador quiero ver indicadores resumidos para analizar atención, asignación y cumplimiento.

**Criterios de aceptación:** destaca las solicitudes que superan el plazo de 15 días; presenta tarjetas de indicadores, solicitudes por punto de atención, distribución urbana/rural, mapa de puntos y rutas recientes.

## HU-10 - Levantamiento digital de la encuesta

Como encuestador quiero diligenciar la encuesta en el sistema durante la visita para no depender del formato impreso.

**Criterios de aceptación:** solo se puede diligenciar una visita de una hoja propia ya entregada en el punto; todas las preguntas son obligatorias; el encuestador queda registrado automáticamente; la edad de cada menor se calcula con su fecha de nacimiento y se rechaza un menor de 18 años o más, un jefe de hogar menor de edad o más menores que personas del hogar; una solicitud tiene una sola encuesta.

## HU-11 - Revisión de calidad y resultado oficial

Como integrante de calidad quiero revisar cada encuesta y publicar el resultado oficial (apto o no apto) para dar respuesta al usuario dentro del plazo.

**Criterios de aceptación:** bandeja por estado con las más antiguas primero y los días desde la radicación; verificación automática de encuestador, barrio o corregimiento, mayoría de edad del jefe, edades de menores y preguntas respondidas; el resultado no apto exige observación; el resultado se publica una sola vez y registra quién y cuándo; el dashboard muestra el porcentaje de resultados publicados en 15 días o menos.

## Requerimientos no funcionales

- **Seguridad:** sesiones HTTP-only, CSRF, consultas preparadas, control por rol y escape HTML.
- **Usabilidad:** diseño adaptable, foco visible, mensajes junto al campo y navegación consistente.
- **Rendimiento:** índices para fecha, estado y asignación única; consultas paginables en una evolución futura.
- **Disponibilidad:** alternativa manual de coordenadas cuando el servicio cartográfico no responda.
- **Portabilidad:** ejecución local con XAMPP en Windows y configuración externa mediante variables de entorno.
- **Mantenibilidad:** separación MVC, reglas de dominio y pruebas automatizadas en Jenkins.
