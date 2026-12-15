const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const isDarkTheme = () => document.documentElement.classList.contains('dark');

/**
 * Lightweight 2D Canvas Particle & Perspective Grid for Hero Background
 * (Zero WebGL context overhead — instant 0ms first paint!)
 */
function initHeroAmbient2D(container) {
    const canvas = document.createElement('canvas');
    canvas.style.width = '100%';
    canvas.style.height = '100%';
    canvas.style.display = 'block';
    container.innerHTML = '';
    container.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let width = container.clientWidth || 1200;
    let height = container.clientHeight || 600;
    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);

    const resize = () => {
        width = container.clientWidth || 1200;
        height = container.clientHeight || 600;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };
    resize();
    window.addEventListener('resize', resize, { passive: true });

    const particles = Array.from({ length: 42 }, (_, i) => ({
        x: Math.random() * width,
        y: Math.random() * height,
        r: (i % 3 === 0 ? 2.1 : 1.3),
        speed: 0.25 + Math.random() * 0.45,
        phase: Math.random() * Math.PI * 2,
    }));

    let isVisible = true;
    let rafId = null;
    let tick = 0;

    const draw = () => {
        if (!isVisible) {
            rafId = null;
            return;
        }
        tick += 0.02;
        ctx.clearRect(0, 0, width, height);

        const dark = isDarkTheme();
        ctx.fillStyle = dark ? 'rgba(255, 107, 26, 0.42)' : 'rgba(255, 107, 26, 0.28)';

        for (const p of particles) {
            const py = (p.y + Math.sin(tick + p.phase) * 14);
            ctx.beginPath();
            ctx.arc(p.x, py, p.r, 0, Math.PI * 2);
            ctx.fill();
        }

        if (!prefersReducedMotion()) {
            rafId = requestAnimationFrame(draw);
        }
    };

    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            isVisible = entries[0]?.isIntersecting ?? true;
            if (isVisible && !rafId && !prefersReducedMotion()) draw();
        }, { threshold: 0.05 }).observe(container);
    }

    draw();
}

/**
 * GPU-Accelerated 3D Bento Tilt + Specular Cursor Sheen (Runs immediately, 0KB external)
 */
function initBentoTiltCards() {
    if (prefersReducedMotion()) return;
    if (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) return;

    document.querySelectorAll('[data-tilt-card]').forEach((card) => {
        card.classList.add('lc-tilt-card');

        card.addEventListener('pointermove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / Math.max(1, rect.width);
            const y = (e.clientY - rect.top) / Math.max(1, rect.height);
            const rotateY = (x - 0.5) * 6;
            const rotateX = (0.5 - y) * 6;

            card.style.setProperty('--mx', `${(x * 100).toFixed(1)}%`);
            card.style.setProperty('--my', `${(y * 100).toFixed(1)}%`);
            card.style.transform = `perspective(950px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateY(-2px)`;
        });

        card.addEventListener('pointerleave', () => {
            card.style.transform = '';
        });
    });
}

/**
 * Lazy-loaded Three.js 3D Optical Prism & Orbital Core
 * Loaded asynchronously AFTER first paint so page navigation stays instant!
 */
