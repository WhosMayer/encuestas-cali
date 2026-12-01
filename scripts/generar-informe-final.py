from pathlib import Path

from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_JUSTIFY, TA_LEFT
from reportlab.lib.pagesizes import letter
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import cm
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import Image, PageBreak, Paragraph, SimpleDocTemplate, Spacer, Table, TableStyle


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "output" / "pdf" / "Informe-Encuestas-Cali-Entrega-Final-Completo.pdf"

GREEN = colors.HexColor("#3A7D61")
DARK_GREEN = colors.HexColor("#245542")
PALE_GREEN = colors.HexColor("#EAF3EE")
TEXT = colors.HexColor("#252B29")
MUTED = colors.HexColor("#6B726F")
RULE = colors.HexColor("#A7B9B0")
WHITE = colors.white

COMMIT = "4666555"
JENKINS_BUILD = "#8"
TESTS = 23


def register_fonts():
    fonts = Path("C:/Windows/Fonts")
    regular, bold, italic = fonts / "calibri.ttf", fonts / "calibrib.ttf", fonts / "calibrii.ttf"
    if regular.exists() and bold.exists() and italic.exists():
        pdfmetrics.registerFont(TTFont("ReportRegular", str(regular)))
        pdfmetrics.registerFont(TTFont("ReportBold", str(bold)))
        pdfmetrics.registerFont(TTFont("ReportItalic", str(italic)))
        return "ReportRegular", "ReportBold", "ReportItalic"
    return "Helvetica", "Helvetica-Bold", "Helvetica-Oblique"


FONT, FONT_BOLD, FONT_ITALIC = register_fonts()
styles = getSampleStyleSheet()
styles.add(ParagraphStyle(name="CoverKicker", fontName=FONT_BOLD, fontSize=9.5, leading=12,
                          alignment=TA_CENTER, textColor=MUTED, spaceAfter=28))
styles.add(ParagraphStyle(name="CoverTitle", fontName=FONT_BOLD, fontSize=29, leading=34,
                          alignment=TA_CENTER, textColor=GREEN, spaceAfter=8))
styles.add(ParagraphStyle(name="CoverSubtitle", fontName=FONT, fontSize=14, leading=19,
                          alignment=TA_CENTER, textColor=TEXT, spaceAfter=22))
styles.add(ParagraphStyle(name="CoverItalic", fontName=FONT_ITALIC, fontSize=11.5, leading=16,
                          alignment=TA_CENTER, textColor=MUTED))
styles.add(ParagraphStyle(name="CoverInfo", fontName=FONT, fontSize=11, leading=17,
                          alignment=TA_CENTER, textColor=TEXT))
styles.add(ParagraphStyle(name="TocTitle", fontName=FONT_BOLD, fontSize=20, leading=24,
                          alignment=TA_LEFT, textColor=GREEN, spaceAfter=18))
styles.add(ParagraphStyle(name="TocItem", fontName=FONT, fontSize=10.5, leading=18, textColor=TEXT))
styles.add(ParagraphStyle(name="Section", fontName=FONT_BOLD, fontSize=16.5, leading=20,
                          textColor=GREEN, spaceBefore=2, spaceAfter=7))
styles.add(ParagraphStyle(name="Subsection", fontName=FONT_BOLD, fontSize=12.2, leading=15,
                          textColor=DARK_GREEN, spaceBefore=7, spaceAfter=5))
styles.add(ParagraphStyle(name="BodyReport", fontName=FONT, fontSize=9.4, leading=13.4,
                          alignment=TA_JUSTIFY, textColor=TEXT, spaceAfter=6))
styles.add(ParagraphStyle(name="TableHead", fontName=FONT_BOLD, fontSize=8.3, leading=10,
                          alignment=TA_CENTER, textColor=WHITE))
styles.add(ParagraphStyle(name="TableCell", fontName=FONT, fontSize=7.8, leading=10,
                          alignment=TA_LEFT, textColor=TEXT))
styles.add(ParagraphStyle(name="Caption", fontName=FONT_ITALIC, fontSize=7.8, leading=10,
                          alignment=TA_CENTER, textColor=MUTED, spaceBefore=3, spaceAfter=5))
