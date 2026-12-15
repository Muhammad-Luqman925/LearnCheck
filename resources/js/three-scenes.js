import * as THREE from 'three';

const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const isDarkTheme = () => document.documentElement.classList.contains('dark');

function createSafeRenderer(container, alpha = true) {
    try {
        const renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha,
            powerPreference: 'high-performance',
        });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.75));
        renderer.setSize(container.clientWidth || 300, container.clientHeight || 300, false);
        renderer.domElement.style.width = '100%';
        renderer.domElement.style.height = '100%';
        renderer.domElement.style.display = 'block';
        container.innerHTML = '';
        container.appendChild(renderer.domElement);
        return renderer;
    } catch (e) {
        return null;
    }
}

function observeVisibility(element, onChange) {
    if (!('IntersectionObserver' in window)) {
        onChange(true);
        return () => {};
    }
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => onChange(entry.isIntersecting));
        },
        { threshold: 0.05 }
    );
    observer.observe(element);
    return () => observer.disconnect();
}

/**
 * 1. Guest Hero Ambient 3D Particle Wave Field
 */
function initHeroAmbient(container) {
    const renderer = createSafeRenderer(container, true);
    if (!renderer) return;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(
        52,
        (container.clientWidth || 1200) / (container.clientHeight || 600),
        0.1,
        100
    );
    camera.position.set(0, 1.4, 8.5);

    const count = 160;
    const positions = new Float32Array(count * 3);
    const basePositions = new Float32Array(count * 3);
    const colors = new Float32Array(count * 3);

    const cFlame = new THREE.Color('#FF6B1A');
    const cAmber = new THREE.Color('#FFB07A');

    for (let i = 0; i < count; i++) {
        const x = (Math.random() - 0.5) * 18;
        const y = (Math.random() - 0.5) * 7;
        const z = (Math.random() - 0.5) * 6 - 1.5;
        positions[i * 3] = basePositions[i * 3] = x;
        positions[i * 3 + 1] = basePositions[i * 3 + 1] = y;
        positions[i * 3 + 2] = basePositions[i * 3 + 2] = z;

        const mixColor = i % 3 === 0 ? cAmber : cFlame;
        colors[i * 3] = mixColor.r;
        colors[i * 3 + 1] = mixColor.g;
        colors[i * 3 + 2] = mixColor.b;
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));

    const material = new THREE.PointsMaterial({
        size: 0.095,
        vertexColors: true,
        transparent: true,
        opacity: isDarkTheme() ? 0.55 : 0.35,
        depthWrite: false,
    });

    const points = new THREE.Points(geometry, material);
    scene.add(points);

    // Subtle geometric wireframe waves
    const gridGeo = new THREE.PlaneGeometry(18, 8, 22, 10);
    const gridMat = new THREE.MeshBasicMaterial({
        color: '#FF6B1A',
        wireframe: true,
        transparent: true,
        opacity: isDarkTheme() ? 0.075 : 0.05,
    });
    const gridMesh = new THREE.Mesh(gridGeo, gridMat);
    gridMesh.rotation.x = -Math.PI / 2.6;
    gridMesh.position.set(0, -1.9, -2.5);
    scene.add(gridMesh);

    let mouseX = 0;
    let mouseY = 0;
    const onPointerMove = (e) => {
        mouseX = (e.clientX / window.innerWidth - 0.5) * 0.8;
        mouseY = (e.clientY / window.innerHeight - 0.5) * 0.5;
    };
    window.addEventListener('pointermove', onPointerMove, { passive: true });

    const onThemeChange = () => {
        const dark = isDarkTheme();
        material.opacity = dark ? 0.55 : 0.35;
        gridMat.opacity = dark ? 0.075 : 0.05;
    };
    window.addEventListener('learncheck-theme-changed', onThemeChange);

    const onResize = () => {
        const w = container.clientWidth || 1200;
        const h = container.clientHeight || 600;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    };
    window.addEventListener('resize', onResize, { passive: true });

    let isVisible = true;
    let rafId = null;
    const clock = new THREE.Clock();

    const animate = () => {
        if (!isVisible) {
            rafId = null;
            return;
        }
        rafId = requestAnimationFrame(animate);
        const t = clock.getElapsedTime();

        const posArr = geometry.attributes.position.array;
        for (let i = 0; i < count; i++) {
            const idx = i * 3;
            posArr[idx + 1] = basePositions[idx + 1] + Math.sin(t * 0.9 + basePositions[idx] * 0.45) * 0.28;
        }
        geometry.attributes.position.needsUpdate = true;

        points.rotation.y += (mouseX * 0.25 - points.rotation.y) * 0.04;
        points.rotation.x += (-mouseY * 0.2 - points.rotation.x) * 0.04;
        gridMesh.rotation.z = Math.sin(t * 0.25) * 0.08;

        renderer.render(scene, camera);
    };

    observeVisibility(container, (visible) => {
        isVisible = visible;
        if (visible && !rafId && !prefersReducedMotion()) {
            animate();
        }
    });

    if (prefersReducedMotion()) {
        renderer.render(scene, camera);
    } else {
        animate();
    }
}

