const contenedorPuntos = document.getElementById('puntos-mapa');

if (contenedorPuntos && window.L) {
    const puntos = JSON.parse(contenedorPuntos.dataset.puntos || '[]');
    const mapaPuntos = L.map(contenedorPuntos).setView([3.4372, -76.5225], 12);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(mapaPuntos);
    const limites = [];
    for (const punto of puntos) {
        const posicion = [Number(punto.latitud), Number(punto.longitud)];
        if (!Number.isFinite(posicion[0]) || !Number.isFinite(posicion[1])) continue;
        limites.push(posicion);
        L.marker(posicion).addTo(mapaPuntos).bindPopup(
            `<strong>${punto.nombre}</strong><br>Comuna ${punto.comuna}<br>${punto.solicitudes ?? 0} solicitudes`
        );
    }
    if (limites.length) mapaPuntos.fitBounds(limites, { padding: [30, 30] });
}
