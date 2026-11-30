from pathlib import Path

from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import cm
from reportlab.platypus import PageBreak, Paragraph, SimpleDocTemplate, Spacer, Table, TableStyle


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "output" / "pdf" / "Informe-Encuestas-Cali-Entrega-Final.pdf"

# Versión aprobada por Jenkins que respalda este informe.
COMMIT_VALIDADO = "441835e"
EJECUCION_JENKINS = "#4"
PRUEBAS_AUTOMATICAS = 13

VERDE_OSCURO = colors.HexColor("#12383A")
VERDE = colors.HexColor("#087B70")
VERDE_CLARO = colors.HexColor("#EAF5F3")
GRIS = colors.HexColor("#51676B")
BORDE = colors.HexColor("#C8DAD7")
BLANCO = colors.white

styles = getSampleStyleSheet()
styles.add(ParagraphStyle(
    name="Portada", parent=styles["Title"], fontName="Helvetica-Bold",
    fontSize=27, leading=32, alignment=TA_CENTER, textColor=BLANCO,
))
styles.add(ParagraphStyle(
    name="PortadaSub", parent=styles["Normal"], fontName="Helvetica",
    fontSize=12.5, leading=18, alignment=TA_CENTER, textColor=colors.HexColor("#D7ECE8"),
))
styles.add(ParagraphStyle(
    name="Titulo", parent=styles["Heading1"], fontName="Helvetica-Bold",
    fontSize=18, leading=22, textColor=VERDE_OSCURO, spaceAfter=9,
))
styles.add(ParagraphStyle(
    name="Subtitulo", parent=styles["Heading2"], fontName="Helvetica-Bold",
    fontSize=11.5, leading=15, textColor=VERDE, spaceBefore=7, spaceAfter=4,
))
styles.add(ParagraphStyle(
    name="CuerpoFinal", parent=styles["BodyText"], fontName="Helvetica",
    fontSize=8.8, leading=12.4, textColor=colors.HexColor("#203A3D"), spaceAfter=5,
))
styles.add(ParagraphStyle(
    name="NotaFinal", parent=styles["BodyText"], fontName="Helvetica-Oblique",
    fontSize=7.7, leading=10.5, textColor=GRIS, spaceAfter=4,
))
styles.add(ParagraphStyle(
    name="CeldaFinal", parent=styles["BodyText"], fontName="Helvetica",
    fontSize=7.1, leading=9.1, textColor=colors.HexColor("#203A3D"),
))
styles.add(ParagraphStyle(
    name="CeldaEncFinal", parent=styles["BodyText"], fontName="Helvetica-Bold",
    fontSize=7.2, leading=9.2, textColor=BLANCO, alignment=TA_LEFT,
))


def p(texto, estilo="CuerpoFinal"):
    return Paragraph(texto, styles[estilo])


def tabla(filas, anchos, encabezado=True):
    datos = []
    for indice, fila in enumerate(filas):
        estilo = "CeldaEncFinal" if encabezado and indice == 0 else "CeldaFinal"
        datos.append([Paragraph(str(celda), styles[estilo]) for celda in fila])
    resultado = Table(datos, colWidths=anchos, repeatRows=1 if encabezado else 0, hAlign="LEFT")
    resultado.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), VERDE_OSCURO if encabezado else VERDE_CLARO),
        ("TEXTCOLOR", (0, 0), (-1, 0), BLANCO if encabezado else VERDE_OSCURO),
        ("GRID", (0, 0), (-1, -1), 0.45, BORDE),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("LEFTPADDING", (0, 0), (-1, -1), 4.5),
        ("RIGHTPADDING", (0, 0), (-1, -1), 4.5),
        ("TOPPADDING", (0, 0), (-1, -1), 4),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 4),
        ("ROWBACKGROUNDS", (0, 1), (-1, -1), [BLANCO, colors.HexColor("#F5FAF9")]),
    ]))
    return resultado


