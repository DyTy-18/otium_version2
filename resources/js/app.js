import './bootstrap';
import AOS from 'aos';
import 'aos/dist/aos.css';

// Initialize AOS
document.addEventListener('DOMContentLoaded', () => {
    // Revelado al hacer scroll: una sola vez, curva de salida, 600 ms (receta "Scroll reveal"
    // de la skill animate para páginas comerciales). Sin animación si el sistema pide
    // reducir movimiento.
    AOS.init({
        duration: 600,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50,
        disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    });

    // Red de seguridad para AOS: cuando la página salta de golpe (tecla Fin/AvPág,
    // barra de scroll o enlace interno) AOS puede no procesar los elementos que quedan
    // en pantalla y las secciones se ven en blanco hasta mover la rueda del mouse.
    // IntersectionObserver detecta cualquier elemento visible sin depender del evento
    // de scroll y le aplica la animación.
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('aos-animate');
                    observer.unobserve(entry.target);
                }
            });
        });
        document.querySelectorAll('[data-aos]').forEach((el) => observer.observe(el));
    }
});
