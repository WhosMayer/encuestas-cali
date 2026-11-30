# Informe DevOps

## Git

**Qué:** control de versiones distribuido.  
**Cómo:** rama `main`, commits por cambio funcional y paquete Git bundle para recuperación sin red.  
**Por qué:** conserva trazabilidad, autores, diferencias y permite integrar trabajo del equipo.  
**Evidencia:** `git log --oneline`, repositorio GitHub y archivo `encuestas-cali.git.bundle`.

## Jenkins

**Qué:** servidor de integración continua.  
**Cómo:** el `Jenkinsfile` obtiene el código y ejecuta `php ci/check.php`.  
**Por qué:** cada integración verifica sintaxis PHP y reglas de dominio antes de entregar.  
**Evidencia:** trabajo `encuestas-cali`, historial de ejecuciones y salida `Finished: SUCCESS`.

## Herramientas seleccionadas

El enunciado solicita bitácoras de al menos dos herramientas vistas en el curso. El equipo seleccionó **Git y Jenkins**, que son las herramientas realmente instaladas, utilizadas y demostrables en este proyecto. Docker y Jira no forman parte de la evidencia operativa de esta entrega.

## IC, EC y DC

- **Integración continua (IC):** Git activa la validación de Jenkins.
- **Entrega continua (EC):** el paquete queda listo después de aprobar las pruebas.
- **Despliegue continuo (DC):** la versión aprobada se publica de forma controlada en el servidor local de demostración.

## Bitácoras mínimas

Para cumplir el enunciado se incorporan al informe final dos bitácoras principales:

1. Historial Git con commits de requisitos, correcciones y entrega final.
2. Historial Jenkins con número de ejecución, commit validado, duración y resultado.

