document.addEventListener('DOMContentLoaded', () => {
    // 1. Menú Hamburguesa Mobile
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.3
    };

    const animateIndicators = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const svgCircle = entry.target.querySelector('path[stroke-dasharray]');
                if (svgCircle) {
                    const dashArray = svgCircle.getAttribute('stroke-dasharray');
                    // Reinicia animación para efecto visual dinámico
                    svgCircle.style.transition = 'stroke-dasharray 1.5s ease-in-out';
                    svgCircle.setAttribute('stroke-dasharray', dashArray);
                }
                observer.unobserve(entry.target);
            }
        });
    };

    const observer = new IntersectionObserver(animateIndicators, observerOptions);
    const indicatorItems = document.querySelectorAll('#nosotros li, section ul li');

    indicatorItems.forEach(item => {
        if (item.querySelector('svg')) {
            observer.observe(item);
        }
    });

});

// Integración del formulario público con la API REST de ICE.
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-solicitud-publica');
    if (!form) return;

    const API = '../routers';
    const selectPrograma = document.getElementById('programa_interes');
    const feedback = document.getElementById('solicitud-feedback');
    const boton = document.getElementById('btn-enviar-solicitud');

    const mostrarMensaje = (mensaje, correcto = false) => {
        feedback.textContent = mensaje;
        feedback.className = 'rounded-xl border px-4 py-3 text-sm ' +
            (correcto
                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                : 'bg-red-50 text-red-700 border-red-200');
    };

    const validarRespuesta = async (respuesta) => {
        const datos = await respuesta.json().catch(() => null);
        if (!respuesta.ok || !datos || datos.estado !== true) {
            throw new Error(datos?.mensaje || `Error del servidor (${respuesta.status})`);
        }
        return datos;
    };

    // Cargar programas reales e IDs de la base de datos.
    fetch(`${API}/programas.php`, { headers: { 'Accept': 'application/json' } })
        .then(validarRespuesta)
        .then(resultado => {
            const programas = Array.isArray(resultado.datos) ? resultado.datos : [];
            selectPrograma.innerHTML = '<option value="">Selecciona un programa</option>';
            programas.forEach(programa => {
                const opcion = document.createElement('option');
                opcion.value = String(programa.id_programa);
                opcion.textContent = programa.nombre;
                selectPrograma.appendChild(opcion);
            });
            if (!programas.length) {
                selectPrograma.innerHTML = '<option value="">No hay programas disponibles</option>';
            }
        })
        .catch(error => {
            selectPrograma.innerHTML = '<option value="">No se pudieron cargar los programas</option>';
            mostrarMensaje(`No fue posible cargar los programas: ${error.message}`);
        });

    form.addEventListener('submit', async (evento) => {
        evento.preventDefault();
        if (!form.reportValidity()) return;

        const idPrograma = Number(selectPrograma.value);
        if (!Number.isInteger(idPrograma) || idPrograma <= 0) {
            mostrarMensaje('Selecciona un programa válido.');
            selectPrograma.focus();
            return;
        }

        const fd = new FormData(form);
        const prospectoData = {
            nombres_apellidos: String(fd.get('nombre') || '').trim(),
            correo: String(fd.get('email') || '').trim(),
            telefono: String(fd.get('telefono') || '').trim(),
            perfil: String(fd.get('perfil') || '').trim()
        };
        const mensaje = String(fd.get('mensaje') || '').trim();

        boton.disabled = true;
        const textoOriginal = boton.textContent;
        boton.textContent = 'Enviando solicitud...';

        try {
            const rProspecto = await fetch(`${API}/prospectos.php`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                body: JSON.stringify(prospectoData)
            });
            const prospecto = await validarRespuesta(rProspecto);

            const rSolicitud = await fetch(`${API}/solicitudes.php`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                body: JSON.stringify({
                    id_prospecto: Number(prospecto.id_prospecto),
                    id_programa: idPrograma,
                    mensaje
                })
            });
            await validarRespuesta(rSolicitud);

            mostrarMensaje('¡Solicitud enviada correctamente! Un asesor de ICE se comunicará contigo.', true);
            form.reset();
        } catch (error) {
            mostrarMensaje(`No se pudo completar el envío: ${error.message}. Revisa los datos e inténtalo nuevamente.`);
        } finally {
            boton.disabled = false;
            boton.textContent = textoOriginal;
        }
    });
});
