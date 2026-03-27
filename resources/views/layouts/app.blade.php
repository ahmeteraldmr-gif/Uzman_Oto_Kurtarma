<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Uzman Oto Yardım') }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        /* Floating WhatsApp Button */
        .whatsapp-float {
            position: fixed;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: transform 0.3s ease;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            color: white;
        }

        /* Mobile Menu Styles */
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary-color);
            z-index: 2000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 32px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .mobile-menu-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .mobile-menu-overlay a {
            color: white;
            font-size: 2rem;
            text-decoration: none;
            font-weight: 700;
            transition: var(--transition);
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 10px;
            z-index: 2001;
        }

        .menu-toggle span {
            display: block;
            width: 28px;
            height: 3px;
            background: var(--primary-color);
            margin-bottom: 5px;
            transition: var(--transition);
            border-radius: 2px;
        }

        @media (max-width: 768px) {
            .menu-toggle { display: block; }
            .nav-links { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="mobile-menu-overlay" id="mobileOverlay">
        <button class="menu-toggle" style="position: absolute; top: 20px; right: 20px;" onclick="toggleMenu()">
            <span style="background: white; transform: rotate(45deg) translate(5px, 6px);"></span>
            <span style="opacity: 0;"></span>
            <span style="background: white; transform: rotate(-45deg) translate(5px, -7px);"></span>
        </button>
        <a href="{{ route('home') }}" onclick="toggleMenu()">Ana Sayfa</a>
        <a href="{{ route('services') }}" onclick="toggleMenu()">Hizmetler</a>
        <a href="{{ route('about') }}" onclick="toggleMenu()">Hakkımızda</a>
        <a href="{{ route('gallery') }}" onclick="toggleMenu()">Galeri</a>
        <a href="{{ route('faq') }}" onclick="toggleMenu()">S.S.S.</a>
        <a href="{{ route('contact') }}" onclick="toggleMenu()">İletişim</a>
    </div>

    <header>
        <div class="container">
            <nav>
                <a href="{{ route('home') }}" class="logo">UZMAN OTO YARDIM</a>
                <button class="menu-toggle" id="menuToggle" onclick="toggleMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-links">
                    <li><a href="{{ route('home') }}">Ana Sayfa</a></li>
                    <li><a href="{{ route('services') }}">Hizmetler</a></li>
                    <li><a href="{{ route('about') }}">Hakkımızda</a></li>
                    <li><a href="{{ route('gallery') }}">Galeri</a></li>
                    <li><a href="{{ route('faq') }}">S.S.S.</a></li>
                    <li><a href="{{ route('contact') }}" class="nav-cta">İletişim</a></li>
                    <li><a href="tel:+905426799611" class="nav-cta">Hemen Ara</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h3>UZMAN OTO YARDIM</h3>
                    <p>7/24 Güvenilir Yol Yardım ve Çekici Hizmetleri. Uzman kadromuzla yanınızdayız.</p>
                </div>
                <div>
                    <h3>Hızlı Linkler</h3>
                    <ul style="list-style: none;">
                        <li><a href="{{ route('services') }}" style="color: white; text-decoration: none;">Hizmetlerimiz</a></li>
                        <li><a href="{{ route('gallery') }}" style="color: white; text-decoration: none;">Galeri</a></li>
                        <li><a href="{{ route('faq') }}" style="color: white; text-decoration: none;">S.S.S. (Sıkça Sorulan Sorular)</a></li>
                        <li><a href="{{ route('about') }}" style="color: white; text-decoration: none;">Hakkımızda</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="color: white; font-size: 1.25rem; margin-bottom: 24px;">İletişim</h4>
                    <ul style="list-style: none; opacity: 0.6;">
                        <li style="margin-bottom: 12px;">📍 Hatay / Dörtyol</li>
                        <li style="margin-bottom: 12px;">📞 0542 679 96 11</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Uzman Oto Yardım. Tüm Hakları Saklıdır.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/905426799611" class="whatsapp-float" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93a7.898 7.898 0 0 0-2.327-5.607zM7.994 14.52a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
        </svg>
    </a>
    <script>
        function toggleMenu() {
            const overlay = document.getElementById('mobileOverlay');
            overlay.classList.toggle('active');
            document.body.style.overflow = overlay.classList.contains('active') ? 'hidden' : 'auto';
        }
    </script>
</body>
</html>
