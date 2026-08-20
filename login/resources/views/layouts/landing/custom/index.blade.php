<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Justto - Delivery Made Simple</title>
    <link rel="icon" href="assets/favicon.png" type="image/png">
    <style>
        /* ========================================
           Global Reset & Base
        ======================================== */
        *, *::before, *::after { box-sizing: border-box; }
        body, html {
            margin: 0; padding: 0; height: 100%; width: 100%;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow: hidden;
            background: transparent;
        }
        /* ========================================
           Aero Gradient Background
        ======================================== */
        .bg-container {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #e6f7ff 0%, #e6ffe6 100%);
            overflow: hidden;
            z-index: -3;
        }
        /* Floating Blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.6;
            pointer-events: none;
            mix-blend-mode: screen;
        }
        .blob.blue   { background: radial-gradient(circle, #1e90ff 0%, transparent 70%); width: 600px; height: 600px; }
        .blob.green  { background: radial-gradient(circle, #3bd26a 0%, transparent 70%); width: 500px; height: 500px; }
        .blob.mix    { background: radial-gradient(circle, #1ecfff 0%, #3bd26a 50%, transparent 80%); width: 550px; height: 550px; }
        @keyframes float1 {
            0%,100% { transform: translate(0, 0) rotate(0deg); }
            50%     { transform: translate(80px, -100px) rotate(5deg); }
        }
        @keyframes float2 {
            0%,100% { transform: translate(0, 0) rotate(0deg); }
            50%     { transform: translate(-120px, 80px) rotate(-8deg); }
        }
        @keyframes float3 {
            0%,100% { transform: translate(0, 0) rotate(0deg); }
            50%     { transform: translate(100px, 60px) rotate(6deg); }
        }
        .blob:nth-child(1) { animation: float1 12s ease-in-out infinite; top: 10%; left: 10%; }
        .blob:nth-child(2) { animation: float2 10s ease-in-out infinite; top: 60%; right: 15%; }
        .blob:nth-child(3) { animation: float3 11s ease-in-out infinite; bottom: 20%; left: 50%; }
        /* ========================================
           Particle System Canvas
        ======================================== */
        #particles {
            position: fixed;
            inset: 0;
            z-index: -2;
            pointer-events: none;
        }
        /* ========================================
           Centered Glass Card
        ======================================== */
        .card {
            position: relative;
            z-index: 1;
            max-width: 480px;
            width: 90%;
            margin: auto;
            top: 50%;
            transform: translateY(-50%);
            padding: 3.5rem 2.5rem;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            text-align: center;
            animation: cardReveal 1.2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            opacity: 0;
        }
        @keyframes cardReveal {
            to { opacity: 1; transform: translateY(-50%) translateY(-12px); }
        }
        /* Logo */
        .logo-wrapper {
            width: 100px; height: 100px;
            margin: 0 auto 1.75rem;
            padding: 14px;
            background: rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: logoPulse 3s ease-in-out infinite, logoBounce 1.4s cubic-bezier(0.68, -0.55, 0.27, 1.55) forwards;
            opacity: 0;
        }
        @keyframes logoBounce {
            0%   { opacity: 0; transform: scale(0.4); }
            60%  { opacity: 1; transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        @keyframes logoPulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(30, 144, 255, 0.3); }
            50%     { box-shadow: 0 0 0 12px rgba(30, 144, 255, 0); }
        }
        .logo {
            width: 100%; height: 100%; object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }
        /* Typography */
        h1 {
            margin: 0 0 0.75rem;
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1e90ff, #3bd26a);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }
        .subtitle {
            margin: 0 0 1rem;
            font-size: 1.15rem;
            font-weight: 500;
            color: #666;
        }
        p {
            margin: 0 0 2.5rem;
            color: #555;
            font-size: 1.05rem;
            line-height: 1.7;
        }
        /* Buttons */
        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            min-width: 170px;
            padding: 1rem 2rem;
            font-size: 1.05rem;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }
        .btn-primary {
            background: linear-gradient(135deg, #1e90ff, #3bd26a);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(30, 144, 255, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 144, 255, 0.4);
        }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.25);
            color: #1e90ff;
            border: 2px solid rgba(30, 144, 255, 0.3);
            backdrop-filter: blur(4px);
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.35);
            border-color: #1e90ff;
            transform: translateY(-2px);
        }
        .btn-ghost {
            background: transparent;
            color: #1e90ff;
            border: 2px solid rgba(30, 144, 255, 0.4);
            backdrop-filter: blur(4px);
        }
        .btn-ghost:hover {
            background: rgba(30, 144, 255, 0.08);
            border-color: #1e90ff;
            color: #1e90ff;
            transform: translateY(-2px);
        }
        /* Features List */
        .features {
            margin: 2rem 0 0;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            text-align: left;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            color: #555;
            font-size: 0.95rem;
        }
        .feature-icon {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            background: linear-gradient(135deg, #1e90ff, #3bd26a);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.85rem;
        }
        /* Responsive */
        @media (max-width: 480px) {
            .card { padding: 2.5rem 1.75rem; border-radius: 18px; }
            h1 { font-size: 2rem; }
            .subtitle { font-size: 1rem; }
            .btn-group { flex-direction: column; align-items: center; }
            .btn { width: 100%; max-width: 240px; }
            .logo-wrapper { width: 80px; height: 80px; }
            .features { margin-top: 1.5rem; padding-top: 1.5rem; }
        }
    </style>
</head>
<body>
    <!-- Aero Background -->
    <div class="bg-container">
        <div class="blob blue"></div>
        <div class="blob green"></div>
        <div class="blob mix"></div>
    </div>

    <!-- Particle Canvas -->
    <canvas id="particles"></canvas>

    <!-- Glass Card -->
    <div class="card">
        <div class="logo-wrapper">
            <!-- Use SVG logo in assets for crisp scaling -->
            <img src="assets/logo.svg" alt="Justto Logo" class="logo">
        </div>
        <h1>Justto</h1>
        <p class="subtitle">Delivery Made Simple</p>
        <p>Track your deliveries in real-time, get instant updates, and experience seamless logistics like never before.</p>
        
        <div class="btn-group">
            <a href="/login" class="btn btn-primary">Get Started</a>
            <a href="/register" class="btn btn-secondary">Sign Up</a>
        </div>

        <div class="features">
            <div class="feature-item">
                <div class="feature-icon">✓</div>
                <span>Real-time tracking and updates</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon">✓</div>
                <span>Smart routing and optimization</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon">✓</div>
                <span>Instant notifications</span>
            </div>
        </div>
    </div>

    <script>
        // ========================================
        // Lightweight Particle System (Vanilla JS)
        // ========================================
        const canvas = document.getElementById('particles');
        const ctx = canvas.getContext('2d');
        let particles = [];
        let animationId;

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        class Particle {
            constructor() {
                this.reset();
            }
            reset() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 3 + 1;
                this.speedX = Math.random() * 1.2 - 0.6;
                this.speedY = Math.random() * 1.2 - 0.6;
                this.opacity = Math.random() * 0.6 + 0.2;
                this.life = 0;
                this.maxLife = Math.random() * 180 + 120;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                this.life++;
                if (this.life > this.maxLife || this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) {
                    this.reset();
                }
            }
            draw() {
                const gradient = ctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.size * 3);
                gradient.addColorStop(0, `rgba(255, 255, 255, ${this.opacity})`);
                gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');
                ctx.fillStyle = gradient;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size * 3, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        // Init particles
        const particleCount = Math.min(80, window.innerWidth / 10);
        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            animationId = requestAnimationFrame(animate);
        }
        animate();

        // Cleanup on unload
        window.addEventListener('beforeunload', () => cancelAnimationFrame(animationId));
    </script>
</body>
</html>