def encabezado_pie(canvas, documento):
    canvas.saveState()
    if documento.page > 1:
        canvas.setStrokeColor(BORDE)
        canvas.line(1.5 * cm, 1.35 * cm, A4[0] - 1.5 * cm, 1.35 * cm)
        canvas.setFont("Helvetica", 7.3)
        canvas.setFillColor(GRIS)
        canvas.drawString(1.5 * cm, 1.0 * cm, "Encuestas Cali - Informe final")
        canvas.drawRightString(A4[0] - 1.5 * cm, 1.0 * cm, f"Página {documento.page}")
    canvas.restoreState()


OUTPUT.parent.mkdir(parents=True, exist_ok=True)
doc = SimpleDocTemplate(
    str(OUTPUT), pagesize=A4,
    leftMargin=1.5 * cm, rightMargin=1.5 * cm,
    topMargin=1.5 * cm, bottomMargin=1.7 * cm,
    title="Informe final - Encuestas Cali",
    author="Mayer Gómez, Santiago Salamanca y Milton Muñoz",
)

story = []

# Portada
portada = Table([
    [p("ENCUESTAS CALI", "Portada")],
    [p("Informe final del proyecto<br/>Desarrollo de Software II", "PortadaSub")],
], colWidths=[16 * cm], rowHeights=[2.7 * cm, 2.0 * cm])
portada.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, -1), VERDE_OSCURO),
    ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
    ("BOX", (0, 0), (-1, -1), 1, VERDE),
]))
story.extend([
    Spacer(1, 2.2 * cm), portada, Spacer(1, 0.9 * cm),
    tabla([
        ["Dato", "Información"],
        ["Integrantes", "Mayer Gómez, Santiago Salamanca y Milton Muñoz"],
        ["Líder", "Mayer Gómez"],
        ["Fecha", "30 de noviembre de 2026"],
        ["Entrega", "Segunda entrega y cierre del proyecto"],
        ["Versión validada", f"Commit Git {COMMIT_VALIDADO} - Jenkins {EJECUCION_JENKINS} SUCCESS"],
        ["Aplicación", "http://localhost/encuestas-cali/public/"],
        ["Repositorio", "https://github.com/WhosMayer/encuestas-cali"],
    ], [4.0 * cm, 12.0 * cm]),
    Spacer(1, 0.7 * cm),
    p("Documento de entrega que reúne alcance, Scrum, requerimientos, arquitectura, modelo de datos, DevOps y pruebas.", "NotaFinal"),
    PageBreak(),
])

# Resumen y alcance 1-9
story.extend([
    p("1. Resumen ejecutivo", "Titulo"),
    p("Encuestas Cali es una aplicación web con cinco perfiles para registrar solicitudes, georreferenciarlas, consolidarlas, generar hojas de ruta, entregarlas a los encuestadores y analizar la operación. Se implementó con arquitectura MVC, controles de seguridad y trazabilidad mediante Git y Jenkins."),
    p("Cumplimiento de los nueve requerimientos", "Subtitulo"),
    tabla([
        ["N.º", "Requerimiento", "Implementación y evidencia", "Estado"],
        ["1", "Acceso con cinco perfiles", "Administrador, ventanilla, encuestador, calidad y enrutador; navegación y permisos por sesión.", "Cumplido"],
        ["2", "Registro desde ventanilla", "Formulario completo, conservación de datos ante error y bloqueo de direcciones duplicadas.", "Cumplido"],
        ["3", "Ubicación geográfica", "Mapa, catálogo territorial, coordenadas y ajuste manual del marcador.", "Cumplido"],
        ["4", "Bitácora diaria", "Consulta por fecha, todos los puntos y detalle de cada radicado.", "Cumplido"],
        ["5", "Puntos estáticos", "Comunas 1, 6, 7, 13, 14, 20, 21 y oficina principal en la 17.", "Cumplido"],
        ["6", "Hoja de ruta", "Asignación transaccional de hasta 20 solicitudes pendientes, fecha, punto y encuestador, con contador de selección.", "Cumplido"],
        ["7", "Entrega al encuestador", "Ventanilla ve su punto, registra la entrega y el encuestador consulta sus rutas.", "Cumplido"],
        ["8", "Informe PDF", "Administrador genera un resumen operativo en PDF; cada hoja de ruta se imprime en PDF de varias páginas sin cortar visitas.", "Cumplido"],
        ["9", "Dashboard", "Plazo de 15 días destacado, indicadores, solicitudes por punto, distribución urbana/rural, mapa y rutas recientes.", "Cumplido"],
    ], [0.7 * cm, 3.5 * cm, 9.3 * cm, 2.5 * cm]),
    p("Correcciones de la retroalimentación", "Subtitulo"),
    p("El mapa ubica el barrio seleccionado; el sistema normaliza y bloquea direcciones repetidas; el formulario evita propuestas de correo en los campos personales; los errores conservan la información; el plan separa pruebas funcionales, seguridad, usabilidad e individuales; y este informe registra tecnologías y versiones."),
    PageBreak(),
])

