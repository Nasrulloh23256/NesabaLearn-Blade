{{-- Halaman landing publik NesabaLearn dengan highlight program dan CTA. --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NesabaLearn - Platform Pembelajaran Penulisan Artikel &amp; Jurnal</title>
    <meta name="description"
        content="Belajar menulis artikel ilmiah dan mengelola jurnal OJS dengan NesabaLearn. Materi interaktif, mentor profesional, dan fitur lengkap untuk dosen, guru, serta mahasiswa.">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Gaya khusus landing page (warna, animasi, layout). --}}
    <style>
        :root {
            --clr-primary: #0A1931;
            --clr-primary-soft: #3F5FD7;
            --clr-accent: #7A3BFF;
            --clr-accent-two: #06B6F9;
            --clr-background: #F6FAFD;
            --clr-card: #FFFFFF;
            --clr-muted: #64748B;
            --clr-surface: #E9F3FF;
            --radius-pill: 999px;
            --radius-xl: 32px;
            --radius-lg: 24px;
            --shadow-soft: 0 20px 50px rgba(118, 87, 255, 0.18);
            --shadow-card: 0 24px 60px rgba(15, 66, 155, 0.15);
            --shadow-outline: 0 18px 45px rgba(67, 149, 255, 0.22);
        }

        @keyframes motionFadeUp {
            from {
                opacity: 0;
                transform: translateY(28px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes motionFadeScale {
            from {
                opacity: 0;
                transform: scale(0.94);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .motion-fade-up {
            opacity: 0;
            animation: motionFadeUp 0.9s ease forwards;
            animation-fill-mode: forwards;
        }

        .motion-fade-scale {
            opacity: 0;
            animation: motionFadeScale 1s ease forwards;
            animation-fill-mode: forwards;
        }

        .motion-delay-1 {
            animation-delay: 0.1s;
        }

        .motion-delay-2 {
            animation-delay: 0.25s;
        }

        .motion-delay-3 {
            animation-delay: 0.4s;
        }

        .motion-delay-4 {
            animation-delay: 0.55s;
        }

        .motion-delay-5 {
            animation-delay: 0.7s;
        }

        @media (prefers-reduced-motion: reduce) {
            .motion-fade-up,
            .motion-fade-scale {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }

        body {
            margin: 0;
            font-family: 'Sora', 'Segoe UI', sans-serif;
            background: var(--clr-background);
            color: var(--clr-primary);
        }

        a {
            text-decoration: none;
        }

        img {
            display: block;
            width: 100%;
            height: auto;
        }

        .landing {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        .container {
            width: min(1120px, 90%);
            margin-inline: auto;
        }

        main {
            flex: 1 0 auto;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 40;
            padding: 24px 0;
            background: rgba(246, 250, 253, 0.95);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(209, 224, 255, 0.6);
            box-shadow: 0 12px 30px rgba(15, 66, 155, 0.08);
        }

        .header__row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .brand__logo {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: linear-gradient(145deg, rgba(78, 213, 255, 0.28), rgba(136, 97, 255, 0.35));
            padding: 8px;
            box-shadow: 0 16px 40px rgba(105, 83, 255, 0.25);
        }

        .brand__text {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .brand__name {
            font-weight: 700;
            font-size: 22px;
            color: var(--clr-primary);
        }

        .brand__name--gradient {
            background: linear-gradient(90deg, #17B9FF 0%, #5B5BFF 45%, #D74AFF 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brand__sub {
            font-size: 12px;
            color: var(--clr-muted);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .language-switch a {
            color: inherit;
            font-weight: 500;
            padding: 6px 10px;
            border-radius: var(--radius-pill);
            transition: background 0.2s ease, color 0.2s ease;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 26px;
            border-radius: var(--radius-pill);
            font-weight: 600;
            font-size: 14px;
            transition: transform 180ms ease, box-shadow 180ms ease, opacity 180ms ease;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn--ghost {
            position: relative;
            background: #FFFFFF;
            color: #2563EB;
            border: 1px solid rgba(66, 164, 255, 0.4);
            box-shadow: 0 14px 38px rgba(37, 99, 235, 0.17);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border 0.18s ease, color 0.18s ease,
                background 0.18s ease;
            overflow: hidden;
        }

        .btn--outline {
            background: transparent;
            color: #2563EB;
            border: 1px solid rgba(37, 99, 235, 0.35);
        }

        .btn--primary {
            background: linear-gradient(90deg, #47D3FF 0%, #7961FF 45%, #FF5BC6 100%);
            color: #FFFFFF;
            box-shadow: var(--shadow-outline);
        }

        .btn--primary:hover {
            filter: brightness(0.92);
            box-shadow: 0 14px 38px rgba(67, 149, 255, 0.28);
        }

        .btn--ghost:hover {
            color: #1A52C8;
            border: 1px solid transparent;
            background:
                linear-gradient(#FFFFFF, #FFFFFF) padding-box,
                linear-gradient(90deg, #47D3FF 0%, #7961FF 52%, #FF5BC6 100%) border-box;
            box-shadow: 0 18px 46px rgba(71, 136, 255, 0.3);
        }

        .section {
            padding-block: 80px;
        }

        .hero {
            display: grid;
            gap: 40px;
            align-items: center;
        }

        .hero__badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border-radius: var(--radius-pill);
            padding: 10px 18px;
            background: #FFFFFF;
            border: 1px solid rgba(65, 149, 255, 0.25);
            box-shadow: 0 16px 42px rgba(56, 140, 255, 0.15);
            color: #2563EB;
            font-weight: 600;
            font-size: 14px;
        }

        .hero__title {
            font-size: clamp(34px, 5vw, 62px);
            line-height: 1.1;
            margin: 20px 0;
            font-weight: 800;
            background: linear-gradient(90deg, #17B9FF 0%, #5B5BFF 45%, #D74AFF 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero__desc {
            font-size: 18px;
            line-height: 1.6;
            color: var(--clr-muted);
            margin-bottom: 28px;
        }

        .hero__meta {
            font-size: 14px;
            color: rgba(15, 23, 42, 0.58);
        }

        .hero__visual {
            position: relative;
        }

        .hero__visual::before {
            content: '';
            position: absolute;
            inset: -28px;
            filter: blur(55px);
            background: linear-gradient(120deg, rgba(71, 211, 255, 0.55), rgba(121, 97, 255, 0.45), rgba(255, 91, 198, 0.4));
            z-index: 0;
        }

        .hero__image {
            position: relative;
            border-radius: 36px;
            overflow: hidden;
            border: 1px solid rgba(227, 237, 255, 0.9);
            box-shadow: 0 32px 60px rgba(79, 70, 229, 0.18);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .hero__image img {
            transition: transform 0.35s ease, filter 0.35s ease;
        }

        .hero__image:hover {
            transform: translateY(-4px);
            box-shadow: 0 36px 70px rgba(79, 70, 229, 0.26);
        }

        .hero__image:hover img {
            transform: scale(1.05);
            filter: brightness(1.02);
        }

        .section-title {
            font-size: clamp(28px, 4vw, 44px);
            font-weight: 700;
            text-align: center;
            color: var(--clr-primary);
            margin-bottom: 16px;
        }

        .section-desc {
            max-width: 680px;
            margin: 0 auto 40px;
            text-align: center;
            color: var(--clr-muted);
            font-size: 16px;
            line-height: 1.7;
        }

        .media-card {
            border-radius: 36px;
            overflow: hidden;
            border: 1px solid rgba(225, 234, 255, 0.85);
            box-shadow: var(--shadow-card);
            background: #FFFFFF;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .media-card img {
            transition: transform 0.35s ease, filter 0.35s ease;
        }

        .media-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 32px 70px rgba(15, 66, 155, 0.22);
        }

        .media-card:hover img {
            transform: scale(1.04);
            filter: brightness(1.02);
        }

        .text-block {
            text-align: center;
            margin-top: 48px;
        }

        .text-block p {
            max-width: 760px;
            margin: 0 auto 28px;
            color: var(--clr-muted);
            font-size: 17px;
            line-height: 1.8;
        }

        .steps {
            display: grid;
            gap: 24px;
            margin-top: 48px;
        }

        .step-card {
            background: #FFFFFF;
            border-radius: 28px;
            padding: 28px;
            border: 1px solid rgba(219, 231, 255, 0.9);
            box-shadow: 0 18px 50px rgba(139, 162, 255, 0.22);
            display: flex;
            flex-direction: column;
            gap: 16px;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .step-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 26px 60px rgba(79, 118, 255, 0.26);
            border-color: rgba(142, 165, 255, 0.9);
        }

        .step-icon {
            width: 56px;
            height: 56px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(71, 211, 255, 0.35), rgba(121, 97, 255, 0.42));
            transition: transform 0.24s ease, box-shadow 0.24s ease;
        }

        .step-icon img {
            width: 28px;
            height: 28px;
        }

        .step-card h4 {
            font-size: 20px;
            margin: 0;
        }

        .step-card p {
            margin: 0;
            color: var(--clr-muted);
            font-size: 15px;
            line-height: 1.6;
        }

        .step-card:hover .step-icon {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 18px 36px rgba(121, 97, 255, 0.32);
        }

        .highlight {
            margin-top: 80px;
            border-radius: 40px;
            background: linear-gradient(135deg, rgba(237, 248, 255, 1), rgba(224, 233, 255, 0.95));
            padding: clamp(28px, 6vw, 56px);
            display: grid;
            gap: 36px;
            align-items: center;
            border: 1px solid rgba(210, 228, 255, 0.9);
            box-shadow: var(--shadow-card);
        }

        .highlight__text h3 {
            font-size: clamp(26px, 4vw, 40px);
            margin: 12px 0 18px;
        }

        .highlight__text p {
            color: var(--clr-muted);
            font-size: 16px;
            line-height: 1.7;
        }

        .highlight__visual {
            border-radius: 28px;
            overflow: hidden;
            border: 1px solid rgba(221, 232, 255, 0.85);
            box-shadow: var(--shadow-soft);
            background: #FFFFFF;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .highlight__visual img {
            transition: transform 0.35s ease, filter 0.35s ease;
        }

        .highlight__visual:hover {
            transform: translateY(-6px);
            box-shadow: 0 32px 60px rgba(79, 70, 229, 0.24);
        }

        .highlight__visual:hover img {
            transform: scale(1.05);
            filter: brightness(1.03);
        }

        .features {
            margin-top: 80px;
            display: grid;
            gap: 20px;
        }

        .feature-card {
            padding: 28px;
            border-radius: 28px;
            background: #FFFFFF;
            border: 1px solid rgba(210, 225, 255, 0.85);
            box-shadow: 0 20px 60px rgba(121, 97, 255, 0.22);
            display: flex;
            flex-direction: column;
            gap: 16px;
            transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 70px rgba(94, 126, 255, 0.28);
            border-color: rgba(132, 161, 255, 0.95);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(71, 211, 255, 0.35), rgba(121, 97, 255, 0.42));
            display: grid;
            place-items: center;
            transition: transform 0.24s ease, box-shadow 0.24s ease;
        }

        .feature-icon img {
            width: 26px;
            height: 26px;
        }

        .feature-card:hover .feature-icon {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 20px 40px rgba(121, 97, 255, 0.35);
        }

        .feature-card h5 {
            font-size: 18px;
            margin: 0;
        }

        .feature-card p {
            margin: 0;
            color: var(--clr-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        footer {
            background: #081029;
            color: rgba(255, 255, 255, 0.92);
            padding: 72px 0 32px;
            margin-top: auto;
        }

        .footer__grid {
            display: grid;
            gap: 32px;
        }

        .footer__brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .footer__brand img {
            width: 44px;
            height: 44px;
        }

        .footer-heading {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 14px;
            color: rgba(226, 232, 255, 0.7);
        }

        .footer-links a {
            color: inherit;
            transition: color 160ms ease;
        }

        .footer-links a:hover {
            color: #FFFFFF;
        }

        .footer__bottom {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            flex-direction: column;
            gap: 16px;
            font-size: 13px;
            color: rgba(226, 232, 255, 0.65);
        }

        .social {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            border-radius: var(--radius-pill);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 10px 18px;
            color: rgba(255, 255, 255, 0.82);
        }

        @media (min-width: 768px) {
            .hero {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .steps {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .highlight {
                grid-template-columns: 1.1fr 0.9fr;
            }

            .features {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .footer__grid {
                grid-template-columns: 1.2fr repeat(3, minmax(0, 1fr));
            }

            .footer__bottom {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }

        @media (min-width: 1024px) {
            .steps {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .features {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
        }
    </style>
</head>

<body>
    <div class="landing">
        {{-- Navigasi utama landing page dengan CTA login & daftar. --}}
        <header>
            <div class="container header__row">
                <a href="{{ route('landing') }}" class="brand motion-fade-up motion-delay-1">
                    <img src="{{ asset('img/logo/nesabalearn-logo.png') }}" alt="Logo NesabaLearn" class="brand__logo">
                    <div class="brand__text">
                        <span class="brand__name brand__name--gradient">NesabaLearn</span>
                        <span class="brand__sub">Learning Management System</span>
                    </div>
                </a>
                <nav class="nav-actions motion-fade-up motion-delay-2">
                    <a href="{{ route('login') }}" class="btn btn--ghost">Login</a>
                    <a href="{{ route('register') }}" class="btn btn--primary">Sign Up</a>
                </nav>
            </div>
        </header>

        <main>
            {{-- Hero section dengan tagline utama dan tombol ajakan. --}}
            <section class="section">
                <div class="container hero">
                    <div class="motion-fade-up motion-delay-2">
                        <span class="hero__badge motion-fade-up motion-delay-2">
                            <span style="width: 10px; height: 10px; border-radius: 50%; background: linear-gradient(90deg, #17B9FF, #D74AFF); box-shadow: 0 0 10px rgba(91, 91, 255, 0.4);"></span>
                            Platform Pembelajaran Modern
                        </span>
                        <h1 class="hero__title">
                            Platform Pembelajaran Terbaik Penulisan Artikel &amp; Jurnal Ilmiah
                        </h1>
                        <p class="hero__desc">
                            Tingkatkan keterampilan menulis artikel ilmiah dan mengelola jurnal OJS melalui platform
                            pembelajaran modern. Belajar kapan saja, di mana saja dengan video, quiz, meet, absensi, dan
                            materi interaktif.
                        </p>
                        <div class="nav-actions motion-fade-up motion-delay-3" style="margin-bottom: 14px;">
                            <a href="{{ route('login') }}" class="btn btn--primary motion-fade-scale motion-delay-3">Mulai Belajar Sekarang</a>
                            <span class="hero__meta motion-fade-up motion-delay-4">Akses mudah untuk guru, dosen, dan mahasiswa.</span>
                        </div>
                    </div>
                    <div class="hero__visual motion-fade-scale motion-delay-4">
                        <div class="hero__image">
                            <img src="{{ asset('img/placeholder/landing1.jpg') }}" alt="Peserta pelatihan NesabaLearn">
                        </div>
                    </div>
                </div>
            </section>

            {{-- Penjelasan singkat program pelatihan utama. --}}
            <section class="section" id="program">
                <div class="container">
                    <div class="media-card motion-fade-scale motion-delay-2" style="max-width: 860px; margin-inline: auto;">
                        <img src="{{ asset('img/placeholder/landing2.jpg') }}" alt="Kegiatan pelatihan NesabaLearn" style="object-fit: cover;">
                    </div>
                    <div class="text-block motion-fade-up motion-delay-3">
                        <h2 class="section-title">
                            Pembelajaran Artikel &amp; Jurnal Ilmiah, Lebih Mudah dan Terstruktur
                        </h2>
                        <p>
                            NesabaLearn menghadirkan LMS interaktif untuk membantu penulis, dosen, guru, dan mahasiswa
                            memahami alur penulisan artikel, publikasi jurnal, hingga pengelolaan OJS. Materi disusun
                            sistematis, mudah dipahami, dan didukung fitur digital lengkap.
                        </p>
                        <a href="#steps" class="btn btn--primary motion-fade-scale motion-delay-4">Lihat Program Pelatihan</a>
                    </div>
                </div>
            </section>

            {{-- Langkah-langkah belajar agar pengunjung memahami alur layanan. --}}
            <section class="section" id="steps" style="background: linear-gradient(180deg, rgba(231, 244, 255, 0.65), rgba(246, 250, 253, 0.2));">
                <div class="container motion-fade-up motion-delay-2">
                    <h3 class="section-title">Cara Menggunakan NesabaLearn</h3>
                    <p class="section-desc">
                        Ikuti langkah mudah untuk mulai belajar dan menguasai keterampilan menulis artikel &amp; editorial jurnal.
                    </p>
                    <div class="steps motion-fade-up motion-delay-2">
                        <div class="step-card motion-fade-up motion-delay-1">
                            <div class="step-icon">
                                <img src="{{ asset('img/logo/book-open.png') }}" alt="Ikon daftar program">
                            </div>
                            <h4>Daftar &amp; Pilih Program</h4>
                            <p>Registrasi cepat dan pilih program sesuai kebutuhan penulisan atau pengelolaan jurnal Anda.</p>
                        </div>
                        <div class="step-card motion-fade-up motion-delay-2">
                            <div class="step-icon">
                                <img src="{{ asset('img/logo/video-icon.png') }}" alt="Ikon video belajar">
                            </div>
                            <h4>Belajar Lewat Video</h4>
                            <p>Nikmati materi video interaktif, modul PDF, dan contoh artikel yang terstruktur.</p>
                        </div>
                        <div class="step-card motion-fade-up motion-delay-3">
                            <div class="step-icon">
                                <img src="{{ asset('img/logo/person-icon.png') }}" alt="Ikon komunitas belajar">
                            </div>
                            <h4>Ikuti Kelas &amp; Diskusi</h4>
                            <p>Diskusikan tugas, dapatkan feedback langsung, dan capai target penulisan akademik.</p>
                        </div>
                        <div class="step-card motion-fade-up motion-delay-4">
                            <div class="step-icon">
                                <img src="{{ asset('img/logo/search-icon.png') }}" alt="Ikon evaluasi">
                            </div>
                            <h4>Evaluasi &amp; Publikasi</h4>
                            <p>Selesaikan tugas akhir, dapatkan sertifikat, dan siap mengaplikasikan ke jurnal ilmiah OJS.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Highlight CTA sekunder yang menegaskan layanan sepanjang waktu. --}}
            <section class="section">
                <div class="container highlight motion-fade-scale motion-delay-2">
                    <div class="highlight__text motion-fade-up motion-delay-2">
                        <span class="hero__badge motion-fade-up motion-delay-2" style="margin-bottom: 12px;">Fleksibel &amp; Terpercaya</span>
                        <h3>Tersedia 24/7 untuk Kebutuhan Belajar Anda</h3>
                        <p>
                            Akses semua materi pelatihan tanpa batasan waktu. Cocok untuk dosen, guru, mahasiswa, hingga
                            praktisi yang ingin meningkatkan keterampilan menulis artikel dan mengelola jurnal ilmiah.
                        </p>
                        <a href="{{ route('register') }}" class="btn btn--primary motion-fade-scale motion-delay-3"
                            style="margin-top: 16px;">Gabung Sekarang</a>
                    </div>
                    <div class="highlight__visual motion-fade-scale motion-delay-4">
                        <img src="{{ asset('img/logo/diktisaintek.png') }}" alt="Kegiatan daring NesabaLearn">
                    </div>
                </div>
            </section>

            {{-- Daftar fitur utama platform NesabaLearn. --}}
            <section class="section" style="padding-bottom: 100px;">
                <div class="container">
                    <div class="features">
                        <div class="feature-card motion-fade-up motion-delay-1">
                            <div class="feature-icon">
                                <img src="{{ asset('img/logo/video-icon.png') }}" alt="Video interaktif">
                            </div>
                            <h5>Video Interaktif</h5>
                            <p>Belajar lewat tayangan materi yang jelas, terarah, dan mudah diikuti.</p>
                        </div>
                        <div class="feature-card motion-fade-up motion-delay-2">
                            <div class="feature-icon">
                                <img src="{{ asset('img/logo/star-icon.png') }}" alt="Quiz dan evaluasi">
                            </div>
                            <h5>Quiz &amp; Evaluasi</h5>
                            <p>Uji pemahaman Anda dengan quiz dan soal latihan yang aplikatif.</p>
                        </div>
                        <div class="feature-card motion-fade-up motion-delay-3">
                            <div class="feature-icon">
                                <img src="{{ asset('img/logo/person-icon.png') }}" alt="Mentor profesional">
                            </div>
                            <h5>Mentor Profesional</h5>
                            <p>Dampingan mentor berpengalaman yang siap membantu setiap proses belajar.</p>
                        </div>
                        <div class="feature-card motion-fade-up motion-delay-4">
                            <div class="feature-icon">
                                <img src="{{ asset('img/logo/folder-icon.png') }}" alt="Materi terstruktur">
                            </div>
                            <h5>Materi Terstruktur</h5>
                            <p>Modul PDF, artikel contoh, dan panduan OJS tersedia untuk semua peserta.</p>
                        </div>
                        <div class="feature-card motion-fade-up motion-delay-5">
                            <div class="feature-icon">
                                <img src="{{ asset('img/logo/search-icon.png') }}" alt="Absensi &amp; pelacakan">
                            </div>
                            <h5>Meet &amp; Absensi</h5>
                            <p>Ikuti kelas online dengan sistem absensi dan pelacakan progres terintegrasi.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        {{-- Informasi kontak dan tautan tambahan di bagian footer. --}}
        <footer>
            <div class="container">
                <div class="footer__grid">
                    <div>
                        <div class="footer__brand">
                            <img src="{{ asset('img/logo/nesabalearn-logo.png') }}" alt="Logo NesabaLearn">
                            <span style="font-weight:600; background: linear-gradient(90deg, #47D3FF 0%, #7961FF 50%, #FF5BC6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">NesabaLearn</span>
                        </div>
                        <p style="margin-top: 16px; color: rgba(226, 232, 255, 0.72); font-size: 14px; line-height: 1.7;">
                            Solusi pembelajaran penulisan artikel &amp; jurnal ilmiah yang lengkap, interaktif, dan terstruktur.
                        </p>
                    </div>
                    <div>
                        <h6 class="footer-heading">Tentang Kami</h6>
                        <div class="footer-links">
                            <a href="#">Profil</a>
                            <a href="#">Visi &amp; Misi</a>
                            <a href="#">Tim</a>
                        </div>
                    </div>
                    <div>
                        <h6 class="footer-heading">Pelatihan</h6>
                        <div class="footer-links">
                            <a href="#">Program Artikel Ilmiah</a>
                            <a href="#">Program Editorial OJS</a>
                            <a href="#">Sertifikasi</a>
                        </div>
                    </div>
                    <div>
                        <h6 class="footer-heading">Bantuan</h6>
                        <div class="footer-links">
                            <a href="#">Hubungi Kami</a>
                            <a href="#">FAQ</a>
                            <a href="#">Kebijakan Privasi</a>
                        </div>
                    </div>
                </div>
                <div class="footer__bottom">
                    <span>&copy; {{ now()->year }} NesabaLearn. Semua Hak Dilindungi.</span>
                    <a href="https://www.instagram.com/pkmunesaba?igsh=cHlyOXhqN2JucDd0" target="_blank" rel="noopener" class="social">
                        <img src="{{ asset('img/logo/instagram.png') }}" alt="Instagram" style="width: 18px; height: 18px;">
                        @Pkmunesaba
                    </a>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>
