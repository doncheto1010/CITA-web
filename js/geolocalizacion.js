document.addEventListener("DOMContentLoaded", () => {
    obtenerUbicacionDispositivo();
});

function obtenerUbicacionDispositivo() {
    const latRespaldo = 31.6904;
    const lonRespaldo = -106.4245;

    if (!("geolocation" in navigator)) {
        console.error("Error: Este navegador no soporta la API de Geolocalización.");
        mostrarUbicacion(latRespaldo, lonRespaldo, "Ciudad Juárez (respaldo)");
        obtenerClima(latRespaldo, lonRespaldo);
        return;
    }

    console.log("Solicitando permiso de ubicación al usuario...");

    const opciones = {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0
    };

    navigator.geolocation.getCurrentPosition(
        (posicion) => {
            const latitud = posicion.coords.latitude;
            const longitud = posicion.coords.longitude;
            const precision = posicion.coords.accuracy;

            console.log("Permiso de ubicación concedido.");
            console.log(`Latitud: ${latitud}`);
            console.log(`Longitud: ${longitud}`);
            console.log(`Precisión aproximada: ${precision.toFixed(2)} metros`);

            mostrarUbicacion(latitud, longitud, "Ubicación actual del dispositivo");
            obtenerClima(latitud, longitud);
        },
        (error) => {
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    console.warn("Permiso denegado: El usuario rechazó compartir la ubicación del dispositivo.");
                    break;
                case error.POSITION_UNAVAILABLE:
                    console.error("Ubicación no disponible: No se pudo determinar la posición actual.");
                    break;
                case error.TIMEOUT:
                    console.error("Tiempo agotado: Se excedió el tiempo de espera para obtener la ubicación.");
                    break;
                default:
                    console.error("Error desconocido al obtener la ubicación:", error.message);
                    break;
            }

            console.log(`Cargando coordenadas de respaldo (Ciudad Juárez): Lat ${latRespaldo}, Lon ${lonRespaldo}`);
            mostrarUbicacion(latRespaldo, lonRespaldo, "Ciudad Juárez (coordenadas de respaldo)");
            obtenerClima(latRespaldo, lonRespaldo);
        },
        opciones
    );
}

function mostrarUbicacion(lat, lon, origen) {
    const contenedor = document.getElementById("info-ubicacion") || document.getElementById("ubicacion");
    if (contenedor) {
        contenedor.innerHTML = `
            <p><strong>Origen:</strong> ${origen}</p>
            <p><strong>Latitud:</strong> ${lat.toFixed(4)} | <strong>Longitud:</strong> ${lon.toFixed(4)}</p>
            <div id="info-clima">Consultando clima...</div>
        `;
    }
}

async function obtenerClima(lat, lon) {
    const apiKey = "fc165dc04e5b3cd87bea65870a1945dd";
    const divClima = document.getElementById("info-clima");

    if (!divClima) return;

    try {
        const url = `https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&units=metric&lang=es&appid=${apiKey}`;
        const respuesta = await fetch(url);

        if (!respuesta.ok) {
            throw new Error(`Error HTTP ${respuesta.status}`);
        }

        const datos = await respuesta.json();
        const icono = datos.weather[0].icon;
        const descripcion = datos.weather[0].description;

        divClima.innerHTML = `
            <p>
                <img src="https://openweathermap.org/img/wn/${icono}.png" alt="${descripcion}" style="vertical-align: middle;">
                <strong>Clima en ${datos.name}:</strong> ${datos.main.temp} °C | Humedad: ${datos.main.humidity}% (${descripcion})
            </p>
        `;
    } catch (err) {
        console.error("No se pudo consultar el clima:", err.message);
        divClima.innerHTML = `<p>No se pudo cargar el clima (${err.message}).</p>`;
    }
}