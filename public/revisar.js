// La observación es obligatoria cuando calidad marca la encuesta como no apta.
const observacion = document.getElementById('observacion_calidad');

document.querySelectorAll('input[name="resultado"]').forEach((opcion) => {
    opcion.addEventListener('change', () => {
        if (observacion) observacion.required = opcion.checked && opcion.value === 'no_apto';
    });
});
