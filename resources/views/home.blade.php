<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Koin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #0d2342;
            --navy-dark: #091a33;
            --blue: #1b8ef2;
            --blue-hover: #1378d1;
            --slate: #5c6b80;
            --bg-light: #f4f7fb;
            --white: #ffffff;
            --border: #e3eaf3;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            color: var(--navy);
            background-color: var(--navy);
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 6%;
            background-color: rgba(9, 26, 51, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--white);
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-btn {
            display: inline-block;
            padding: 9px 20px;
            background-color: var(--blue);
            color: var(--white);
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: background-color 0.2s, transform 0.15s;
        }

        .nav-btn:hover {
            background-color: var(--blue-hover);
            transform: translateY(-1px);
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: calc(100vh - 68px);
            background-color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 20px 80px;
            overflow: hidden;
        }

        .washer-bg {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 70%;
            pointer-events: none;
            z-index: 1;
        }

        .washer-bg svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .wave-anim {
            animation: waveShift 5s ease-in-out infinite alternate;
        }

        @keyframes waveShift {
            0% {
                transform: translateX(-14px);
            }
            100% {
                transform: translateX(14px);
            }
        }

        .hero-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 560px;
            background-color: var(--white);
            border-radius: 16px;
            padding: 44px 36px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(4, 13, 28, 0.45);
        }

        .badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 999px;
            background-color: #e8f3fe;
            color: var(--blue-hover);
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .hero-card h1 {
            font-size: 2.3rem;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.03em;
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .hero-card p {
            font-size: 1rem;
            color: var(--slate);
            margin-bottom: 28px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .btn {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-primary {
            background-color: var(--blue);
            color: var(--white);
            border: 1px solid var(--blue);
        }

        .btn-primary:hover {
            background-color: var(--blue-hover);
            border-color: var(--blue-hover);
        }

        /* Sections */
        .section {
            padding: 72px 6%;
            background-color: var(--bg-light);
        }

        .section-white {
            background-color: var(--white);
        }

        .section-inner {
            max-width: 1080px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 44px;
        }

        .section-title h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .section-title p {
            color: var(--slate);
            font-size: 0.98rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
        }

        .card {
            background-color: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px 24px;
        }

        .card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .card p {
            color: var(--slate);
            font-size: 0.93rem;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 20px;
        }

        .step-card {
            background-color: var(--bg-light);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px 20px;
        }

        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: var(--blue);
            color: var(--white);
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 14px;
        }

        .step-card h3 {
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .step-card p {
            color: var(--slate);
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            background-color: var(--navy-dark);
            color: rgba(255, 255, 255, 0.72);
            text-align: center;
            padding: 24px 20px;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .navbar {
                padding: 14px 5%;
            }

            .hero-card {
                padding: 32px 22px;
            }

            .hero-card h1 {
                font-size: 1.85rem;
            }

            .hero-actions .btn {
                width: 100%;
                text-align: center;
            }

            .washer-bg {
                height: 45%;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">
            <svg width="26" height="26" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                <rect x="2" y="2" width="24" height="24" rx="5" fill="#4b5f7d"/>
                <rect x="2" y="2" width="24" height="6" rx="3" fill="#364a6a"/>
                <circle cx="7" cy="5" r="1.5" fill="#8ea3bf"/>
                <circle cx="14" cy="17" r="6.5" fill="#7c8ea8"/>
                <circle cx="14" cy="17" r="4.8" fill="#132b4f"/>
                <path d="M9.5 17.2 Q11.8 15.6 14 17.2 T18.5 17.2 A4.8 4.8 0 0 1 9.5 17.2 Z" fill="#286496"/>
            </svg>
            Laundry Koin
        </a>
        <div class="nav-links">
            <a href="{{ url('/login') }}" class="nav-btn">Login Admin</a>
        </div>
    </nav>

    <header class="hero">
        <div class="hero-card">
            <span class="badge">Self-Service Laundry</span>
            <h1>Laundry Koin</h1>
            <p>Solusi cuci dan pengeringan pakaian mandiri berbasis koin yang cepat, higienis, dan mudah digunakan setiap hari.</p>
            <div class="hero-actions">
                <a href="{{ url('/login') }}" class="btn btn-primary">Masuk Admin</a>
            </div>
        </div>

        <div class="washer-bg" aria-hidden="true">
            <svg viewBox="0 0 1200 400" preserveAspectRatio="xMidYMax slice">
                <defs>
                    <clipPath id="drumClip">
                        <circle cx="150" cy="230" r="84"/>
                    </clipPath>
                    <g id="washer">
                        <rect x="0" y="16" width="300" height="384" rx="22" fill="#4b5f7d"/>
                        <path d="M22 16 H278 A22 22 0 0 1 300 38 V84 H0 V38 A22 22 0 0 1 22 16 Z" fill="#364a6a"/>
                        <circle cx="48" cy="50" r="15" fill="#7084a1"/>
                        <rect x="182" y="34" width="88" height="30" rx="6" fill="#1e3454"/>
                        <circle cx="150" cy="230" r="110" fill="#7789a4"/>
                        <circle cx="150" cy="230" r="84" fill="#132b4f"/>
                        <g clip-path="url(#drumClip)">
                            <path class="wave-anim" d="M-20 228 Q22 206 65 228 T150 228 T235 228 T320 228 V330 H-20 Z" fill="#235c8d"/>
                        </g>
                    </g>
                </defs>
                <use href="#washer" x="-42" y="0"/>
                <use href="#washer" x="286" y="0"/>
                <use href="#washer" x="614" y="0"/>
                <use href="#washer" x="942" y="0"/>
            </svg>
        </div>
    </header>

    <section id="layanan" class="section">
        <div class="section-inner">
            <div class="section-title">
                <h2>Layanan Kami</h2>
                <p>Dirancang agar proses mencuci lebih praktis dan efisien.</p>
            </div>
            <div class="grid-3">
                <div class="card">
                    <h3>Cuci Mandiri (Washer)</h3>
                    <p>Mesin cuci bukaan depan berkapasitas besar untuk mencuci pakaian harian, sprei, maupun handuk secara menyeluruh.</p>
                </div>
                <div class="card">
                    <h3>Pengering Cepat (Dryer)</h3>
                    <p>Sistem pengeringan bersuhu optimal agar pakaian cepat kering tanpa perlu menunggu proses penjemuran lama.</p>
                </div>
                <div class="card">
                    <h3>Manajemen Terintegrasi</h3>
                    <p>Pengelolaan transaksi, data mesin, dan laporan operasional terpusat melalui panel khusus admin.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="section section-white">
        <div class="section-inner">
            <div class="section-title">
                <h2>Cara Menggunakan</h2>
                <p>Empat langkah mudah mencuci di Laundry Koin.</p>
            </div>
            <div class="steps">
                <div class="step-card">
                    <span class="step-number">1</span>
                    <h3>Pilih Mesin</h3>
                    <p>Masukkan pakaian ke mesin cuci yang tersedia dan tambahkan deterjen serta pewangi.</p>
                </div>
                <div class="step-card">
                    <span class="step-number">2</span>
                    <h3>Masukkan Koin</h3>
                    <p>Masukkan koin sesuai layanan yang dipilih pada slot mesin cuci atau pengering.</p>
                </div>
                <div class="step-card">
                    <span class="step-number">3</span>
                    <h3>Mulai Proses</h3>
                    <p>Tekan tombol mulai dan tunggu hingga siklus pencucian atau pengeringan selesai.</p>
                </div>
                <div class="step-card">
                    <span class="step-number">4</span>
                    <h3>Ambil Pakaian</h3>
                    <p>Setelah selesai, pakaian bersih dan kering siap dilipat lalu dibawa pulang.</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        &copy; {{ date('Y') }} Laundry Koin. All rights reserved.
    </footer>

</body>
</html>