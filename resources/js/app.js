import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

gsap.registerPlugin(ScrollTrigger, SplitText);

const mm = gsap.matchMedia();

// Todo (scroll suave + animaciones) solo si el usuario NO pidió menos movimiento.
// Con reduced motion: scroll nativo y contenido visible sin animar.
mm.add('(prefers-reduced-motion: no-preference)', () => {
    // ===== Lenis sincronizado con el ticker de GSAP y ScrollTrigger =====
    const lenis = new Lenis({
        anchors: true, // respeta el scroll-margin-top de cada categoría (barra flotante + índice)
    });
    const raf = (time) => lenis.raf(time * 1000);

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(raf);
    gsap.ticker.lagSmoothing(0);

    // ===== Entrada del hero =====
    const hero = document.querySelector('.hero');
    if (hero) {
        const tl = gsap.timeline({ defaults: { ease: 'power3.out', duration: 0.75 } });

        // "Fold Text": cada letra se despliega como papel doblado; al terminar se restaura el HTML original
        const desplegar = (elemento, posicion) => {
            const split = SplitText.create(elemento, { type: 'words,chars', wordsClass: 'fold-palabra' });
            tl.from(
                split.chars,
                {
                    rotationX: -90,
                    autoAlpha: 0,
                    y: 20,
                    transformOrigin: '50% 0%',
                    stagger: 0.03,
                    onComplete: () => split.revert(),
                },
                posicion,
            );
        };

        desplegar(hero.querySelector('h1'), 0);
        desplegar(hero.querySelector('p'), 0.5);
        tl.from(hero.querySelector('.hero-botones'), { y: 20, autoAlpha: 0 }, 1.2);
    }

    // ===== Entrada de la tarjeta de reservas =====
    const tarjetaReserva = document.querySelector('.reserva-tarjeta');
    if (tarjetaReserva) {
        gsap.from(tarjetaReserva, {
            y: 20,
            autoAlpha: 0,
            duration: 0.6,
            ease: 'power2.out',
            clearProps: 'transform,opacity,visibility',
        });
    }

    // ===== Aparición escalonada al hacer scroll =====
    // Se limpia transform/transition al terminar para no pisar los :hover del CSS.
    const revelar = (selector, stagger) => {
        const elementos = gsap.utils.toArray(selector);
        if (!elementos.length) return;

        gsap.set(elementos, { autoAlpha: 0, y: 28, transition: 'none' });

        ScrollTrigger.batch(elementos, {
            start: 'top 88%',
            once: true,
            onEnter: (lote) =>
                gsap.to(lote, {
                    autoAlpha: 1,
                    y: 0,
                    duration: 0.7,
                    ease: 'power2.out',
                    stagger,
                    clearProps: 'transform,opacity,visibility,transition',
                }),
        });
    };

    revelar('.menu-encabezado, .seccion > h2, .carrusel, .menu-categoria-titulo, .info > div, main .formulario:not(.reserva-formulario)', 0.12);
    revelar('.tarjeta, .platillo', 0.08);

    // Al salir de este media query (p. ej. el usuario activa reduced motion), se deshace todo.
    return () => {
        gsap.ticker.remove(raf);
        lenis.destroy();
    };
});

// ===== Índice del menú: "Rubber Segment" (pulgar elástico que sigue a la categoría activa) =====
const DILATE = 0.19;   // fase de estiramiento
const HANDOFF = 0.105; // cuándo empieza el aterrizaje
const SQUASH = 3;      // px de aplastamiento del borde trasero