# Scrum
story.extend([
    p("2. Aplicación de Scrum", "Titulo"),
    tabla([
        ["Integrante", "Rol y responsabilidad"],
        ["Mayer Gómez", "Líder, integración, repositorio, Jenkins, dashboard y revisión final."],
        ["Santiago Salamanca", "Flujo de rutas, interfaz y validación funcional."],
        ["Milton Muñoz", "Pruebas, documentación y evidencias."],
    ], [4.2 * cm, 11.8 * cm]),
    p("Product backlog", "Subtitulo"),
    p("El backlog contiene nueve historias de usuario. Se priorizó el flujo de atención y registro antes del ruteo y análisis. Cada historia se cerró con implementación, control de acceso, validación, prueba y documentación."),
    tabla([
        ["Fase / evento", "Trabajo realizado", "Resultado"],
        ["Inicio y planificación", "Análisis de perfiles, plazo, reglas y riesgos.", "Backlog, criterios de aceptación y reparto de responsabilidades."],
        ["Sprint 1", "HU-01 a HU-04: acceso, radicación, mapa y bitácora.", "Primera entrega funcional y correcciones del docente."],
        ["Sprint 2", "HU-05 a HU-09: puntos, rutas, entrega, PDF y dashboard.", "Segunda entrega terminada y migración aplicada."],
        ["Revisión", "Demostración por perfil y comparación con los nueve requisitos.", "Dashboard, ocho puntos, informe y flujos por rol."],
        ["Ajustes de cierre", "PDF de varias páginas, interfaz más sobria, dashboard centrado en el plazo y contador de carga.", "Nueva prueba automática del PDF de varias páginas."],
        ["Retrospectiva", "Validar en servidor y base, preparar datos y conservar evidencia.", f"{PRUEBAS_AUTOMATICAS} pruebas automáticas y trazabilidad Git/Jenkins."],
    ], [3.0 * cm, 7.1 * cm, 5.9 * cm]),
    p("Definición de terminado", "Subtitulo"),
    p("Una historia está terminada cuando tiene código integrado, permisos por perfil, validación, prueba reproducible, evidencia y documentación actualizada."),
    p("3. Requerimientos", "Titulo"),
    p("Las HU-01 a HU-09 están documentadas en <b>docs/historias-usuario.md</b>. Sus criterios incluyen acceso autorizado, persistencia de formularios, georreferenciación, máximo de 20 solicitudes, asignación única, entrega controlada, PDF y dashboard."),
    tabla([
        ["Tipo", "Requerimientos no funcionales"],
        ["Seguridad", "Sesión HTTP-only, CSRF, consultas preparadas, hash de contraseña, autorización por rol y escape HTML."],
        ["Usabilidad", "Diseño adaptable, foco visible, navegación consistente y errores junto al campo sin borrar datos."],
        ["Rendimiento", "Índices por fecha, estado, punto y asignación; transacciones para crear rutas."],
        ["Disponibilidad", "Coordenadas manuales cuando Nominatim no responda."],
        ["Mantenibilidad", "MVC, reglas de dominio, migraciones y pruebas automáticas."],
        ["Portabilidad", "Ejecución en XAMPP y configuración de base mediante variables de entorno."],
    ], [3.0 * cm, 13.0 * cm]),
    PageBreak(),
])

