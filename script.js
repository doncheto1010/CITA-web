awindow.addEventListener('load', () => {
    alert('¡Bienvenido al Centro de Innovación y Tecnologías Aplicadas (CITA)!');
});

document.addEventListener('DOMContentLoaded', () => {

    const selectServicio = document.getElementById('servicio');
    if (selectServicio) {
        selectServicio.addEventListener('change', (e) => {
            const valor = e.target.value;
            const textoSeleccionado = e.target.options[e.target.selectedIndex].text;

            if (valor !== '') {
                console.log(`Servicio seleccionado: ${textoSeleccionado}`);
                alert(`Has seleccionado el servicio: "${textoSeleccionado}"`);
            }
        });
    }

    const botones = document.querySelectorAll('button');
    botones.forEach((boton) => {
        boton.addEventListener('mouseover', () => {
            boton.style.opacity = '0.85';
            boton.style.transform = 'scale(1.02)';
            boton.style.transition = 'all 0.2s ease';
            console.log(`Mouse sobre el botón: ${boton.textContent}`);
        });

        boton.addEventListener('mouseleave', () => {
            boton.style.opacity = '1';
            boton.style.transform = 'scale(1)';
            console.log(`Mouse fuera del botón: ${boton.textContent}`);
        });
    });
});