/**
 * 2. Interactive 3D Optical Prism & Orbital Rings (Guest Hero Showcase & Mini Dashboard Core)
 */
function initOrbitalPrism(container, compact = false) {
    const renderer = createSafeRenderer(container, true);
    if (!renderer) return;

    const scene = new THREE.Scene();
    const width = container.clientWidth || (compact ? 140 : 320);
    const height = container.clientHeight || (compact ? 140 : 220);

    const camera = new THREE.PerspectiveCamera(42, width / height, 0.1, 100);
    camera.position.set(0, 0, compact ? 4.3 : 3.9);

    // Warm studio lighting
    const ambientLight = new THREE.AmbientLight('#ffffff', 0.9);
    scene.add(ambientLight);

    const flameLight = new THREE.PointLight('#FF6B1A', 4.2, 18);
    flameLight.position.set(2.5, 2.2, 3);
    scene.add(flameLight);

    const amberLight = new THREE.PointLight('#FFB07A', 2.4, 15);
    amberLight.position.set(-2.5, -2.0, 2);
    scene.add(amberLight);

    const group = new THREE.Group();
    scene.add(group);

    // Core Optical Prism (Glass-like Icosahedron + Wireframe Cage)
    const coreGeo = new THREE.IcosahedronGeometry(0.95, 0);
    const coreMat = new THREE.MeshPhysicalMaterial({
        color: '#FF6B1A',
        emissive: '#7C2D12',
        emissiveIntensity: 0.45,
        roughness: 0.18,
        metalness: 0.2,
        transparent: true,
        opacity: 0.84,
        flatShading: true,
    });
    const coreMesh = new THREE.Mesh(coreGeo, coreMat);
    group.add(coreMesh);

    const wireGeo = new THREE.IcosahedronGeometry(1.12, 0);
    const wireMat = new THREE.MeshBasicMaterial({
        color: '#FFB07A',
        wireframe: true,
        transparent: true,
        opacity: 0.45,
    });
    const wireMesh = new THREE.Mesh(wireGeo, wireMat);
    group.add(wireMesh);

    // Orbital Rings (Physics Atom / Optical Waveguide feel)
    const ringGeo1 = new THREE.TorusGeometry(1.52, 0.022, 12, 64);
    const ringMat1 = new THREE.MeshBasicMaterial({
        color: '#FF6B1A',
        transparent: true,
        opacity: 0.72,
    });
    const ring1 = new THREE.Mesh(ringGeo1, ringMat1);
    ring1.rotation.x = Math.PI / 3;
    ring1.rotation.y = Math.PI / 6;
    group.add(ring1);

    const ringGeo2 = new THREE.TorusGeometry(1.75, 0.016, 12, 64);
    const ringMat2 = new THREE.MeshBasicMaterial({
        color: '#FBBF24',
        transparent: true,
        opacity: 0.48,
    });
    const ring2 = new THREE.Mesh(ringGeo2, ringMat2);
    ring2.rotation.x = -Math.PI / 3.2;
    ring2.rotation.y = -Math.PI / 5;
    group.add(ring2);

    // Orbiting Photon Spheres
    const photonGeo = new THREE.SphereGeometry(0.065, 14, 14);
    const photonMat = new THREE.MeshBasicMaterial({ color: '#FFF7ED' });
    const photon1 = new THREE.Mesh(photonGeo, photonMat);
    const photon2 = new THREE.Mesh(photonGeo, new THREE.MeshBasicMaterial({ color: '#FF6B1A' }));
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
                const dx = (e.clientX - prevX) * 0.012;
                const dy = (e.clientY - prevY) * 0.012;
                targetRotY += dx;
                targetRotX += dy;
                prevX = e.clientX;
                prevY = e.clientY;
            } else {
                const nx = ((e.clientX - rect.left) / Math.max(1, rect.width) - 0.5) * 0.85;
                const ny = ((e.clientY - rect.top) / Math.max(1, rect.height) - 0.5) * 0.55;
                targetRotY = nx;
                targetRotX = ny;
            }
        });
    }

    const onResize = () => {
        const w = container.clientWidth || width;
        const h = container.clientHeight || height;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    };
    window.addEventListener('resize', onResize, { passive: true });

    let isVisible = true;
    let rafId = null;
    const clock = new THREE.Clock();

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

    observeVisibility(container, (visible) => {
        isVisible = visible;
        if (visible && !rafId && !prefersReducedMotion()) {
            animate();
        }
    });

    if (prefersReducedMotion()) {
        renderer.render(scene, camera);
    } else {
        animate();
    }
}

/**
 * 3. GPU-Accelerated 3D Bento Tilt + Specular Cursor Sheen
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

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-three-hero-bg]').forEach((el) => initHeroAmbient(el));
    document.querySelectorAll('[data-three-prism]').forEach((el) => initOrbitalPrism(el, false));
    document.querySelectorAll('[data-three-mini-core]').forEach((el) => initOrbitalPrism(el, true));
    initBentoTiltCards();
});