styles.add(ParagraphStyle(name="Note", fontName=FONT, fontSize=8.6, leading=12,
                          textColor=DARK_GREEN, leftIndent=8, rightIndent=6))
styles.add(ParagraphStyle(name="BulletReport", parent=styles["BodyReport"], leftIndent=13,
                          firstLineIndent=-8, bulletIndent=0, spaceAfter=3))


def para(text, style="BodyReport"):
    return Paragraph(text, styles[style])


def section(title):
    rule = Table([[""]], colWidths=[17.1 * cm], rowHeights=[0.02 * cm],
                 style=TableStyle([("BACKGROUND", (0, 0), (-1, -1), GREEN)]))
    return [para(title, "Section"), rule, Spacer(1, 0.16 * cm)]


def subsection(title):
    return para(title, "Subsection")


def bullet(text):
    return Paragraph("• " + text, styles["BulletReport"])


def report_table(rows, widths, caption=None):
    formatted = []
    for row_index, row in enumerate(rows):
        style = "TableHead" if row_index == 0 else "TableCell"
        formatted.append([cell if isinstance(cell, Paragraph) else para(str(cell), style) for cell in row])
    table = Table(formatted, colWidths=widths, repeatRows=1, hAlign="CENTER")
    commands = [
        ("BACKGROUND", (0, 0), (-1, 0), GREEN), ("TEXTCOLOR", (0, 0), (-1, 0), WHITE),
        ("VALIGN", (0, 0), (-1, -1), "TOP"), ("GRID", (0, 0), (-1, -1), 0.35, RULE),
        ("LEFTPADDING", (0, 0), (-1, -1), 5), ("RIGHTPADDING", (0, 0), (-1, -1), 5),
        ("TOPPADDING", (0, 0), (-1, -1), 4), ("BOTTOMPADDING", (0, 0), (-1, -1), 4),
    ]
    for row_index in range(1, len(rows)):
        if row_index % 2 == 0:
            commands.append(("BACKGROUND", (0, row_index), (-1, row_index), PALE_GREEN))
    table.setStyle(TableStyle(commands))
    items = [table]
    if caption:
        items.append(para(caption, "Caption"))
    return items


def note(text):
    table = Table([[para(text, "Note")]], colWidths=[16.7 * cm])
    table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), PALE_GREEN),
        ("LINEBEFORE", (0, 0), (0, -1), 4, GREEN), ("BOX", (0, 0), (-1, -1), 0.25, RULE),
        ("TOPPADDING", (0, 0), (-1, -1), 7), ("BOTTOMPADDING", (0, 0), (-1, -1), 7),
        ("LEFTPADDING", (0, 0), (-1, -1), 7), ("RIGHTPADDING", (0, 0), (-1, -1), 7),
    ]))
    return table


def evidence_image(filename, max_width, max_height):
    path = ROOT / "docs" / filename
    image = Image(str(path))
    scale = min(max_width / image.imageWidth, max_height / image.imageHeight)
    image.drawWidth = image.imageWidth * scale
    image.drawHeight = image.imageHeight * scale
    image.hAlign = "CENTER"
    return image


def header_footer(canvas, doc):
    if doc.page <= 2:
        return
    canvas.saveState()
    width, height = letter
    canvas.setStrokeColor(RULE)
    canvas.setLineWidth(0.35)
    canvas.line(2.1 * cm, height - 1.25 * cm, width - 2.1 * cm, height - 1.25 * cm)
    canvas.setFont(FONT, 7.5)
    canvas.setFillColor(MUTED)
    canvas.drawRightString(width - 2.1 * cm, height - 0.93 * cm, "ENCUESTAS CALI — INFORME TÉCNICO")
    canvas.drawCentredString(width / 2, 0.72 * cm, str(doc.page - 2))
    canvas.restoreState()