async function initThreeScenesLazy() {
    const prismEls = document.querySelectorAll('[data-three-prism]');
    const miniEls = document.querySelectorAll('[data-three-mini-core]');
    if (!prismEls.length && !miniEls.length) return;

    const {
        Scene,
        PerspectiveCamera,
        WebGLRenderer,
        AmbientLight,
        PointLight,
        Group,
        IcosahedronGeometry,
        MeshPhongMaterial,
        MeshBasicMaterial,
        Mesh,
        TorusGeometry,
        SphereGeometry,
        Clock,
    } = await import('three');

    const mountOrbitalPrism = (container, compact) => {
        let renderer;
        try {
            renderer = new WebGLRenderer({
                antialias: (window.devicePixelRatio || 1) <= 1.5,
                alpha: true,
                powerPreference: 'high-performance',
            });
        } catch (e) {
            return;
        }

        const width = container.clientWidth || (compact ? 120 : 340);
        const height = container.clientHeight || (compact ? 110 : 380);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.35));
        renderer.setSize(width, height, false);
        renderer.domElement.style.width = '100%';
        renderer.domElement.style.height = '100%';
        renderer.domElement.style.display = 'block';
        container.innerHTML = '';
        container.appendChild(renderer.domElement);

        const scene = new Scene();
        const camera = new PerspectiveCamera(42, width / height, 0.1, 50);
        camera.position.set(0, 0, compact ? 4.3 : 3.9);

        scene.add(new AmbientLight('#ffffff', 0.95));
        const flameLight = new PointLight('#FF6B1A', 3.5, 16);
        flameLight.position.set(2.5, 2.2, 3);
        scene.add(flameLight);

        const amberLight = new PointLight('#FFB07A', 2.0, 14);
        amberLight.position.set(-2.5, -2.0, 2);
        scene.add(amberLight);

        const group = new Group();
        scene.add(group);

        const coreMesh = new Mesh(
            new IcosahedronGeometry(0.95, 0),
            new MeshPhongMaterial({
                color: '#FF6B1A',
                emissive: '#7C2D12',
                emissiveIntensity: 0.5,
                shininess: 95,
                specular: '#FFB07A',
                transparent: true,
                opacity: 0.86,
                flatShading: true,
            })
        );
        group.add(coreMesh);

        const wireMesh = new Mesh(
            new IcosahedronGeometry(1.12, 0),
            new MeshBasicMaterial({
                color: '#FFB07A',
                wireframe: true,
                transparent: true,
                opacity: 0.45,
            })
        );
        group.add(wireMesh);

        const ring1 = new Mesh(
            new TorusGeometry(1.52, 0.022, 10, 48),
            new MeshBasicMaterial({ color: '#FF6B1A', transparent: true, opacity: 0.72 })
        );
        ring1.rotation.set(Math.PI / 3, Math.PI / 6, 0);
        group.add(ring1);

        const ring2 = new Mesh(
            new TorusGeometry(1.75, 0.016, 10, 48),
            new MeshBasicMaterial({ color: '#FBBF24', transparent: true, opacity: 0.48 })
        );
        ring2.rotation.set(-Math.PI / 3.2, -Math.PI / 5, 0);
        group.add(ring2);

        const photonGeo = new SphereGeometry(0.065, 10, 10);
        const photon1 = new Mesh(photonGeo, new MeshBasicMaterial({ color: '#FFF7ED' }));
        const photon2 = new Mesh(photonGeo, new MeshBasicMaterial({ color: '#FF6B1A' }));
        ring1.add(photon1);
        ring2.add(photon2);

        let targetRotX = 0.15;
        let targetRotY = 0.25;
        let isDragging = false;
        let prevX = 0;
        let prevY = 0;

        if (!compact) {
            container.addEventListener('pointerdown', (e) => {
                isDragging = true;
                prevX = e.clientX;
                prevY = e.clientY;
            });
            window.addEventListener('pointerup', () => {
                isDragging = false;
            });
            container.addEventListener('pointermove', (e) => {
                const rect = container.getBoundingClientRect();
                if (isDragging) {
                    targetRotY += (e.clientX - prevX) * 0.012;
                    targetRotX += (e.clientY - prevY) * 0.012;
                    prevX = e.clientX;
                    prevY = e.clientY;
                } else {
                    targetRotY = ((e.clientX - rect.left) / Math.max(1, rect.width) - 0.5) * 0.85;
                    targetRotX = ((e.clientY - rect.top) / Math.max(1, rect.height) - 0.5) * 0.55;
                }
            });
        }

        window.addEventListener('resize', () => {
            const w = container.clientWidth || width;
            const h = container.clientHeight || height;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        }, { passive: true });

        let isVisible = true;
        let rafId = null;
        const clock = new Clock();

        const animate = () => {
            if (!isVisible) {
                rafId = null;
                return;
            }
            rafId = requestAnimationFrame(animate);
            const t = clock.getElapsedTime();

            coreMesh.rotation.y = t * 0.45;
            coreMesh.rotation.x = Math.sin(t * 0.35) * 0.25;
            wireMesh.rotation.y = -t * 0.28;
            wireMesh.rotation.z = t * 0.18;
            ring1.rotation.z = t * 0.55;
            ring2.rotation.z = -t * 0.42;

            photon1.position.set(Math.cos(t * 1.9) * 1.52, Math.sin(t * 1.9) * 1.52, 0);
            photon2.position.set(Math.cos(-t * 1.5) * 1.75, Math.sin(-t * 1.5) * 1.75, 0);

            group.rotation.y += (targetRotY + Math.sin(t * 0.4) * 0.15 - group.rotation.y) * 0.06;
            group.rotation.x += (targetRotX - group.rotation.x) * 0.06;

            renderer.render(scene, camera);
        };

        if ('IntersectionObserver' in window) {
            new IntersectionObserver((entries) => {
                isVisible = entries[0]?.isIntersecting ?? true;
                if (isVisible && !rafId && !prefersReducedMotion()) animate();
            }, { threshold: 0.05 }).observe(container);
        }

        if (prefersReducedMotion()) {
            renderer.render(scene, camera);
        } else {
            animate();
        }
    };

    prismEls.forEach((el) => mountOrbitalPrism(el, false));
    miniEls.forEach((el) => mountOrbitalPrism(el, true));
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-three-hero-bg]').forEach((el) => initHeroAmbient2D(el));
    initBentoTiltCards();

    // Defer heavy WebGL Three.js initialization until after first paint so page load is instant
    const startThree = () => {
        initThreeScenesLazy().catch(() => {});
    };
    if ('requestIdleCallback' in window) {
        requestIdleCallback(startThree, { timeout: 300 });
    } else {
        setTimeout(startThree, 60);
    }
});
