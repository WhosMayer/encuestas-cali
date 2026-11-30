from pathlib import Path

from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import cm
from reportlab.platypus import (
    Image,
    KeepTogether,
    PageBreak,
    Paragraph,
    SimpleDocTemplate,
    Spacer,
    Table,
    TableStyle,
)


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "output" / "pdf" / "Informe-Encuestas-Cali-Entrega-1.pdf"
MAPA = ROOT / "docs" / "evidencia-mapa.png"
DUPLICADO = ROOT / "docs" / "evidencia-duplicado.png"

VERDE = colors.HexColor("#08665E")
VERDE_OSCURO = colors.HexColor("#12383A")
VERDE_CLARO = colors.HexColor("#EAF4F2")
GRIS = colors.HexColor("#496369")
BORDE = colors.HexColor("#C9DAD7")
ROJO_CLARO = colors.HexColor("#FFE8E5")
BLANCO = colors.white

styles = getSampleStyleSheet()
styles.add(ParagraphStyle(
    name="PortadaTitulo", parent=styles["Title"], fontName="Helvetica-Bold",
    fontSize=28, leading=32, textColor=BLANCO, alignment=TA_CENTER,
    spaceAfter=12,
))
styles.add(ParagraphStyle(
    name="PortadaSubtitulo", parent=styles["Normal"], fontName="Helvetica",
    fontSize=13, leading=18, textColor=colors.HexColor("#D2EAE5"),
    alignment=TA_CENTER,
))
styles.add(ParagraphStyle(
    name="H1Informe", parent=styles["Heading1"], fontName="Helvetica-Bold",
    fontSize=19, leading=23, textColor=VERDE_OSCURO, spaceAfter=10,
))
styles.add(ParagraphStyle(
    name="H2Informe", parent=styles["Heading2"], fontName="Helvetica-Bold",
    fontSize=12, leading=15, textColor=VERDE, spaceBefore=8, spaceAfter=5,
))
styles.add(ParagraphStyle(
    name="Cuerpo", parent=styles["BodyText"], fontName="Helvetica",
    fontSize=9.2, leading=13, textColor=colors.HexColor("#21383B"),
    spaceAfter=6,
))
styles.add(ParagraphStyle(
    name="Nota", parent=styles["BodyText"], fontName="Helvetica-Oblique",
    fontSize=8, leading=11, textColor=GRIS, spaceAfter=5,
))
styles.add(ParagraphStyle(
    name="Celda", parent=styles["BodyText"], fontName="Helvetica",
    fontSize=7.3, leading=9.4, textColor=colors.HexColor("#21383B"),
))
styles.add(ParagraphStyle(
    name="CeldaEnc", parent=styles["BodyText"], fontName="Helvetica-Bold",
    fontSize=7.4, leading=9.4, textColor=BLANCO, alignment=TA_LEFT,
))


def p(texto, estilo="Cuerpo"):
    return Paragraph(texto, styles[estilo])


def tabla(filas, anchos, encabezado=True, tamanio=7.3):
    datos = []
    for indice, fila in enumerate(filas):
        estilo = "CeldaEnc" if encabezado and indice == 0 else "Celda"
        datos.append([Paragraph(str(celda), styles[estilo]) for celda in fila])
    resultado = Table(datos, colWidths=anchos, repeatRows=1 if encabezado else 0, hAlign="LEFT")
    resultado.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), VERDE_OSCURO if encabezado else VERDE_CLARO),
        ("TEXTCOLOR", (0, 0), (-1, 0), BLANCO if encabezado else VERDE_OSCURO),
        ("GRID", (0, 0), (-1, -1), 0.45, BORDE),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("LEFTPADDING", (0, 0), (-1, -1), 5),
        ("RIGHTPADDING", (0, 0), (-1, -1), 5),
        ("TOPPADDING", (0, 0), (-1, -1), 4),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 4),
        ("ROWBACKGROUNDS", (0, 1), (-1, -1), [BLANCO, colors.HexColor("#F6FAF9")]),
    ]))
    return resultado


