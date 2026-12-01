Encuestas Cali — entrega final

Requisitos: PHP 8.0+ con pdo_mysql y mbstring, y MySQL o MariaDB.
1. Inicia MySQL e importa sql/schema.sql desde phpMyAdmin.
2. Desde PowerShell en esta carpeta, define una clave de demostración:
   $env:ENCUESTAS_DEMO_PASSWORD = Read-Host 'Clave de prueba (10 caracteres o más)'
   & C:/xampp/php/php.exe scripts/crear-usuarios.php
3. Arranca la aplicación desde esta carpeta:
   & C:/xampp/php/php.exe -S 127.0.0.1:8092 -t public
4. Abre http://127.0.0.1:8092/ y entra con la clave elegida.

Cuentas: administrador, ventanilla, encuestador, calidad, enrutador.
Ventanilla usa la oficina principal. También hay cuentas ventanilla1,
ventanilla6, ventanilla7, ventanilla13, ventanilla14, ventanilla20 y ventanilla21.
El mapa usa Leaflet 1.9.4, OpenStreetMap y Nominatim, por lo que necesita internet.
Al elegir barrio o corregimiento lo ubica automáticamente y permite ajustar el
marcador. También puedes escribir las coordenadas. El catálogo territorial incluye
339 barrios y sectores de 22
comunas y 15 corregimientos. El servidor verifica que el barrio corresponda
a la comuna seleccionada. El mapa guarda la posición marcada por ventanilla.
Fuente: Departamento Administrativo de Planeación – Alcaldía Distrital de
Santiago de Cali. Se extrajeron nombres y comunas de las capas de la
geodatabase DIVIPOLA, sin geometrías. El catálogo derivado en app/territorio.json
se distribuye bajo CC BY-SA 4.0: https://creativecommons.org/licenses/by-sa/4.0/
Descarga: https://idesc.cali.gov.co/download/divipola/divipola.rar

Para otra instalación configura ENCUESTAS_DSN, ENCUESTAS_DB_USER y
ENCUESTAS_DB_PASSWORD. Usa public como raíz del servidor web.

Si actualizas una instalación anterior, ejecuta una vez:
   & C:/xampp/php/php.exe scripts/migrar-direcciones.php
   & C:/xampp/php/php.exe scripts/migrar-entrega-final.php
   & C:/xampp/php/php.exe scripts/migrar-calidad.php
La migración conserva los registros históricos y activa el bloqueo de nuevas
direcciones repetidas. El formulario desactiva el autocompletado para impedir que
el navegador inserte un correo guardado en nombres o dirección.

Pruebas rápidas: C:/xampp/php/php.exe ci/check.php
Prueba integral con MariaDB activo: C:/xampp/php/php.exe ci/check-db.php
La prueba integral crea datos ficticios, recorre radicación, ruta, entrega,
encuesta y calidad, y elimina exclusivamente esos datos al terminar.
Plan de pruebas funcionales, seguridad, usabilidad e individual: docs/plan-pruebas.md
Jenkins: crea una tarea Pipeline desde SCM para este repositorio y selecciona
Jenkinsfile. El agente necesita Git y PHP con mbstring. El pipeline comprueba
sintaxis y reglas de validación sin necesitar una base de datos.

Módulos de la entrega final:
- Administrador: dashboard (plazo de 15 días, rutas, encuestas y calidad) e informe PDF.
- Ventanilla: radicación y entrega de hojas de ruta del punto asignado.
- Enrutador: bitácora y generación de cargas de hasta 20 encuestas.
- Encuestador: consulta y PDF de sus hojas de ruta, y encuesta digital de cada
  visita una vez la ventanilla le entrega la hoja.
- Calidad: bandeja de encuestas, verificación automática y publicación del
  resultado oficial (apto o no apto, con observación obligatoria si no es apto).
- Todos los perfiles: mapa con los ocho puntos fijos requeridos.

Flujo completo: ventanilla radica -> enrutador arma la hoja -> ventanilla la
entrega -> encuestador diligencia la encuesta -> calidad publica el resultado.

Documentación final:
- Historias de usuario: docs/historias-usuario.md
- Scrum: docs/scrum.md
- Modelo ER: docs/modelo-er.mmd
- DevOps: docs/devops.md
- Informe final completo: output/pdf/Informe-Encuestas-Cali-Entrega-Final-Completo.pdf
