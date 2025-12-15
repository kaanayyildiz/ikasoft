<!DOCTYPE html>
<html lang="tr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Primary Meta Tags -->
    <title>@yield('title', 'ikasoft - Özel Yazılım Çözümleri')</title>
    <meta name="title" content="@yield('title', 'ikasoft - Özel Yazılım Çözümleri')">
    <meta name="description" content="@yield('meta_description', 'Web ve bulut tabanlı yazılım projelerinizi uçtan uca tasarlıyor, geliştiriyor ve ölçekliyoruz. Laravel, PHP, JavaScript ve modern frontend framework\'leri ile özel yazılım çözümleri.')">
    <meta name="keywords" content="@yield('meta_keywords', 'yazılım geliştirme, web tasarım, mobil uygulama, Laravel, PHP, JavaScript, özel yazılım, yazılım ajansı, dijital dönüşüm, SaaS, e-ticaret')">
    <meta name="author" content="ikasoft">
    <meta name="robots" content="index, follow">
    <meta name="language" content="Turkish">
    <meta name="revisit-after" content="7 days">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', 'ikasoft - Özel Yazılım Çözümleri')">
    <meta property="og:description" content="@yield('og_description', 'Web ve bulut tabanlı yazılım projelerinizi uçtan uca tasarlıyor, geliştiriyor ve ölçekliyoruz. Laravel, PHP, JavaScript ve modern frontend framework\'leri ile özel yazılım çözümleri.')">
    <meta property="og:image" content="@yield('og_image', asset('images/ikasoft.png'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'ikasoft - Özel Yazılım Çözümleri')">
    <meta property="og:site_name" content="ikasoft">
    <meta property="og:locale" content="tr_TR">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('twitter_title', 'ikasoft - Özel Yazılım Çözümleri')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Web ve bulut tabanlı yazılım projelerinizi uçtan uca tasarlıyor, geliştiriyor ve ölçekliyoruz.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/ikasoft.png'))">
    <meta name="twitter:image:alt" content="@yield('twitter_image_alt', 'ikasoft - Özel Yazılım Çözümleri')">
    
    <!-- Additional SEO -->
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#2563eb">
    <meta name="format-detection" content="telephone=no">
    <link rel="alternate" hreflang="tr" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    
    <!-- Search Engine Verification (Add your verification codes here) -->
    @if(config('app.google_site_verification'))
    <meta name="google-site-verification" content="{{ config('app.google_site_verification') }}">
    @endif
    @if(config('app.bing_verification'))
    <meta name="msvalidate.01" content="{{ config('app.bing_verification') }}">
    @endif
    @if(config('app.yandex_verification'))
    <meta name="yandex-verification" content="{{ config('app.yandex_verification') }}">
    @endif
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('ikasoft.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('ikasoft.svg') }}">
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            black: '#121212',   // Main background
                            surface: '#1E1E1E', // Card/Section background
                            neon: '#00E676',    // Primary Accent (Neon Green)
                            cyan: '#00D4FF',    // Secondary Accent (Electric Turquoise)
                            light: '#F5F5F5',   // Main Text
                            muted: '#A3A3A3',   // Secondary Text
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Structured Data (JSON-LD) -->
    @yield('structured_data')
    <script>
        // Check local storage for theme preference
        // Default to light mode (else block) if no preference is stored or if it's not 'dark'
        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="font-sans text-slate-800 dark:text-brand-light antialiased bg-slate-50 dark:bg-brand-black selection:bg-blue-200 dark:selection:bg-brand-neon selection:text-blue-900 dark:selection:text-brand-black transition-colors duration-300">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Scripts -->
    <script>
        // Simple mobile menu toggle
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        if(btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>