def imagen_ajustada(ruta, ancho_maximo, alto_maximo):
    imagen = Image(str(ruta))
    escala = min(ancho_maximo / imagen.imageWidth, alto_maximo / imagen.imageHeight)
    imagen.drawWidth = imagen.imageWidth * escala
    imagen.drawHeight = imagen.imageHeight * escala
    imagen.hAlign = "CENTER"
    return imagen


def encabezado_pie(canvas, documento):
    canvas.saveState()
    if documento.page > 1:
        canvas.setStrokeColor(BORDE)
        canvas.line(1.6 * cm, 1.45 * cm, A4[0] - 1.6 * cm, 1.45 * cm)
        canvas.setFont("Helvetica", 7.5)
        canvas.setFillColor(GRIS)
        canvas.drawString(1.6 * cm, 1.05 * cm, "Encuestas Cali - Informe técnico y de pruebas")
        canvas.drawRightString(A4[0] - 1.6 * cm, 1.05 * cm, f"Página {documento.page}")
    canvas.restoreState()


OUTPUT.parent.mkdir(parents=True, exist_ok=True)
doc = SimpleDocTemplate(
    str(OUTPUT), pagesize=A4,
    rightMargin=1.6 * cm, leftMargin=1.6 * cm,
    topMargin=1.6 * cm, bottomMargin=1.8 * cm,
    title="Informe Encuestas Cali - Primera entrega",
    author="Equipo Encuestas Cali",
)

story = []

# Portada
portada = Table([[p("ENCUESTAS CALI", "PortadaTitulo")],
                 [p("Informe técnico, pruebas y evidencias<br/>Primera entrega actualizada", "PortadaSubtitulo")]],
                colWidths=[15.8 * cm], rowHeights=[3.0 * cm, 2.2 * cm])
portada.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, -1), VERDE_OSCURO),
    ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
    ("BOX", (0, 0), (-1, -1), 1, VERDE),
    ("ROUNDEDCORNERS", [14]),
]))
story.extend([
    Spacer(1, 3.1 * cm), portada, Spacer(1, 1.1 * cm),
    p("Actualización posterior a la retroalimentación del docente", "H2Informe"),
    p("Se corrigió la ubicación automática del barrio, se bloqueó la radicación de direcciones duplicadas, se controló el autocompletado del navegador y se amplió la especificación de pruebas y versiones."),
    Spacer(1, 0.6 * cm),
    tabla([
        ["Dato", "Valor"],
        ["Fecha de actualización", "29 de noviembre de 2026"],
        ["Alcance", "Primera entrega: autenticación, radicación, georreferenciación y bitácora diaria"],
        ["Versión funcional", "Commit Git 899c6aa"],
        ["Aplicación local", "http://localhost/encuestas-cali/public/"],
    ], [4.3 * cm, 11.5 * cm]),
    Spacer(1, 1.2 * cm),
    p("Documento preparado para entrega y sustentación. Las credenciales se mantienen únicamente en el archivo de instalación y no se incluyen en este informe.", "Nota"),
    PageBreak(),
])

