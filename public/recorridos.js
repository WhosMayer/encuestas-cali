(() => {
    const mapaEl = document.getElementById('recorridos-mapa');
    const datosEl = document.getElementById('datos-recorrido');
    if (!mapaEl || !datosEl || !window.L) return;

    const estado = document.getElementById('estado-recorrido');
    const botonOptimizar = document.getElementById('calcular-recorrido');
    const botonSiguiente = document.getElementById('ir-siguiente');
    const lista = document.getElementById('lista-paradas');
    const progreso = document.getElementById('progreso-recorrido');
    const distancia = document.getElementById('distancia-recorrido');
    const tiempo = document.getElementById('tiempo-recorrido');
    let paradas;
    try { paradas = JSON.parse(datosEl.textContent); } catch { paradas = []; }
    const coordenadaValida = p => Number.isFinite(p.lat) && Number.isFinite(p.lng) &&
        Math.abs(p.lat) <= 90 && Math.abs(p.lng) <= 180 && !(p.lat === 0 && p.lng === 0);
    paradas = paradas.filter(p => p && Number.isInteger(p.id));
    const pendientes = paradas.filter(p => !p.completada && coordenadaValida(p));
    const pendientesSinCoordenadas = paradas.filter(p => !p.completada && !coordenadaValida(p)).length;
    const mapa = L.map(mapaEl).setView([3.4372, -76.5225], 12);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>', maxZoom: 19,
    }).addTo(mapa);
    const capaPuntos = L.layerGroup().addTo(mapa);
    const capaOrigen = L.layerGroup().addTo(mapa);
    let capaRuta = null;
    let ordenSugerido = [];
    let ubicacionGps = null;

    function informar(texto, tipo = '') {
        estado.textContent = texto;
        estado.dataset.estado = tipo;
    }
    function icono(numero, completada = false) {
        return L.divIcon({ className: `parada-icono${completada ? ' completada' : ''}`,
            html: `<span>${completada ? '✓' : numero}</span>`, iconSize: [34, 34], iconAnchor: [17, 17] });
    }
    function pintar(orden) {
        capaPuntos.clearLayers();
        lista.replaceChildren();
        const ordenIds = new Map(orden.map((p, i) => [p.id, i + 1]));
        paradas.forEach(p => {
            if (!coordenadaValida(p)) return;
            const num = p.completada ? p.ordenOriginal : (ordenIds.get(p.id) || p.ordenOriginal);
            const marcador = L.marker([p.lat, p.lng], { icon: icono(num, p.completada) }).addTo(capaPuntos);
            marcador.bindPopup(`${p.completada ? 'Completada' : `Parada ${num}`} · Radicado #${p.id}`);
        });
        orden.forEach((p, i) => {
            const li = document.createElement('li');
            li.className = 'parada-item';
            const numero = document.createElement('span');
            numero.className = 'parada-numero'; numero.textContent = String(i + 1);
            const detalle = document.createElement('span'); detalle.className = 'parada-detalle';
            const titulo = document.createElement('strong'); titulo.textContent = `Radicado #${p.id}`;
            const direccion = document.createElement('small'); direccion.textContent = [p.direccion, p.sector].filter(Boolean).join(' · ');
            detalle.append(titulo, direccion); li.append(numero, detalle); lista.append(li);
        });
        const terminadas = paradas.filter(p => p.completada).length;
        progreso.textContent = `${terminadas} / ${paradas.length} encuestas completadas`;
        const siguiente = orden.find(p => !p.completada);
        if (siguiente) {
            botonSiguiente.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${siguiente.lat},${siguiente.lng}`)}&travelmode=walking`;
            botonSiguiente.hidden = false;
            botonSiguiente.setAttribute('aria-label', `Ir al siguiente domicilio, radicado ${siguiente.id}`);
        } else botonSiguiente.hidden = true;
        const puntos = paradas.filter(coordenadaValida).map(p => [p.lat, p.lng]);
        if (ubicacionGps) puntos.push([ubicacionGps.lat, ubicacionGps.lng]);
        if (puntos.length) mapa.fitBounds(L.latLngBounds(puntos).pad(.12), { maxZoom: 16 });
    }
    function obtenerOrigen() {
        return new Promise(resolve => {
            if (!navigator.geolocation) return resolve(null);
            navigator.geolocation.getCurrentPosition(pos => {
                const origen = { lat: pos.coords.latitude, lng: pos.coords.longitude };
                resolve(coordenadaValida(origen) ? origen : null);
            }, () => resolve(null), { enableHighAccuracy: true, timeout: 9000, maximumAge: 60000 });
        });
    }
    function formatoDistancia(metros) {
        return metros >= 1000 ? `${(metros / 1000).toFixed(1)} km` : `${Math.round(metros)} m`;
    }
    function formatoTiempo(segundos) {
        const minutos = Math.round(segundos / 60);
        return minutos >= 60 ? `${Math.floor(minutos / 60)} h ${minutos % 60} min` : `${minutos} min`;
    }
    async function calcular() {
        distancia.textContent = ''; tiempo.textContent = '';
        if (!pendientes.length) {
            ordenSugerido = [];
            pintar([]);
            if (paradas.some(p => !coordenadaValida(p))) informar('No hay domicilios pendientes con coordenadas válidas para mostrar.', 'error');
            else informar('No tienes domicilios pendientes. Todas las encuestas de esta hoja están completadas.', 'correcto');
            return;
        }
        botonOptimizar.disabled = true;
        informar('Solicitando ubicación GPS; si no está disponible, se usará el primer domicilio pendiente…', 'cargando');
        const gps = await obtenerOrigen();
        capaOrigen.clearLayers();
        ubicacionGps = gps;
        if (gps) {
            L.circleMarker([gps.lat, gps.lng], {
                radius: 10, color: '#fff', weight: 3, fillColor: '#174ea6', fillOpacity: 1,
            }).addTo(capaOrigen).bindPopup('Tu ubicación GPS actual');
        }
        const origen = gps || { lat: pendientes[0].lat, lng: pendientes[0].lng };
        // Sin GPS, la primera parada ya es el origen y no debe duplicarse en OSRM.
        const coordenadas = gps ? [origen, ...pendientes.map(p => ({ lat: p.lat, lng: p.lng }))]
            : pendientes.map(p => ({ lat: p.lat, lng: p.lng }));
        try {
            if (pendientes.length === 1 && !gps) {
                ordenSugerido = pendientes.slice();
                pintar(ordenSugerido);
                informar(gps ? 'Ubicación GPS marcada. Hay un domicilio pendiente.' : 'GPS no disponible. Hay un domicilio pendiente; se usará como origen.', gps ? 'correcto' : '');
                return;
            }
            const coordsUrl = coordenadas.map(p => `${p.lng},${p.lat}`).join(';');
            const url = `https://router.project-osrm.org/trip/v1/driving/${coordsUrl}?source=first&roundtrip=false&overview=full&geometries=geojson`;
            const respuesta = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!respuesta.ok) throw new Error('El servicio no está disponible.');
            const resultado = await respuesta.json();
            if (resultado.code !== 'Ok' || !Array.isArray(resultado.waypoints) || !resultado.trips?.[0]) throw new Error('No se encontró un recorrido por carretera.');
            const desplazamiento = gps ? 1 : 0;
            const ordenIndices = resultado.waypoints.map((w, indice) => ({ indice, orden: w.waypoint_index }))
                .filter(w => Number.isInteger(w.orden) && w.indice >= desplazamiento).sort((a, b) => a.orden - b.orden);
            ordenSugerido = ordenIndices.map(w => pendientes[w.indice - desplazamiento]).filter(Boolean);
            if (ordenSugerido.length !== pendientes.length) throw new Error('El servicio no pudo ordenar todas las paradas.');
            if (capaRuta) mapa.removeLayer(capaRuta);
            capaRuta = L.geoJSON(resultado.trips[0].geometry, { style: { color: '#7b2cbf', weight: 6, opacity: .9 } }).addTo(mapa);
            pintar(ordenSugerido);
            distancia.textContent = `Distancia estimada: ${formatoDistancia(resultado.trips[0].distance)}`;
            tiempo.textContent = `Tiempo estimado: ${formatoTiempo(resultado.trips[0].duration)}`;
            const origenTexto = gps ? 'Recorrido optimizado desde tu ubicación actual.' : 'Recorrido optimizado desde el primer domicilio pendiente.';
            const sinGps = gps ? '' : ' No se pudo obtener el GPS; revisa el permiso de ubicación del navegador o activa la ubicación del dispositivo.';
            informar(pendientesSinCoordenadas
                ? `${origenTexto}${sinGps} ${pendientesSinCoordenadas} solicitud(es) pendiente(s) no tienen coordenadas válidas y no se incluyeron.`
                : `${origenTexto}${sinGps}`, pendientesSinCoordenadas || !gps ? 'error' : 'correcto');
        } catch (error) {
            ordenSugerido = pendientes.slice();
            if (capaRuta) { mapa.removeLayer(capaRuta); capaRuta = null; }
            pintar(ordenSugerido);
            informar(`No fue posible calcular la ruta por carretera. Se muestra el orden original de las visitas. ${error.message}`, 'error');
        } finally {
            botonOptimizar.disabled = false;
            setTimeout(() => mapa.invalidateSize(), 0);
        }
    }
    botonOptimizar.addEventListener('click', calcular);
    pintar(pendientes);
    setTimeout(() => mapa.invalidateSize(), 0);
    calcular();
})();
