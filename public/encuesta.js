// Muestra un campo de fecha de nacimiento por cada menor del hogar.
const campoMenores = document.getElementById('menores');
const listaMenores = document.getElementById('lista-menores');

function dibujarMenores() {
    const cantidad = Math.max(0, Math.min(19, Number.parseInt(campoMenores.value, 10) || 0));
    const actuales = [...listaMenores.querySelectorAll('input')].map((campo) => campo.value);
    listaMenores.replaceChildren();
    for (let i = 0; i < cantidad; i++) {
        const etiqueta = document.createElement('label');
        etiqueta.textContent = `Fecha de nacimiento del menor ${i + 1}`;
        const fecha = document.createElement('input');
        fecha.type = 'date';
        fecha.name = 'nacimiento_menores[]';
        fecha.max = listaMenores.dataset.hoy;
        fecha.required = true;
        fecha.value = actuales[i] ?? '';
        etiqueta.append(fecha);
        listaMenores.append(etiqueta);
    }
}

if (campoMenores && listaMenores) {
    campoMenores.addEventListener('input', dibujarMenores);
    dibujarMenores();
}