# Alcance y arquitectura
story.extend([
    p("1. Alcance implementado", "H1Informe"),
    p("La primera entrega cubre los cuatro requerimientos iniciales del proyecto. El sistema ofrece acceso por perfiles, radicación desde ventanilla, ubicación geográfica y consulta diaria consolidada por el enrutador."),
    tabla([
        ["Req.", "Funcionalidad", "Evidencia en el sistema"],
        ["R1", "Autenticación de cinco perfiles", "administrador, ventanilla, encuestador, calidad y enrutador; permisos controlados por sesión"],
        ["R2", "Registro de solicitud", "nombres, apellidos, celular, dirección, zona, comuna, barrio o corregimiento"],
        ["R3", "Georreferenciación", "ubicación automática del sector, marcador ajustable y almacenamiento de latitud y longitud"],
        ["R4", "Bitácora diaria", "consulta por fecha de solicitudes de todos los puntos y detalle de cada radicado"],
    ], [1.2 * cm, 5.1 * cm, 9.5 * cm]),
    p("Arquitectura MVC", "H2Informe"),
    tabla([
        ["Capa", "Responsabilidad", "Archivos principales"],
        ["Modelo", "Acceso seguro a usuarios y solicitudes mediante PDO y consultas preparadas", "app/Models/Usuario.php, app/Models/Solicitud.php, app/db.php"],
        ["Vista", "Presentación, formularios, mensajes, mapa y navegación según el perfil", "app/Views/*.php, public/estilos.css, public/mapa.js"],
        ["Controlador", "Sesión, autorización, validación, radicación y selección de pantalla", "EncuestasController.php, SesionController.php"],
        ["Dominio", "Catálogo territorial, reglas de datos, normalización de dirección y fechas", "app/dominio.php, app/territorio.json"],
    ], [2.4 * cm, 7.0 * cm, 6.4 * cm]),
    p("Flujo principal", "H2Informe"),
    p("Navegador -> public/index.php -> controlador -> validación de dominio -> modelo PDO -> MariaDB -> vista. El controlador impide que un perfil abra módulos ajenos y conserva los datos cuando una validación falla."),
    p("Datos", "H2Informe"),
    p("La base contiene puntos de atención, usuarios y solicitudes. Cada solicitud conserva el usuario creador, el punto, la fecha, el sector y las coordenadas. La relación entre solicitudes y puntos permite consolidar la bitácora."),
    PageBreak(),
])

# Versiones
story.extend([
    p("2. Tecnologías y versiones", "H1Informe"),
    p("Las versiones se obtuvieron del ambiente local y de los archivos cargados por la aplicación."),
    tabla([
        ["Tecnología", "Versión", "Uso"],
        ["PHP", "8.2.12", "Controladores, modelos, sesiones, validación y generación de vistas"],
        ["Apache HTTP Server", "2.4.58 (Win64)", "Servidor web incluido en XAMPP"],
        ["MariaDB", "10.4.32", "Persistencia relacional; instancia local en el puerto 3307"],
        ["HTML / CSS", "HTML5 / CSS3", "Estructura accesible y diseño adaptable"],
        ["JavaScript", "Nativo, compatible con ES2020", "Interacción del formulario, catálogo territorial y mapa"],
        ["Leaflet", "1.9.4", "Mapa interactivo y marcador arrastrable"],
        ["OpenStreetMap", "Servicio en línea", "Teselas cartográficas con atribución visible"],
        ["Nominatim", "Servicio en línea", "Búsqueda del barrio o corregimiento seleccionado"],
        ["Git", "2.56.1.windows.1", "Control de versiones e historial de cambios"],
        ["Jenkins", "2.587", "Integración continua y ejecución de ci/check.php"],
        ["Java JDK", "21.0.7 LTS", "Entorno Java instalado para Jenkins"],
        ["Leaflet CSS/JS CDN", "1.9.4", "Carga condicionada únicamente en la pantalla de radicación"],
    ], [4.0 * cm, 3.5 * cm, 8.3 * cm]),
    p("Dependencias y operación", "H2Informe"),
    p("La aplicación requiere las extensiones PHP pdo_mysql y mbstring. El mapa necesita conexión a internet. Si Nominatim no responde, el usuario puede marcar manualmente el punto o escribir las coordenadas. La aplicación prueba primero el puerto MariaDB 3307 y luego 3306, salvo que se configure ENCUESTAS_DSN."),
    p("Catálogo territorial", "H2Informe"),
    p("Se usan 339 barrios y sectores de 22 comunas y 15 corregimientos, derivados de DIVIPOLA del Departamento Administrativo de Planeación de Santiago de Cali. La selección se valida nuevamente en el servidor."),
    PageBreak(),
])

