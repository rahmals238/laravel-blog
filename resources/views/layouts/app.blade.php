<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyZone</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body,
        .navbar,
        footer,
        .btn,
        .custom-card{
            transition:all 0.3s ease;
        }

        body{
            min-height:100vh;
            display:flex;
            flex-direction:column;
            background:#eef1f5;
            color:#1e293b;
            font-family:Arial, Helvetica, sans-serif;
        }

        main{
            flex:1;
        }

        /* =========================
           Navbar
        ========================== */

        .navbar{
            background:linear-gradient(90deg,#2563eb,#1d4ed8);
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }

        .navbar-brand{
            font-size:28px;
            font-weight:bold;
            color:white !important;
        }

        .nav-link{
            color:white !important;
            border-radius:8px;
            padding:8px 14px !important;
        }

        .nav-link:hover{
            background:rgba(255,255,255,0.15);
        }

        /* =========================
           Hero Section
        ========================== */

        .hero{
            text-align:center;
            padding:40px 20px 20px;
        }

        .hero h1{
            color:#1e293b;
            font-size:60px;
            font-weight:bold;
        }

        .hero p{
            color:#64748b;
            font-size:20px;
            margin-top:15px;
        }

        /* =========================
           Custom Card
        ========================== */

        .custom-card{
            background:#ffffff;
            border-radius:16px;
            padding:10px;
            box-shadow:0 4px 12px rgba(0,0,0,0.05);
            height:100%;
        }

        .custom-card:hover{
            transform:translateY(-4px);
            box-shadow:0 8px 18px rgba(0,0,0,0.08);
        }

        .custom-card h4{
            color:#2563eb;
            font-size:20px;
            font-weight:700;
            margin-bottom:14px;
        }

        .custom-card p{
            color:#334155;
            line-height:1.8;
            margin-bottom:0;
        }

        /* =========================
           Footer
        ========================== */

        footer{
            background:#081028;
            color:white;
            text-align:center;
            padding:20px;
            margin-top:20px;
        }

        /* =========================
           Dark Mode
        ========================== */

        [data-bs-theme="dark"] body{
            background:#0f172a;
        }

        [data-bs-theme="dark"] .navbar{
            background:linear-gradient(90deg,#0f172a,#1e293b) !important;
        }

        [data-bs-theme="dark"] .hero h1{
            color:white;
        }

        [data-bs-theme="dark"] .hero p{
            color:#cbd5e1;
        }

        [data-bs-theme="dark"] h1,
        [data-bs-theme="dark"] h2,
        [data-bs-theme="dark"] h3,
        [data-bs-theme="dark"] h4,
        [data-bs-theme="dark"] h5,
        [data-bs-theme="dark"] h6,
        [data-bs-theme="dark"] p{
            color:white;
        }

        [data-bs-theme="dark"] .custom-card{
            background:#1e293b;
        }

        [data-bs-theme="dark"] .custom-card h4{
            color:#60a5fa;
        }

        [data-bs-theme="dark"] .custom-card p{
            color:#cbd5e1;
        }

        [data-bs-theme="dark"] footer{
            background:#020617;
        }

        [data-bs-theme="dark"] .tentang-title,
        [data-bs-theme="dark"] .tentang-text{
            color:white;
        }

        /* =========================
           Form Dark Mode
        ========================== */

        [data-bs-theme="dark"] label{
            color:white;
        }

        [data-bs-theme="dark"] .form-control{
            background:#1e293b;
            border:1px solid #334155;
            color:white;
        }

        [data-bs-theme="dark"] .form-control::placeholder{
            color:#94a3b8;
        }

        [data-bs-theme="dark"] .form-control:focus{
            background:#1e293b;
            color:white;
            border-color:#60a5fa;
            box-shadow:none;
        }

    </style>

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand" href="/">
                StudyZone
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/tentang">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/portofolio">Portofolio</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/blog">Blog</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/kontak">Kontak</a>
                    </li>

                </ul>

                <!-- Dark Mode Button -->
                <button class="btn btn-light ms-3" id="theme-toggle">
                    🌙 Dark Mode
                </button>

            </div>

        </div>

    </nav>

    <!-- Content -->
    <main>

        <div class="container py-5">

            @yield('content')

        </div>

    </main>

    <!-- Footer -->
    <footer>

        <p class="mb-0">
            © 2026 StudyZone - Platform Pendidikan Modern
        </p>

    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    <!-- Dark Mode Script -->
    <script>

        const html = document.documentElement;
        const toggleBtn = document.getElementById('theme-toggle');

        // Ambil tema dari localStorage
        const savedTheme = localStorage.getItem('theme');

        if(savedTheme){

            html.setAttribute('data-bs-theme', savedTheme);

            if(savedTheme === 'dark'){
                toggleBtn.innerHTML = '☀️ Light Mode';
            }

        }

        // Toggle Theme
        toggleBtn.addEventListener('click', function(){

            let currentTheme =
                html.getAttribute('data-bs-theme');

            if(currentTheme === 'light'){

                html.setAttribute('data-bs-theme', 'dark');

                localStorage.setItem('theme', 'dark');

                toggleBtn.innerHTML = '☀️ Light Mode';

            }else{

                html.setAttribute('data-bs-theme', 'light');

                localStorage.setItem('theme', 'light');

                toggleBtn.innerHTML = '🌙 Dark Mode';

            }

        });

    </script>

</body>
</html>