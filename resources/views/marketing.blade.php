<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="کیوسک، صندوق نامهٔ فارسی برای خواندن، مرتب کردن و پاسخ دادن به ایمیل‌ها.">
    <meta name="theme-color" content="#ffffff">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'کیوسک | نامه‌های مهم، دم دست')">
    <meta property="og:description" content="کیوسک، صندوق نامهٔ فارسی برای خواندن، مرتب کردن و پاسخ دادن به ایمیل‌ها.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('kioosk-logos/kioosk-logo-bilingual-blue-badge-1200.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="400">
    <meta property="og:image:alt" content="کیوسک | Kioosk">
    <title>@yield('title', 'کیوسک | نامه‌های مهم، دم دست')</title>
    <x-kioosk-icons />
    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="landing" id="top">
    <a class="skip-link" href="#landing-content">رفتن به محتوای اصلی</a>
    <header class="landing-header">
        <a class="landing-brand" href="{{ route('landing', absolute: false) }}">
            <img class="landing-logo"
                src="{{ asset('kioosk-logos/kioosk-logo-horizontal-persian-300.webp') }}"
                srcset="{{ asset('kioosk-logos/kioosk-logo-horizontal-persian-300.webp') }} 300w, {{ asset('kioosk-logos/kioosk-logo-horizontal-persian-600.webp') }} 600w"
                sizes="(max-width: 666px) 120px, (max-width: 833px) 18vw, 150px"
                width="300" height="102" alt="کیوسک" fetchpriority="high">
        </a>
        <nav aria-label="صفحهٔ اصلی">
            @if (request()->routeIs('demo'))
                <a class="landing-nav-link" href="{{ route('landing', absolute: false) }}">صفحهٔ اصلی</a>
            @else
                <a class="landing-nav-link" href="{{ route('demo', absolute: false) }}">دموی کیوسک</a>
            @endif
            <a class="landing-nav-link" href="{{ route('landing', absolute: false) }}#reviews">دیدگاه‌ها</a>
            @auth
                <a class="secondary landing-button" href="{{ route('imbox', absolute: false) }}">باز کردن صندوق</a>
            @else
                <a class="secondary landing-button" href="{{ route('login', absolute: false) }}">ورود</a>
                <a class="primary landing-button" href="{{ route('register', absolute: false) }}">ساخت حساب</a>
            @endauth
        </nav>
    </header>

    <main id="landing-content" tabindex="-1">
        @yield('content')
    </main>

    <section class="landing-end">
        <div class="landing-wrap">
            @auth
                <h2>به صندوق خود برگردید</h2>
                <a class="primary landing-button" href="{{ route('imbox', absolute: false) }}">باز کردن صندوق</a>
            @else
                <h2>نشانی ایمیل خود را بسازید</h2>
                <a class="primary landing-button" href="{{ route('register', absolute: false) }}">ساخت حساب کیوسک</a>
            @endauth
        </div>
    </section>

    <footer class="landing-footer landing-wrap">
        <a class="landing-footer-brand" href="{{ route('landing', absolute: false) }}">
            <img src="{{ asset('kioosk-logos/kioosk-logo-stacked-bilingual.webp') }}"
                width="1254" height="1254" alt="کیوسک | Kioosk" loading="lazy">
        </a>
        <h2>روزتان خوش!</h2>
        <nav aria-label="پیوندهای پایین صفحه">
            <a href="{{ route('landing', absolute: false) }}#reviews">دیدگاه‌ها</a>
            <a href="#folders">راهنمای صندوق</a>
            <a href="#important">نامه‌های مهم</a>
            <a href="#receipts">رسیدها</a>
            <a href="#feed">خواندنی‌ها</a>
            <a href="#later">پاسخ بعداً</a>
            @auth
                <a href="{{ route('imbox', absolute: false) }}">صندوق نامه‌ها</a>
            @else
                <a href="{{ route('login', absolute: false) }}">ورود</a>
                <a href="{{ route('register', absolute: false) }}">ساخت حساب</a>
            @endauth
            <a href="#top">بازگشت به بالا ↑</a>
        </nav>
        <small>© کیوسک · <bdi dir="ltr">Kioosk</bdi></small>
    </footer>
</body>
</html>
