<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Merit Study Resources — Free past papers, revision notes and practice resources')</title>
    {{--    <title>Merit Study Resources — Free past papers, revision notes and practice resources</title> --}}
    @yield('page-seo')
    <meta name="description" content="@yield('meta_description', 'Free GCSE, IGCSE, AS and A Level past papers, revision notes, topic questions, topic tests, workbooks and worked solutions, organised by subject and exam board.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('frontend/new/assets/images/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('frontend/new/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/new/css/pages.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/new/css/subjects.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/new/css/resources.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/new/css/bookshop.css') }}" rel="stylesheet">
    <meta name="google-site-verification" content="lPvNOY9Rj6EYxBxxdKN7QI442VoalhjWTtzDTx_9Jbg" />
    @php
        $robots = request()->hasAny(['p', 'category', 'cat_s', 'q']) ? 'noindex, follow' : 'index, follow';
    @endphp
    @if (!empty($seo->google_verification))
        <meta name="google-site-verification" content="{{ $seo->google_verification }}" />
    @endif
    @if (!empty($seo->bing_verification))
        <meta name="msvalidate.01" content="{{ $seo->bing_verification }}" />
    @endif
    @stack('css')


    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-YDG4M0JY4F"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-YDG4M0JY4F');
    </script>
</head>

<body class="@yield('body_class')">
    {{-- <a class="skip-link" href="#main">Skip to main content</a> --}}

    @include('layouts.new-frontend.header')

    <main id="main">

        @yield('content')

    </main>

    <!-- ====================
     8. TOAST AREA
===================== -->
    <div class="toast" id="toast-area">
        <div class="ct-ico">
            <!-- Example: Error/Close SVG Icon -->
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </div>
        <span id="toast-area-message">Failed to save changes. Please try again.</span>
    </div>


    @include('layouts.new-frontend.footer')

    <script src="https://code.jquery.com/jquery-4.0.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/new/js/main.js') }}"></script>
    <script src="{{ asset('frontend/new/js/resources.js') }}"></script>
    <script href="{{ asset('frontend/new/js/bookshop.js') }}"></script>
    @stack('js')
</body>

</html>
