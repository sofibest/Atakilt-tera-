<?php
session_start();

// Christmas celebration styles
$techniques = ['tree', 'snow', 'ornaments', 'lights', 'gifts', 'reindeer', 'candycane', 'star', 'bell', 'fireplace'];

if (!isset($_SESSION['last_open'])) {
    $_SESSION['last_open'] = 0;
    $_SESSION['tech_index'] = -1;
}

if (isset($_POST['action']) && $_POST['action'] === 'open_box') {
    header('Content-Type: application/json');

    $now = time();
    $timeSinceLast = $now - $_SESSION['last_open'];

    if ($_SESSION['last_open'] != 0 && $timeSinceLast < 120) {
        echo json_encode(['error' => 'Box is not ready yet. Wait ' . (120 - $timeSinceLast) . ' seconds.']);
        exit;
    }

    $_SESSION['last_open'] = $now;
    $_SESSION['tech_index'] = ($_SESSION['tech_index'] + 1) % count($techniques);
    $technique = $techniques[$_SESSION['tech_index']];

    // Motivational quote (same as before)
    $quote = 'Keep going, you are amazing!';
    $author = 'Unknown';
    $apiUrl = 'https://api.quotable.io/random';
    $context = stream_context_create(['http' => ['timeout' => 3]]);
    $response = @file_get_contents($apiUrl, false, $context);
    if ($response !== false) {
        $data = json_decode($response, true);
        if (isset($data['content'], $data['author'])) {
            $quote = $data['content'];
            $author = $data['author'];
        }
    } else {
        $localQuotes = [
            ['content' => 'You are stronger than you think.', 'author' => 'Unknown'],
            ['content' => 'Believe you can and you’re halfway there.', 'author' => 'Theodore Roosevelt'],
            ['content' => 'Every minute counts. You did it!', 'author' => 'Motivation'],
            ['content' => 'Small steps lead to big changes.', 'author' => 'Anonymous'],
            ['content' => 'You just won 2 minutes of freedom!', 'author' => 'Gift Box']
        ];
        $idx = array_rand($localQuotes);
        $quote = $localQuotes[$idx]['content'];
        $author = $localQuotes[$idx]['author'];
    }

    echo json_encode([
        'technique' => $technique,
        'quote'     => $quote,
        'author'    => $author
    ]);
    exit;
}