function iniciarIndiceMenu() {
    const nav = document.querySelector('.menu-indice');
    const pista = nav?.querySelector('.menu-indice-pista');
    if (!pista) return;

    const enlaces = [...pista.querySelectorAll('a')];
    const secciones = enlaces.map((a) => document.getElementById(decodeURIComponent(a.hash.slice(1))));
    if (!enlaces.length) return;

    // Capa café con copias blancas de las etiquetas; clip-path deja ver solo el tramo activo
    const pulgar = document.createElement('div');
    pulgar.className = 'menu-indice-pulgar';
    pulgar.setAttribute('aria-hidden', 'true');
    enlaces.forEach((a) => {
        const copia = document.createElement('span');
        copia.className = 'menu-indice-item';
        copia.textContent = a.textContent;
        pulgar.append(copia);
    });
    pista.append(pulgar);

    const reducir = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const borde = { l: 0, r: 0 };
    let slots = [];
    let ancho = 0;
    let activo = 0;
    let handoff = null;

    const pintar = () => {
        pulgar.style.clipPath = `inset(0 ${Math.max(0, ancho - borde.r)}px 0 ${Math.max(0, borde.l)}px round 999px)`;
    };

    const detener = () => {
        handoff?.kill();
        gsap.killTweensOf(borde);
    };

    const saltar = (i) => {
        detener();
        borde.l = slots[i].l;
        borde.r = slots[i].r;
        pintar();
    };

    const medir = () => {
        ancho = pista.offsetWidth;
        slots = enlaces.map((a) => ({ l: a.offsetLeft, r: a.offsetLeft + a.offsetWidth }));
        saltar(activo);
    };

    // Aterrizaje: el borde delantero llega con rebote y el trasero se pasa un poco (squash) y se relaja
    const aterrizar = (b) => {
        const dir = Math.sign((b.l + b.r) / 2 - (borde.l + borde.r) / 2) || 1;
        const [lead, leadTo, trail, trailTo] = dir > 0 ? ['r', b.r, 'l', b.l] : ['l', b.l, 'r', b.r];

        gsap.killTweensOf(borde); // corta el estiramiento
        gsap.to(borde, {
            keyframes: [
                { [lead]: leadTo + dir * SQUASH * 1.5, duration: 0.14, ease: 'power2.out' },
                { [lead]: leadTo, duration: 0.26, ease: 'back.out(2)' },
            ],
            onUpdate: pintar,
        });
        gsap.to(borde, {
            keyframes: [
                { [trail]: trailTo + dir * SQUASH, duration: 0.3, ease: 'power3.out' },
                { [trail]: trailTo, duration: 0.16, ease: 'power2.out' },
            ],
            onUpdate: pintar,
        });
    };

    // Viaje: primero se estira cubriendo origen y destino, luego aterriza
    const viajar = (de, a) => {
        const A = slots[de];
        const B = slots[a];
        detener();
        if (reducir()) return saltar(a);

        const u = 1 / Math.sqrt(Math.abs(a - de) || 1);
        gsap.to(borde, {
            l: B.l + (Math.min(A.l, B.l) - B.l) * u,
            r: B.r + (Math.max(A.r, B.r) - B.r) * u,
            duration: DILATE,
            ease: 'expo.out',
            onUpdate: pintar,
        });
        handoff = gsap.delayedCall(HANDOFF, () => aterrizar(B));
    };

    // En móvil, desliza la pista para que la categoría activa quede centrada
    const desplazarPista = gsap.quickTo(nav, 'scrollLeft', { duration: 0.5, ease: 'power3.out' });
    const centrar = (i) => {
        const s = slots[i];
        const max = nav.scrollWidth - nav.clientWidth;
        if (max <= 0) return;
        const destino = gsap.utils.clamp(0, max, (s.l + s.r) / 2 - nav.clientWidth / 2);
        if (reducir()) nav.scrollLeft = destino;
        else desplazarPista(destino, nav.scrollLeft);
    };

    const activar = (i) => {
        if (i === activo || !slots[i]) return;
        const de = activo;
        activo = i;
        enlaces.forEach((a, k) => (k === i ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current')));
        viajar(de, i);
        centrar(i);
    };

    // Scroll-spy: la sección que cruza el 35% superior de la pantalla es la activa
    let bloqueado = false;
    let espera = null;
    const disparadores = secciones.map((seccion, i) =>
        seccion
            ? ScrollTrigger.create({
                  trigger: seccion,
                  start: 'top 35%',
                  end: 'bottom 35%',
                  onToggle: (self) => {
                      if (self.isActive && !bloqueado) activar(i);
                  },
              })
            : null,
    );

    const sincronizar = () => {
        const i = disparadores.findLastIndex((st) => st?.isActive);
        if (i !== -1) activar(i);
    };

    // Al hacer clic, el pulgar va directo al destino sin pasar por las secciones intermedias
    const liberar = () => {
        clearTimeout(espera);
        espera = setTimeout(() => {
            bloqueado = false;
            sincronizar();
        }, 180);
    };

    window.addEventListener('scroll', () => bloqueado && liberar(), { passive: true });
    enlaces.forEach((a, i) =>
        a.addEventListener('click', () => {
            bloqueado = true;
            activar(i);
            liberar();
        }),
    );

    medir();
    new ResizeObserver(medir).observe(pista);
    document.fonts?.ready.then(medir);
    sincronizar();
}

iniciarIndiceMenu();

// ===== Carrusel de destacados: autoplay con barra de progreso en los indicadores =====
const DURACION_SLIDE = 4; // segundos que tarda en llenarse cada indicador

function iniciarCarrusel() {
    const carrusel = document.querySelector('.carrusel');
    if (!carrusel) return;

    const slides = [...carrusel.querySelectorAll('.carrusel-slide')];
    const indicadores = [...carrusel.querySelectorAll('.carrusel-indicador')];
    const rellenos = indicadores.map((b) => b.querySelector('.carrusel-relleno'));
    if (slides.length < 2) return;

    const reducir = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let actual = 0;
    let progreso = null;
    let pausado = false;

    gsap.set(slides, { autoAlpha: 0 });
    gsap.set(slides[0], { autoAlpha: 1 });

    const ir = (i) => {
        const anterior = slides[actual];
        const siguiente = slides[i];
        actual = i;

        if (anterior !== siguiente) {
            gsap.killTweensOf([anterior, siguiente]);
            anterior.setAttribute('aria-hidden', 'true');
            siguiente.removeAttribute('aria-hidden');

            if (reducir()) {
                gsap.set(anterior, { autoAlpha: 0 });
                gsap.set(siguiente, { autoAlpha: 1, x: 0 });
            } else {
                gsap.to(anterior, { autoAlpha: 0, x: -24, duration: 0.45, ease: 'power2.in' });
                gsap.fromTo(
                    siguiente,
                    { autoAlpha: 0, x: 24 },
                    { autoAlpha: 1, x: 0, duration: 0.6, delay: 0.15, ease: 'power3.out' },
                );
            }
        }

        // Estilo historias: anteriores llenos, siguientes vacíos, el activo se llena
        indicadores.forEach((b, k) => (k === i ? b.setAttribute('aria-current', 'true') : b.removeAttribute('aria-current')));
        rellenos.forEach((r, k) => gsap.set(r, { scaleX: k < i ? 1 : 0 }));

        progreso?.kill();
        progreso = gsap.fromTo(
            rellenos[i],
            { scaleX: 0 },
            {
                scaleX: 1,
                duration: DURACION_SLIDE,
                ease: 'none',
                paused: pausado,
                onComplete: () => ir((actual + 1) % slides.length),
            },
        );
    };

    // Pausa mientras el mouse está sobre la tarjeta o el foco de teclado está en el carrusel
    let hover = false;
    let focoTeclado = false;
    const actualizarPausa = () => {
        pausado = hover || focoTeclado;
        if (pausado) progreso?.pause();
        else progreso?.resume();
    };

    const pista = carrusel.querySelector('.carrusel-pista');
    pista.addEventListener('mouseenter', () => ((hover = true), actualizarPausa()));
    pista.addEventListener('mouseleave', () => ((hover = false), actualizarPausa()));
    carrusel.addEventListener('focusin', (e) => {
        focoTeclado = e.target.matches(':focus-visible');
        actualizarPausa();
    });
    carrusel.addEventListener('focusout', (e) => {
        if (!carrusel.contains(e.relatedTarget)) focoTeclado = false;
        actualizarPausa();
    });

    indicadores.forEach((b, i) => b.addEventListener('click', () => ir(i)));

    ir(0);
}

iniciarCarrusel();

// ===== Modal de confirmación del panel: intercepta los <form data-confirm="mensaje"> =====
function iniciarModalConfirmar() {
    const modal = document.getElementById('modal-confirmar');
    if (!modal) return;

    const tarjeta = modal.querySelector('.modal-tarjeta');
    const mensaje = modal.querySelector('#modal-confirmar-mensaje');
    const volver = modal.querySelector('.modal-volver');
    const reducir = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let formulario = null;

    const abrir = (form) => {
        formulario = form;
        mensaje.textContent = form.dataset.confirm;
        gsap.killTweensOf([modal, tarjeta]);
        gsap.set([modal, tarjeta], { clearProps: 'all' });
        if (!modal.open) modal.showModal();
        volver.focus();
        if (reducir()) return;

        gsap.from(modal, { opacity: 0, duration: 0.2, ease: 'power2.out' });
        gsap.from(tarjeta, {
            scale: 0.94,
            autoAlpha: 0,
            duration: 0.2,
            ease: 'power2.out',
            // autoAlpha oculta la tarjeta un instante y el navegador puede quitarle el foco
            onComplete: () => tarjeta.contains(document.activeElement) || volver.focus(),
        });
    };

    const cerrar = () => {
        formulario = null;
        gsap.killTweensOf([modal, tarjeta]);
        if (reducir()) return modal.close();
        gsap.to(modal, { opacity: 0, duration: 0.15, ease: 'power2.in', onComplete: () => modal.close() });
    };

    document.addEventListener('submit', (e) => {
        if (!e.target.matches('form[data-confirm]')) return;
        e.preventDefault();
        abrir(e.target);
    });

    modal.querySelector('.modal-aceptar').addEventListener('click', () => {
        const form = formulario; // cerrar() lo limpia: un doble clic no envía dos veces
        if (!form) return;
        cerrar();
        form.submit(); // no vuelve a disparar el evento submit
    });

    volver.addEventListener('click', cerrar);
    modal.addEventListener('click', (e) => e.target === modal && cerrar());
    modal.addEventListener('cancel', (e) => {
        e.preventDefault(); // Escape: cierra con la misma animación
        cerrar();
    });
}

iniciarModalConfirmar();
