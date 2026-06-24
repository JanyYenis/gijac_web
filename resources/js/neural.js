/* GIJAC WEB — Hero Neural Network (Three.js) */
(function () {
    const canvas = document.getElementById('neural-canvas');
    if (!canvas || typeof THREE === 'undefined') return;

    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x050816, 0.025);

    const camera = new THREE.PerspectiveCamera(60, canvas.clientWidth / canvas.clientHeight, 0.1, 1000);
    camera.position.set(0, 0, 28);

    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);
    renderer.setClearColor(0x050816, 0);

    // Neurons
    const NODE_COUNT = 110;
    const NODES = [];
    const nodeGeo = new THREE.SphereGeometry(0.18, 12, 12);
    const colors = [0x3B82F6, 0x8B5CF6, 0x06B6D4, 0x67e8f9];
    const group = new THREE.Group();
    scene.add(group);

    for (let i = 0; i < NODE_COUNT; i++) {
        const mat = new THREE.MeshBasicMaterial({
            color: colors[i % colors.length],
            transparent: true, opacity: 0.85
        });
        const m = new THREE.Mesh(nodeGeo, mat);
        const r = 14 + Math.random() * 8;
        const theta = Math.random() * Math.PI * 2;
        const phi = Math.acos(2 * Math.random() - 1);
        m.position.set(
            r * Math.sin(phi) * Math.cos(theta),
            r * Math.sin(phi) * Math.sin(theta) * 0.55,
            r * Math.cos(phi) * 0.6
        );
        m.userData = {
            base: m.position.clone(),
            speed: 0.3 + Math.random() * 0.7,
            phase: Math.random() * Math.PI * 2,
            pulse: Math.random() * Math.PI * 2
        };
        group.add(m);
        NODES.push(m);
    }

    // Lines between nearby nodes
    const lineMat = new THREE.LineBasicMaterial({ color: 0x8B5CF6, transparent: true, opacity: 0.18 });
    const positions = [];
    const pairs = [];
    for (let i = 0; i < NODES.length; i++) {
        for (let j = i + 1; j < NODES.length; j++) {
            if (NODES[i].position.distanceTo(NODES[j].position) < 6) {
                positions.push(NODES[i].position.x, NODES[i].position.y, NODES[i].position.z);
                positions.push(NODES[j].position.x, NODES[j].position.y, NODES[j].position.z);
                pairs.push([i, j]);
            }
        }
    }
    const lineGeo = new THREE.BufferGeometry();
    lineGeo.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    const lines = new THREE.LineSegments(lineGeo, lineMat);
    group.add(lines);

    // Floating data particles
    const partGeo = new THREE.BufferGeometry();
    const partCount = 600;
    const pPos = new Float32Array(partCount * 3);
    for (let i = 0; i < partCount; i++) {
        pPos[i * 3] = (Math.random() - 0.5) * 70;
        pPos[i * 3 + 1] = (Math.random() - 0.5) * 40;
        pPos[i * 3 + 2] = (Math.random() - 0.5) * 40 - 8;
    }
    partGeo.setAttribute('position', new THREE.Float32BufferAttribute(pPos, 3));
    const partMat = new THREE.PointsMaterial({ color: 0x06B6D4, size: 0.08, transparent: true, opacity: 0.65 });
    const particles = new THREE.Points(partGeo, partMat);
    scene.add(particles);

    // Mouse interaction
    const mouse = { x: 0, y: 0, tx: 0, ty: 0 };
    window.addEventListener('mousemove', (e) => {
        mouse.tx = (e.clientX / window.innerWidth - 0.5) * 2;
        mouse.ty = (e.clientY / window.innerHeight - 0.5) * 2;
    });

    // Resize
    function resize() {
        const w = canvas.clientWidth, h = canvas.clientHeight;
        if (renderer.domElement.width !== w || renderer.domElement.height !== h) {
            renderer.setSize(w, h, false);
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
        }
    }
    window.addEventListener('resize', resize);

    const clock = new THREE.Clock();
    function animate() {
        const t = clock.getElapsedTime();
        mouse.x += (mouse.tx - mouse.x) * 0.04;
        mouse.y += (mouse.ty - mouse.y) * 0.04;

        group.rotation.y = t * 0.05 + mouse.x * 0.3;
        group.rotation.x = mouse.y * 0.18;

        // Pulse nodes near mouse direction
        NODES.forEach((n, i) => {
            n.userData.pulse += 0.04 * n.userData.speed;
            const s = 1 + Math.sin(n.userData.pulse) * 0.25;
            n.scale.setScalar(s);
            n.position.y = n.userData.base.y + Math.sin(t * n.userData.speed + n.userData.phase) * 0.3;
            n.material.opacity = 0.6 + Math.sin(n.userData.pulse) * 0.3;
        });

        // Update line positions
        const pos = lines.geometry.attributes.position.array;
        for (let k = 0; k < pairs.length; k++) {
            const [a, b] = pairs[k];
            pos[k * 6] = NODES[a].position.x;
            pos[k * 6 + 1] = NODES[a].position.y;
            pos[k * 6 + 2] = NODES[a].position.z;
            pos[k * 6 + 3] = NODES[b].position.x;
            pos[k * 6 + 4] = NODES[b].position.y;
            pos[k * 6 + 5] = NODES[b].position.z;
        }
        lines.geometry.attributes.position.needsUpdate = true;

        particles.rotation.y = t * 0.02;

        renderer.render(scene, camera);
        requestAnimationFrame(animate);
    }
    resize();
    animate();
})();