$now = time();
$elapsed = $now - $_SESSION['last_open'];
$remaining = max(0, 120 - $elapsed);
if ($_SESSION['last_open'] == 0) $remaining = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎄 Christmas Gift Box · 2‑Minute Celebration</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background: linear-gradient(145deg, #0a2f44 0%, #021c2b 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
            margin: 0;
            padding: 16px;
        }
        .container {
            background: rgba(0,20,30,0.7);
            backdrop-filter: blur(12px);
            border-radius: 48px;
            padding: 40px 32px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.8), inset 0 1px 2px rgba(255,255,255,0.1);
            border: 1px solid rgba(255,215,0,0.15);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        h1 {
            font-size: 2.4rem;
            font-weight: 600;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #f5e7b2, #ff4d4d);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 16px;
            text-shadow: 0 2px 5px rgba(255,215,0,0.3);
        }
        .timer-panel {
            background: rgba(10, 20, 30, 0.7);
            border-radius: 100px;
            padding: 16px 24px;
            display: inline-block;
            margin: 20px 0 30px;
            border: 1px solid #ff4d4d55;
            box-shadow: 0 8px 0 #0a0f14;
        }
        .timer-label {
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #b9c7d9;
        }
        #timer {
            font-size: 4.5rem;
            font-weight: 800;
            font-family: 'Courier New', monospace;
            line-height: 1.2;
            background: linear-gradient(180deg, #fff, #ff4d4d);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 20px #ff4d4d;
        }
        .box-wrapper {
            perspective: 1200px;
            margin: 40px 0;
        }
        .gift-box {
            width: 240px;
            height: 240px;
            margin: 0 auto;
            background: radial-gradient(circle at 30% 30%, #ff4d4d, #b30000);
            border-radius: 32px;
            box-shadow: 0 20px 30px rgba(0,0,0,0.6), inset 0 -8px 0 #8b0000, inset 0 8px 10px #ffb3b3;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, filter 0.3s;
            border: 4px solid #ffd700;
            position: relative;
        }
        .gift-box::before {
            content: "🎁";
            font-size: 5rem;
            filter: drop-shadow(2px 4px 6px black);
        }
        .gift-box .ribbon {
            width: 100%;
            height: 16px;
            background: #2e8b57;
            margin: 8px 0;
            border-radius: 20px;
            box-shadow: 0 4px 0 #1e5a3a;
        }
        .gift-box.disabled {
            filter: grayscale(0.6) brightness(0.7);
            cursor: not-allowed;
            transform: scale(0.98);
            box-shadow: 0 10px 15px rgba(0,0,0,0.4), inset 0 -4px 0 #5e4510;
        }
        .gift-box:not(.disabled):hover {
            transform: scale(1.05) rotate(1deg);
            box-shadow: 0 25px 35px -8px #ffd700;
        }
        .open-hint {
            color: #ffd700;
            font-weight: 500;
            margin-top: 12px;
            font-size: 1.2rem;
            text-shadow: 0 2px 5px black;
        }
        /* Modal for 3D Christmas scene */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(8px);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal-content {
            width: 90vw;
            height: 80vh;
            max-width: 1200px;
            background: #0a1a2a;
            border-radius: 32px;
            border: 3px solid #ffd700;
            box-shadow: 0 30px 60px rgba(255,215,0,0.5);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        #celebration-canvas-container {
            flex: 1;
            width: 100%;
            background: #0a1a2a;
        }
        .overlay-text {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, transparent 100%);
            color: white;
            padding: 40px 30px 30px;
            text-align: center;
            pointer-events: none;
        }
        .quote-text {
            font-size: 2rem;
            font-weight: 300;
            font-style: italic;
            color: #fff3d1;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px #ff4d4d;
        }
        .quote-author {
            font-size: 1.3rem;
            color: #ffd700;
            margin-bottom: 10px;
        }
        .technique-badge {
            background: #ff4d4d;
            color: #fff;
            padding: 8px 30px;
            border-radius: 40px;
            font-weight: bold;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 1rem;
            box-shadow: 0 0 20px #ffd700;
        }
        .close-btn {
            position: absolute;
            top: 20px; right: 25px;
            font-size: 3rem;
            color: #aaa;
            cursor: pointer;
            transition: color 0.2s;
            z-index: 2000;
            line-height: 1;
            background: rgba(0,0,0,0.3);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255,215,0,0.3);
        }
        .close-btn:hover {
            color: gold;
            background: rgba(0,0,0,0.5);
        }
    </style>
    <!-- Three.js import -->
    <script type="importmap">
        {
            "imports": {
                "three": "https://unpkg.com/three@0.128.0/build/three.module.js"
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1"></script>
</head>
<body>
    <div class="container">
        <h1>🎄 CHRISTMAS GIFT BOX 🎄</h1>
        <div class="timer-panel">
            <div class="timer-label">Next opening in</div>
            <div id="timer">--:--</div>
        </div>
        <div class="box-wrapper">
            <div id="giftBox" class="gift-box <?php echo $remaining > 0 ? 'disabled' : ''; ?>">
                <div class="ribbon"></div>
                <div class="ribbon" style="width: 60%; background: #ffd700;"></div>
            </div>
        </div>
        <div class="open-hint" id="hint">
            <?php echo $remaining > 0 ? '⏳ Wait for the timer...' : '🎉 Tap the box!'; ?>
        </div>
    </div>

    <!-- Celebration Modal -->
    <div id="celebModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" id="closeModal">&times;</span>
            <div id="celebration-canvas-container"></div>
            <div class="overlay-text">
                <div id="quoteDisplay" class="quote-text"></div>
                <div id="quoteAuthor" class="quote-author"></div>
                <div id="techBadge" class="technique-badge"></div>
            </div>
        </div>
    </div>

    <script type="module">
        import * as THREE from 'three';
        import { OrbitControls } from 'https://unpkg.com/three@0.128.0/examples/jsm/controls/OrbitControls.js';

        // --- Core UI (same as before) ---
        (function() {
            let remainingSeconds = <?php echo $remaining; ?>;
            const timerElement = document.getElementById('timer');
            const giftBox = document.getElementById('giftBox');
            const hint = document.getElementById('hint');
            const modal = document.getElementById('celebModal');
            const closeModalBtn = document.getElementById('closeModal');
            const quoteDisplay = document.getElementById('quoteDisplay');
            const quoteAuthor = document.getElementById('quoteAuthor');
            const techBadge = document.getElementById('techBadge');

            let countdownInterval;
            let boxEnabled = (remainingSeconds === 0);

            function updateTimerDisplay() {
                const mins = Math.floor(remainingSeconds / 60);
                const secs = remainingSeconds % 60;
                timerElement.textContent = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
            }

            function startCountdown() {
                if (countdownInterval) clearInterval(countdownInterval);
                countdownInterval = setInterval(() => {
                    if (remainingSeconds > 0) {
                        remainingSeconds--;
                        updateTimerDisplay();
                        if (remainingSeconds === 0) {
                            enableBox();
                        }
                    }
                }, 1000);
            }

            function enableBox() {
                boxEnabled = true;
                giftBox.classList.remove('disabled');
                hint.innerHTML = '🎉 Tap the box!';
            }

            function disableBox() {
                boxEnabled = false;
                giftBox.classList.add('disabled');
                hint.innerHTML = '⏳ Wait for the timer...';
            }

            if (remainingSeconds > 0) {
                disableBox();
            } else {
                enableBox();
            }
            updateTimerDisplay();
            startCountdown();

            giftBox.addEventListener('click', function() {
                if (!boxEnabled) {
                    alert('The box is not ready yet. Be patient! 😊');
                    return;
                }

                boxEnabled = false;
                giftBox.classList.add('disabled');
                hint.innerHTML = '⏳ Opening...';

                fetch(window.location.href, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=open_box'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        location.reload();
                        return;
                    }

                    showCelebration(data.technique, data.quote, data.author);

                    remainingSeconds = 120;
                    updateTimerDisplay();
                    disableBox();
                })
                .catch(err => {
                    console.error(err);
                    alert('Something went wrong. Please try again.');
                    location.reload();
                });
            });

            closeModalBtn.addEventListener('click', () => {
                modal.style.display = 'none';
                stop3D();
            });
            window.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.style.display = 'none';
                    stop3D();
                }
            });

            // --- 3D Scene variables ---
            let scene, camera, renderer, animationId, controls;
            let objects = [];

            function stop3D() {
                if (animationId) {
                    cancelAnimationFrame(animationId);
                    animationId = null;
                }
                if (renderer) {
                    renderer.dispose();
                    renderer.forceContextLoss?.();
                    renderer.domElement?.remove();
                }
                const container = document.getElementById('celebration-canvas-container');
                while (container.firstChild) container.removeChild(container.firstChild);
                if (scene) {
                    scene.traverse(obj => {
                        if (obj.geometry) obj.geometry.dispose();
                        if (obj.material) {
                            if (Array.isArray(obj.material)) obj.material.forEach(m => m.dispose());
                            else obj.material.dispose();
                        }
                    });
                }
                scene = null;
                camera = null;
                renderer = null;
                objects = [];
            }

            function init3D(technique) {
                const container = document.getElementById('celebration-canvas-container');
                scene = new THREE.Scene();
                scene.background = new THREE.Color(0x0a1a2a); // dark blue night

                camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 1000);
                camera.position.set(0, 2, 12);

                renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
                renderer.setSize(container.clientWidth, container.clientHeight);
                renderer.setPixelRatio(window.devicePixelRatio);
                container.appendChild(renderer.domElement);

                controls = new OrbitControls(camera, renderer.domElement);
                controls.enableDamping = true;
                controls.autoRotate = true;
                controls.autoRotateSpeed = 0.5;
                controls.enableZoom = true;
                controls.enablePan = false;
                controls.maxPolarAngle = Math.PI / 2;

                // Lighting
                const ambientLight = new THREE.AmbientLight(0x404060);
                scene.add(ambientLight);
                
                const dirLight = new THREE.DirectionalLight(0xffffff, 1);
                dirLight.position.set(5, 10, 7);
                scene.add(dirLight);
                
                const pointLight = new THREE.PointLight(0xffaa00, 0.8, 20);
                pointLight.position.set(-2, 3, 4);
                scene.add(pointLight);

                // Ground (snow)
                const groundGeo = new THREE.CircleGeometry(20, 32);
                const groundMat = new THREE.MeshStandardMaterial({ color: 0xe0f0ff, roughness: 0.8, emissive: 0x112233 });
                const ground = new THREE.Mesh(groundGeo, groundMat);
                ground.rotation.x = -Math.PI / 2;
                ground.position.y = -1;
                scene.add(ground);

                // Add a few distant trees or stars? We'll let technique handle it.

                createChristmasScene(technique);

                function animate() {
                    animationId = requestAnimationFrame(animate);
                    updateChristmasObjects(technique);
                    controls.update();
                    renderer.render(scene, camera);
                }
                animate();

                window.addEventListener('resize', onWindowResize);
                function onWindowResize() {
                    const width = container.clientWidth;
                    const height = container.clientHeight;
                    renderer.setSize(width, height);
                    camera.aspect = width / height;
                    camera.updateProjectionMatrix();
                }
            }

            // ----- Christmas scene builder -----
            function createChristmasScene(technique) {
                // Clear previous objects (except ground and lights)
                if (scene) {
                    const toRemove = [];
                    scene.traverse(obj => {
                        if (obj.isMesh && obj !== ground && !obj.isLight) toRemove.push(obj);
                    });
                    toRemove.forEach(obj => scene.remove(obj));
                }
                objects = [];

                // Helper to add a simple tree at position
                function addTree(x, z, scale = 1) {
                    const group = new THREE.Group();
                    
                    // trunk
                    const trunkGeo = new THREE.CylinderGeometry(0.2 * scale, 0.3 * scale, 1 * scale);
                    const trunkMat = new THREE.MeshStandardMaterial({ color: 0x8B4513 });
                    const trunk = new THREE.Mesh(trunkGeo, trunkMat);
                    trunk.position.y = 0.5 * scale;
                    group.add(trunk);
                    
                    // layers (3 green cones)
                    const greenMat = new THREE.MeshStandardMaterial({ color: 0x2e8b57 });
                    const layer1 = new THREE.Mesh(new THREE.ConeGeometry(0.8 * scale, 1 * scale, 8), greenMat);
                    layer1.position.y = 1.2 * scale;
                    group.add(layer1);
                    
                    const layer2 = new THREE.Mesh(new THREE.ConeGeometry(0.6 * scale, 0.9 * scale, 8), greenMat);
                    layer2.position.y = 2.0 * scale;
                    group.add(layer2);
                    
                    const layer3 = new THREE.Mesh(new THREE.ConeGeometry(0.4 * scale, 0.8 * scale, 8), greenMat);
                    layer3.position.y = 2.7 * scale;
                    group.add(layer3);
                    
                    // star on top
                    const starMat = new THREE.MeshStandardMaterial({ color: 0xffd700, emissive: 0x442200 });
                    const star = new THREE.Mesh(new THREE.OctahedronGeometry(0.2 * scale), starMat);
                    star.position.y = 3.3 * scale;
                    group.add(star);
                    
                    group.position.set(x, -0.5, z);
                    scene.add(group);
                    objects.push(group); // to possibly animate
                }

                // Helper to add floating ornaments
                function addOrnament(x, y, z, color) {
                    const geo = new THREE.SphereGeometry(0.15, 8);
                    const mat = new THREE.MeshStandardMaterial({ color: color, emissive: 0x331100 });
                    const sphere = new THREE.Mesh(geo, mat);
                    sphere.position.set(x, y, z);
                    sphere.userData = {
                        velocity: new THREE.Vector3(
                            (Math.random() - 0.5) * 0.005,
                            (Math.random() - 0.5) * 0.005,
                            (Math.random() - 0.5) * 0.005
                        )
                    };
                    scene.add(sphere);
                    objects.push(sphere);
                }

                // Technique-specific scenes
                switch(technique) {
                    case 'tree':
                        // Centerpiece: a large decorated tree
                        const treeGroup = new THREE.Group();
                        
                        // trunk
                        const tTrunk = new THREE.Mesh(new THREE.CylinderGeometry(0.5, 0.8, 2), new THREE.MeshStandardMaterial({ color: 0x8B4513 }));
                        tTrunk.position.y = 1;
                        treeGroup.add(tTrunk);
                        
                        // layers
                        const green = new THREE.MeshStandardMaterial({ color: 0x2e8b57 });
                        const l1 = new THREE.Mesh(new THREE.ConeGeometry(2, 2, 8), green);
                        l1.position.y = 2.5;
                        treeGroup.add(l1);
                        const l2 = new THREE.Mesh(new THREE.ConeGeometry(1.6, 1.8, 8), green);
                        l2.position.y = 4;
                        treeGroup.add(l2);
                        const l3 = new THREE.Mesh(new THREE.ConeGeometry(1.2, 1.6, 8), green);
                        l3.position.y = 5.3;
                        treeGroup.add(l3);
                        const l4 = new THREE.Mesh(new THREE.ConeGeometry(0.8, 1.4, 8), green);
                        l4.position.y = 6.3;
                        treeGroup.add(l4);
                        
                        // star
                        const star = new THREE.Mesh(new THREE.OctahedronGeometry(0.4), new THREE.MeshStandardMaterial({ color: 0xffd700, emissive: 0x442200 }));
                        star.position.y = 7.2;
                        treeGroup.add(star);
                        
                        // ornaments (small spheres)
                        for (let i = 0; i < 12; i++) {
                            const angle = (i / 12) * Math.PI * 2;
                            const radius = 1.4;
                            const y = 3 + Math.random() * 3;
                            const x = Math.cos(angle) * radius;
                            const z = Math.sin(angle) * radius;
                            const ornament = new THREE.Mesh(new THREE.SphereGeometry(0.15, 6), new THREE.MeshStandardMaterial({ color: Math.random() > 0.5 ? 0xff4d4d : 0xffd700 }));
                            ornament.position.set(x, y, z);
                            treeGroup.add(ornament);
                        }
                        
                        treeGroup.position.set(0, -1, 0);
                        scene.add(treeGroup);
                        objects.push(treeGroup);
                        
                        // add floating snowflakes
                        for (let i = 0; i < 30; i++) {
                            addOrnament((Math.random()-0.5)*8, Math.random()*6, (Math.random()-0.5)*6, 0xffffff);
                        }
                        break;

                    case 'snow':
                        // Snowfall with snowmen
                        // Create a few snowmen
                        for (let s = 0; s < 3; s++) {
                            const smGroup = new THREE.Group();
                            const base = new THREE.Mesh(new THREE.SphereGeometry(0.6), new THREE.MeshStandardMaterial({ color: 0xffffff }));
                            base.position.y = 0.6;
                            smGroup.add(base);
                            const mid = new THREE.Mesh(new THREE.SphereGeometry(0.4), new THREE.MeshStandardMaterial({ color: 0xffffff }));
                            mid.position.y = 1.2;
                            smGroup.add(mid);
                            const head = new THREE.Mesh(new THREE.SphereGeometry(0.3), new THREE.MeshStandardMaterial({ color: 0xffffff }));
                            head.position.y = 1.7;
                            smGroup.add(head);
                            // hat
                            const hatBase = new THREE.Mesh(new THREE.CylinderGeometry(0.35, 0.4, 0.1), new THREE.MeshStandardMaterial({ color: 0x000000 }));
                            hatBase.position.y = 1.9;
                            smGroup.add(hatBase);
                            const hatTop = new THREE.Mesh(new THREE.CylinderGeometry(0.2, 0.25, 0.4), new THREE.MeshStandardMaterial({ color: 0x000000 }));
                            hatTop.position.y = 2.15;
                            smGroup.add(hatTop);
                            
                            smGroup.position.set((s-1)*2.5, -0.5, (Math.random()-0.5)*2);
                            scene.add(smGroup);
                            objects.push(smGroup);
                        }
                        
                        // falling snow particles
                        for (let i = 0; i < 60; i++) {
                            const flake = new THREE.Mesh(new THREE.SphereGeometry(0.05, 4), new THREE.MeshStandardMaterial({ color: 0xffffff }));
                            flake.position.set((Math.random()-0.5)*10, Math.random()*8, (Math.random()-0.5)*8);
                            flake.userData = {
                                velocity: new THREE.Vector3(0, -0.01 - Math.random()*0.01, 0),
                                resetY: 5
                            };
                            scene.add(flake);
                            objects.push(flake);
                        }
                        break;

                    case 'ornaments':
                        // Many floating shiny balls
                        for (let i = 0; i < 40; i++) {
                            const color = Math.random() > 0.5 ? 0xff4d4d : 0xffd700;
                            const geo = new THREE.SphereGeometry(0.2, 16);
                            const mat = new THREE.MeshStandardMaterial({ color: color, emissive: 0x331100, roughness: 0.2, metalness: 0.3 });
                            const ball = new THREE.Mesh(geo, mat);
                            ball.position.set((Math.random()-0.5)*8, Math.random()*5, (Math.random()-0.5)*6);
                            ball.userData = {
                                velocity: new THREE.Vector3(
                                    (Math.random()-0.5)*0.01,
                                    (Math.random()-0.5)*0.01,
                                    (Math.random()-0.5)*0.01
                                )
                            };
                            scene.add(ball);
                            objects.push(ball);
                        }
                        break;

                    case 'lights':
                        // strings of lights (small spheres arranged in arcs)
                        for (let i = 0; i < 5; i++) {
                            const yBase = i * 1.2;
                            for (let j = 0; j < 12; j++) {
                                const angle = (j / 12) * Math.PI * 2;
                                const radius = 3;
                                const x = Math.cos(angle) * radius;
                                const z = Math.sin(angle) * radius;
                                const lightSphere = new THREE.Mesh(new THREE.SphereGeometry(0.15, 6), new THREE.MeshStandardMaterial({ color: 0xffaa00, emissive: 0x442200 }));
                                lightSphere.position.set(x, yBase, z);
                                scene.add(lightSphere);
                                objects.push(lightSphere);
                            }
                        }
                        // Add some blinking effect via color change? We'll do in update
                        break;

                    case 'gifts':
                        // Stacked gift boxes
                        for (let i = 0; i < 5; i++) {
                            const giftGroup = new THREE.Group();
                            const boxGeo = new THREE.BoxGeometry(0.8, 0.8, 0.8);
                            const boxMat = new THREE.MeshStandardMaterial({ color: Math.random() > 0.5 ? 0xff4d4d : 0x2e8b57 });
                            const box = new THREE.Mesh(boxGeo, boxMat);
                            box.position.y = 0.4;
                            giftGroup.add(box);
                            
                            const ribbonGeo = new THREE.BoxGeometry(0.1, 0.9, 0.1);
                            const ribbonMat = new THREE.MeshStandardMaterial({ color: 0xffd700 });
                            const ribbon1 = new THREE.Mesh(ribbonGeo, ribbonMat);
                            ribbon1.position.set(0, 0.4, 0);
                            giftGroup.add(ribbon1);
                            const ribbon2 = ribbon1.clone();
                            ribbon2.rotation.y = Math.PI/2;
                            giftGroup.add(ribbon2);
                            
                            // bow
                            const bowGeo = new THREE.SphereGeometry(0.15);
                            const bowMat = new THREE.MeshStandardMaterial({ color: 0xffd700 });
                            const bow1 = new THREE.Mesh(bowGeo, bowMat);
                            bow1.position.set(0.3, 0.8, 0);
                            giftGroup.add(bow1);
                            const bow2 = bow1.clone();
                            bow2.position.set(-0.3, 0.8, 0);
                            giftGroup.add(bow2);
                            
                            giftGroup.position.set((i-2)*1.5, -0.5, 0);
                            scene.add(giftGroup);
                            objects.push(giftGroup);
                        }
                        break;

                    case 'reindeer':
                        // Simple reindeer shapes (just a rough model)
                        for (let r = 0; r < 2; r++) {
                            const reindeerGroup = new THREE.Group();
                            
                            // body
                            const body = new THREE.Mesh(new THREE.SphereGeometry(0.8, 8), new THREE.MeshStandardMaterial({ color: 0x8B4513 }));
                            body.position.y = 0.6;
                            reindeerGroup.add(body);
                            
                            // head
                            const head = new THREE.Mesh(new THREE.SphereGeometry(0.5, 6), new THREE.MeshStandardMaterial({ color: 0x8B4513 }));
                            head.position.set(0.8, 1.0, 0);
                            reindeerGroup.add(head);
                            
                            // antlers (simple sticks)
                            const antlerMat = new THREE.MeshStandardMaterial({ color: 0xA0522D });
                            const antler1 = new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.1, 0.6), antlerMat);
                            antler1.position.set(0.9, 1.5, 0.2);
                            antler1.rotation.z = 0.3;
                            reindeerGroup.add(antler1);
                            const antler2 = antler1.clone();
                            antler2.position.set(0.9, 1.5, -0.2);
                            antler2.rotation.z = -0.3;
                            reindeerGroup.add(antler2);
                            
                            // legs (simple cylinders)
                            const legMat = new THREE.MeshStandardMaterial({ color: 0x8B4513 });
                            for (let l = 0; l < 4; l++) {
                                const leg = new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.1, 0.5), legMat);
                                leg.position.set((l%2===0?0.4:-0.4), 0.25, (l<2?0.4:-0.4));
                                reindeerGroup.add(leg);
                            }
                            
                            reindeerGroup.position.set(r*2 - 1, -0.5, -1);
                            scene.add(reindeerGroup);
                            objects.push(reindeerGroup);
                        }
                        break;

                    case 'candycane':
                        // Create candy canes using torus knots or cylinders
                        for (let i = 0; i < 8; i++) {
                            const caneGroup = new THREE.Group();
                            
                            // stick (bent cylinder) - we'll use a torus knot or just a rotated cylinder with a hook
                            const stickGeo = new THREE.CylinderGeometry(0.1, 0.1, 1.5);
                            const stickMat = new THREE.MeshStandardMaterial({ color: 0xff4d4d });
                            const stick = new THREE.Mesh(stickGeo, stickMat);
                            stick.rotation.x = 0.3;
                            stick.position.y = 0.8;
                            caneGroup.add(stick);
                            
                            // hook (a small torus)
                            const hookGeo = new THREE.TorusGeometry(0.2, 0.05, 6, 12, Math.PI);
                            const hookMat = new THREE.MeshStandardMaterial({ color: 0xffffff });
                            const hook = new THREE.Mesh(hookGeo, hookMat);
                            hook.position.set(0.2, 1.4, 0);
                            hook.rotation.z = Math.PI/2;
                            caneGroup.add(hook);
                            
                            // white stripes (small cylinders)
                            for (let s = 0; s < 3; s++) {
                                const stripe = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 0.1), new THREE.MeshStandardMaterial({ color: 0xffffff }));
                                stripe.position.y = 0.5 + s*0.4;
                                caneGroup.add(stripe);
                            }
                            
                            caneGroup.position.set((Math.random()-0.5)*5, Math.random()*2, (Math.random()-0.5)*4);
                            scene.add(caneGroup);
                            objects.push(caneGroup);
                        }
                        break;

                    case 'star':
                        // A large star with smaller rotating stars
                        const bigStarGeo = new THREE.OctahedronGeometry(1.2);
                        const bigStarMat = new THREE.MeshStandardMaterial({ color: 0xffd700, emissive: 0x442200 });
                        const bigStar = new THREE.Mesh(bigStarGeo, bigStarMat);
                        bigStar.position.y = 2;
                        scene.add(bigStar);
                        objects.push(bigStar);
                        
                        for (let i = 0; i < 15; i++) {
                            const smallStar = new THREE.Mesh(new THREE.OctahedronGeometry(0.2), new THREE.MeshStandardMaterial({ color: 0xffaa00 }));
                            smallStar.position.set((Math.random()-0.5)*6, Math.random()*4, (Math.random()-0.5)*5);
                            smallStar.userData = { spinSpeed: 0.01 };
                            scene.add(smallStar);
                            objects.push(smallStar);
                        }
                        break;

                    case 'bell':
                        // A large bell with small floating bells
                        const bellGroup = new THREE.Group();
                        
                        // bell body (inverted cone + sphere)
                        const bellBody = new THREE.Mesh(new THREE.ConeGeometry(0.8, 1, 8), new THREE.MeshStandardMaterial({ color: 0xffd700, metalness: 0.8, roughness: 0.2 }));
                        bellBody.position.y = 1;
                        bellGroup.add(bellBody);
                        
                        const clapper = new THREE.Mesh(new THREE.SphereGeometry(0.2), new THREE.MeshStandardMaterial({ color: 0x8B4513 }));
                        clapper.position.y = 0.6;
                        bellGroup.add(clapper);
                        
                        bellGroup.position.y = 1.5;
                        scene.add(bellGroup);
                        objects.push(bellGroup);
                        
                        // floating small bells
                        for (let i = 0; i < 10; i++) {
                            const smallBell = new THREE.Mesh(new THREE.ConeGeometry(0.2, 0.3, 6), new THREE.MeshStandardMaterial({ color: 0xffaa00 }));
                            smallBell.position.set((Math.random()-0.5)*5, Math.random()*4, (Math.random()-0.5)*4);
                            smallBell.userData = { velocity: new THREE.Vector3((Math.random()-0.5)*0.005, 0, (Math.random()-0.5)*0.005) };
                            scene.add(smallBell);
                            objects.push(smallBell);
                        }
                        break;

                    case 'fireplace':
                        // Fireplace with fire and stockings
                        // Hearth (a box)
                        const hearthGeo = new THREE.BoxGeometry(3, 0.3, 1.5);
                        const hearthMat = new THREE.MeshStandardMaterial({ color: 0x8B4513 });
                        const hearth = new THREE.Mesh(hearthGeo, hearthMat);
                        hearth.position.set(0, -0.5, 0);
                        scene.add(hearth);
                        objects.push(hearth);
                        
                        // Fire (a few orange/yellow cones)
                        for (let f = 0; f < 5; f++) {
                            const fire = new THREE.Mesh(new THREE.ConeGeometry(0.2 + f*0.1, 0.5), new THREE.MeshStandardMaterial({ color: 0xff6600, emissive: 0x442200 }));
                            fire.position.set((f-2)*0.3, 0.2, 0);
                            scene.add(fire);
                            objects.push(fire);
                        }
                        
                        // Stockings (simple cylinders)
                        for (let s = 0; s < 2; s++) {
                            const stocking = new THREE.Mesh(new THREE.CylinderGeometry(0.3, 0.4, 0.8), new THREE.MeshStandardMaterial({ color: 0xff4d4d }));
                            stocking.position.set(s*1.2 - 0.6, 0, 0.8);
                            stocking.rotation.x = 0.2;
                            scene.add(stocking);
                            objects.push(stocking);
                        }
                        break;

                    default:
                        // fallback: simple tree
                        addTree(0, 0, 1);
                }
            }

            function updateChristmasObjects(technique) {
                if (!objects.length) return;
                
                objects.forEach(obj => {
                    if (obj.userData.velocity) {
                        obj.position.x += obj.userData.velocity.x;
                        obj.position.y += obj.userData.velocity.y;
                        obj.position.z += obj.userData.velocity.z;
                        
                        // Bounds for snow
                        if (technique === 'snow' && obj.userData.velocity && obj.position.y < -2) {
                            obj.position.y = 6;
                            obj.position.x = (Math.random()-0.5)*10;
                            obj.position.z = (Math.random()-0.5)*8;
                        }
                        
                        // Keep within reasonable range
                        if (Math.abs(obj.position.x) > 6) obj.position.x *= -0.9;
                        if (obj.position.y > 7) obj.position.y = -1;
                        if (Math.abs(obj.position.z) > 6) obj.position.z *= -0.9;
                    }
                    
                    // Rotate stars
                    if (technique === 'star' && obj.geometry && obj.geometry.type === 'OctahedronGeometry') {
                        obj.rotation.x += 0.01;
                        obj.rotation.y += 0.02;
                    }
                    
                    // Lights blinking: change emissive intensity? Not directly without material, but we can scale?
                    if (technique === 'lights' && obj.material && obj.material.color.getHex() === 0xffaa00) {
                        // simple pulse
                        const t = Date.now() * 0.002;
                        obj.scale.setScalar(1 + Math.sin(t + obj.position.x) * 0.2);
                    }
                });
                
                // Special for reindeer: move them around
                if (technique === 'reindeer') {
                    objects.forEach((obj, idx) => {
                        if (idx < 2) { // assuming first two are reindeer groups
                            obj.position.x += 0.005;
                            if (obj.position.x > 3) obj.position.x = -3;
                        }
                    });
                }
            }

            function showCelebration(technique, quote, author) {
                quoteDisplay.textContent = `"${quote}"`;
                quoteAuthor.textContent = `— ${author}`;
                techBadge.textContent = technique.toUpperCase() + ' 🎄';

                stop3D();
                modal.style.display = 'flex';
                setTimeout(() => {
                    init3D(technique);
                }, 50);

                // extra confetti for fun
                confetti({ particleCount: 50, spread: 60, origin: { y: 0.6 }, colors: ['#ff4d4d', '#2e8b57', '#ffd700'] });
            }

        })();
    </script>
</body>
</html>