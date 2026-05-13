<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuestra Galaxia Eterna 🌌</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Inter:wght@200;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --font-primary: 'Inter', sans-serif;
            --font-serif: 'Cinzel', serif;
            --glass-bg: rgba(5, 5, 15, 0.45);
            --glass-border: rgba(255, 255, 255, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            user-select: none;
        }

        body, html {
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: #000002;
            color: #ffffff;
            font-family: var(--font-primary);
        }

        #webgl-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            cursor: grab;
        }

        #webgl-container:active {
            cursor: grabbing;
        }

        .cinematic-vignette {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 2;
            background: radial-gradient(circle, transparent 30%, rgba(0,0,0,0.9) 100%);
        }

        /* UI LAYER */
        .ui-layer {
            position: fixed;
            inset: 0;
            z-index: 10;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem;
        }

        .ui-layer * {
            pointer-events: auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .galaxy-title h1 {
            font-family: var(--font-serif);
            font-weight: 400;
            font-size: 1.8rem;
            letter-spacing: 6px;
            color: #fff;
            text-transform: uppercase;
            text-shadow: 0 0 20px rgba(255,255,255,0.3);
            margin-bottom: 5px;
        }

        .galaxy-title p {
            font-size: 0.75rem;
            letter-spacing: 3px;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            font-weight: 200;
        }

        .btn-exit {
            padding: 12px 28px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(20px);
            color: #fff;
            border-radius: 100px;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-exit:hover {
            background: #fff;
            color: #000;
            box-shadow: 0 0 30px rgba(255,255,255,0.5);
            transform: translateY(-2px);
        }

        .footer-hud {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .interaction-guide {
            display: flex;
            gap: 20px;
            background: rgba(0,0,0,0.3);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.05);
            padding: 15px 25px;
            border-radius: 15px;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.6);
            letter-spacing: 1px;
        }

        .guide-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .guide-item i { color: #fff; font-size: 0.9rem; }

        .music-indicator {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            backdrop-filter: blur(15px);
            transition: all 0.3s;
        }
        
        .music-indicator:hover { transform: scale(1.1); border-color: #fff; }

        /* INFORMATION PANEL HUD */
        .info-panel {
            position: fixed;
            right: 2.5rem;
            top: 50%;
            transform: translateY(-50%) translateX(50px);
            width: 400px;
            background: linear-gradient(145deg, rgba(5,5,10,0.75) 0%, rgba(0,0,0,0.92) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-left: 1px solid rgba(255,255,255,0.2);
            box-shadow: -30px 30px 80px rgba(0,0,0,0.9);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            backdrop-filter: blur(30px);
            z-index: 20;
            opacity: 0;
            pointer-events: none;
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .info-panel.visible {
            transform: translateY(-50%) translateX(0);
            opacity: 1;
            pointer-events: auto;
        }

        .panel-close {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: none;
            border: none;
            color: rgba(255,255,255,0.4);
            font-size: 1.1rem;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .panel-close:hover { color: #fff; }

        .planet-tag {
            font-size: 0.7rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 600;
            color: var(--accent-color, #fff);
            margin-bottom: 10px;
            display: inline-block;
        }

        .panel-title {
            font-family: var(--font-serif);
            font-size: 2.4rem;
            font-weight: 400;
            margin-bottom: 1.5rem;
            color: #fff;
            letter-spacing: 2px;
            line-height: 1.2;
        }

        .panel-divider {
            width: 40px;
            height: 2px;
            background: var(--accent-color, #fff);
            margin-bottom: 2rem;
        }

        .panel-body {
            font-size: 0.95rem;
            line-height: 1.8;
            color: rgba(255,255,255,0.75);
            margin-bottom: 2.5rem;
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        .telemetry-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 2rem;
        }

        .telemetry-item { display: flex; flex-direction: column; }
        .tel-label { font-size: 0.6rem; text-transform: uppercase; letter-spacing: 2px; color: rgba(255,255,255,0.3); margin-bottom: 5px; }
        .tel-value { font-family: var(--font-serif); font-size: 1rem; color: #fff; letter-spacing: 1px; }

        /* GUARANTEED LOADER */
        #loader-screen {
            position: fixed;
            inset: 0;
            background-color: #000002;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: opacity 1s ease-out;
        }

        .loader-spinner {
            width: 50px;
            height: 50px;
            border: 2px solid rgba(255,255,255,0.05);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 1s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            margin-bottom: 2rem;
        }

        .loader-text {
            font-family: var(--font-serif);
            font-size: 0.9rem;
            letter-spacing: 6px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.8);
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .ui-layer { padding: 1.5rem; }
            .info-panel {
                width: calc(100% - 3rem);
                right: 1.5rem; left: 1.5rem; top: auto; bottom: 1.5rem;
                transform: translateY(50px); padding: 2rem;
            }
            .info-panel.visible { transform: translateY(0); }
            .interaction-guide { display: none; }
        }
    </style>
</head>
<body>

    <!-- SYSTEM LOADER (Guaranteed dismissal via pure JS) -->
    <div id="loader-screen">
        <div class="loader-spinner"></div>
        <p class="loader-text">Materializando Universo...</p>
    </div>

    <div id="webgl-container"></div>
    <div class="cinematic-vignette"></div>

    <!-- HUD INTERFACE -->
    <div class="ui-layer">
        <header>
            <div class="galaxy-title">
                <h1>Caelum Aeternum</h1>
                <p>El Universo de Nuestro Amor</p>
            </div>
            <a href="{{ url('/') }}" class="btn-exit">
                <i class="fas fa-globe"></i> Volver a la Tierra
            </a>
        </header>

        <div class="footer-hud">
            <div class="interaction-guide">
                <div class="guide-item"><i class="fas fa-mouse"></i><span>Arrastra para Rotar</span></div>
                <div class="guide-item"><i class="fas fa-arrows-alt-v"></i><span>Rueda para Zoom</span></div>
                <div class="guide-item"><i class="fas fa-hand-pointer"></i><span>Haz clic en un Astro</span></div>
            </div>
            
            <div class="music-indicator" id="music-toggle" title="Activar Música">
                <i class="fas fa-volume-up" id="music-icon"></i>
            </div>
        </div>
    </div>

    <!-- INFO BOARD -->
    <div class="info-panel" id="planet-hud">
        <button class="panel-close" id="hud-close-btn"><i class="fas fa-times"></i></button>
        <span class="planet-tag" id="hud-tag">CELESTE</span>
        <h2 class="panel-title" id="hud-title">Planeta</h2>
        <div class="panel-divider" id="hud-divider"></div>
        <p class="panel-body" id="hud-desc">Descripción del astro.</p>

        <div class="telemetry-grid">
            <div class="telemetry-item"><span class="tel-label">Coordenadas</span><span class="tel-value" id="hud-coords">N/A</span></div>
            <div class="telemetry-item"><span class="tel-label">Fase Orbital</span><span class="tel-value" id="hud-phase">N/A</span></div>
            <div class="telemetry-item"><span class="tel-label">Luminosidad</span><span class="tel-value" id="hud-lum">N/A</span></div>
            <div class="telemetry-item"><span class="tel-label">Constelación</span><span class="tel-value">Amoris</span></div>
        </div>
    </div>

    <audio id="space-sound" loop>
        <source src="{{ asset('Tiago PZK - Bemaste (Official Video).mp3') }}" type="audio/mpeg">
    </audio>

    <!-- SINGLE COMPRESSED BULLETPROOF DEPENDENCY -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    <script>
        // ======================================================
        // 1. COSMOS & PLANET DATA SCHEMAS
        // ======================================================
        const planetConfigs = [
            {
                name: "Amor Primordial",
                tag: "NÚCLEO • ORIGEN",
                color: "#ff2a6d",
                desc: "Este mundo orbita más cerca del centro gravitacional. Una geosfera ardiente cubierta de océanos de magma y atmósferas luminiscentes que nacieron el 14 de febrero de 2025. La temperatura es extrema, reflejando la inmensa pasión de nuestro inicio.",
                coords: "RA 14h 02m / D +25°",
                phase: "Estelar",
                lum: "Fuego Profundo"
            },
            {
                name: "Aeterna Aventura",
                tag: "GIGANTE GASEOSO",
                color: "#ffaa00",
                desc: "Un gigante gaseoso masivo envuelto en densas bandas doradas y cobrizas formadas por vientos de risa y complicidad. Posee tormentas permanentes de alegría que nunca se disipan. Cada banda representa un viaje juntos.",
                coords: "RA 15h 10m / D +12°",
                phase: "Estable",
                lum: "Brillo Solar"
            },
            {
                name: "Lumina Risas",
                tag: "BIO-LUMINESCENTE",
                color: "#a12cff",
                desc: "Cubierto por completo de selvas bioluminiscentes de tonalidades lavanda y púrpura que vibran cada vez que sonríes. El aire aquí contiene una pureza inexplicable que relaja el espíritu de cualquier visitante cósmico.",
                coords: "RA 16h 44m / D -05°",
                phase: "Armónica",
                lum: "Fluorescente"
            },
            {
                name: "Nebula Sueños",
                tag: "ANILLOS DE CRISTAL",
                color: "#00d2ff",
                desc: "El planeta más visualmente impactante de la galaxia. Un orbe de hielo cian cristalino rodeado por anillos dobles superdensos de polvo de diamantes y memorias congeladas. Aquí guardamos los deseos más puros compartidos.",
                coords: "RA 18h 30m / D -22°",
                phase: "Resonancia",
                lum: "Gélida/Iridiscente"
            },
            {
                name: "Infinitum Futuro",
                tag: "TERRAFORMADO • DESTINO",
                color: "#00ff88",
                desc: "El horizonte final y el más próspero. Una super-tierra verde esmeralda con vastos océanos de agua pura y continentes vírgenes listos para ser construidos paso a paso. Representa el mañana que edificamos con nuestras manos.",
                coords: "RA 20h 55m / D +45°",
                phase: "Perpetua",
                lum: "Plena"
            }
        ];

        // ======================================================
        // 2. CORE GRAPHICS ENGINE & CONTROLLER MATRICES
        // ======================================================
        let scene, camera, renderer;
        let galaxyParticles, coreMesh;
        const planetsArray = [];
        const objectsToIntersect = [];
        const raycaster = new THREE.Raycaster();
        const mouse = new THREE.Vector2();

        // --- NATIVE INPUT SYSTEM CONFIG (REPLACES ORBITCONTROLS) ---
        let cameraRadius = 38;
        let cameraPhi = Math.PI / 3; // Elevation Angle
        let cameraTheta = Math.PI / 4; // Rotation Angle

        let targetRadius = 24; // Final zoom of fly-in
        let targetPhi = Math.PI / 3;
        let targetTheta = Math.PI / 4;

        let isDragging = false;
        let prevMousePosition = { x: 0, y: 0 };
        let selectedPlanet = null;

        const targetLookAt = new THREE.Vector3(0, 0, 0);
        const currentLookAt = new THREE.Vector3(0, 0, 0);

        // Galaxy Mathematical Configuration
        const galaxyParams = {
            count: 45000,
            radius: 24,
            branches: 4,
            spin: 1.4,
            randomness: 0.52,
            insideColor: '#ffca99',
            outsideColor: '#13092b'
        };

        window.galaxyClock = new THREE.Clock();

        // Run everything inside a safe block
        try {
            init();
            animate();
        } catch (err) {
            console.error("Engine Crash Safely Blocked:", err);
            // Ensure loader goes away even on crash
            document.getElementById('loader-screen').style.display = 'none';
        }

        function init() {
            const container = document.getElementById('webgl-container');
            
            scene = new THREE.Scene();
            scene.fog = new THREE.FogExp2('#000002', 0.018);

            camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 1000);
            // Start camera in deep intergalactic space
            camera.position.set(40, 40, 40);

            renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
            renderer.setSize(window.innerWidth, window.innerHeight);
            renderer.toneMapping = THREE.ACESFilmicToneMapping;
            renderer.toneMappingExposure = 1.25;
            container.appendChild(renderer.domElement);

            // Light system
            scene.add(new THREE.AmbientLight('#15151f', 1.2));
            const coreLight = new THREE.PointLight('#ffaa55', 10, 50);
            scene.add(coreLight);

            // Generate galactic star systems
            generateSpiralGalaxy();
            generateCentralCore();
            generate3DProceduralPlanets();

            // Setup event bindings
            window.addEventListener('resize', onWindowResize);
            setupNativeInteractions(container);

            // --- SAFE & INSTANT LOADER DISMISSAL ---
            requestAnimationFrame(() => {
                setTimeout(() => {
                    const loader = document.getElementById('loader-screen');
                    if (loader) {
                        loader.style.opacity = '0';
                        setTimeout(() => loader.style.display = 'none', 1000);
                    }
                }, 300);
            });
        }

        // ======================================================
        // 3. CORE GEOMETRY GENERATORS (100% PROCEDURAL CODE)
        // ======================================================

        function generateSpiralGalaxy() {
            const geom = new THREE.BufferGeometry();
            const pos = new Float32Array(galaxyParams.count * 3);
            const col = new Float32Array(galaxyParams.count * 3);

            const colIn = new THREE.Color(galaxyParams.insideColor);
            const colOut = new THREE.Color(galaxyParams.outsideColor);

            for (let i = 0; i < galaxyParams.count; i++) {
                const i3 = i * 3;
                const rad = Math.random() * galaxyParams.radius;
                const spin = rad * galaxyParams.spin;
                const branch = ((i % galaxyParams.branches) / galaxyParams.branches) * Math.PI * 2;

                // Math power randomness for cosmic cluster effect
                const rx = Math.pow(Math.random(), 4) * (Math.random() < 0.5 ? 1 : -1) * galaxyParams.randomness * rad;
                const ry = Math.pow(Math.random(), 4) * (Math.random() < 0.5 ? 1 : -1) * galaxyParams.randomness * rad;
                const rz = Math.pow(Math.random(), 4) * (Math.random() < 0.5 ? 1 : -1) * galaxyParams.randomness * rad;

                pos[i3]     = Math.cos(branch + spin) * rad + rx;
                pos[i3 + 1] = ry; // Y scatter (vertical disk depth)
                pos[i3 + 2] = Math.sin(branch + spin) * rad + rz;

                const mixCol = colIn.clone().lerp(colOut, rad / galaxyParams.radius);
                
                // Random interstellar nebula gases
                if (i % 10 === 0) mixCol.add(new THREE.Color('#ff0066').multiplyScalar(0.3));
                if (i % 15 === 0) mixCol.add(new THREE.Color('#00ccff').multiplyScalar(0.3));

                col[i3]     = mixCol.r;
                col[i3 + 1] = mixCol.g;
                col[i3 + 2] = mixCol.b;
            }

            geom.setAttribute('position', new THREE.BufferAttribute(pos, 3));
            geom.setAttribute('color', new THREE.BufferAttribute(col, 3));

            const mat = new THREE.PointsMaterial({
                size: 0.014,
                sizeAttenuation: true,
                depthWrite: false,
                blending: THREE.AdditiveBlending,
                vertexColors: true,
                transparent: true,
                map: createSmoothStarSprite()
            });

            galaxyParticles = new THREE.Points(geom, mat);
            scene.add(galaxyParticles);
        }

        function createSmoothStarSprite() {
            const canvas = document.createElement('canvas');
            canvas.width = 16; canvas.height = 16;
            const ctx = canvas.getContext('2d');
            const grad = ctx.createRadialGradient(8,8,0, 8,8,8);
            grad.addColorStop(0, 'rgba(255,255,255,1)');
            grad.addColorStop(0.2, 'rgba(255,255,255,0.8)');
            grad.addColorStop(0.5, 'rgba(255,255,255,0.15)');
            grad.addColorStop(1, 'rgba(255,255,255,0)');
            ctx.fillStyle = grad;
            ctx.fillRect(0,0,16,16);
            return new THREE.CanvasTexture(canvas);
        }

        function generateCentralCore() {
            coreMesh = new THREE.Mesh(
                new THREE.SphereGeometry(1.5, 32, 32),
                new THREE.MeshBasicMaterial({ color: '#ffffff', transparent: true, blending: THREE.AdditiveBlending })
            );
            scene.add(coreMesh);

            const halo = new THREE.Mesh(
                new THREE.SphereGeometry(3.0, 32, 32),
                new THREE.MeshBasicMaterial({ color: '#ff9c44', transparent: true, opacity: 0.2, side: THREE.BackSide, blending: THREE.AdditiveBlending })
            );
            scene.add(halo);
        }

        function generate3DProceduralPlanets() {
            const orbits = [6.5, 9.5, 13.0, 16.5, 20.0];
            const sizes = [0.52, 0.85, 0.72, 0.90, 1.0];

            planetConfigs.forEach((c, i) => {
                const r = orbits[i];
                const s = sizes[i];
                const texture = generateNoiseTexture(c.color, i);

                const p = new THREE.Mesh(
                    new THREE.SphereGeometry(s, 64, 64),
                    new THREE.MeshStandardMaterial({ map: texture, roughness: 0.75, metalness: 0.15, bumpMap: texture, bumpScale: 0.04 })
                );

                const startAngle = Math.random() * Math.PI * 2;
                p.userData = { id: i, speed: 0.002 - (i * 0.0003), angle: startAngle, dist: r, config: c };

                // Dynamic ice rings for Planet 3
                if (i === 3) {
                    const ring = new THREE.Mesh(
                        new THREE.RingGeometry(s * 1.4, s * 2.5, 64),
                        new THREE.MeshBasicMaterial({ color: c.color, side: THREE.DoubleSide, transparent: true, opacity: 0.3, blending: THREE.AdditiveBlending })
                    );
                    ring.rotation.x = Math.PI / 2.3;
                    p.add(ring);
                }

                // Soft atmospheric scatter halo
                const atmos = new THREE.Mesh(
                    new THREE.SphereGeometry(s * 1.12, 32, 32),
                    new THREE.MeshBasicMaterial({ color: c.color, transparent: true, opacity: 0.12, side: THREE.BackSide, blending: THREE.AdditiveBlending })
                );
                p.add(atmos);

                scene.add(p);
                planetsArray.push(p);
                objectsToIntersect.push(p);
            });
        }

        function generateNoiseTexture(color, type) {
            const canvas = document.createElement('canvas');
            canvas.width = 256; canvas.height = 128;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#05050a';
            ctx.fillRect(0, 0, 256, 128);

            const baseColor = new THREE.Color(color);

            if (type === 1 || type === 3) { // GAS GIANTS
                for (let y = 0; y < 128; y += 2) {
                    const mul = 0.3 + Math.random() * 0.7;
                    const c = baseColor.clone().multiplyScalar(mul);
                    ctx.fillStyle = `#${c.getHexString()}`;
                    ctx.fillRect(0, y, 256, 2);
                }
            } else { // TERRESTRIAL PATTERNS
                for (let i = 0; i < 300; i++) {
                    const x = Math.random() * 256;
                    const y = Math.random() * 128;
                    const r = Math.random() * 14 + 3;
                    const mul = 0.2 + Math.random() * 0.8;
                    const grad = ctx.createRadialGradient(x, y, 0, x, y, r);
                    const c = baseColor.clone().multiplyScalar(mul);
                    grad.addColorStop(0, `rgba(${Math.floor(c.r*255)},${Math.floor(c.g*255)},${Math.floor(c.b*255)},0.8)`);
                    grad.addColorStop(1, 'rgba(0,0,0,0)');
                    ctx.fillStyle = grad;
                    ctx.beginPath(); ctx.arc(x,y,r,0,Math.PI*2); ctx.fill();
                }
            }
            return new THREE.CanvasTexture(canvas);
        }

        // ======================================================
        // 4. INPUT SYSTEMS & CAMERA INTERPOLATORS (ZERO-DEP)
        // ======================================================

        function setupNativeInteractions(container) {
            // Drag to Rotate
            container.addEventListener('mousedown', (e) => {
                isDragging = true;
                prevMousePosition = { x: e.clientX, y: e.clientY };
            });

            window.addEventListener('mousemove', (e) => {
                if (!isDragging) return;
                const dx = e.clientX - prevMousePosition.x;
                const dy = e.clientY - prevMousePosition.y;

                // Map mouse deltas to spherical coordinate offsets
                targetTheta -= dx * 0.005;
                targetPhi = Math.max(0.1, Math.min(Math.PI / 1.9, targetPhi + dy * 0.005));

                prevMousePosition = { x: e.clientX, y: e.clientY };
            });

            window.addEventListener('mouseup', () => { isDragging = false; });

            // Scroll to Zoom
            window.addEventListener('wheel', (e) => {
                // Tweak targetRadius based on scroll delta
                targetRadius = Math.max(6, Math.min(55, targetRadius + e.deltaY * 0.03));
            }, { passive: true });

            // Touch Support for mobile
            container.addEventListener('touchstart', (e) => {
                if (e.touches.length > 0) {
                    isDragging = true;
                    prevMousePosition = { x: e.touches[0].clientX, y: e.touches[0].clientY };
                }
            }, { passive: true });

            container.addEventListener('touchmove', (e) => {
                if (!isDragging || e.touches.length === 0) return;
                const dx = e.touches[0].clientX - prevMousePosition.x;
                const dy = e.touches[0].clientY - prevMousePosition.y;
                targetTheta -= dx * 0.008;
                targetPhi = Math.max(0.1, Math.min(Math.PI / 1.9, targetPhi + dy * 0.008));
                prevMousePosition = { x: e.touches[0].clientX, y: e.touches[0].clientY };
            }, { passive: true });

            container.addEventListener('touchend', () => { isDragging = false; });

            // CLICK DETECTION (RAYCASTING)
            container.addEventListener('click', (e) => {
                // If dragged significantly, do not register as a static click to select planet
                if (Math.abs(e.clientX - prevMousePosition.x) > 5) return;

                mouse.x = (e.clientX / window.innerWidth) * 2 - 1;
                mouse.y = -(e.clientY / window.innerHeight) * 2 + 1;

                raycaster.setFromCamera(mouse, camera);
                const hits = raycaster.intersectObjects(objectsToIntersect);

                if (hits.length > 0) {
                    focusPlanet(hits[0].object);
                } else {
                    unfocusPlanet();
                }
            });
        }

        function focusPlanet(planet) {
            selectedPlanet = planet;
            const c = planet.userData.config;

            // Display HUD smoothly
            const hud = document.getElementById('planet-hud');
            document.getElementById('hud-title').innerText = c.name;
            document.getElementById('hud-tag').innerText = c.tag;
            document.getElementById('hud-desc').innerText = c.desc;
            document.getElementById('hud-coords').innerText = c.coords;
            document.getElementById('hud-phase').innerText = c.phase;
            document.getElementById('hud-lum').innerText = c.lum;
            hud.style.setProperty('--accent-color', c.color);
            document.getElementById('hud-divider').style.backgroundColor = c.color;
            hud.classList.add('visible');
        }

        function unfocusPlanet() {
            selectedPlanet = null;
            document.getElementById('planet-hud').classList.remove('visible');
        }

        document.getElementById('hud-close-btn').addEventListener('click', unfocusPlanet);

        // ======================================================
        // 5. CINEMATIC RENDERING & INTERPOLATION LOOP
        // ======================================================

        function animate() {
            requestAnimationFrame(animate);
            const delta = window.galaxyClock.getDelta();
            const elapsed = window.galaxyClock.getElapsedTime();

            // 1. Auto galactic slow rotation
            if (galaxyParticles) galaxyParticles.rotation.y = elapsed * 0.025;
            if (coreMesh) {
                const scale = 1 + Math.sin(elapsed * 1.8) * 0.06;
                coreMesh.scale.set(scale, scale, scale);
                coreMesh.rotation.y += 0.005;
            }

            // 2. Planetary Orbits
            planetsArray.forEach((p) => {
                const d = p.userData;
                d.angle += d.speed * 0.6;

                // If not selected, perform typical orbit loop
                if (selectedPlanet !== p) {
                    p.position.x = Math.cos(d.angle) * d.dist;
                    p.position.z = Math.sin(d.angle) * d.dist;
                    p.rotation.y += 0.008;
                }
            });

            // 3. ADVANCED CINEMATIC CAMERA INTERPOLATION (LERPING)
            const lerpFactor = 0.07; // Smoothing ease speed

            if (selectedPlanet) {
                // CAMERA FOCUS MODE: Lock target coordinate onto physical planet position
                targetLookAt.copy(selectedPlanet.position);
                
                // Compute absolute close-up vector looking down at planet
                const zoomVector = new THREE.Vector3(2.6, 1.5, 2.6);
                const absoluteTargetCamPos = selectedPlanet.position.clone().add(zoomVector);

                // Perform direct vector interpolation
                camera.position.lerp(absoluteTargetCamPos, lerpFactor);
            } else {
                // FREE FLIGHT MODE: Rotate camera based on spherical coordinates
                targetLookAt.set(0, 0, 0);

                // Smoothly ease input metrics to targets (damped smooth transition)
                cameraRadius += (targetRadius - cameraRadius) * lerpFactor;
                cameraPhi += (targetPhi - cameraPhi) * lerpFactor;
                cameraTheta += (targetTheta - cameraTheta) * lerpFactor;

                // Convert Spherical Coords to 3D Cartesian vector
                const freeCamPos = new THREE.Vector3(
                    cameraRadius * Math.sin(cameraPhi) * Math.sin(cameraTheta),
                    cameraRadius * Math.cos(cameraPhi),
                    cameraRadius * Math.sin(cameraPhi) * Math.cos(cameraTheta)
                );

                camera.position.lerp(freeCamPos, lerpFactor);
            }

            // Smoothly transition current viewport focus target
            currentLookAt.lerp(targetLookAt, lerpFactor);
            camera.lookAt(currentLookAt);

            // Render viewport
            if (renderer && scene && camera) {
                renderer.render(scene, camera);
            }
        }

        function onWindowResize() {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        }

        // ======================================================
        // 6. MUSIC PLAYER INTEGRATION
        // ======================================================
        const audio = document.getElementById('space-sound');
        const toggle = document.getElementById('music-toggle');
        const icon = document.getElementById('music-icon');
        let isMuted = true;

        window.addEventListener('click', () => {
            if (isMuted && audio) {
                audio.volume = 0.5;
                audio.play().then(() => {
                    isMuted = false;
                    if (icon) icon.className = 'fas fa-volume-up';
                }).catch(() => {});
            }
        }, { once: true });

        if (toggle) {
            toggle.addEventListener('click', (e) => {
                e.stopPropagation(); // Prevent unfocus triggering from click
                if (audio.paused) {
                    audio.play();
                    if (icon) icon.className = 'fas fa-volume-up';
                } else {
                    audio.pause();
                    if (icon) icon.className = 'fas fa-volume-mute';
                }
            });
        }

    </script>
</body>
</html>
