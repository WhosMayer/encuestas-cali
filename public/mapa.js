const zona = document.getElementById('zona');
const comuna = document.getElementById('comuna');
const barrio = document.getElementById('barrio');
const corregimiento = document.getElementById('corregimiento');
const latitud = document.getElementById('latitud');
const longitud = document.getElementById('longitud');
const mapaEl = document.getElementById('mapa');
const estadoMapa = document.getElementById('estado-mapa');
const camposUrbanos = [comuna, barrio];

let mapa = null;
let marcador = null;
let busquedaActiva = null;

function mostrarEstado(texto, estado = '') {
    estadoMapa.textContent = texto;
    estadoMapa.dataset.estado = estado;
}

function actualizarBarrios() {
    for (const grupo of barrio.querySelectorAll('optgroup')) {
        grupo.disabled = grupo.hidden = grupo.dataset.comuna !== comuna.value;
    }
    if (barrio.selectedOptions[0]?.parentElement.disabled) {
        barrio.value = '';
    }
}

function actualizarZona() {
    const urbana = zona.value === 'urbana';
    for (const campo of camposUrbanos) {
        campo.disabled = !urbana;
        campo.required = urbana;
    }
    corregimiento.disabled = urbana;
    corregimiento.required = !urbana;
}

function limpiarUbicacion() {
    latitud.value = '';
    longitud.value = '';
    if (mapa && marcador) {
        mapa.removeLayer(marcador);
        marcador = null;
    }
    if (mapa) {
        mapa.setView([3.4372, -76.5225], 12);
    }
}

function marcar(posicion, zoom = null) {
    if (!mapa) {
        return;
    }
    if (!marcador) {
        marcador = L.marker(posicion, { draggable: true }).addTo(mapa);
        marcador.on('dragend', () => {
            marcar(marcador.getLatLng());
            mostrarEstado('Ubicación ajustada manualmente.', 'correcto');
        });
    } else {
        marcador.setLatLng(posicion);
    }
    latitud.value = posicion.lat.toFixed(6);
    longitud.value = posicion.lng.toFixed(6);
    if (zoom) {
        mapa.setView(posicion, zoom);
    }
}

async function ubicarSector() {
    if (!mapa) {
        mostrarEstado('Mapa no disponible. Puedes escribir las coordenadas.', 'error');
        return;
    }

    const urbana = zona.value === 'urbana';
    const sector = urbana ? barrio.value : corregimiento.value;
    if (!sector || (urbana && !comuna.value)) {
        limpiarUbicacion();
        mostrarEstado(urbana ? 'Selecciona comuna y barrio.' : 'Selecciona un corregimiento.');
        return;
    }

    if (busquedaActiva) {
        busquedaActiva.abort();
    }
    busquedaActiva = new AbortController();
    limpiarUbicacion();
    mostrarEstado(`Buscando ${sector} en Cali...`, 'cargando');

    const lugar = urbana
        ? `${sector}, Comuna ${comuna.value}, Santiago de Cali, Colombia`
        : `${sector}, zona rural de Santiago de Cali, Colombia`;
    const parametros = new URLSearchParams({
        format: 'jsonv2',
        limit: '1',
        countrycodes: 'co',
        'accept-language': 'es',
        bounded: '1',
        viewbox: '-76.65,3.62,-76.40,3.25',
        q: lugar,
    });

    try {
        const respuesta = await fetch(`https://nominatim.openstreetmap.org/search?${parametros}`, {
            signal: busquedaActiva.signal,
            headers: { Accept: 'application/json' },
        });
        if (!respuesta.ok) {
            throw new Error('No se pudo consultar el servicio de ubicación.');
        }
        const resultados = await respuesta.json();
        if (!resultados.length) {
            mostrarEstado(`No encontramos ${sector}. Marca la ubicación manualmente.`, 'error');
            return;
        }
        marcar(L.latLng(Number(resultados[0].lat), Number(resultados[0].lon)), urbana ? 15 : 13);
        mostrarEstado(`${sector} ubicado. Mueve el marcador al punto exacto de la visita.`, 'correcto');
    } catch (error) {
        if (error.name !== 'AbortError') {
            mostrarEstado('No fue posible ubicar el sector. Marca la ubicación manualmente.', 'error');
        }
    }
}

comuna.addEventListener('change', () => {
    actualizarBarrios();
    limpiarUbicacion();
    mostrarEstado('Selecciona un barrio.');
});
barrio.addEventListener('change', ubicarSector);
corregimiento.addEventListener('change', ubicarSector);
zona.addEventListener('change', () => {
    actualizarZona();
    limpiarUbicacion();
    mostrarEstado(zona.value === 'urbana' ? 'Selecciona comuna y barrio.' : 'Selecciona un corregimiento.');
});

actualizarBarrios();
actualizarZona();

if (window.L) {
    mapa = L.map(mapaEl).setView([3.4372, -76.5225], 12);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(mapa);
    mapa.on('click', evento => {
        marcar(evento.latlng);
        mostrarEstado('Ubicación marcada manualmente.', 'correcto');
    });

    if (latitud.value && longitud.value &&
        Math.abs(Number(latitud.value)) <= 90 && Math.abs(Number(longitud.value)) <= 180) {
        const posicion = L.latLng(Number(latitud.value), Number(longitud.value));
        marcar(posicion, 15);
        mostrarEstado('Ubicación recuperada del formulario. Puedes ajustar el marcador.', 'correcto');
    }
} else {
    mostrarEstado('Mapa no disponible. Puedes escribir las coordenadas.', 'error');
}
