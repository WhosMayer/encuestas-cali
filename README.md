# Encuestas Cali

Aplicación web para gestionar solicitudes de encuestas domiciliarias en Santiago de Cali. El sistema permite radicar solicitudes, asignarlas a puntos de atención, crear hojas de ruta, registrar su entrega, diligenciar encuestas digitales, revisar resultados y consultar indicadores administrativos.

## Funcionalidades principales

- Inicio de sesión y control de acceso por rol.
- Radicación con validación de campos y conservación de los datos cuando existe un error.
- Bloqueo de direcciones duplicadas.
- Catálogo territorial de Cali con comunas, barrios y corregimientos.
- Ubicación automática y ajuste manual en un mapa Leaflet.
- Ocho puntos de atención configurados.
- Hojas de ruta de máximo 20 solicitudes.
- Consulta y descarga de recorridos en PDF.
- Encuesta domiciliaria digital.
- Revisión y publicación del resultado de calidad.
- Dashboard administrativo con indicadores del proceso.
- Integración continua mediante Git y Jenkins.

## Perfiles

| Usuario | Función principal |
| --- | --- |
| `administrador` | Consulta el dashboard y los reportes administrativos. |
| `ventanilla` | Radica solicitudes y entrega hojas de ruta. |
| `enrutador` | Consulta la bitácora y crea las hojas de ruta. |
| `encuestador` | Consulta sus recorridos y diligencia las encuestas. |
| `calidad` | Revisa las encuestas y publica el resultado oficial. |

También existen las cuentas `ventanilla1`, `ventanilla6`, `ventanilla7`, `ventanilla13`, `ventanilla14`, `ventanilla20` y `ventanilla21`, asociadas a los demás puntos de atención.

## Tecnologías verificadas

- PHP 8.2.12
- Apache 2.4.58
- MariaDB 10.4.32
- HTML5, CSS3 y JavaScript
- Leaflet 1.9.4 con OpenStreetMap
- Git 2.56.1
- Jenkins 2.587
- Java 17.0.8.1 para Jenkins

## Requisitos

- PHP 8.0 o superior con `pdo_mysql` y `mbstring`.
- MySQL o MariaDB.
- Apache o el servidor integrado de PHP.
- Acceso a internet para cargar el mapa y realizar búsquedas con OpenStreetMap.

## Instalación nueva

1. Copia el proyecto en `C:\xampp\htdocs\encuestas-cali`.
2. Inicia Apache y MySQL desde XAMPP.
3. Importa `sql/schema.sql` en MariaDB mediante phpMyAdmin.
4. Abre PowerShell en la carpeta del proyecto y crea las cuentas de demostración:

```powershell
$env:ENCUESTAS_DEMO_PASSWORD = Read-Host 'Clave de prueba (10 caracteres o más)'
& C:/xampp/php/php.exe scripts/crear-usuarios.php
```

5. Abre la aplicación:

```text
http://localhost/encuestas-cali/public/
```

No se incluyen contraseñas dentro del repositorio. Todos los usuarios utilizan la clave definida al ejecutar `crear-usuarios.php`.

## Actualizar una instalación anterior

Con MySQL iniciado, ejecuta una sola vez:

```powershell
& C:/xampp/php/php.exe scripts/migrar-direcciones.php
& C:/xampp/php/php.exe scripts/migrar-entrega-final.php
& C:/xampp/php/php.exe scripts/migrar-calidad.php
```

Las migraciones conservan los registros existentes, agregan las tablas de rutas y encuestas y activan el control de direcciones duplicadas.

## Servidor alternativo

También puedes iniciar la aplicación sin Apache:

```powershell
& C:/xampp/php/php.exe -S 127.0.0.1:8092 -t public
```

Después abre `http://127.0.0.1:8092/`.

## Pruebas

Pruebas rápidas de sintaxis y reglas de negocio:

```powershell
& C:/xampp/php/php.exe ci/check.php
```

Prueba integral con MariaDB activo:

```powershell
& C:/xampp/php/php.exe ci/check-db.php
```

La prueba integral utiliza datos ficticios, recorre radicación, ruta, entrega, encuesta y calidad, y elimina exclusivamente esos datos al finalizar.

## Jenkins

El archivo `Jenkinsfile` define el pipeline del proyecto. Cada ejecución identifica el commit utilizado y comprueba la sintaxis de PHP y 23 reglas automatizadas. El resultado debe finalizar con el estado `SUCCESS` en el historial de Jenkins.

Para configurarlo en otra instalación:

1. Crea una tarea de tipo **Pipeline**.
2. Selecciona **Pipeline script from SCM**.
3. Elige Git e indica la URL del repositorio.
4. Usa la rama `main` y el archivo `Jenkinsfile`.
5. Verifica que el agente tenga Git, PHP y Java disponibles.

## Estructura del proyecto

```text
app/        Modelos, vistas, controladores y reglas de negocio
ci/         Pruebas automáticas e integración con MariaDB
public/     Punto de entrada, estilos y JavaScript
scripts/    Creación de usuarios y migraciones
sql/        Esquema inicial de la base de datos
Jenkinsfile Pipeline de integración continua
```

## Equipo

- Mayer Gómez - líder e integración
- Santiago Salamanca - desarrollo y pruebas
- Milton Muñoz - desarrollo y pruebas

## Entrega

El informe académico se entrega como un archivo PDF separado. No forma parte del código fuente ni del repositorio.
