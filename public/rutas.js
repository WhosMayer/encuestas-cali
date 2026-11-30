const LIMITE_CARGA = 20;
const casillas = [...document.querySelectorAll('.check-ruta')];
const contador = document.getElementById('contador-seleccion');
const botonGenerar = document.getElementById('generar-ruta');

function actualizarSeleccion() {
    const total = casillas.filter((casilla) => casilla.checked).length;
    const excedido = total > LIMITE_CARGA;
    contador.textContent = excedido
        ? `${total} de ${LIMITE_CARGA} seleccionadas · quita ${total - LIMITE_CARGA} para continuar`
        : `${total} de ${LIMITE_CARGA} seleccionadas`;
    contador.dataset.estado = excedido ? 'excedido' : total === LIMITE_CARGA ? 'completo' : '';
    botonGenerar.disabled = total === 0 || excedido;
}

if (contador && botonGenerar) {
    casillas.forEach((casilla) => casilla.addEventListener('change', actualizarSeleccion));
    actualizarSeleccion();
}
