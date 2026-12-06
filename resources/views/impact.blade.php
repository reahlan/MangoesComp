<!DOCTYPE html>
<html lang="en" class="lenis lenis-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Impact & Portfolio | Unilever</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts: Syncopate & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&family=Syncopate:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark-bg: #030508;
            --u-blue: #001f5c;
            --accent: #00a651;
            --text-main: #f0f0f0;
        }

        html.lenis { height: auto; cursor: none; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
        .lenis.lenis-stopped { overflow: hidden; }
        .lenis.lenis-scrolling iframe { pointer-events: none; }

        body {
            background-color: var(--dark-bg);
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            cursor: none;
        }

        .noise-overlay {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            pointer-events: none; z-index: 9998; opacity: 0.04;
            background: url('https://upload.wikimedia.org/wikipedia/commons/7/76/1k_Dissolve_Noise_Texture.png');
            animation: grain 0.5s infinite steps(2);
        }
        @keyframes grain {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-20px, -20px); }
        }

        .custom-cursor {
            position: fixed; top: 0; left: 0; width: 20px; height: 20px;
            background: #fff; border-radius: 50%; pointer-events: none;
            z-index: 9999; mix-blend-mode: difference;
            transform: translate(-50%, -50%); transition: width 0.2s, height 0.2s;
        }
        .custom-cursor.hovered { width: 60px; height: 60px; background: rgba(255,255,255,0.8); }

        .btn-back {
            position: fixed; top: 40px; left: 40px; z-index: 9999;
            background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2); color: #fff;
            padding: 12px 30px; border-radius: 50px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 2px; transition: 0.4s;
            text-decoration: none; font-size: 0.8rem;
            cursor: none;
        }
        .btn-back:hover { background: #fff; color: var(--dark-bg); transform: scale(1.05); }

        .sync-font { font-family: 'Syncopate', sans-serif; text-transform: uppercase; }
        
        .impact-hero {
            height: 100vh; display: flex; flex-direction: column; justify-content: center;
            align-items: center; text-align: center; position: relative;
            background: radial-gradient(circle at center, transparent 0%, var(--dark-bg) 100%), 
                        url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2000&auto=format&fit=crop') center/cover;
            background-attachment: fixed;
        }
        .impact-hero::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to bottom, transparent, var(--dark-bg));
        }
        .hero-title-wrap { overflow: hidden; position: relative; z-index: 2; }
        .hero-title {
            font-size: clamp(3rem, 10vw, 8rem); font-weight: 700; margin: 0;
            background: linear-gradient(to right, #fff, #4a80ff, #00a651, #fff);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-size: 300% auto; animation: shine 5s linear infinite;
        }
        @keyframes shine { to { background-position: 200% center; } }
        
        .hero-sub {
            font-size: 1.5rem; font-weight: 300; max-width: 800px; margin: 20px auto;
            color: #ccc; z-index: 2; position: relative;
        }

        .portfolio-wrapper {
            position: relative; width: 100%; overflow: hidden; background: var(--dark-bg);
        }
        .horizontal-scroll-container {
            display: flex; flex-wrap: nowrap; height: 100vh; padding: 100px 5vw;
            align-items: center;
        }
        
        .category-panel {
            flex: 0 0 85vw;
            height: 80vh; margin-right: 5vw;
            background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);
            border-radius: 40px; padding: 60px; display: flex; flex-direction: column;
            position: relative; overflow: hidden; backdrop-filter: blur(20px);
            box-shadow: inset 0 0 100px rgba(0, 31, 92, 0.2);
        }
        
        .cat-title {
            font-size: 4rem; font-weight: 700; color: rgba(255,255,255,0.05);
            position: absolute; top: 20px; right: 40px; pointer-events: none;
            letter-spacing: -2px; line-height: 1; transition: 0.5s;
        }
        .category-panel:hover .cat-title { color: rgba(255,255,255,0.15); transform: translateX(-20px); }
        .cat-header { font-size: 2.5rem; font-weight: 700; color: #fff; margin-bottom: 10px; }
        .cat-desc { font-size: 1.1rem; color: #aaa; max-width: 600px; margin-bottom: 50px; }

        .product-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px; width: 100%; overflow-y: auto; padding-right: 15px; cursor: none;
        }
        .product-grid::-webkit-scrollbar { width: 4px; }
        .product-grid::-webkit-scrollbar-track { background: rgba(255,255,255,0.02); }
        .product-grid::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }

        .prod-card {
            background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px; padding: 30px; display: flex; flex-direction: column;
            align-items: flex-start; justify-content: space-between; min-height: 250px;
            transition: transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1), border-color 0.5s;
            position: relative; overflow: hidden;
        }
        .prod-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(800px circle at var(--mouse-x) var(--mouse-y), rgba(255,255,255,0.08), transparent 40%);
            opacity: 0; transition: opacity 0.5s; pointer-events: none; z-index: 0;
        }
        .prod-card:hover { transform: translateY(-10px) scale(1.02); border-color: rgba(255,255,255,0.3); }
        .prod-card:hover::before { opacity: 1; }
        .prod-card > * { position: relative; z-index: 2; }

        .prod-logo-wrapper {
            height: 60px; display: flex; align-items: center; margin-bottom: 20px; width: 100%;
        }
        .prod-logo { max-height: 100%; max-width: 150px; object-fit: contain; filter: brightness(0) invert(1); transition: 0.4s; }
        .prod-card:hover .prod-logo { transform: scale(1.1) rotate(-3deg); filter: brightness(1) invert(0) drop-shadow(0 10px 20px rgba(0,0,0,0.5)); }
        
        .keep-color { filter: none !important; }
        .prod-card:hover .keep-color { transform: scale(1.1) rotate(-3deg); filter: drop-shadow(0 15px 25px rgba(0,0,0,0.4)) !important; }

        .prod-name { font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 10px; font-family: 'Playfair Display', serif; }
        .prod-info { font-size: 0.9rem; color: #999; line-height: 1.5; margin: 0; }
        
        .stats-section { padding: 150px 0; background: var(--dark-bg); position: relative; z-index: 5; border-top: 1px solid rgba(255,255,255,0.05); }
        .stat-box { text-align: center; }
        .stat-num { font-size: 5rem; font-weight: 700; font-family: 'Syncopate', sans-serif; color: transparent; -webkit-text-stroke: 2px rgba(255,255,255,0.8); }
        .stat-label { font-size: 1.2rem; color: var(--accent); text-transform: uppercase; letter-spacing: 3px; font-weight: 700; margin-top: 10px; }

        @media (max-width: 992px) {
            html.lenis, body { cursor: auto; }
            .custom-cursor { display: none; }
            .horizontal-scroll-container { flex-direction: column; height: auto; padding: 50px 20px; }
            .category-panel { width: 100%; height: auto; min-height: 60vh; margin-right: 0; margin-bottom: 40px; padding: 30px; }
            .cat-title { font-size: 2.5rem; top: 10px; right: 20px; }
            .product-grid { grid-template-columns: 1fr; }
            .btn-back { top: 20px; left: 20px; padding: 10px 20px; cursor: pointer; }
        }
    </style>
</head>

<body>
    <div class="noise-overlay"></div>
    <div class="custom-cursor" id="magic-cursor"></div>

    <!-- Tombol kembali mengarah ke route Laravel -->
    <a href="{{ route('halaman.utama') }}" class="btn-back interactive">← Return</a>

    <!-- HERO SECTION -->
    <section class="impact-hero">
        <div class="hero-title-wrap text-reveal">
            <h1 class="hero-title sync-font interactive">THE IMPACT</h1>
        </div>
        <div class="hero-title-wrap text-reveal">
            <h1 class="hero-title sync-font interactive" style="font-size: clamp(2rem, 6vw, 4rem); color: transparent; -webkit-text-stroke: 2px #fff; background: none;">ECOSYSTEM</h1>
        </div>
        <p class="hero-sub text-reveal">Explore the complete architecture of our brands. Over 40+ monumental products designed to elevate the standard of living for 270 million Indonesians while fiercely protecting our planet.</p>
    </section>

    <!-- HORIZONTAL SCROLL SECTION -->
    <div class="portfolio-wrapper" id="portfolio-wrap">
        <div class="horizontal-scroll-container" id="horizontal-container">

            <!-- PANEL 1: BEAUTY & WELLBEING -->
            <div class="category-panel interactive">
                <div class="cat-title sync-font">01 / BEAUTY</div>
                <h2 class="cat-header">Beauty & Wellbeing</h2>
                <p class="cat-desc">Redefining beauty standards. We champion positive beauty that is inclusive, equitable, and sustainable for all skin and hair types.</p>
                
                <div class="product-grid">
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/dove.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/en/3/30/Dove_logo.svg'" alt="Dove" class="prod-logo">
                        </div>
                        <div>
                            <h3 class="prod-name">Dove</h3>
                            <p class="prod-info">Pioneering the Real Beauty movement. Providing deep moisturization and building body confidence globally.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/sunsilk.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/9/94/Sunsilk_logo.svg'" alt="Sunsilk" class="prod-logo keep-color">
                        </div>
                        <div>
                            <h3 class="prod-name">Sunsilk</h3>
                            <p class="prod-info">Empowering young women to open up possibilities with vibrant, resilient hair solutions co-created by experts.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/ponds.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/2/23/Pond%27s_logo.svg'" alt="Pond's" class="prod-logo keep-color">
                        </div>
                        <div>
                            <h3 class="prod-name">Pond's</h3>
                            <p class="prod-info">Advanced skincare science formulated by the Pond's Institute to deliver radiant, flawless skin across generations.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/Vaseline.jpg') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/b3/Vaseline_logo.svg'" alt="Vaseline" class="prod-logo keep-color">
                        </div>
                        <div>
                            <h3 class="prod-name">Vaseline</h3>
                            <p class="prod-info">The original skin protectant since 1870. Healing micro-droplets designed to repair and nourish dry skin from within.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <h2 class="sync-font m-0 keep-color" style="color: #fff;">TRESemmé</h2>
                        </div>
                        <div>
                            <h3 class="prod-name">TRESemmé</h3>
                            <p class="prod-info">Professional salon-quality haircare at home. Used by top stylists at New York Fashion Week.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <h2 class="sync-font m-0 keep-color" style="font-weight: 900; letter-spacing: 2px; color: #fff;">CLEAR</h2>
                        </div>
                        <div>
                            <h3 class="prod-name">CLEAR</h3>
                            <p class="prod-info">The world's leading anti-dandruff shampoo for men and women. Unbeatable confidence with zero dandruff.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL 2: PERSONAL CARE -->
            <div class="category-panel interactive">
                <div class="cat-title sync-font">02 / CARE</div>
                <h2 class="cat-header">Personal Care</h2>
                <p class="cat-desc">Hygiene is a right, not a privilege. Our personal care brands protect families from illness and boost everyday confidence.</p>
                
                <div class="product-grid">
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <h2 class="m-0 keep-color" style="color: #ff3333; font-weight: 900; font-size: 2.5rem;">Lifebuoy</h2>
                        </div>
                        <div>
                            <h3 class="prod-name">Lifebuoy</h3>
                            <p class="prod-info">The world's number 1 hygiene soap brand. Leading the global fight against preventable infections.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/rexona.webp') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/c/c2/Rexona_logo.svg'" alt="Rexona" class="prod-logo keep-color">
                        </div>
                        <div>
                            <h3 class="prod-name">Rexona</h3>
                            <p class="prod-info">Advanced MotionSense technology. The more you move, the more it protects. It won't let you down.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/axe.webp') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/5/52/Axe_logo.svg'" alt="Axe" class="prod-logo">
                        </div>
                        <div>
                            <h3 class="prod-name">AXE</h3>
                            <p class="prod-info">Iconic fragrances crafted by world-class perfumers to give men the ultimate edge and magnetic attraction.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <h2 class="sync-font m-0 keep-color" style="color: #e6b800;">CITRA</h2>
                        </div>
                        <div>
                            <h3 class="prod-name">Citra</h3>
                            <p class="prod-info">Harnessing Indonesia's natural heritage (Bengkoang & Green Tea) for naturally glowing, radiant Asian skin.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL 3: HOME CARE -->
            <div class="category-panel interactive">
                <div class="cat-title sync-font">03 / HOME</div>
                <h2 class="cat-header">Home Care</h2>
                <p class="cat-desc">A clean home is a healthy home. We engineer powerful cleaning solutions that are tough on stains but gentle on the planet (Clean Future initiative).</p>
                
                <div class="product-grid">
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/rinso.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/3/37/Rinso_logo.svg'" alt="Rinso" class="prod-logo keep-color">
                        </div>
                        <div>
                            <h3 class="prod-name">Rinso</h3>
                            <p class="prod-info">"Berani Kotor Itu Baik". Encouraging experiential learning for kids while guaranteeing impeccable stain removal.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/sunlight.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/4/4e/Sunlight_logo.svg'" alt="Sunlight" class="prod-logo keep-color">
                        </div>
                        <div>
                            <h3 class="prod-name">Sunlight</h3>
                            <p class="prod-info">The absolute leader in dishwashing. Harnessing the power of real lime extract to cut through tough grease instantly.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <h2 class="sync-font m-0 keep-color" style="color: #4da6ff; font-weight: 900;">MOLTO</h2>
                        </div>
                        <div>
                            <h3 class="prod-name">Molto</h3>
                            <p class="prod-info">Premium fabric conditioners locking in long-lasting luxury fragrances and protecting clothes from wear and tear.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <h2 class="sync-font m-0 keep-color" style="color: #009933; font-weight: 900;">WIPOL</h2>
                        </div>
                        <div>
                            <h3 class="prod-name">Wipol</h3>
                            <p class="prod-info">Maximum protection. Pine-based floor cleaners that kill 99.9% of germs and remove strong odors immediately.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL 4: NUTRITION & ICE CREAM -->
            <div class="category-panel interactive">
                <div class="cat-title sync-font">04 / FOODS</div>
                <h2 class="cat-header">Nutrition & Ice Cream</h2>
                <p class="cat-desc">From creating the perfect umami flavor to delivering moments of pure joy, our food portfolio is deeply ingrained in Indonesian culture.</p>
                
                <div class="product-grid">
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/bango.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/id/7/7b/Bango_Kecap_logo.svg'" alt="Bango" class="prod-logo keep-color" style="max-height: 80px;">
                        </div>
                        <div>
                            <h3 class="prod-name">Bango</h3>
                            <p class="prod-info">Crafted exclusively from Mallika black soybeans. The authentic soul of Indonesian culinary masterpieces since 1928.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/royco.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/3/33/Knorr_logo.svg'" alt="Royco" class="prod-logo keep-color">
                        </div>
                        <div>
                            <h3 class="prod-name">Royco (Knorr)</h3>
                            <p class="prod-info">Elevating everyday meals. Rich, slow-boiled meat broths and spices that bring out the ultimate umami flavor.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <img src="{{ asset('image/walls.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/e8/Wall%27s_Logo.svg'" alt="Wall's" class="prod-logo keep-color">
                        </div>
                        <div>
                            <h3 class="prod-name">Wall's</h3>
                            <p class="prod-info">The umbrella of happiness. Housing legendary ice cream brands like Magnum, Paddle Pop, and Cornetto.</p>
                        </div>
                    </div>
                    <div class="prod-card interactive">
                        <div class="prod-logo-wrapper">
                            <h2 class="m-0 keep-color" style="color: #cc0000; font-family: serif; font-weight: bold;">SariWangi</h2>
                        </div>
                        <div>
                            <h3 class="prod-name">SariWangi</h3>
                            <p class="prod-info">Indonesia's most beloved tea brand. Brewing warm conversations and bringing families closer in every cup.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- STATS / FOOTER SECTION -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-5 justify-content-center">
                <div class="col-md-4 stat-box interactive">
                    <div class="stat-num">40+</div>
                    <div class="stat-label">Power Brands</div>
                </div>
                <div class="col-md-4 stat-box interactive">
                    <div class="stat-num">270M</div>
                    <div class="stat-label">Lives Touched</div>
                </div>
                <div class="col-md-4 stat-box interactive">
                    <div class="stat-num">100%</div>
                    <div class="stat-label">Sustainable Vision</div>
                </div>
            </div>
            
            <div class="text-center mt-5 pt-5 border-top border-secondary interactive">
                <p class="text-muted text-uppercase letter-spacing-2" style="font-size: 0.8rem;">
                    Advanced Architecture Designed for Unilever Ecosystem Overview.<br>
                    GSAP x Lenis Smooth Scroll Engine.
                </p>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/gh/studio-freight/lenis@1.0.29/bundled/lenis.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <script>
        const cursor = document.getElementById('magic-cursor');
        const interactives = document.querySelectorAll('.interactive, .prod-card, a');

        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
        });

        interactives.forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('hovered'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('hovered'));
        });

        const lenis = new Lenis({
            duration: 1.2,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            direction: 'vertical',
            gestureDirection: 'vertical',
            smooth: true,
            mouseMultiplier: 1,
            smoothTouch: false,
            touchMultiplier: 2,
        });

        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => { lenis.raf(time * 1000); });
        gsap.ticker.lagSmoothing(0, 0);

        gsap.registerPlugin(ScrollTrigger);

        const revealElements = document.querySelectorAll('.text-reveal h1, .text-reveal p');
        gsap.from(revealElements, {
            y: 100, opacity: 0, duration: 1.5, stagger: 0.2, ease: "power4.out", delay: 0.5
        });

        let mm = gsap.matchMedia();

        mm.add("(min-width: 992px)", () => {
            const container = document.getElementById("horizontal-container");
            const panels = gsap.utils.toArray(".category-panel");
            
            let totalWidth = 0;
            panels.forEach(panel => {
                totalWidth += panel.offsetWidth + (window.innerWidth * 0.05);
            });
            let scrollAmount = totalWidth - window.innerWidth + (window.innerWidth * 0.1); 

            gsap.to(container, {
                x: () => -scrollAmount,
                ease: "none",
                scrollTrigger: {
                    trigger: "#portfolio-wrap",
                    pin: true,
                    scrub: 1,
                    end: () => "+=" + scrollAmount,
                    invalidateOnRefresh: true
                }
            });

            panels.forEach((panel) => {
                gsap.from(panel, {
                    scale: 0.9, opacity: 0.5, duration: 1,
                    scrollTrigger: {
                        trigger: panel,
                        containerAnimation: gsap.getById(container),
                        start: "left 80%",
                        toggleActions: "play none none reverse"
                    }
                });
            });
        });

        document.querySelectorAll('.prod-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);
            });
        });
    </script>
</body>
</html>