# Arquitectura y ER
story.extend([
    p("4. Arquitectura MVC y funcionamiento", "Titulo"),
    tabla([
        ["Capa", "Responsabilidad", "Componentes"],
        ["Entrada", "Recibe la solicitud y carga dependencias.", "public/index.php"],
        ["Controlador", "Autentica, autoriza acciones, valida, selecciona modelos y vistas.", "EncuestasController.php y SesionController.php"],
        ["Modelo", "Consulta usuarios, solicitudes, rutas e indicadores mediante PDO.", "Usuario.php, Solicitud.php, Ruta.php y Dashboard.php"],
        ["Dominio", "Reglas de fechas, territorio, duplicados y límite de carga.", "app/dominio.php y territorio.json"],
        ["Vista", "Presentación según el perfil, mensajes, tablas, mapa y formularios.", "app/Views, estilos.css, mapa.js, puntos.js y rutas.js"],
        ["Servicio", "Construye documentos PDF sin exponer datos ajenos.", "PdfSimple.php"],
    ], [2.3 * cm, 7.1 * cm, 6.6 * cm]),
    p("Flujo principal", "Subtitulo"),
    p("Navegador -> public/index.php -> controlador -> validación de dominio -> modelo PDO -> MariaDB -> vista. Para una ruta, el modelo inicia una transacción, bloquea las solicitudes pendientes, crea la cabecera e inserta el orden de visita antes de confirmar; el índice único sobre solicitud_id impide asignar una solicitud dos veces."),
    p("Modelo entidad-relación", "Subtitulo"),
    tabla([
        ["Tabla", "Relaciones y propósito"],
        ["puntos", "Catálogo de ocho ubicaciones identificadas por comuna; se relaciona con usuarios, solicitudes y rutas."],
        ["usuarios", "Credenciales, rol y punto asignado; puede crear solicitudes, recibir rutas o registrar entregas."],
        ["solicitudes", "Datos del solicitante, territorio, coordenadas, fecha, punto de radicación y hash único de dirección."],
        ["rutas", "Cabecera con fecha, punto, encuestador, creador, estado y datos de entrega."],
        ["ruta_solicitudes", "Tabla intermedia ruta-solicitud con orden de visita; una solicitud solo puede asignarse una vez."],
    ], [4.0 * cm, 12.0 * cm]),
    p("Cardinalidades", "Subtitulo"),
    p("Un punto tiene muchos usuarios, solicitudes y rutas. Un encuestador puede recibir muchas rutas. Una ruta contiene entre una y veinte solicitudes mediante ruta_solicitudes. La restricción única sobre solicitud_id impide que una misma solicitud aparezca en dos cargas."),
    p("Módulos por perfil", "Subtitulo"),
    tabla([
        ["Perfil", "Módulos"],
        ["Administrador", "Dashboard, mapa de puntos e informe administrativo PDF."],
        ["Ventanilla", "Radicación, ubicación de solicitud y entrega de rutas del punto asignado."],
        ["Enrutador", "Bitácora, detalle y generación de cargas de hasta 20 solicitudes."],
        ["Encuestador", "Consulta de sus hojas de ruta y descarga del PDF."],
        ["Calidad", "Acceso independiente y consulta territorial para revisión."],
    ], [4.0 * cm, 12.0 * cm]),
    PageBreak(),
])

