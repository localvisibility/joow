/* Animations éditoriales partagées (landing + joow.fr) :
 *  - titres révélés mot par mot derrière un masque ;
 *  - léger parallaxe sur les visuels marqués [data-parallax].
 * Rien ne bouge si l'utilisateur a demandé moins d'animations. */
const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function splitWords(el) {
    if (el.dataset.split) return;
    el.dataset.split = '1';
    let i = 0;
    const wrap = (node) => {
        const outer = document.createElement('span');
        outer.className = 'sw';
        const inner = document.createElement('span');
        inner.className = 'si';
        inner.style.setProperty('--i', i++);
        outer.appendChild(inner);
        return [outer, inner];
    };
    const walk = (parent) => {
        [...parent.childNodes].forEach((node) => {
            if (node.nodeType === Node.TEXT_NODE) {
                const parts = node.textContent.split(/(\s+)/);
                if (parts.every((p) => !p.trim())) return;
                const frag = document.createDocumentFragment();
                parts.forEach((p) => {
                    if (!p) return;
                    if (!p.trim()) { frag.appendChild(document.createTextNode(p)); return; }
                    const [outer, inner] = wrap();
                    inner.textContent = p;
                    frag.appendChild(outer);
                });
                node.replaceWith(frag);
            } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') {
                // Les accents typographiques (dégradés, italiques) restent d'un seul tenant
                if (node.matches('.text-shimmer, [class*="bg-clip"], svg, img')) {
                    const [outer, inner] = wrap();
                    node.replaceWith(outer);
                    inner.appendChild(node);
                } else {
                    walk(node);
                }
            }
        });
    };
    walk(el);
}

export function initMotion(root = document) {
    if (reduced()) return () => {};
    const heads = [...root.querySelectorAll('h1.font-display, h2.font-display')].filter((h) => !h.closest('[data-no-split]'));
    heads.forEach((h) => { splitWords(h); h.classList.add('split'); });
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('split-on'); io.unobserve(e.target); }
    }), { threshold: 0.2, rootMargin: '0px 0px -8% 0px' });
    heads.forEach((h) => io.observe(h));

    const items = [...root.querySelectorAll('[data-parallax]')];
    let raf = 0;
    const tick = () => {
        raf = 0;
        const vh = window.innerHeight;
        items.forEach((el) => {
            const r = el.getBoundingClientRect();
            if (r.bottom < -200 || r.top > vh + 200) return;
            const speed = parseFloat(el.dataset.parallax) || 0.08;
            const d = (r.top + r.height / 2 - vh / 2) * -speed;
            el.style.transform = `translate3d(0, ${d.toFixed(1)}px, 0)`;
        });
    };
    const onScroll = () => { if (!raf) raf = requestAnimationFrame(tick); };
    if (items.length) { addEventListener('scroll', onScroll, { passive: true }); addEventListener('resize', onScroll); tick(); }
    return () => { io.disconnect(); removeEventListener('scroll', onScroll); removeEventListener('resize', onScroll); };
}