# Correcciones y evidencia mapa
story.extend([
    p("3. Correcciones solicitadas", "H1Informe"),
    p("Mapa que ubica el barrio", "H2Informe"),
    p("Al seleccionar comuna y barrio, public/mapa.js consulta el sector dentro de los límites de Cali mediante Nominatim. El mapa se centra, llena las coordenadas y permite mover el marcador al lugar exacto. Para la zona rural aplica el mismo proceso con el corregimiento."),
    imagen_ajustada(MAPA, 15.7 * cm, 12.0 * cm),
    p("Evidencia M-01. Aguacatal fue ubicado automáticamente en 3.458654, -76.557377. El usuario mantiene el control para ajustar el punto.", "Nota"),
    p("Control del autocompletado", "H2Informe"),
    p("El formulario desactiva autocomplete en los datos personales y usa un campo señuelo fuera del área visible para capturar la sugerencia de correo del navegador. De este modo un correo guardado no aparece dentro de nombres, apellidos o dirección."),
    PageBreak(),
])

# Duplicados y evidencia
story.extend([
    p("4. Control de direcciones duplicadas", "H1Informe"),
    p("La dirección se normaliza antes de compararla: se convierten mayúsculas, tildes, espacios y signos a una representación estable. Después se genera SHA-256 y se consulta direccion_hash. Por eso CL 3A 17B - 04 y cl 3a 17b-04 se consideran la misma dirección."),
    tabla([
        ["Nivel", "Control aplicado"],
        ["Interfaz", "Muestra el error junto a Dirección y conserva todos los valores diligenciados"],
        ["Controlador", "Consulta si la dirección ya existe antes de guardar"],
        ["Base de datos", "Índice único uq_solicitudes_direccion_hash evita guardados simultáneos repetidos"],
        ["Migración", "Conserva registros históricos; asigna hash al primero y deja nulos los duplicados anteriores"],
    ], [3.3 * cm, 12.5 * cm]),
    Spacer(1, 0.25 * cm),
    imagen_ajustada(DUPLICADO, 15.7 * cm, 11.0 * cm),
    p("Evidencia D-01. La dirección repetida fue rechazada, los campos permanecieron diligenciados y la base continuó con tres registros.", "Nota"),
    PageBreak(),
])

# Pruebas
story.extend([
    p("5. Pruebas funcionales y resultados", "H1Informe"),
    tabla([
        ["ID", "Prueba", "Resultado esperado", "Estado"],
        ["F-01", "Inicio con cinco perfiles", "Rol identificado y módulo autorizado", "Aprobada"],
        ["F-02", "Solicitud urbana y rural", "Datos y coordenadas válidos", "Aprobada"],
        ["F-03", "Ubicar Aguacatal", "Mapa centrado y marcador visible", "Aprobada"],
        ["F-04", "Dirección equivalente", "Segundo registro rechazado", "Aprobada"],
        ["F-05", "Bitácora por fecha", "Lista y detalle por radicado", "Aprobada"],
        ["F-06", "Fecha inexistente", "Validación rechaza 2026-11-31", "Aprobada"],
        ["F-07", "Barrio de otra comuna", "Error en barrio", "Aprobada"],
        ["F-08", "Ejecución ci/check.php", "Ocho comprobaciones terminan OK", "Aprobada"],
    ], [1.1 * cm, 4.2 * cm, 7.6 * cm, 2.9 * cm]),
    p("Pruebas de seguridad", "H2Informe"),
    tabla([
        ["ID", "Riesgo", "Procedimiento", "Criterio"],
        ["S-01", "Acceso por URL", "Ventanilla intenta abrir bitácora", "HTTP 403 y módulo no mostrado"],
        ["S-02", "CSRF", "POST sin token de sesión", "HTTP 403 y cero cambios"],
        ["S-03", "Inyección SQL", "Usuario: ' OR 1=1 --", "Acceso rechazado por consulta preparada"],
        ["S-04", "XSS", "Texto con etiquetas HTML", "Salida escapada con htmlspecialchars"],
        ["S-05", "Contraseña", "Inspección de tabla usuarios", "Hash password_hash; nunca texto plano"],
        ["S-06", "Carrera de duplicado", "Dos envíos de igual dirección", "Índice único acepta solo uno"],
    ], [1.0 * cm, 3.0 * cm, 6.2 * cm, 5.6 * cm]),
    p("Pruebas de usabilidad", "H2Informe"),
    tabla([
        ["ID", "Comprobación", "Criterio de aceptación"],
        ["U-01", "Error de formulario", "Conserva datos y señala el campo"],
        ["U-02", "Correo del navegador", "No aparece en nombres ni dirección"],
        ["U-03", "Mapa", "Informa buscando, encontrado o alternativa manual"],
        ["U-04", "Teclado", "Foco visible y controles operables con Tab/Enter"],
        ["U-05", "Pantalla pequeña", "Formulario en una columna sin desplazamiento lateral"],
    ], [1.1 * cm, 5.0 * cm, 9.7 * cm]),
    PageBreak(),
])

