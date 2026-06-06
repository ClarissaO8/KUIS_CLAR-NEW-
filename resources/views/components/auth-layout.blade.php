<!doctype html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sistem Informasi Fakultas</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            font-family: 'Outfit', sans-serif;
            background: #eef2ff;
            color: #1e293b;
        }

        /* =======================
           FOOTER
        ======================= */
        footer{
            background: #0f172a;
            color: rgba(255,255,255,0.7);
            padding: 30px 0;
        }

        /* =======================
           RESPONSIVE
        ======================= */
        @media(max-width: 768px){

            .hero-box{
                padding: 40px 25px;
            }

            .hero-title{
                font-size: 2rem;
            }

            .hero-card{
                margin-top: 20px;
            }

        }

    </style>

</head>

<body>

    <!-- =======================
         HERO
    ======================== -->
    <section class="hero">

        <div class="container">

            <div class="hero-box">

                <div class="row align-items-center">

                    <div class="col-lg-7">

                        <h1 class="hero-title">
                            Kelola Data Fakultas Lebih Mudah
                        </h1>

                        <p class="hero-subtitle">
                            Sistem informasi berbasis Bootstrap 5 dengan
                            tampilan modern, clean, dan responsive untuk
                            pengelolaan data fakultas serta program studi.
                        </p>

                        <div class="d-flex gap-3 mt-4 flex-wrap">

                            <a href="/fakultas"
                               class="btn btn-light px-4 py-2 rounded-4 fw-semibold">
                                Lihat Fakultas
                            </a>

                            <a href="{{ route('prodi.index') }}"
                               class="btn btn-outline-light px-4 py-2 rounded-4">
                                Data Prodi
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <!-- CARD INFO -->
            <div class="hero-card">

                <div class="row g-4">

                    <div class="col-md-4">

                        <div class="card-modern h-100">

                            <div class="icon-box">
                                🎓
                            </div>

                            <h5 class="fw-bold">
                                Data Fakultas
                            </h5>

                            <p class="text-muted mb-0">
                                Mengelola seluruh data fakultas secara cepat
                                dan terstruktur.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card-modern h-100">

                            <div class="icon-box">
                                📘
                            </div>

                            <h5 class="fw-bold">
                                Program Studi
                            </h5>

                            <p class="text-muted mb-0">
                                Menyimpan dan mengatur data program studi
                                dengan mudah.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card-modern h-100">

                            <div class="icon-box">
                                ⚡
                            </div>

                            <h5 class="fw-bold">
                                Responsive UI
                            </h5>

                            <p class="text-muted mb-0">
                                Tampilan modern yang nyaman digunakan di semua
                                perangkat.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- =======================
         MAIN CONTENT
    ======================== -->
    <main>

        <div class="container content-section">

            {{ $slot }}

        </div>

    </main>

    <!-- =======================
         FOOTER
    ======================== -->
    <footer>

        <div class="container text-center">

            <p class="mb-1 fw-semibold">
                Sistem Informasi Fakultas
            </p>

            <small>
                © 2026 All Rights Reserved
            </small>

        </div>

    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>