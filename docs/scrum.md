# Aplicación de Scrum

## Equipo y responsabilidades

| Integrante | Responsabilidad definida |
|---|---|
| Mayer Gómez | Líder, integración, repositorio, Jenkins y revisión final |
| Santiago Salamanca | Flujo de rutas, interfaz y validación funcional |
| Milton Muñoz | Pruebas, documentación y evidencias |

## Product backlog

El backlog está compuesto por las once historias de usuario documentadas en `historias-usuario.md`. Se priorizó primero el acceso, radicación, georreferenciación y bitácora; después puntos, rutas, entrega, PDF y dashboard.

## Fases y eventos

### Inicio y planificación

- Se analizó el proceso, los perfiles y el plazo institucional de 15 días.
- Se separó el alcance en dos entregas según el enunciado.
- Se definieron criterios de aceptación y riesgos de datos, mapas y asignación duplicada.

### Sprint 1 - Atención y registro

- HU-01 a HU-04.
- Resultado: autenticación, radicación, mapa y bitácora diaria.
- Retroalimentación incorporada: conservación de campos, mapa por barrio, bloqueo de duplicados, control de autocompletado y especificación de pruebas.

### Sprint 2 - Ruteo y análisis

- HU-05 a HU-09.
- Resultado: puntos estáticos, hojas de ruta, entrega, consulta del encuestador, PDF y dashboard.

### Sprint 3 - Levantamiento y calidad

- HU-10 y HU-11.
- Resultado: encuesta digital con validaciones que eliminan los errores del formato impreso, bandeja de calidad, verificación automática y publicación del resultado oficial apto o no apto.
- Indicador nuevo: porcentaje de resultados publicados dentro del plazo de 15 días.

### Ajustes de cierre

- La hoja de ruta en PDF pasa a varias páginas para no perder visitas en cargas de 20 con direcciones largas.
- Interfaz más sobria: acceso visible en celular, menos decoración y dashboard centrado en el plazo de 15 días.
- Contador de selección al armar la hoja de ruta.
- Pruebas automáticas nuevas para el PDF de varias páginas, la encuesta y la revisión de calidad (23 comprobaciones en total).

### Revisión

- Demostración por perfil y ejecución del pipeline.
- Comparación de cada historia con sus criterios de aceptación.
- Registro de hallazgos funcionales, de seguridad y usabilidad.

### Retrospectiva

- Mantener validaciones tanto en servidor como en base de datos.
- Preparar datos de demostración antes de la sustentación.
- Conservar evidencias de Git y Jenkins dentro del informe.

## Definición de terminado

Una historia se considera terminada cuando tiene implementación, control de acceso, validación, prueba, evidencia y documentación de ejecución.
