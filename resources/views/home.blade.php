<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('school.name') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --green: #1a9c6d;
            --green-dark: #0d5c3f;
            --green-soft: #eafaf3;
            --ink: #12261e;
            --muted: #5f6f68;
            --fallback: linear-gradient(135deg, #1a9c6d, #0d5c3f);
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--ink); background: #fff; }

        /* Navbar */
        .site-nav { padding: 16px 0; background: transparent; transition: all .3s; }
        .site-nav .navbar-brand, .site-nav .nav-link { color: #fff !important; }
        .site-nav .nav-link { font-weight: 500; margin: 0 8px; opacity: .9; }
        .site-nav .nav-link:hover { opacity: 1; }
        .site-nav.scrolled { background: rgba(255,255,255,.96); backdrop-filter: blur(10px); box-shadow: 0 4px 20px rgba(0,0,0,.08); padding: 10px 0; }
        .site-nav.scrolled .navbar-brand { color: var(--green-dark) !important; }
        .site-nav.scrolled .nav-link { color: var(--ink) !important; }
        .site-nav.scrolled .nav-link:hover { color: var(--green) !important; }
        .site-nav .navbar-toggler { color: #fff; }
        .site-nav.scrolled .navbar-toggler { color: var(--ink); }
        .navbar-collapse.show { background: rgba(8,48,34,.96); border-radius: 14px; padding: 16px; margin-top: 10px; }
        .brand-mark { width: 38px; height: 38px; background: var(--fallback); color: #fff; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; }
        .navbar-brand { font-weight: 800; letter-spacing: -.3px; }

        .btn-green { background: var(--green); color: #fff; border: none; border-radius: 10px; padding: 11px 26px; font-weight: 600; transition: all .2s; }
        .btn-green:hover { background: var(--green-dark); color: #fff; transform: translateY(-2px); box-shadow: 0 10px 24px rgba(26,156,109,.3); }
        .btn-outline-green { border: 1.5px solid #fff; color: #fff; border-radius: 10px; padding: 10px 26px; font-weight: 600; background: transparent; transition: all .2s; }
        .btn-outline-green:hover { background: #fff; color: var(--green-dark); transform: translateY(-2px); }
        .site-nav.scrolled .btn-outline-green { border-color: var(--green); color: var(--green); }
        .site-nav.scrolled .btn-outline-green:hover { background: var(--green); color: #fff; }
        .btn-white { background: #fff; color: var(--green-dark); border: none; border-radius: 10px; padding: 12px 30px; font-weight: 700; transition: all .2s; }
        .btn-white:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(0,0,0,.2); color: var(--green-dark); }

        /* Hero (school photo background) */
        .hero {
            position: relative; min-height: 100vh; display: flex; align-items: center;
            padding: 130px 0 130px; color: #fff; overflow: hidden;
            background:
                linear-gradient(105deg, rgba(8,48,34,.93) 0%, rgba(13,92,63,.80) 45%, rgba(13,92,63,.40) 100%),
                url('{{ asset('images/school/hero.jpg') }}') center/cover no-repeat,
                var(--fallback);
        }
        .hero::before {
            content: ''; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1.2px, transparent 1.2px);
            background-size: 28px 28px;
            mask-image: linear-gradient(to bottom, #000, transparent 80%);
            -webkit-mask-image: linear-gradient(to bottom, #000, transparent 80%);
        }
        .hero .container { position: relative; z-index: 1; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.28); backdrop-filter: blur(6px); padding: 7px 16px; border-radius: 50px; font-size: 13px; font-weight: 600; margin-bottom: 22px; }
        .eyebrow .dot { width: 8px; height: 8px; background: #5ff0b0; border-radius: 50%; box-shadow: 0 0 0 4px rgba(95,240,176,.25); }
        .hero h1 { font-size: clamp(2.3rem, 5vw, 3.8rem); font-weight: 800; line-height: 1.1; letter-spacing: -1.2px; }
        .hero h1 span { color: #7ee8b8; }
        .hero p.lead { color: rgba(255,255,255,.85); font-size: 1.12rem; max-width: 540px; margin: 22px 0 34px; }

        .preview-wrap { position: relative; padding: 20px; }
        .preview-card { background: #fff; color: var(--ink); border-radius: 20px; box-shadow: 0 30px 70px rgba(0,0,0,.35); padding: 22px; }
        .preview-top { display: flex; gap: 6px; margin-bottom: 18px; }
        .preview-top span { width: 10px; height: 10px; border-radius: 50%; background: #dbe7e1; }
        .mini-stat { background: #f6fbf8; border: 1px solid #e3f1ea; border-radius: 14px; padding: 14px 16px; }
        .mini-stat small { color: var(--muted); font-size: 12px; }
        .mini-stat h5 { margin: 4px 0 0; font-weight: 800; }
        .bar-row { margin-top: 18px; }
        .bar-row .label { display: flex; justify-content: space-between; font-size: 12.5px; color: var(--muted); margin-bottom: 5px; }
        .bar { height: 8px; background: #e8f3ed; border-radius: 10px; overflow: hidden; }
        .bar i { display: block; height: 100%; border-radius: 10px; background: linear-gradient(90deg, var(--green), #46c795); }
        .float-badge { position: absolute; background: #fff; color: var(--ink); border-radius: 14px; padding: 11px 16px; font-size: 13px; font-weight: 600; box-shadow: 0 14px 34px rgba(0,0,0,.25); display: flex; align-items: center; gap: 10px; animation: floaty 5s ease-in-out infinite; }
        .float-badge .ic { width: 32px; height: 32px; border-radius: 9px; background: var(--green-soft); color: var(--green); display: flex; align-items: center; justify-content: center; }
        .fb-1 { top: -4px; right: -6px; } .fb-2 { bottom: 6px; left: -14px; animation-delay: 1.8s; }
        @keyframes floaty { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

        /* Stats */
        .stats-strip { margin-top: -62px; position: relative; z-index: 2; }
        .stats-box { background: #fff; border-radius: 22px; padding: 30px 16px; box-shadow: 0 24px 60px rgba(13,92,63,.18); border: 1px solid #e3f1ea; }
        .stat-item { text-align: center; padding: 6px 10px; }
        .stat-item h3 { font-weight: 800; font-size: 2.2rem; margin: 0; color: var(--green-dark); }
        .stat-item p { margin: 2px 0 0; color: var(--muted); font-size: 14px; }

        /* Sections */
        section.block { padding: 96px 0; }
        .section-head { max-width: 640px; margin: 0 auto 54px; text-align: center; }
        .tag { color: var(--green); font-weight: 700; font-size: 13px; letter-spacing: 1.5px; text-transform: uppercase; }
        .section-head h2, .h2-lg { font-weight: 800; letter-spacing: -.8px; margin: 10px 0 14px; font-size: clamp(1.8rem, 3.5vw, 2.5rem); }
        .section-head p { color: var(--muted); }
        .bg-soft { background: #f5fbf8; }

        /* About */
        .about-img { position: relative; border-radius: 24px; min-height: 480px; background: url('{{ asset('images/school/about.jpg') }}') center/cover no-repeat, var(--fallback); box-shadow: 0 26px 60px rgba(13,92,63,.22); }
        .about-badge { position: absolute; right: -18px; bottom: 28px; background: #fff; border-radius: 18px; padding: 16px 22px; box-shadow: 0 16px 40px rgba(0,0,0,.18); text-align: center; }
        .about-badge strong { display: block; font-size: 1.9rem; font-weight: 800; color: var(--green); line-height: 1; }
        .about-badge span { font-size: 12.5px; color: var(--muted); }
        .about p { color: var(--muted); }
        .mv-card { background: var(--green-soft); border: 1px solid #cdeedd; border-radius: 16px; padding: 20px; height: 100%; }
        .mv-card i { color: var(--green); font-size: 22px; }
        .mv-card h6 { font-weight: 700; margin: 8px 0 6px; }
        .mv-card p { font-size: 13.5px; margin: 0; }

        /* Cards */
        .feature-card { background: #fff; border: 1px solid #e6f0eb; border-radius: 18px; padding: 28px 24px; height: 100%; transition: all .3s; }
        .feature-card:hover { transform: translateY(-8px); box-shadow: 0 22px 44px rgba(13,92,63,.12); border-color: #bfe7d3; }
        .feature-icon { width: 54px; height: 54px; border-radius: 15px; background: var(--green-soft); color: var(--green); display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 18px; transition: all .3s; }
        .feature-card:hover .feature-icon { background: var(--green); color: #fff; }
        .feature-card h5 { font-weight: 700; margin-bottom: 8px; }
        .feature-card p { color: var(--muted); font-size: 14.5px; margin: 0; }

        /* Gallery */
        .gallery { display: grid; grid-template-columns: repeat(4, 1fr); grid-auto-rows: 210px; gap: 16px; }
        .g-item { position: relative; border-radius: 18px; overflow: hidden; background: var(--fallback); }
        .g-img { position: absolute; inset: 0; background-size: cover; background-position: center; transition: transform .6s; }
        .g-item:hover .g-img { transform: scale(1.08); }
        .g-item .cap { position: absolute; left: 0; right: 0; bottom: 0; padding: 34px 18px 16px; color: #fff; font-weight: 600; background: linear-gradient(transparent, rgba(8,40,28,.88)); }
        .g-item:nth-child(1) { grid-column: span 2; grid-row: span 2; }
        .g-item:nth-child(4), .g-item:nth-child(5), .g-item:nth-child(6) { grid-column: span 2; }
        .g-item:nth-child(4) { grid-column: span 2; }

        /* Admissions */
        .adm-card { background: linear-gradient(135deg, var(--green), var(--green-dark)); color: #fff; border-radius: 24px; padding: 38px 32px; height: 100%; position: relative; overflow: hidden; }
        .adm-card::after { content: ''; position: absolute; width: 240px; height: 240px; border-radius: 50%; background: rgba(255,255,255,.07); right: -80px; top: -80px; }
        .adm-card > * { position: relative; z-index: 1; }
        .adm-pill { display: inline-block; background: rgba(255,255,255,.18); padding: 5px 14px; border-radius: 50px; font-size: 12.5px; font-weight: 700; letter-spacing: .5px; }
        .adm-card h3 { font-weight: 800; margin: 16px 0 6px; }
        .adm-card ul { list-style: none; padding: 0; margin: 18px 0 0; }
        .adm-card li { padding: 6px 0 6px 28px; position: relative; font-size: 14.5px; opacity: .95; }
        .adm-card li::before { content: '\F26A'; font-family: 'bootstrap-icons'; position: absolute; left: 0; color: #7ee8b8; }
        .step-row { display: flex; gap: 18px; padding: 0 0 26px; position: relative; }
        .step-row:not(:last-child)::before { content: ''; position: absolute; left: 21px; top: 46px; bottom: 4px; width: 2px; background: #cdeedd; }
        .step-num { flex: 0 0 44px; height: 44px; border-radius: 50%; background: #fff; border: 2px solid var(--green); color: var(--green); font-weight: 800; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 0 6px var(--green-soft); }
        .step-row h6 { font-weight: 700; margin: 2px 0 4px; }
        .step-row p { color: var(--muted); font-size: 14px; margin: 0; }

        /* Announcements */
        .notice-card { background: #fff; border: 1px solid #e3f1ea; border-left: 4px solid var(--green); border-radius: 14px; padding: 20px 22px; height: 100%; transition: all .3s; }
        .notice-card:hover { box-shadow: 0 16px 36px rgba(13,92,63,.12); transform: translateY(-4px); }
        .notice-card small { color: var(--green); font-weight: 600; }
        .notice-card h6 { font-weight: 700; margin: 6px 0; }
        .notice-card p { color: var(--muted); font-size: 14px; margin: 0; }

        /* Contact */
        .contact-item { display: flex; gap: 16px; padding: 18px; background: #fff; border: 1px solid #e3f1ea; border-radius: 16px; margin-bottom: 14px; }
        .contact-item .ic { flex: 0 0 48px; height: 48px; border-radius: 13px; background: var(--green-soft); color: var(--green); font-size: 20px; display: flex; align-items: center; justify-content: center; }
        .contact-item small { color: var(--muted); }
        .contact-item div strong { display: block; }
        .map-box { border-radius: 20px; overflow: hidden; min-height: 100%; height: 100%; min-height: 360px; background: var(--fallback); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.85); text-align: center; padding: 20px; }
        .map-box iframe { width: 100%; height: 100%; min-height: 360px; border: 0; }
        .social a { width: 42px; height: 42px; border-radius: 50%; background: var(--green-soft); color: var(--green); display: inline-flex; align-items: center; justify-content: center; margin-right: 8px; font-size: 18px; transition: all .2s; text-decoration: none; }
        .social a:hover { background: var(--green); color: #fff; transform: translateY(-3px); }

        /* CTA + footer */
        .cta { background: linear-gradient(135deg, var(--green), var(--green-dark)); border-radius: 26px; padding: 60px 30px; color: #fff; text-align: center; position: relative; overflow: hidden; }
        .cta::before, .cta::after { content: ''; position: absolute; border-radius: 50%; background: rgba(255,255,255,.07); }
        .cta::before { width: 280px; height: 280px; top: -110px; left: -80px; }
        .cta::after { width: 220px; height: 220px; bottom: -90px; right: -50px; }
        .cta > * { position: relative; z-index: 1; }
        .cta h2 { font-weight: 800; letter-spacing: -.6px; }
        .cta p { opacity: .88; max-width: 520px; margin: 12px auto 28px; }
        footer { padding: 46px 0 28px; border-top: 1px solid #e6f0eb; margin-top: 90px; }
        footer p, footer a { color: var(--muted); font-size: 14px; text-decoration: none; }
        footer a:hover { color: var(--green); }

        /* Reveal animation */
        .reveal { opacity: 0; transform: translateY(28px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.visible { opacity: 1; transform: none; }
        .d1 { transition-delay: .1s; } .d2 { transition-delay: .2s; } .d3 { transition-delay: .3s; }

        @media (max-width: 991px) {
            .hero { text-align: center; padding: 120px 0 110px; }
            .hero p.lead { margin-left: auto; margin-right: auto; }
            .btn-row { justify-content: center; }
            .preview-wrap { margin-top: 40px; }
            .about-img { min-height: 340px; }
            .about-badge { right: 12px; }
            .gallery { grid-template-columns: repeat(2, 1fr); }
            .g-item:nth-child(n) { grid-column: span 1; grid-row: auto; }
            .g-item:nth-child(1), .g-item:nth-child(6) { grid-column: span 2; }
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg fixed-top site-nav" id="siteNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#top">
                <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
                {{ config('school.short_name') }}
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <i class="bi bi-list fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="#admissions">Admissions</a></li>
                    <li class="nav-item"><a class="nav-link" href="#portal">Portal</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="d-flex gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn btn-outline-green">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-green">Parent Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <header class="hero" id="top">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="eyebrow"><span class="dot"></span> Admissions Open &middot; {{ config('school.admission.classes') }}</div>
                    <h1>{{ config('school.name') }}</h1>
                    <p class="lead">{{ config('school.tagline') }} Trusted by families for over {{ now()->year - config('school.established') }} years.</p>
                    <div class="d-flex flex-wrap gap-3 btn-row">
                        <a href="#admissions" class="btn btn-white btn-lg">Apply for Admission</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-green btn-lg">Portal Login <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="preview-wrap">
                        <div class="float-badge fb-1"><span class="ic"><i class="bi bi-calendar-check"></i></span> Attendance marked</div>
                        <div class="preview-card">
                            <div class="preview-top"><span></span><span></span><span></span></div>
                            <div class="row g-3">
                                <div class="col-4"><div class="mini-stat"><small>Students</small><h5>{{ number_format($totalStudents) }}</h5></div></div>
                                <div class="col-4"><div class="mini-stat"><small>Teachers</small><h5>{{ number_format($totalTeachers) }}</h5></div></div>
                                <div class="col-4"><div class="mini-stat"><small>Classes</small><h5>{{ number_format($totalClasses) }}</h5></div></div>
                            </div>
                            <div class="bar-row">
                                <div class="label"><span>Overall attendance</span><strong>{{ $attendanceRate }}%</strong></div>
                                <div class="bar"><i style="width:{{ $attendanceRate }}%"></i></div>
                            </div>
                            <div class="bar-row">
                                <div class="label"><span>Fee collection</span><strong>{{ $feeRate }}%</strong></div>
                                <div class="bar"><i style="width:{{ $feeRate }}%"></i></div>
                            </div>
                            <div class="bar-row">
                                <div class="label"><span>Average result</span><strong>{{ $averageResult }}%</strong></div>
                                <div class="bar"><i style="width:{{ $averageResult }}%"></i></div>
                            </div>
                        </div>
                        <div class="float-badge fb-2"><span class="ic"><i class="bi bi-patch-check"></i></span> Results published</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Stats --}}
    <div class="container stats-strip reveal">
        <div class="stats-box">
            <div class="row g-3">
                <div class="col-6 col-md-3 stat-item"><h3><span class="count" data-target="{{ now()->year - config('school.established') }}">0</span>+</h3><p>Years of Excellence</p></div>
                <div class="col-6 col-md-3 stat-item"><h3><span class="count" data-target="{{ $totalStudents }}">0</span></h3><p>Happy Students</p></div>
                <div class="col-6 col-md-3 stat-item"><h3><span class="count" data-target="{{ $totalTeachers }}">0</span></h3><p>Dedicated Teachers</p></div>
                <div class="col-6 col-md-3 stat-item"><h3><span class="count" data-target="{{ $totalClasses }}">0</span></h3><p>Classes &amp; Sections</p></div>
            </div>
        </div>
    </div>

    {{-- About --}}
    <section class="block about" id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 reveal">
                    <div class="about-img">
                        <div class="about-badge"><strong>{{ config('school.established') }}</strong><span>Proudly serving since</span></div>
                    </div>
                </div>
                <div class="col-lg-7 reveal d1">
                    <span class="tag">About Our School</span>
                    <h2 class="h2-lg">A name families trust for quality education</h2>
                    @foreach (config('school.about') as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                    <div class="row g-3 mt-2">
                        <div class="col-md-6"><div class="mv-card"><i class="bi bi-bullseye"></i><h6>Our Mission</h6><p>{{ config('school.mission') }}</p></div></div>
                        <div class="col-md-6"><div class="mv-card"><i class="bi bi-eye"></i><h6>Our Vision</h6><p>{{ config('school.vision') }}</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why choose us --}}
    <section class="block bg-soft">
        <div class="container">
            <div class="section-head reveal">
                <span class="tag">Why Choose Us</span>
                <h2>What makes our school special</h2>
                <p>Everything that helps your child learn, grow and shine.</p>
            </div>
            <div class="row g-4">
                @foreach (config('school.highlights') as $i => $item)
                    <div class="col-md-6 col-lg-3 reveal d{{ $i % 4 }}">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="bi {{ $item['icon'] }}"></i></div>
                            <h5>{{ $item['title'] }}</h5>
                            <p>{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Gallery --}}
    <section class="block" id="gallery">
        <div class="container">
            <div class="section-head reveal">
                <span class="tag">Campus Life</span>
                <h2>A glimpse of our school</h2>
                <p>Classrooms, laboratories, playgrounds and moments that make school life memorable.</p>
            </div>
            <div class="gallery reveal">
                @foreach (config('school.gallery') as $i => $caption)
                    <div class="g-item">
                        <div class="g-img" style="background-image: url('{{ asset('images/school/gallery-' . ($i + 1) . '.jpg') }}')"></div>
                        <div class="cap">{{ $caption }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Admissions --}}
    <section class="block bg-soft" id="admissions">
        <div class="container">
            <div class="section-head reveal">
                <span class="tag">Admissions</span>
                <h2>Join our school family</h2>
                <p>Enrolling your child is simple and our team is happy to guide you at every step.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-5 reveal">
                    <div class="adm-card">
                        <span class="adm-pill">ADMISSIONS OPEN</span>
                        <h3>{{ config('school.admission.classes') }}</h3>
                        <p class="mb-0" style="opacity:.9;">{{ config('school.admission.session') }}</p>
                        <h6 class="mt-4 mb-0 fw-bold">Documents required</h6>
                        <ul>
                            @foreach (config('school.admission.requirements') as $req)
                                <li>{{ $req }}</li>
                            @endforeach
                        </ul>
                        <a href="#contact" class="btn btn-white mt-4">Contact Admission Office</a>
                    </div>
                </div>
                <div class="col-lg-7 reveal d1">
                    <div class="ps-lg-4 pt-lg-2">
                        @foreach (config('school.admission.steps') as $i => $step)
                            <div class="step-row">
                                <div class="step-num">{{ $i + 1 }}</div>
                                <div>
                                    <h6>{{ $step['title'] }}</h6>
                                    <p>{{ $step['text'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Announcements (Notice Board banne ke baad dikhengi) --}}
    @if (isset($announcements) && $announcements->isNotEmpty())
        <section class="block" id="announcements">
            <div class="container">
                <div class="section-head reveal">
                    <span class="tag">Notice Board</span>
                    <h2>Latest announcements</h2>
                    <p>Stay up to date with the latest news from our school.</p>
                </div>
                <div class="row g-4">
                    @foreach ($announcements as $i => $notice)
                        <div class="col-md-6 col-lg-4 reveal d{{ $i % 3 }}">
                            <div class="notice-card">
                                <small><i class="bi bi-megaphone me-1"></i>{{ $notice->created_at->format('d M, Y') }}</small>
                                <h6>{{ $notice->title }}</h6>
                                <p>{{ \Illuminate\Support\Str::limit($notice->body, 130) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Digital portal --}}
    <section class="block {{ isset($announcements) && $announcements->isNotEmpty() ? 'bg-soft' : '' }}" id="portal">
        <div class="container">
            <div class="section-head reveal">
                <span class="tag">Digital Portal</span>
                <h2>Stay connected with your child's progress</h2>
                <p>Separate secure portals for Admin, Teachers, Students and Parents.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="feature-card"><div class="feature-icon"><i class="bi bi-calendar-check"></i></div><h5>Attendance</h5><p>Parents and students can check daily attendance and attendance percentage anytime.</p></div>
                </div>
                <div class="col-md-6 col-lg-4 reveal d1">
                    <div class="feature-card"><div class="feature-icon"><i class="bi bi-journal-text"></i></div><h5>Exams &amp; Results</h5><p>Subject-wise marks and overall percentage for every exam, available online.</p></div>
                </div>
                <div class="col-md-6 col-lg-4 reveal d2">
                    <div class="feature-card"><div class="feature-icon"><i class="bi bi-cash-coin"></i></div><h5>Fee Status</h5><p>See monthly fee, payments made and the remaining amount without visiting the office.</p></div>
                </div>
            </div>
            <div class="text-center mt-5 reveal">
                <a href="{{ route('login') }}" class="btn btn-green btn-lg">Login to Portal</a>
                <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg ms-2" style="border-radius:10px;">Parent Sign Up</a>
            </div>
        </div>
    </section>

    {{-- Contact --}}
    <section class="block bg-soft" id="contact">
        <div class="container">
            <div class="section-head reveal">
                <span class="tag">Contact Us</span>
                <h2>We would love to hear from you</h2>
                <p>Visit the school, call us or send an email. Our office is always ready to help.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-5 reveal">
                    <div class="contact-item"><div class="ic"><i class="bi bi-geo-alt"></i></div><div><small>Address</small><strong>{{ config('school.contact.address') }}</strong></div></div>
                    <div class="contact-item"><div class="ic"><i class="bi bi-telephone"></i></div><div><small>Phone</small><strong>{{ config('school.contact.phone') }}</strong></div></div>
                    <div class="contact-item"><div class="ic"><i class="bi bi-envelope"></i></div><div><small>Email</small><strong>{{ config('school.contact.email') }}</strong></div></div>
                    <div class="contact-item"><div class="ic"><i class="bi bi-clock"></i></div><div><small>School Timings</small><strong>{{ config('school.contact.timings') }}</strong></div></div>

                    @if (config('school.social.facebook') || config('school.social.instagram') || config('school.social.whatsapp'))
                        <div class="social mt-3">
                            @if (config('school.social.facebook'))<a href="{{ config('school.social.facebook') }}" target="_blank"><i class="bi bi-facebook"></i></a>@endif
                            @if (config('school.social.instagram'))<a href="{{ config('school.social.instagram') }}" target="_blank"><i class="bi bi-instagram"></i></a>@endif
                            @if (config('school.social.whatsapp'))<a href="{{ config('school.social.whatsapp') }}" target="_blank"><i class="bi bi-whatsapp"></i></a>@endif
                        </div>
                    @endif
                </div>
                <div class="col-lg-7 reveal d1">
                    <div class="map-box">
                        @if (config('school.contact.map_embed'))
                            <iframe src="{{ config('school.contact.map_embed') }}" loading="lazy" allowfullscreen></iframe>
                        @else
                            <div><i class="bi bi-map" style="font-size:42px;"></i><p class="mt-2 mb-0">Map location will appear here</p></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <div class="container reveal" style="margin-top: 90px;">
        <div class="cta">
            <h2>Give your child the best start</h2>
            <p>Apply for admission today, or login to your portal to follow your child's progress.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="#admissions" class="btn btn-white">Apply for Admission</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light" style="border-radius:10px;padding:12px 30px;font-weight:600;">Login</a>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer>
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-md-6 d-flex align-items-center gap-2">
                    <span class="brand-mark" style="width:32px;height:32px;font-size:16px;"><i class="bi bi-mortarboard-fill"></i></span>
                    <strong style="color:var(--green-dark);">{{ config('school.name') }}</strong>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#about" class="me-3">About</a>
                    <a href="#admissions" class="me-3">Admissions</a>
                    <a href="#contact" class="me-3">Contact</a>
                    <a href="{{ route('login') }}">Login</a>
                </div>
            </div>
            <hr style="border-color:#e6f0eb;">
            <p class="mb-0 text-center">&copy; {{ date('Y') }} {{ config('school.name') }}. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar: scroll pe white ho jaye
        const nav = document.getElementById('siteNav');
        const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 40);
        window.addEventListener('scroll', onScroll);
        onScroll();

        // Scroll reveal
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // Numbers count-up animation
        function animateCount(el) {
            const target = parseInt(el.dataset.target, 10) || 0;
            const duration = 1400;
            const start = performance.now();
            function tick(now) {
                const progress = Math.min((now - start) / duration, 1);
                el.textContent = Math.floor(target * progress).toLocaleString();
                if (progress < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        }
        const countObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCount(entry.target);
                    countObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.6 });
        document.querySelectorAll('.count').forEach(el => countObserver.observe(el));
    </script>
</body>
</html>