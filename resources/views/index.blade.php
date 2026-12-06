<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unilever Indonesia - Pioneering Sustainable Living</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Swiper CSS for 3D Carousel -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <!-- Google Fonts: Outfit (Modern Sans) & Playfair Display (Elegant Serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;900&family=Playfair+Display:ital,wght@0,600;0,800;1,600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --u-blue: #001f5c;
            --u-blue-bright: #0044cc;
            --u-accent: #00a651;
            --bg-dark: #0a0f1a;
            --text-light: #f4f6f9;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        html { scroll-behavior: smooth; overflow-x: hidden; background-color: var(--bg-dark); }
        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, .serif-font { font-family: 'Playfair Display', serif; }

        /* Dynamic Background Orbs */
        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
            z-index: -1;
            animation: float 10s infinite alternate ease-in-out;
        }
        .orb-1 { width: 500px; height: 500px; background: rgba(0, 68, 204, 0.3); top: -10%; left: -10%; }
        .orb-2 { width: 400px; height: 400px; background: rgba(0, 166, 81, 0.2); bottom: -10%; right: -5%; animation-delay: -5s; }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 50px) scale(1.1); }
        }

        /* Premium Glassmorphism Navbar */
        .navbar-custom {
            position: fixed;
            top: 0; width: 100%; z-index: 1000;
            background: rgba(10, 15, 26, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            padding: 20px 0;
            transition: all 0.4s ease;
        }
        .navbar-brand { color: #fff !important; font-weight: 900; font-size: 1.8rem; letter-spacing: 1px; }
        .nav-link { color: #ccc !important; font-weight: 500; font-size: 1rem; margin: 0 15px; transition: 0.3s; }
        .nav-link:hover { color: #fff !important; transform: translateY(-2px); }
        .btn-auth {
            background: linear-gradient(45deg, var(--u-blue-bright), var(--u-blue));
            color: white; border-radius: 50px; padding: 10px 30px; font-weight: 700;
            border: 1px solid rgba(255,255,255,0.2); transition: 0.4s;
        }
        .btn-auth:hover { box-shadow: 0 10px 30px rgba(0, 68, 204, 0.4); transform: scale(1.05); color: white; }

        /* Hero Section */
        .hero {
            height: 100vh; display: flex; align-items: center; position: relative;
            background: radial-gradient(circle at center, transparent 0%, var(--bg-dark) 100%),
                        url('https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?q=80&w=2000&auto=format&fit=crop') center/cover;
            background-blend-mode: overlay;
        }
        .hero::before { content: ''; position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(10,15,26,0.3), var(--bg-dark)); }
        .hero-content { position: relative; z-index: 2; text-align: center; max-width: 900px; margin: 0 auto; }
        .hero-title { font-size: clamp(3.5rem, 8vw, 6.5rem); font-weight: 800; line-height: 1; margin-bottom: 20px; color: #ffffff; text-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .hero-subtitle { font-size: 1.2rem; color: #e0e0e0; margin-bottom: 40px; font-weight: 300; }
        
        /* Infinite Marquee */
        .marquee-wrapper { background: var(--u-blue-bright); padding: 15px 0; overflow: hidden; display: flex; white-space: nowrap; transform: rotate(-1deg); margin-top: -30px; position: relative; z-index: 10; border-top: 2px solid #fff; border-bottom: 2px solid #fff; }
        .marquee-content { font-family: 'Outfit', sans-serif; font-weight: 900; font-size: 1.5rem; text-transform: uppercase; letter-spacing: 2px; color: white; display: flex; animation: marquee 20s linear infinite; }
        .marquee-content span { margin: 0 30px; }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

        /* Section Titles */
        .section-heading { font-size: 3.5rem; font-weight: 800; text-align: center; margin-bottom: 15px; background: linear-gradient(to right, #fff, #888); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .section-desc { text-align: center; color: #aaa; max-width: 600px; margin: 0 auto 60px; font-size: 1.1rem; }

        /* Bento Grid Showcase */
        .bento-section { padding: 120px 0; }
        .bento-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; grid-auto-rows: 300px; }
        .bento-card {
            border-radius: 24px; position: relative; overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3); transition: 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
            background-size: cover; background-position: center; cursor: pointer;
        }
        .bento-card::before { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.1) 100%); transition: 0.5s; }
        .bento-card:hover { transform: translateY(-15px) scale(1.02); box-shadow: 0 30px 60px rgba(0,68,204,0.3); z-index: 2; }
        .bento-card:hover::before { background: linear-gradient(to top, rgba(0,31,92,0.95) 0%, rgba(0,0,0,0.2) 100%); }
        .bento-content { position: absolute; bottom: 30px; left: 30px; right: 30px; z-index: 2; }
        
        .logo-badge {
            background: #ffffff;
            padding: 8px 18px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            transition: transform 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .bento-card:hover .logo-badge { transform: scale(1.1) translateY(-8px) rotate(-3deg); }
        .brand-logo { height: 45px; max-width: 130px; object-fit: contain; mix-blend-mode: normal; }

        .brand-name { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 700; margin: 0; color: #fff; }
        .brand-cat { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 2px; color: var(--u-accent); font-weight: 700; margin-bottom: 5px; }

        .card-large { grid-column: span 2; grid-row: span 2; }
        @media (max-width: 768px) { .card-large { grid-column: span 1; grid-row: span 1; } }

        /* 3D Swiper Carousel */
        .carousel-section { padding: 100px 0; background: linear-gradient(180deg, var(--bg-dark) 0%, #050810 100%); overflow: hidden; }
        .swiper { width: 100%; padding-top: 50px; padding-bottom: 100px; }
        .swiper-slide {
            background-position: center; background-size: cover; width: 350px; height: 450px;
            border-radius: 20px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(10px); display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 30px; text-align: center;
        }
        
        .carousel-logo-badge {
            background: #ffffff; padding: 15px 25px; border-radius: 20px;
            margin-bottom: 25px; box-shadow: 0 20px 30px rgba(0,0,0,0.5);
        }
        .slide-img { width: 140px; height: 100px; object-fit: contain; }
        
        /* Leadership/Team */
        .team-card {
            background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 20px;
            padding: 30px; text-align: center; backdrop-filter: blur(10px); transition: 0.4s;
        }
        .team-card:hover { transform: translateY(-10px); border-color: rgba(255,255,255,0.3); background: rgba(255,255,255,0.08); }
        .team-img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px; border: 4px solid var(--u-blue-bright); box-shadow: 0 10px 20px rgba(0,0,0,0.4); }

        /* Footer */
        .footer { background: #03050a; border-top: 1px solid rgba(255,255,255,0.05); padding: 80px 0 30px; margin-top: 100px; }
    </style>
</head>

<body>
    <!-- Background Orbs -->
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>

    <!-- Premium Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <svg width="40" height="40" viewBox="0 0 100 100" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                    <path d="M50 0C22.4 0 0 22.4 0 50s22.4 50 50 50 50-22.4 50-50S77.6 0 50 0zm0 90C27.9 90 10 72.1 10 50S27.9 10 50 10s40 17.9 40 40-17.9 40-40 40zm12-65c-6.6 0-12 5.4-12 12v20c0 4.4-3.6 8-8 8s-8-3.6-8-8V37c0-6.6-5.4-12-12-12s-12 5.4-12 12v25c0 14.3 11.7 26 26 26s26-11.7 26-26V37c0-6.6-5.4-12-12-12z"/>
                </svg>
                Unilever
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#brands">Our Brands</a></li>
                    <li class="nav-item"><a class="nav-link" href="#showcase">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Leadership</a></li>
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    @if(session('user_nama'))
                        <span class="text-light fw-bold">Welcome, {{ session('user_nama') }}!</span>
                        <a href="{{ route('halaman.utama') }}" class="btn btn-outline-light btn-sm rounded-pill px-4">Logout</a>
                    @else
                        <a href="{{ route('impact') }}" class="btn btn-auth">More Info</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content" data-aos="fade-up" data-aos-duration="1500">
                <h1 class="hero-title">Empowering<br>270 Million Lives.</h1>
                <p class="hero-subtitle">The heartbeat of Indonesian homes for over 90 years. We craft brands with purpose, driving innovation, hygiene, and sustainable living into the future.</p>
                <a href="#brands" class="btn btn-auth btn-lg py-3 px-5 fs-5">Discover Our Impact</a>
            </div>
        </div>
    </section>

    <!-- Infinite Marquee -->
    <div class="marquee-wrapper">
        <div class="marquee-content">
            <span>• 400+ BRANDS</span>
            <span>• 190 COUNTRIES</span>
            <span>• ZERO EMISSIONS BY 2039</span>
            <span>• NO. 1 FMCG IN INDONESIA</span>
            <span>• BILLIONS OF SMILES</span>
            <span>• 400+ BRANDS</span>
            <span>• 190 COUNTRIES</span>
            <span>• ZERO EMISSIONS BY 2039</span>
            <span>• NO. 1 FMCG IN INDONESIA</span>
            <span>• BILLIONS OF SMILES</span>
        </div>
    </div>

    <!-- Bento Grid: Our Brands -->
    <section class="bento-section container" id="brands">
        <h2 class="section-heading" data-aos="fade-up">The Fabric of Indonesia</h2>
        <p class="section-desc" data-aos="fade-up" data-aos-delay="100">From the kitchens of Sumatra to the bathrooms of Bali, our brands are woven into the daily lives of every Indonesian family.</p>

        <div class="bento-grid">
            <!-- Brand 1: Bango -->
            <div class="bento-card card-large" style="background-image: url('https://images.unsplash.com/photo-1621852004158-f3bc188ace2d?q=80&w=1000&auto=format&fit=crop');" data-aos="zoom-in" data-aos-delay="100">
                <div class="bento-content">
                    <p class="brand-cat">Food & Refreshment</p>
                    <div class="logo-badge">
                        <img src="{{ asset('image/Bango.jpg') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/id/thumb/7/7b/Bango_Kecap_logo.svg/1200px-Bango_Kecap_logo.svg.png'" class="brand-logo" alt="Bango Logo">
                    </div>
                    <h3 class="brand-name">Authentic Soy Sauce</h3>
                    <p class="text-light opacity-75 mt-2 mb-0">Preserving Indonesia's culinary heritage with Mallika black soybeans since 1928.</p>
                </div>
            </div>

            <!-- Brand 2: Rinso -->
            <div class="bento-card" style="background-image: url('https://images.unsplash.com/photo-1594614271360-0ed9a570ae15?q=80&w=1000&auto=format&fit=crop');" data-aos="zoom-in" data-aos-delay="200">
                <div class="bento-content">
                    <p class="brand-cat">Home Care</p>
                    <div class="logo-badge">
                        <img src="{{ asset('image/rinso.jpg') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/37/Rinso_logo.svg/512px-Rinso_logo.svg.png'" class="brand-logo" alt="Rinso Logo">
                    </div>
                    <h3 class="brand-name">Berani Kotor Itu Baik</h3>
                </div>
            </div>

            <!-- Brand 3: Pepsodent -->
            <div class="bento-card" style="background-image: url('https://images.unsplash.com/photo-1537368910025-700350fe46c7?q=80&w=1000&auto=format&fit=crop');" data-aos="zoom-in" data-aos-delay="300">
                <div class="bento-content">
                    <p class="brand-cat">Oral Care</p>
                    <div class="logo-badge">
                        <img src="{{ asset('image/pepsodent.jpg') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/e/ef/Pepsodent_logo.svg/512px-Pepsodent_logo.svg.png'" class="brand-logo" alt="Pepsodent Logo">
                    </div>
                    <h3 class="brand-name">Healthy Smiles</h3>
                </div>
            </div>

            <!-- Brand 4: Wall's -->
            <div class="bento-card card-large" style="background-image: url('https://images.unsplash.com/photo-1558961363-fa8fdf82db35?q=80&w=1000&auto=format&fit=crop');" data-aos="zoom-in" data-aos-delay="400">
                <div class="bento-content">
                    <p class="brand-cat">Ice Cream</p>
                    <div class="logo-badge">
                        <img src="{{ asset('image/walls.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/e/e8/Wall%27s_Logo.svg/512px-Wall%27s_Logo.svg.png'" class="brand-logo" alt="Wall's Logo">
                    </div>
                    <h3 class="brand-name">Choose Happiness</h3>
                    <p class="text-light opacity-75 mt-2 mb-0">From Paddle Pop to Magnum, spreading joy on every street corner across the archipelago.</p>
                </div>
            </div>

            <!-- Brand 5: Sunsilk -->
            <div class="bento-card" style="background-image: url('https://images.unsplash.com/photo-1519699047748-de8e457a634e?q=80&w=1000&auto=format&fit=crop');" data-aos="zoom-in" data-aos-delay="100">
                <div class="bento-content">
                    <p class="brand-cat">Hair Care</p>
                    <div class="logo-badge">
                        <img src="{{ asset('image/sunsilk.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/9/94/Sunsilk_logo.svg/512px-Sunsilk_logo.svg.png'" class="brand-logo" alt="Sunsilk Logo">
                    </div>
                    <h3 class="brand-name">Unstoppable Hair</h3>
                </div>
            </div>

            <!-- Brand 6: Sariwangi -->
            <div class="bento-card" style="background-image: url('https://images.unsplash.com/photo-1582793988951-9aed5509eb97?q=80&w=1000&auto=format&fit=crop');" data-aos="zoom-in" data-aos-delay="200">
                <div class="bento-content">
                    <p class="brand-cat">Refreshment</p>
                    <div class="logo-badge">
                        <img src="{{ asset('image/sariwangi.jpg') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/e/e9/Lipton_Logo.svg/512px-Lipton_Logo.svg.png'" class="brand-logo" alt="Sariwangi Logo">
                    </div>
                    <h3 class="brand-name">SariWangi</h3>
                    <p class="text-light opacity-75 mt-1 mb-0">Mari Bicara. Connecting families.</p>
                </div>
            </div>
            
            <!-- Brand 7: Dove -->
            <div class="bento-card" style="background-image: url('https://images.unsplash.com/photo-1556228578-0d85b1a4d571?q=80&w=1000&auto=format&fit=crop');" data-aos="zoom-in" data-aos-delay="300">
                <div class="bento-content">
                    <p class="brand-cat">Skin Care</p>
                    <div class="logo-badge">
                        <img src="{{ asset('image/dove.png') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/en/thumb/3/30/Dove_logo.svg/512px-Dove_logo.svg.png'" class="brand-logo" alt="Dove Logo">
                    </div>
                    <h3 class="brand-name">Real Beauty</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive 3D Product Carousel -->
    <section class="carousel-section" id="showcase">
        <div class="container">
            <h2 class="section-heading" data-aos="fade-up">Iconic Portfolios</h2>
            <p class="section-desc" data-aos="fade-up" data-aos-delay="100">Swipe to explore the monumental brands that define personal and home care globally.</p>
            
            <div class="swiper mySwiper" data-aos="fade-up" data-aos-delay="200">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="carousel-logo-badge">
                            <img src="{{ asset('image/axe.webp') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/5/52/Axe_logo.svg/512px-Axe_logo.svg.png'" alt="Axe" class="slide-img">
                        </div>
                        <h3 class="serif-font text-white mb-2">AXE / LYNX</h3>
                        <p class="text-muted small">Find Your Magic. The world's #1 male grooming brand.</p>
                    </div>
                    <div class="swiper-slide">
                        <div class="carousel-logo-badge">
                            <img src="{{ asset('image/rexona.webp') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/c/c2/Rexona_logo.svg/512px-Rexona_logo.svg.png'" alt="Rexona" class="slide-img">
                        </div>
                        <h3 class="serif-font text-white mb-2">REXONA</h3>
                        <p class="text-muted small">It won't let you down. Ultimate sweat protection.</p>
                    </div>
                    <div class="swiper-slide">
                        <div class="carousel-logo-badge">
                            <img src="{{ asset('image/Bango.jpg') }}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/33/Knorr_logo.svg/512px-Knorr_logo.svg.png'" alt="Royco/Knorr" class="slide-img">
                        </div>
                        <h3 class="serif-font text-white mb-2">KITCHEN HEROES</h3>
                        <p class="text-muted small">Rich, authentic Indonesian flavors in every pinch.</p>
                    </div>
                    <div class="swiper-slide">
                        <h1 style="font-weight: 900; color: #ff3333; font-size: 3rem; text-shadow: 2px 2px 10px rgba(255,0,0,0.3); margin-bottom: 20px;">Lifebuoy</h1>
                        <h3 class="serif-font text-white mb-2">LIFEBUOY</h3>
                        <p class="text-muted small">Championing health and hygiene since 1894.</p>
                    </div>
                    <div class="swiper-slide">
                        <h1 style="font-weight: 900; color: #fff; font-size: 4rem; text-shadow: 2px 2px 10px rgba(255,255,255,0.3); margin-bottom: 20px;">CLEAR</h1>
                        <h3 class="serif-font text-white mb-2">CLEAR</h3>
                        <p class="text-muted small">Nothing to hide. #1 Anti-dandruff shampoo for men.</p>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- Leadership Section -->
    <section class="container" id="team" style="padding: 100px 0;">
        <h2 class="section-heading" data-aos="fade-up">The Minds Behind The Magic</h2>
        <p class="section-desc" data-aos="fade-up" data-aos-delay="100">Driving digital transformation, sustainability, and operational excellence across the archipelago.</p>

        <div class="row g-4 mt-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="team-card">
                    <img src="{{ asset('image/adrian.jpeg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Kadek&background=0044cc&color=fff&size=256'" class="team-img" alt="Kadek">
                    <h3 class="serif-font text-white mb-1">Kadek</h3>
                    <p class="text-info fw-bold small text-uppercase letter-spacing-1">Head of Digital Architecture</p>
                    <p class="text-muted small">Masterminding the robust backend structures that power Unilever's e-commerce and digital presence.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="team-card" style="border-color: var(--u-blue-bright); transform: scale(1.05); z-index: 2;">
                    <img src="{{ asset('image/rian.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Rian&background=00a651&color=fff&size=256'" class="team-img" alt="Rizkyansyah">
                    <h3 class="serif-font text-white mb-1">Rizkyansyah (Rian)</h3>
                    <p class="text-success fw-bold small text-uppercase letter-spacing-1">Chief Technology Officer</p>
                    <p class="text-muted small">Visionary leader integrating AI, flawless UI/UX, and bleeding-edge web technologies to elevate the brand.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="team-card">
                    <img src="{{ asset('image/rizal.jpeg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Rizal&background=001f5c&color=fff&size=256'" class="team-img" alt="Rizal">
                    <h3 class="serif-font text-white mb-1">Rizal</h3>
                    <p class="text-info fw-bold small text-uppercase letter-spacing-1">Project Director</p>
                    <p class="text-muted small">Ensuring sustainable practices and impeccable delivery timelines across all digital transformation projects.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Corporate Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-5">
                    <a class="navbar-brand d-flex align-items-center gap-2 mb-4" href="#">
                        <svg width="40" height="40" viewBox="0 0 100 100" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                            <path d="M50 0C22.4 0 0 22.4 0 50s22.4 50 50 50 50-22.4 50-50S77.6 0 50 0zm0 90C27.9 90 10 72.1 10 50S27.9 10 50 10s40 17.9 40 40-17.9 40-40 40zm12-65c-6.6 0-12 5.4-12 12v20c0 4.4-3.6 8-8 8s-8-3.6-8-8V37c0-6.6-5.4-12-12-12s-12 5.4-12 12v25c0 14.3 11.7 26 26 26s26-11.7 26-26V37c0-6.6-5.4-12-12-12z"/>
                        </svg>
                        Unilever
                    </a>
                    <p class="text-muted" style="max-width: 400px;">
                        This is a breathtaking digital redesign initiative. We believe that businesses with purpose last, people with purpose thrive, and brands with purpose grow.
                    </p>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="text-white mb-4 fw-bold">Enterprise</h5>
                    <ul class="list-unstyled text-muted lh-lg">
                        <li><a href="#" class="text-decoration-none text-muted hover-white">About Unilever</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-white">Sustainability</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-white">Investor Relations</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-white">Careers</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="text-white mb-4 fw-bold">Divisions</h5>
                    <ul class="list-unstyled text-muted lh-lg">
                        <li><a href="#" class="text-decoration-none text-muted hover-white">Beauty & Wellbeing</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-white">Personal Care</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-white">Home Care</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-white">Nutrition</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h5 class="text-white mb-4 fw-bold">Global Reach</h5>
                    <p class="text-muted mb-1">Grha Unilever, Green Office Park Kav 3,</p>
                    <p class="text-muted mb-4">BSD City, Tangerang, Banten, Indonesia</p>
                    <a href="{{ route('deskripsi.full') }}" class="btn btn-outline-light rounded-pill px-4">Contact Us</a>
                </div>
            </div>
            <div class="border-top mt-5 pt-4 d-flex justify-content-between align-items-center" style="border-color: rgba(255,255,255,0.1) !important;">
                <small class="text-muted">© 2026 Crafted with pride by Rizkyansyah (Rian) & Team. Conceptual Redesign.</small>
                <div class="d-flex gap-3">
                    <a href="#" class="text-muted">Privacy Notice</a>
                    <a href="#" class="text-muted">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        AOS.init({
            once: true,
            offset: 50,
            duration: 1000,
            easing: 'ease-out-cubic',
        });

        var swiper = new Swiper(".mySwiper", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            loop: true,
            coverflowEffect: {
                rotate: 20,
                stretch: 0,
                depth: 250,
                modifier: 1,
                slideShadows: true,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
        });

        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                nav.style.padding = '10px 0';
                nav.style.background = 'rgba(5, 8, 15, 0.9)';
                nav.style.boxShadow = '0 10px 30px rgba(0,0,0,0.5)';
            } else {
                nav.style.padding = '20px 0';
                nav.style.background = 'rgba(10, 15, 26, 0.7)';
                nav.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>