# Tecnologías
story.extend([
    p("5. Tecnologías y versiones", "Titulo"),
    tabla([
        ["Tecnología", "Versión", "Uso"],
        ["PHP", "8.2.12", "MVC, sesiones, validación, PDO y PDF."],
        ["Apache", "2.4.58 (Win64)", "Servidor web de XAMPP."],
        ["MariaDB", "10.4.32", "Persistencia relacional."],
        ["HTML / CSS", "HTML5 / CSS3", "Interfaz semántica, accesible y adaptable."],
        ["JavaScript", "Nativo ES2020", "Formulario territorial, mapa e interacción."],
        ["Leaflet", "1.9.4", "Mapas y marcadores."],
        ["OpenStreetMap", "Servicio web", "Teselas cartográficas."],
        ["Nominatim", "Servicio web", "Geocodificación de barrio o corregimiento."],
        ["Git", "2.56.1.windows.1", "Control de versiones."],
        ["Jenkins", "2.587", "Integración continua."],
        ["Java JDK", "21.0.7 LTS", "Ejecución de Jenkins."],
    ], [4.0 * cm, 3.6 * cm, 8.4 * cm]),
    p("Dependencias y configuración", "Subtitulo"),
    p("PHP requiere pdo_mysql y mbstring. La base puede configurarse con ENCUESTAS_DSN, ENCUESTAS_DB_USER y ENCUESTAS_DB_PASSWORD. El mapa necesita internet; si la geocodificación falla, la ventanilla puede introducir o ajustar coordenadas manualmente."),
    p("6. DevOps: Git y Jenkins", "Titulo"),
    tabla([
        ["Herramienta", "Qué se hizo", "Evidencia"],
        ["Git", "Rama main, commits funcionales y bundle completo para recuperación sin red.", f"Commit validado {COMMIT_VALIDADO} e historial git log --oneline."],
        ["Jenkins", "Pipeline obtiene el código y ejecuta ci/check.php.", f"Trabajo encuestas-cali, ejecución {EJECUCION_JENKINS} y Finished: SUCCESS."],
    ], [3.1 * cm, 7.3 * cm, 5.6 * cm]),
    p("Bitácora Git", "Subtitulo"),
    tabla([
        ["Commit", "Cambio integrado"],
        ["f8fc5b8", "Primera entrega: Encuestas Cali."],
        ["899c6aa", "Corrección del mapa y direcciones duplicadas."],
        ["0f9815a", "Versiones y plan de pruebas."],
        ["a87620b", "Rediseño de la interfaz."],
        ["441835e", "Segunda entrega: rutas, puntos, PDF y dashboard."],
        ["906714d", "Apertura directa del módulo de cada perfil."],
        [COMMIT_VALIDADO, "Cierre: PDF de varias páginas, interfaz, dashboard y contador de carga."],
    ], [3.0 * cm, 13.0 * cm]),
    p("Bitácora Jenkins", "Subtitulo"),
    p(f"La ejecución {EJECUCION_JENKINS} del 30 de noviembre de 2026 clonó el bundle, mostró el commit {COMMIT_VALIDADO}, validó la sintaxis de controladores, modelos, vistas, servicios y migraciones, ejecutó {PRUEBAS_AUTOMATICAS} comprobaciones OK y finalizó con SUCCESS."),
    p("IC, EC y DC", "Subtitulo"),
    p("<b>Integración continua:</b> cada cambio integrado se valida en Jenkins. <b>Entrega continua:</b> al aprobar el pipeline se actualizan el bundle y el paquete de entrega. <b>Despliegue continuo:</b> para esta práctica la publicación es controlada en el servidor local XAMPP, no automática en producción."),
    PageBreak(),
])