def cover(story):
    story.extend([
        Spacer(1, 1.2 * cm),
        para("I N F O R M E   T É C N I C O   ·   E N T R E G A   F I N A L", "CoverKicker"),
        Spacer(1, 1.05 * cm), para("Encuestas Cali", "CoverTitle"),
        para("Sistema web de gestión territorial y encuestas domiciliarias", "CoverSubtitle"),
        Table([[""]], colWidths=[10.7 * cm], rowHeights=[0.03 * cm], hAlign="CENTER",
              style=TableStyle([("BACKGROUND", (0, 0), (-1, -1), GREEN)])),
        Spacer(1, 0.7 * cm), para("Informe de actividades desarrolladas", "CoverItalic"),
        Spacer(1, 2.5 * cm), para("Mayer Gómez<br/>Santiago Salamanca<br/>Milton Muñoz", "CoverInfo"),
        Spacer(1, 1.1 * cm), para("Desarrollo de Software II<br/>Tecnología en Desarrollo de Software", "CoverInfo"),
        Spacer(1, 1.4 * cm), para("Diciembre de 2026", "CoverInfo"), PageBreak(),
    ])


def toc(story):
    story.extend([Spacer(1, 0.35 * cm), para("Tabla de contenido", "TocTitle")])
    entries = [
        ("Resumen", "1"), ("1. Introducción", "1"), ("2. Objetivos", "2"),
        ("3. Metodología de trabajo", "2"), ("4. Marco tecnológico", "3"),
        ("4.1 Tecnologías y versiones", "3"), ("4.2 Arquitectura MVC", "4"),
        ("4.3 Modelo de datos", "4"), ("5. Requerimientos funcionales", "5"),
        ("6. Desarrollo e implementación", "6"), ("7. Resultados y pruebas", "7"),
        ("8. Integración continua con Git y Jenkins", "8"), ("9. Conclusiones", "9"),
        ("10. Anexos y entrega", "9"), ("11. Evidencias visuales", "10"),
    ]
    rows = [[para(title, "TocItem"), para("· " * 38, "TocItem"), para(page, "TocItem")]
            for title, page in entries]
    table = Table(rows, colWidths=[8.7 * cm, 7.3 * cm, 0.6 * cm])
    table.setStyle(TableStyle([
        ("VALIGN", (0, 0), (-1, -1), "MIDDLE"), ("ALIGN", (-1, 0), (-1, -1), "RIGHT"),
        ("TEXTCOLOR", (1, 0), (1, -1), RULE), ("LEFTPADDING", (0, 0), (-1, -1), 0),
        ("RIGHTPADDING", (0, 0), (-1, -1), 0), ("TOPPADDING", (0, 0), (-1, -1), 3),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 3),
    ]))
    story.extend([table, PageBreak()])


