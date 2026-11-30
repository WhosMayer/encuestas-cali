# Plan de pruebas - Encuestas Cali

## Pruebas funcionales

| Código | Escenario | Resultado esperado |
|---|---|---|
| F-01 | Iniciar sesión con cada uno de los cinco perfiles | El sistema identifica el rol y muestra únicamente su módulo permitido |
| F-02 | Radicar una solicitud urbana válida | Se crea un radicado con punto, fecha, barrio y coordenadas |
| F-03 | Seleccionar comuna y barrio | El mapa centra el barrio y coloca un marcador que puede ajustarse |
| F-04 | Registrar una dirección ya existente con cambios de mayúsculas o signos | El sistema conserva el formulario y rechaza la solicitud duplicada |
| F-05 | Consultar la bitácora por fecha | Se muestran las solicitudes de todos los puntos para el día seleccionado |
| F-06 | Abrir el mapa de puntos | Aparecen las comunas 1, 6, 7, 13, 14, 20, 21 y la oficina principal en la 17 |
| F-07 | Seleccionar 20 solicitudes pendientes | Se crea una hoja sin repetir solicitudes y con orden de visita |
| F-08 | Intentar seleccionar 21 solicitudes | El contador muestra "21 de 20", desactiva el botón y el servidor también rechaza la carga |
| F-09 | Consultar entregas desde ventanilla | Solo aparecen hojas del punto asignado a esa cuenta |
| F-10 | Confirmar entrega | La hoja cambia de Generada a Entregada y registra fecha y usuario |
| F-11 | Ingresar como encuestador | Solo se muestran sus propias hojas de ruta |
| F-12 | Abrir la hoja en PDF | El documento contiene fecha, encuestador, punto y orden de visitas; si no cabe en una página continúa en la siguiente sin cortar ninguna visita |
| F-13 | Abrir dashboard como administrador | Se destacan las solicitudes con más de 15 días sin asignar y se muestran indicadores, solicitudes por punto, distribución urbana/rural, mapa y rutas recientes |
| F-14 | Generar informe administrativo | El navegador recibe un PDF válido con indicadores y puntos |

## Pruebas de seguridad

| Código | Riesgo comprobado | Procedimiento | Resultado esperado |
|---|---|---|---|
| S-01 | Acceso sin autorización | Abrir `?vista=bitacora` con el perfil ventanilla | Respuesta 403 y aviso de acceso denegado |
| S-02 | Solicitud falsificada | Enviar un POST sin el token CSRF | Respuesta 403 sin modificar la base de datos |
| S-03 | Inyección SQL | Usar `' OR 1=1 --` como usuario | Inicio de sesión rechazado porque se usan consultas preparadas |
| S-04 | Inyección de HTML | Registrar caracteres `<script>` en nombres | Los caracteres se muestran como texto mediante escape HTML |
| S-05 | Contraseña expuesta | Revisar la tabla usuarios | Solo se almacena el hash generado por `password_hash` |
| S-06 | Doble radicación | Enviar dos veces la misma dirección | La validación y el índice único impiden el segundo registro |
| S-07 | Asignación repetida | Dos cargas intentan usar la misma solicitud | La transacción y el índice único aceptan solo una |
| S-08 | Ruta ajena | Encuestador cambia el id de la hoja en la URL | Respuesta sin datos de la ruta no autorizada |
| S-09 | Entrega desde otro punto | Ventanilla intenta confirmar una hoja de otra comuna | La actualización no se realiza |

## Pruebas de usabilidad

| Código | Comprobación | Criterio de aceptación |
|---|---|---|
| U-01 | Error en un campo | Los datos correctos permanecen y el error aparece junto al campo |
| U-02 | Autocompletado del navegador | El formulario no propone el correo guardado en campos de nombres o dirección |
| U-03 | Ubicación cartográfica | Al seleccionar un sector aparece un estado de búsqueda y el mapa se centra |
| U-04 | Navegación con teclado | Todos los controles reciben foco visible y funcionan con Tab y Enter |
| U-05 | Pantalla pequeña | El formulario pasa de dos columnas a una sin desplazamiento horizontal |
| U-06 | Inicio de sesión en celular | El formulario de acceso es visible sin desplazarse |
| U-07 | Selección de la carga | El enrutador ve en todo momento cuántas solicitudes lleva de las 20 permitidas |

## Pruebas automáticas

`ci/check.php` revisa la sintaxis de todos los archivos PHP y ejecuta 23 comprobaciones sin base de datos: ocho de reglas de solicitud, territorio, fechas y direcciones; dos del límite de 20 solicitudes; una de fecha de ruta; dos de PDF (documento válido con tabla de referencias correcta, y hoja de ruta larga en varias páginas sin perder visitas); y diez de encuesta y calidad (encuesta coherente, menor de 18 años o más, jefe menor de edad, más menores que personas, fechas faltantes, preguntas sin responder, no apto sin observación, apto válido y verificación automática correcta o con barrio de otra comuna). Jenkins ejecuta el mismo script en cada integración.

## Pruebas de encuesta y calidad

| Código | Escenario | Resultado esperado |
|---|---|---|
| F-15 | Encuestador abre una visita de una hoja aún no entregada | Mensaje "La hoja de ruta aún no ha sido entregada" y vuelve a sus rutas |
| F-16 | Encuestador envía un menor con 19 años, un jefe menor de edad o preguntas vacías | El sistema muestra el error, conserva los datos y no guarda |
| F-17 | Encuestador envía una encuesta completa | Pasa a "En revisión" en la hoja y aparece en la bandeja de calidad |
| F-18 | Encuestador intenta diligenciar dos veces la misma visita | Mensaje "Esta visita ya tiene una encuesta registrada" |
| F-19 | Calidad marca no apto sin observación | El sistema exige la observación y no publica |
| F-20 | Calidad publica apto o no apto | Se registra revisor y fecha; no se puede cambiar después |
| F-21 | Administrador abre el dashboard | Muestra encuestas, en revisión, aptas, no aptas y porcentaje publicado en 15 días o menos |
| S-10 | Encuestador abre `?vista=calidad` o `?vista=revisar` | Respuesta 403 |

Resultado de la ejecución del 30 de noviembre de 2026 en una base de prueba aislada: F-15 a F-21 y S-10 se comportaron como se esperaba.

## Prueba individual

Cada integrante debe ejecutar una prueba completa sin ayuda y explicar el recorrido del código.

1. Iniciar sesión con un perfil asignado.
2. Ejecutar su escenario funcional y uno de seguridad.
3. Mostrar la evidencia en pantalla y el resultado en la base de datos o bitácora.
4. Explicar qué controlador, modelo y vista participan.
5. Registrar fecha, resultado obtenido y observaciones en la tabla de evidencia del informe.

Escenarios sugeridos: ventanilla registra, ubica y entrega una hoja; enrutador crea una carga y demuestra el límite de 20; administrador presenta dashboard, PDF, historial Git y la ejecución automática en Jenkins.

## Matriz individual de la entrega final

| Integrante | Escenario | Evidencia esperada |
|---|---|---|
| Mayer Gómez | Dashboard, PDF e integración Jenkins | Indicadores, archivo PDF y ejecución correcta |
| Santiago Salamanca | Generación de ruta | Hoja creada con solicitudes, fecha, punto y encuestador |
| Milton Muñoz | Entrega, consulta y seguridad | Cambio de estado, acceso del encuestador y rechazo de URL ajena |