# Pruebas
story.extend([
    p("7. Estrategia y resultados de pruebas", "Titulo"),
    p("El plan completo se encuentra en docs/plan-pruebas.md. Las pruebas automáticas no dependen de la base de datos y se ejecutan tanto localmente como en Jenkins."),
    tabla([
        ["Grupo", "Cobertura", "Resultado"],
        ["Sintaxis", "Todos los archivos PHP de app, public, scripts y ci.", "Sin errores"],
        ["Dominio", "Solicitud urbana/rural, errores, territorio, fecha y dirección normalizada.", "8 OK"],
        ["Entrega final", "Carga de 20, rechazo de 21, fecha de ruta, PDF válido y hoja de ruta de varias páginas.", "5 OK"],
        ["Interfaz", "Dashboard con plazo de 15 días, contador de carga, acceso en celular y pantallas por perfil en escritorio y móvil.", "Verificada"],
        ["Integración", f"Jenkins {EJECUCION_JENKINS} sobre commit {COMMIT_VALIDADO}.", "SUCCESS"],
    ], [3.0 * cm, 9.5 * cm, 3.5 * cm]),
    p("Pruebas funcionales", "Subtitulo"),
    tabla([
        ["ID", "Escenario", "Criterio"],
        ["F-01 a F-05", "Acceso, radicación, mapa, duplicados y bitácora.", "Comportamiento de primera entrega conservado."],
        ["F-06", "Mapa de puntos.", "Ocho ubicaciones requeridas."],
        ["F-07 / F-08", "Carga de 20 e intento de 21.", "Acepta 20; con 21 el contador avisa y el servidor rechaza."],
        ["F-09 a F-12", "Entrega, consulta del encuestador y PDF.", "Datos filtrados por punto y usuario."],
        ["F-13 / F-14", "Dashboard e informe administrativo.", "Indicadores visibles y PDF válido."],
    ], [2.0 * cm, 7.0 * cm, 7.0 * cm]),
    p("Seguridad y usabilidad", "Subtitulo"),
    tabla([
        ["Área", "Controles especificados"],
        ["Seguridad", "Rol y propiedad de ruta, CSRF, consultas preparadas, escape HTML, hash de clave, asignación única y punto autorizado."],
        ["Usabilidad", "Persistencia de campos, errores localizados, autocompletado controlado, estado del mapa, teclado, diseño móvil, acceso visible en celular y contador de carga."],
    ], [3.2 * cm, 12.8 * cm]),
    p("Prueba individual", "Subtitulo"),
    tabla([
        ["Integrante", "Escenario para sustentación", "Evidencia"],
        ["Mayer Gómez", "Dashboard, informe PDF e integración Jenkins.", f"Indicadores, PDF y ejecución {EJECUCION_JENKINS}."],
        ["Santiago Salamanca", "Generación de hoja de ruta.", "Fecha, punto, encuestador, orden y límite de 20."],
        ["Milton Muñoz", "Entrega, consulta y acceso no autorizado.", "Cambio de estado, ruta propia y rechazo de URL ajena."],
    ], [3.6 * cm, 7.0 * cm, 5.4 * cm]),
    PageBreak(),
])

# Instalación y cierre
story.extend([
    p("8. Instalación, ejecución y entrega", "Titulo"),
    p("Instalación nueva", "Subtitulo"),
    p("1. Copiar el proyecto en C:/xampp/htdocs/encuestas-cali. 2. Importar sql/schema.sql. 3. Definir ENCUESTAS_DEMO_PASSWORD con mínimo diez caracteres y ejecutar scripts/crear-usuarios.php. 4. Iniciar Apache y MySQL. 5. Abrir http://localhost/encuestas-cali/public/."),
    p("Actualización desde la primera entrega", "Subtitulo"),
    p("Ejecutar scripts/migrar-direcciones.php y scripts/migrar-entrega-final.php una sola vez. Estas migraciones conservan los registros, agregan coordenadas de puntos y crean las tablas de rutas."),
    p("Archivos de entrega", "Subtitulo"),
    tabla([
        ["Elemento", "Ubicación o contenido"],
        ["Código fuente", "Proyecto encuestas-cali y archivo ZIP final."],
        ["Historial Git", "encuestas-cali.git.bundle, rama main completa."],
        ["Informe", "output/pdf/Informe-Encuestas-Cali-Entrega-Final.pdf"],
        ["Instrucciones", "readme.txt"],
        ["Documentación", "docs/historias-usuario.md, scrum.md, modelo-er.mmd, devops.md y plan-pruebas.md"],
        ["CI", "Jenkinsfile y ci/check.php"],
    ], [4.0 * cm, 12.0 * cm]),
    p("9. Conclusiones", "Titulo"),
    p(f"El proyecto quedó terminado de acuerdo con los nueve puntos del enunciado. La segunda entrega añade los ocho puntos de atención, generación y entrega de rutas, consulta del encuestador, documentos PDF y dashboard. La base instalada fue migrada sin perder registros y cada perfil abre directamente su módulo. En el cierre se corrigió la hoja de ruta en PDF para que use varias páginas, se simplificó la interfaz y el dashboard destaca el plazo de 15 días. Jenkins {EJECUCION_JENKINS} aprobó la versión final con {PRUEBAS_AUTOMATICAS} pruebas."),
    p("Para la sustentación se recomienda demostrar tres recorridos: administrador abre dashboard y PDF; enrutador crea una ruta; ventanilla la entrega y el encuestador la consulta. Cada integrante debe explicar el recorrido MVC de su escenario.", "NotaFinal"),
])

doc.build(story, onFirstPage=encabezado_pie, onLaterPages=encabezado_pie)
print(OUTPUT)