# Individual y DevOps
story.extend([
    p("6. Prueba individual", "H1Informe"),
    p("Cada integrante debe ejecutar un escenario completo sin ayuda, explicar el recorrido MVC y presentar la evidencia. Los escenarios pueden asignarse al inicio de la sustentación."),
    tabla([
        ["Escenario", "Acción individual", "Explicación requerida"],
        ["A - Ventanilla", "Radicar, ubicar barrio y demostrar rechazo duplicado", "Vista radicar -> controlador -> validación -> modelo Solicitud"],
        ["B - Enrutador", "Consultar fecha, abrir un radicado y regresar", "Control de rol -> delDia/buscar -> vistas bitácora/detalle"],
        ["C - Seguridad y CI", "Intentar acceso indebido y ejecutar ci/check.php", "Sesión, CSRF, consultas preparadas, Git y Jenkins"],
    ], [3.2 * cm, 6.3 * cm, 6.3 * cm]),
    p("Criterios de evaluación individual", "H2Informe"),
    p("1) ejecuta el caso sin ayuda; 2) explica las capas MVC; 3) identifica una validación; 4) interpreta el resultado; 5) responde qué ocurriría ante un error. La evidencia debe incluir fecha, integrante, escenario y resultado observado."),
    p("7. Integración continua y control de versiones", "H1Informe"),
    tabla([
        ["Herramienta", "Evidencia"],
        ["Git", "Historial local en main. Commit funcional 899c6aa: Corregir mapa y evitar direcciones duplicadas."],
        ["Jenkins", "Pipeline 2.587 toma el código, ejecuta sintaxis PHP y las reglas de ci/check.php."],
        ["Pruebas automáticas", "8 resultados OK: urbana, rural, datos inválidos, barrio/comuna, fechas y normalización de dirección."],
    ], [3.0 * cm, 12.8 * cm]),
    p("Comandos de verificación", "H2Informe"),
    p("Pruebas: C:/xampp/php/php.exe ci/check.php<br/>Migración: C:/xampp/php/php.exe scripts/migrar-direcciones.php<br/>Historial: git log --oneline<br/>Aplicación: http://localhost/encuestas-cali/public/"),
    p("Limitaciones declaradas", "H2Informe"),
    p("La ubicación automática depende de internet y de Nominatim; siempre existe ajuste manual. Los duplicados históricos se conservaron para no eliminar evidencia, pero no se permiten nuevos. En esta primera entrega, administrador, encuestador y calidad cumplen el acceso por perfil; sus procesos especializados pertenecen a etapas posteriores."),
    p("Conclusión", "H2Informe"),
    p("La retroalimentación quedó incorporada en código, base de datos, pruebas y documentación. La aplicación mantiene trazabilidad en Git, validación automática en Jenkins y evidencia reproducible para la sustentación."),
])

doc.build(story, onFirstPage=encabezado_pie, onLaterPages=encabezado_pie)
print(OUTPUT)