def build_story():
    story = []
    cover(story)
    toc(story)

    story.extend(section("Resumen"))
    story.append(para(
        "Encuestas Cali es una aplicación web para organizar solicitudes de encuestas domiciliarias, asignarlas "
        "territorialmente, planear recorridos, registrar respuestas, revisar su calidad y consultar indicadores "
        "administrativos. La solución fue construida con PHP y MariaDB bajo una separación MVC, control de acceso "
        "por roles y un flujo DevOps basado en Git y Jenkins. El resultado integra los nueve requerimientos base del "
        "proyecto y dos ampliaciones: encuesta digital y revisión de calidad."
    ))
    story.append(para(
        f"La versión respaldada por este informe corresponde al commit <b>{COMMIT}</b>. La ejecución "
        f"<b>{JENKINS_BUILD}</b> de Jenkins finalizó correctamente y verificó <b>{TESTS} pruebas automáticas</b> "
        "de estructura, seguridad básica y reglas de negocio sin depender de una base de datos externa."
    ))
    story.extend(section("1. Introducción"))
    story.append(para(
        "La gestión manual de solicitudes territoriales puede producir direcciones repetidas, recorridos poco claros, "
        "pérdida de formularios y demoras al consolidar resultados. El proyecto centraliza el proceso y ofrece una "
        "interfaz distinta para cada perfil: ventanilla, enrutador, encuestador, calidad y administrador."
    ))
    story.append(subsection("1.1 Planteamiento del problema"))
    story.append(para(
        "Antes de la automatización, una solicitud debía pasar por varios responsables sin una trazabilidad única. "
        "La ausencia de validaciones permitía registros duplicados y errores de ubicación; además, los reportes debían "
        "prepararse manualmente. La aplicación resuelve estas dificultades con estados, restricciones, coordenadas, "
        "hojas de ruta y seguimiento desde un panel administrativo."
    ))
    story.append(note("Alcance de la entrega: sistema local demostrable, historial Git, integración con Jenkins, documentación técnica y evidencias de prueba. Docker y Jira no se presentan como herramientas operativas porque el equipo trabajó con Git y Jenkins."))
    story.append(PageBreak())

    story.extend(section("2. Objetivos"))
    story.append(subsection("2.1 Objetivo general"))
    story.append(para("Desarrollar una aplicación web que permita administrar de forma segura y trazable el ciclo completo de las encuestas domiciliarias en Cali, desde la radicación de una solicitud hasta la publicación de su resultado."))
    story.append(subsection("2.2 Objetivos específicos"))
    for item in [
        "Registrar solicitudes y puntos de atención con validaciones de datos y dirección única.",
        "Asignar perfiles y permisos para que cada usuario acceda únicamente a sus funciones.",
        "Generar rutas de máximo 20 solicitudes, ordenadas y descargables en PDF.",
        "Ubicar puntos y barrios en un mapa a partir de coordenadas capturadas en el formulario.",
        "Digitalizar la encuesta, revisar su calidad y presentar indicadores de gestión.",
        "Mantener el código en Git y comprobar automáticamente los cambios mediante Jenkins.",
    ]:
        story.append(bullet(item))
    story.extend(section("3. Metodología de trabajo"))
    story.append(para("El equipo utilizó una adaptación académica de Scrum. Mayer Gómez asumió el liderazgo y la integración; Santiago Salamanca y Milton Muñoz participaron en desarrollo y pruebas. El trabajo se dividió en historias de usuario, pequeñas entregas y validaciones frecuentes sobre la aplicación en funcionamiento."))
    story.extend(report_table([
        ["Etapa", "Actividades principales", "Resultado"],
        ["Planeación", "Lectura del enunciado, definición de roles e historias.", "Backlog y alcance acordado."],
        ["Construcción", "MVC, base de datos, interfaces, mapa, rutas y encuestas.", "Módulos funcionales por perfil."],
        ["Verificación", "Pruebas individuales, seguridad, usabilidad e integración.", "Correcciones y 23 pruebas automáticas."],
        ["Entrega", "Jenkins, documentación, informe y empaquetado.", "Versión reproducible y demostrable."],
    ], [2.5 * cm, 8.5 * cm, 6.1 * cm], "Tabla 1. Metodología aplicada por el equipo."))
    story.append(PageBreak())

    story.extend(section("4. Marco tecnológico"))
    story.append(para("La solución se ejecuta en un entorno web local. El navegador envía solicitudes HTTP a Apache; PHP procesa las reglas de negocio y accede a MariaDB mediante PDO; finalmente, las vistas presentan la respuesta al usuario. Git conserva el historial y Jenkins ejecuta las comprobaciones definidas en el repositorio."))
    story.append(subsection("4.1 Tecnologías y versiones"))
    story.extend(report_table([
        ["Tecnología", "Versión verificada", "Uso en el proyecto"],
        ["PHP", "8.2.12", "Controladores, modelos, sesiones, validaciones y vistas."],
        ["Apache", "2.4.58", "Servidor HTTP incluido en XAMPP."],
        ["MariaDB", "10.4.32", "Persistencia de usuarios, solicitudes, rutas y encuestas."],
        ["HTML5 / CSS3 / JS", "Estándares web", "Interfaz adaptable, validaciones, navegación y mapa."],
        ["Git", "2.56.1.windows.1", "Control de versiones e historial de integración."],
        ["Jenkins", "2.587", "Integración continua y registro de ejecuciones."],
        ["Java", "17.0.8.1", "Entorno de ejecución usado por Jenkins."],
        ["Leaflet", "1.9.4", "Visualización cartográfica de puntos y barrios."],
    ], [3.0 * cm, 3.3 * cm, 10.8 * cm], "Tabla 2. Tecnologías y versiones comprobadas en el equipo."))
    story.append(subsection("4.1.1 Criterios de selección"))
    story.append(para("PHP, MariaDB y Apache se eligieron por su disponibilidad en XAMPP y por facilitar una instalación académica sin servicios externos. Leaflet aporta un mapa ligero; Git y Jenkins permiten demostrar integración continua con herramientas trabajadas durante el curso."))
    story.append(note("Las versiones corresponden al equipo usado para preparar la entrega. En otro computador pueden variar, siempre que se conserven PHP 8.2 o compatible, MariaDB/MySQL y una versión de Java admitida por Jenkins."))
    story.append(PageBreak())

    story.extend(section("4.2 Arquitectura MVC"))
    story.append(para("El proyecto separa responsabilidades para evitar mezclar consultas SQL, navegación y presentación. Las rutas públicas reciben la petición; los controladores validan el caso de uso; los modelos consultan o modifican la base de datos; y las vistas renderizan la interfaz correspondiente al perfil autenticado."))
    story.extend(report_table([
        ["Capa", "Responsabilidad", "Ejemplos del proyecto"],
        ["Modelo", "Persistencia y reglas relacionadas con los datos.", "Usuarios, solicitudes, puntos, rutas, encuestas y calidad."],
        ["Vista", "Presentación, formularios, tablas, mapas y mensajes.", "Pantallas por rol y componentes compartidos."],
        ["Controlador", "Validación, autorización y coordinación del caso de uso.", "Inicio de sesión, radicación, rutas, entrega y revisión."],
        ["Infraestructura", "Conexión, migraciones, seguridad y automatización.", "PDO, scripts SQL, Jenkinsfile y pruebas CI."],
    ], [2.8 * cm, 6.3 * cm, 8.0 * cm], "Tabla 3. Responsabilidades de la arquitectura."))
    story.append(subsection("4.3 Modelo de datos"))
    story.extend(report_table([
        ["Entidad", "Propósito", "Relaciones principales"],
        ["usuarios", "Credenciales, nombre y rol.", "Responsables de solicitudes, rutas y revisiones."],
        ["puntos_atencion", "Sedes o zonas operativas con coordenadas.", "Agrupa solicitudes y asignaciones."],
        ["solicitudes", "Radicación, persona, dirección, barrio, estado y ubicación.", "Pertenece a un punto y puede integrar una ruta."],
        ["rutas / ruta_detalle", "Recorrido asignado a un encuestador.", "Ordena hasta 20 solicitudes."],
        ["encuestas", "Respuestas digitales y fecha de diligenciamiento.", "Una encuesta por solicitud atendida."],
        ["encuesta_menores", "Información de menores asociados.", "Detalle dependiente de una encuesta."],
        ["revisiones_calidad", "Decisión, observación y fecha de revisión.", "Control posterior al diligenciamiento."],
    ], [3.4 * cm, 7.2 * cm, 6.5 * cm], "Tabla 4. Entidades principales del sistema."))
    story.append(note("La base de datos aplica claves, estados y restricciones. La aplicación complementa esas reglas con validación del lado del servidor y mensajes claros para el usuario."))
    story.append(PageBreak())

    story.extend(section("5. Requerimientos funcionales"))
    story.append(para("Los requerimientos RF01 a RF09 corresponden al alcance principal. RF10 y RF11 son ampliaciones de la etapa final y no se presentan como si hubieran formado parte del enunciado inicial."))
    story.extend(report_table([
        ["ID", "Requerimiento", "Estado / evidencia"],
        ["RF01", "Autenticación y acceso según rol.", "Implementado: cinco perfiles y sesión protegida."],
        ["RF02", "Administrar ocho puntos de atención.", "Implementado: consulta y ubicación cartográfica."],
        ["RF03", "Radicar solicitudes sin direcciones duplicadas.", "Implementado: normalización y rechazo con mensaje."],
        ["RF04", "Mostrar el barrio y la ubicación en el mapa.", "Implementado: coordenadas y marcador en formulario."],
        ["RF05", "Asignar solicitudes a un punto de atención.", "Implementado: flujo del enrutador."],
        ["RF06", "Crear rutas de máximo 20 solicitudes.", "Implementado: selección, orden y responsable."],
        ["RF07", "Entregar rutas y cambiar el estado.", "Implementado: control de transición y trazabilidad."],
        ["RF08", "Consultar las rutas propias y descargar PDF.", "Implementado: autorización por encuestador."],
        ["RF09", "Consultar dashboard administrativo.", "Implementado: conteos, estados e indicadores."],
        ["RF10", "Diligenciar la encuesta digital.", "Ampliación implementada con validaciones."],
        ["RF11", "Revisar y publicar resultado de calidad.", "Ampliación implementada con observaciones y plazo."],
    ], [1.4 * cm, 8.6 * cm, 7.1 * cm], "Tabla 5. Matriz de trazabilidad funcional."))
    story.append(subsection("5.1 Requerimientos no funcionales"))
    for item in [
        "Seguridad: contraseñas cifradas, sesión, autorización por rol y consultas preparadas.",
        "Usabilidad: navegación directa al módulo principal, mensajes cercanos al error y formularios que conservan datos.",
        "Integridad: rechazo de direcciones duplicadas y validación del estado antes de cada transición.",
        "Mantenibilidad: separación MVC, migraciones independientes y documentación dentro del repositorio.",
    ]:
        story.append(bullet(item))
    story.append(PageBreak())

    story.extend(section("6. Desarrollo e implementación"))
    story.append(subsection("6.1 Flujo operativo"))
    story.extend(report_table([
        ["Paso", "Perfil", "Acción", "Resultado"],
        ["1", "Ventanilla", "Radica la solicitud y confirma dirección/barrio.", "Solicitud pendiente con ubicación."],
        ["2", "Enrutador", "Asigna punto y conforma una ruta.", "Recorrido ordenado para el encuestador."],
        ["3", "Ventanilla", "Registra la entrega de la ruta.", "Ruta disponible para trabajo en campo."],
        ["4", "Encuestador", "Consulta ruta, abre solicitud y diligencia encuesta.", "Respuestas guardadas con fecha."],
        ["5", "Calidad", "Revisa, observa y publica el resultado.", "Caso aprobado o devuelto."],
        ["6", "Administrador", "Consulta el tablero y los reportes.", "Seguimiento consolidado del proceso."],
    ], [1.2 * cm, 3.0 * cm, 7.5 * cm, 5.4 * cm], "Tabla 6. Ciclo completo de una solicitud."))
    story.append(subsection("6.2 Correcciones solicitadas durante la revisión"))
    for item in [
        "El mapa conserva y representa las coordenadas de la solicitud y del punto de atención.",
        "La dirección se normaliza antes de comparar; si ya existe, el sistema no crea otro registro.",
        "Los campos de correo sensibles desactivan el autocompletado del navegador cuando corresponde.",
        "Los formularios preservan los datos válidos y señalan el campo que debe corregirse.",
        "La hoja de ruta PDF admite varias páginas y mantiene encabezados legibles.",
        "Cada rol entra directamente a su módulo principal, sin una pantalla intermedia innecesaria.",
    ]:
        story.append(bullet(item))
    story.append(subsection("6.3 Seguridad aplicada"))
    story.append(para("El inicio de sesión verifica contraseñas cifradas; las páginas privadas exigen una sesión válida; cada acción comprueba el rol y la propiedad del recurso; las consultas usan parámetros; las salidas se escapan para evitar inyección de HTML; y los formularios que modifican información incluyen protección contra solicitudes externas."))
    story.append(note("Para la demostración y las capturas se deben usar nombres, direcciones y respuestas ficticias. Las encuestas pueden contener información personal y no deben publicarse con datos reales en un repositorio público."))
    story.append(PageBreak())

    story.extend(section("7. Resultados y pruebas"))
    story.append(para("La verificación combinó pruebas automáticas en Jenkins con escenarios manuales por perfil. Las pruebas de CI revisan archivos, rutas, reglas y medidas de seguridad que no requieren una base de datos activa. Para la sustentación se mantiene una prueba integral sobre la instalación local con MariaDB."))
    story.extend(report_table([
        ["Tipo", "Escenario", "Resultado esperado"],
        ["Funcional", "Radicar una dirección nueva.", "Se crea y aparece en la bandeja correspondiente."],
        ["Integridad", "Intentar registrar la misma dirección con variaciones.", "Se rechaza el duplicado sin perder el formulario."],
        ["Mapa", "Seleccionar o registrar ubicación y barrio.", "Marcador visible y datos persistidos."],
        ["Seguridad", "Abrir una URL privada con otro rol.", "Acceso rechazado o redirección segura."],
        ["Usabilidad", "Enviar un campo inválido.", "Mensaje junto al campo y conservación de datos válidos."],
        ["Rutas", "Crear una ruta con más de 20 solicitudes.", "La aplicación impide superar el límite."],
        ["Encuesta", "Guardar respuestas incompletas o incoherentes.", "Validación antes de persistir."],
        ["Calidad", "Publicar revisión y medir plazo.", "Estado actualizado e indicador calculado."],
    ], [2.6 * cm, 7.2 * cm, 7.3 * cm], "Tabla 7. Pruebas individuales y de integración especificadas."))
    story.append(subsection("7.1 Resultado de automatización"))
    story.extend(report_table([
        ["Evidencia", "Valor"], ["Ejecución", f"Jenkins {JENKINS_BUILD}"],
        ["Commit verificado", COMMIT], ["Pruebas", f"{TESTS} aprobadas"], ["Estado", "SUCCESS"],
        ["Cobertura práctica", "Estructura, seguridad básica, requisitos y reglas sin base de datos."],
    ], [5.2 * cm, 11.9 * cm], "Tabla 8. Evidencia de la ejecución automatizada."))
    story.append(note("Una ejecución verde de Jenkins no reemplaza la prueba manual completa con Apache y MariaDB. Antes de entregar se debe recorrer el ciclo ventanilla → enrutador → entrega → encuestador → calidad → administrador."))
    story.append(PageBreak())

    story.extend(section("8. Integración continua con Git y Jenkins"))
    story.append(para("Git registra cada cambio del proyecto y permite identificar quién modificó el código, cuándo lo hizo y qué archivos fueron afectados. Jenkins se conecta al repositorio y ejecuta el archivo Jenkinsfile, dejando un historial visible de cada integración."))
    story.append(subsection("8.1 Flujo DevOps aplicado"))
    story.extend(report_table([
        ["Fase", "Herramienta", "Actividad"],
        ["Planear", "Historias y documentación", "Definir requisitos, responsables y criterios de aceptación."],
        ["Codificar", "PHP / Git", "Implementar el cambio en archivos controlados por versión."],
        ["Integrar", "Git / GitHub", "Consolidar commits en la rama principal del repositorio."],
        ["Construir y probar", "Jenkins", "Descargar el código y ejecutar ci/check.php."],
        ["Revisar", "Consola Jenkins", "Consultar salida, commit, duración y resultado."],
        ["Entregar", "ZIP / bundle / PDF", "Empaquetar código, historial, instrucciones e informe."],
    ], [2.8 * cm, 3.8 * cm, 10.5 * cm], "Tabla 9. Ciclo de integración y entrega continua utilizado."))
    story.append(subsection("8.2 Etapas del Jenkinsfile"))
    for item in [
        "Checkout: Jenkins obtiene la versión más reciente del repositorio.",
        "Información del entorno: registra PHP, Git y el commit que se está comprobando.",
        "Validación: ejecuta el conjunto de pruebas de ci/check.php.",
        "Resultado: conserva el historial de éxito o fallo para la sustentación.",
    ]:
        story.append(bullet(item))
    story.append(para("La evidencia principal es la ejecución #8, asociada al commit 4666555, con 23 comprobaciones aprobadas y estado SUCCESS. El historial demuestra que el proyecto fue integrado y verificado, no solamente copiado al final."))
    story.append(note("Git es el sistema de control de versiones; GitHub aloja el repositorio remoto; Jenkins automatiza la integración. Son herramientas relacionadas, pero cumplen funciones diferentes."))
    story.append(PageBreak())

    story.extend(section("9. Conclusiones"))
    for item in [
        "La aplicación cubre el flujo principal de gestión territorial desde la radicación hasta el análisis administrativo.",
        "La separación MVC facilita localizar responsabilidades, corregir módulos y explicar el código durante la sustentación.",
        "Las validaciones de dirección, mapa, roles y formularios reducen errores operativos y protegen la información.",
        "La encuesta digital y la revisión de calidad amplían el alcance sin alterar los nueve requisitos originales.",
        f"Git y Jenkins aportan trazabilidad: la ejecución {JENKINS_BUILD} validó el commit {COMMIT} con {TESTS} pruebas aprobadas.",
        "La entrega debe acompañarse de una demostración manual completa y datos ficticios para proteger la privacidad.",
    ]:
        story.append(bullet(item))
    story.extend(section("10. Anexos y entrega"))
    story.extend(report_table([
        ["Elemento", "Ubicación / propósito"],
        ["Código fuente", "Carpeta encuestas-cali y archivo ZIP de entrega."],
        ["Historial Git", "Repositorio remoto y encuestas-cali.git.bundle."],
        ["Automatización", "Jenkinsfile y ci/check.php."],
        ["Base de datos", "sql/schema.sql y migraciones de direcciones, entrega final y calidad."],
        ["Documentación", "docs/: historias, Scrum, modelo ER, DevOps y plan de pruebas."],
        ["Informe", "output/pdf/Informe-Encuestas-Cali-Entrega-Final-Completo.pdf."],
        ["Instalación", "readme.txt con requisitos, creación de usuarios y acceso local."],
    ], [4.0 * cm, 13.1 * cm], "Tabla 10. Contenido recomendado para la entrega."))
    story.append(subsection("10.1 Guion breve para la sustentación"))
    story.append(para("Demostrar el ingreso de cada perfil; radicar una solicitud mostrando mapa y control de duplicado; asignarla a una ruta; registrar la entrega; diligenciar la encuesta; publicar la revisión de calidad; consultar el dashboard; descargar el PDF; y finalizar mostrando el historial de Git y la ejecución exitosa de Jenkins."))
    story.append(note("Responsables del proyecto: Mayer Gómez (líder), Santiago Salamanca y Milton Muñoz. Cada integrante debe explicar al menos un caso de uso y su recorrido por modelo, vista y controlador."))
    story.append(PageBreak())

    story.extend(section("11. Evidencias visuales"))
    story.append(subsection("11.1 Ubicación automática en el mapa"))
    story.append(para("El formulario ubica el barrio seleccionado, presenta un marcador ajustable y conserva las coordenadas de la visita."))
    story.append(evidence_image("evidencia-mapa.png", 15.8 * cm, 17.2 * cm))
    story.append(para("Figura 1. Formulario de radicación con barrio y ubicación cartográfica.", "Caption"))
    story.append(PageBreak())

    story.extend(section("11.2 Control de direcciones duplicadas"))
    story.append(para("Al intentar registrar una dirección existente, el sistema rechaza el duplicado, señala el campo y conserva la información diligenciada para que el usuario pueda corregirla."))
    story.append(evidence_image("evidencia-duplicado.png", 9.2 * cm, 20.0 * cm))
    story.append(para("Figura 2. Mensaje de dirección duplicada sin pérdida de datos del formulario.", "Caption"))
    return story


def main():
    OUTPUT.parent.mkdir(parents=True, exist_ok=True)
    doc = SimpleDocTemplate(
        str(OUTPUT), pagesize=letter, leftMargin=2.15 * cm, rightMargin=2.15 * cm,
        topMargin=1.65 * cm, bottomMargin=1.25 * cm,
        title="Encuestas Cali — Informe técnico de entrega final",
        author="Mayer Gómez, Santiago Salamanca y Milton Muñoz",
        subject="Desarrollo de Software II",
    )
    doc.build(build_story(), onFirstPage=header_footer, onLaterPages=header_footer)
    print(OUTPUT)


if __name__ == "__main__":
    main()
