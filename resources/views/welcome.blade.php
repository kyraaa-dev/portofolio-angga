<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <!-- Primary Meta Tags -->
    <title>{{ $settings['name'] ?? 'ANGGA WIRANATA' }} | Web Craftsman — Edisi Manga</title>
    <meta name="title" content="{{ $settings['name'] ?? 'ANGGA WIRANATA' }} | Web Craftsman — Edisi Manga">
    <meta name="description" content="{{ $settings['description'] ?? 'Meracik web modern yang cepat, bersih, dan berkarakter dengan Laravel & React — Portofolio Angga Wiranata (ANGGA.LAB).' }}">
    <meta name="keywords" content="Web Developer, Web Craftsman, Software Engineer, Frontend Developer, Laravel, React, Portfolio, Angga Wiranata, ANGGA.LAB, Programmer Indonesia">
    <meta name="author" content="{{ $settings['name'] ?? 'ANGGA WIRANATA' }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="https://anggawiranata.my.id/">
    <link rel="image_src" href="https://anggawiranata.my.id/images/og-image.png?v=4">
    <meta name="thumbnail" content="https://anggawiranata.my.id/images/og-image.png?v=4">
    <meta name="theme-color" id="theme-color-meta" content="#f6f1e4">

    <!-- Schema.org JSON-LD for Google Search Thumbnail & Profile -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "ProfilePage",
      "url": "https://anggawiranata.my.id/",
      "name": "{{ $settings['name'] ?? 'ANGGA WIRANATA' }} | Web Craftsman — Edisi Manga",
      "image": "https://anggawiranata.my.id/images/og-image.png?v=4",
      "thumbnailUrl": "https://anggawiranata.my.id/images/og-image.png?v=4",
      "primaryImageOfPage": {
        "@@type": "ImageObject",
        "url": "https://anggawiranata.my.id/images/og-image.png?v=4",
        "contentUrl": "https://anggawiranata.my.id/images/og-image.png?v=4",
        "width": 1200,
        "height": 630
      },
      "mainEntity": {
        "@@type": "Person",
        "name": "{{ $settings['name'] ?? 'ANGGA WIRANATA' }}",
        "jobTitle": "Web Craftsman (Full-stack Developer)",
        "url": "https://anggawiranata.my.id/",
        "image": "https://anggawiranata.my.id/images/og-image.png?v=4",
        "sameAs": [
          "https://github.com/kyraaa-dev",
          "https://www.linkedin.com/in/angga-wiranata-320837420",
          "https://www.instagram.com/_anggawiranata"
        ],
        "description": "Meracik web modern yang cepat, bersih, dan berkarakter dengan Laravel & React — Portofolio Angga Wiranata (ANGGA.LAB)."
      }
    }
    </script>

    <!-- Open Graph / Facebook / WhatsApp / LinkedIn -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://anggawiranata.my.id/">
    <meta property="og:site_name" content="ANGGA.LAB — Angga Wiranata">
    <meta property="og:title" content="{{ $settings['name'] ?? 'ANGGA WIRANATA' }} | Web Craftsman — Edisi Manga">
    <meta property="og:description" content="{{ $settings['description'] ?? 'Meracik web modern yang cepat, bersih, dan berkarakter dengan Laravel & React — Portofolio Angga Wiranata (ANGGA.LAB).' }}">
    <meta property="og:image" content="https://anggawiranata.my.id/images/og-image.png?v=4">
    <meta property="og:image:secure_url" content="https://anggawiranata.my.id/images/og-image.png?v=4">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="ANGGA WIRANATA — Web Craftsman Edisi Manga (ANGGA.LAB)">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://anggawiranata.my.id/">
    <meta name="twitter:title" content="{{ $settings['name'] ?? 'ANGGA WIRANATA' }} | Web Craftsman — Edisi Manga">
    <meta name="twitter:description" content="{{ $settings['description'] ?? 'Meracik web modern yang cepat, bersih, dan berkarakter dengan Laravel & React — Portofolio Angga Wiranata (ANGGA.LAB).' }}">
    <meta name="twitter:image" content="https://anggawiranata.my.id/images/og-image.png?v=4">
    <meta name="twitter:image:alt" content="ANGGA WIRANATA — Web Craftsman Edisi Manga (ANGGA.LAB)">

    <!-- Favicon, Manifest & Search Icons -->
    <link rel="icon" type="image/png" sizes="48x48" href="images/favicon-48x48.png">
    <link rel="icon" type="image/png" sizes="192x192" href="images/favicon-192x192.png">
    <link rel="apple-touch-icon" sizes="180x180" href="images/favicon-192x192.png">
    <link rel="manifest" href="site.webmanifest">

    <!-- Google Fonts: Bangers (Display/Manga) + Kosugi Maru (Readable Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Kosugi+Maru&display=swap" rel="stylesheet">

    <!-- Prevent Theme & Language Flash (Follows Saved Preference) -->
    <script>
        (function() {
            try {
                var saved = localStorage.getItem('manga_theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = (saved === 'dark' || saved === 'light') ? saved : (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
                var meta = document.getElementById('theme-color-meta');
                if (meta) meta.setAttribute('content', theme === 'dark' ? '#121212' : '#f6f1e4');
                var savedLang = localStorage.getItem('manga_lang');
                var lang = (savedLang === 'en' || savedLang === 'id') ? savedLang : 'id';
                document.documentElement.lang = lang;
                document.documentElement.setAttribute('data-lang', lang);
            } catch (e) {}
        })();
    </script>

    <style>
        /* =====================================================================
           MANGA EDITION DESIGN SYSTEM — Desain.md (Angga Wiranata)
           Black Ink on Cream Paper + Single Red Accent, Hard Borders, Zero Lag
           ===================================================================== */
        :root {
            --paper: #f6f1e4;
            --ink: #111111;
            --panel: #fffdf6;
            --red: #e63946;
            --tone: rgba(17, 17, 17, 0.16);
            --mute: #444444;
            --on-red: #fffdf6;
            --font-display: 'Bangers', Impact, 'Arial Black', sans-serif;
            --font-body: 'Kosugi Maru', 'Trebuchet MS', system-ui, -apple-system, sans-serif;
            --nav-h: 72px;
        }

        [data-theme="dark"] {
            --paper: #121212;
            --ink: #f2efe6;
            --panel: #1c1c1c;
            --red: #ff5a66;
            --tone: rgba(242, 239, 230, 0.14);
            --mute: #c9c5ba;
            --on-red: #ffffff;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: calc(var(--nav-h) + 18px);
            background-color: var(--paper);
            scrollbar-color: var(--ink) var(--paper);
            scrollbar-width: thin;
        }

        body {
            font-family: var(--font-body);
            font-size: 1rem;
            line-height: 1.6;
            color: var(--ink);
            background-color: var(--paper);
            background-image: radial-gradient(var(--tone) 1.2px, transparent 1.2px);
            background-size: 14px 14px;
            min-height: 100vh;
            overflow-x: clip;
            -webkit-font-smoothing: antialiased;
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }

        img {
            max-width: 100%;
            display: block;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
            color: inherit;
        }

        /* Headings — Always Uppercase Bangers */
        h1, h2, h3, .font-display {
            font-family: var(--font-display);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 400;
        }

        h1 { font-size: clamp(3rem, 9vw, 6rem); line-height: 0.96; }
        h2 { font-size: clamp(2rem, 6vw, 3.2rem); line-height: 1; }
        h3 { font-size: 1.55rem; line-height: 1.12; }

        /* Container */
        .wrap {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding-left: max(18px, env(safe-area-inset-left, 18px));
            padding-right: max(18px, env(safe-area-inset-right, 18px));
        }

        /* Core Manga Panel Component */
        .panel {
            position: relative;
            background: var(--panel);
            border: 4px solid var(--ink);
            box-shadow: 7px 7px 0 var(--ink);
        }

        /* Background Patterns */
        .speedlines {
            overflow: hidden;
        }
        .speedlines::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(ellipse 68% 62% at 50% 50%, var(--panel) 30%, transparent 94%),
                repeating-conic-gradient(from 0deg at 50% 50%, var(--tone) 0deg 2deg, transparent 2deg 9deg);
            pointer-events: none;
            z-index: 0;
        }
        .speedlines > * {
            position: relative;
            z-index: 1;
        }

        .radials {
            overflow: hidden;
        }
        .radials::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: repeating-radial-gradient(circle at 50% 50%, var(--tone) 0 1.4px, transparent 1.4px 10px);
            pointer-events: none;
            z-index: 0;
        }
        .radials > * {
            position: relative;
            z-index: 1;
        }

        /* SFX Decorative Typography */
        .sfx {
            font-family: var(--font-display);
            color: var(--red);
            -webkit-text-stroke: 2px var(--ink);
            paint-order: stroke fill;
            letter-spacing: 0.06em;
            line-height: 1;
            user-select: none;
            pointer-events: none;
            display: inline-block;
        }

        /* Manga Button */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: var(--font-display);
            font-size: 1.25rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 10px 22px 8px;
            background: var(--red);
            color: var(--on-red);
            border: 3px solid var(--ink);
            box-shadow: 4px 4px 0 var(--ink);
            cursor: pointer;
            line-height: 1.1;
            transition: transform 0.12s ease, box-shadow 0.12s ease, background-color 0.12s ease, color 0.12s ease;
        }
        [data-theme="dark"] .btn:not(.alt) {
            text-shadow: 1.5px 1.5px 0 #111111;
        }
        .btn:hover {
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0 var(--ink);
        }
        .btn:active {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0 var(--ink);
        }
        .btn.alt {
            background: var(--panel);
            color: var(--ink);
        }
        .btn.alt:hover {
            background: var(--ink);
            color: var(--panel);
        }

        /* Manga Tags */
        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .tag {
            display: inline-block;
            padding: 4px 10px;
            font-size: 0.85rem;
            font-weight: 700;
            background: var(--paper);
            color: var(--ink);
            border: 2px solid var(--ink);
            line-height: 1.3;
        }

        /* Chapter Heading (BAB 1–5) */
        .chapter {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 56px;
            margin-bottom: 24px;
        }
        .chapter-num {
            flex-shrink: 0;
            display: inline-block;
            background: var(--red);
            color: var(--on-red);
            font-family: var(--font-display);
            font-size: 1.35rem;
            letter-spacing: 0.06em;
            padding: 5px 14px 3px;
            border: 3px solid var(--ink);
            box-shadow: 4px 4px 0 var(--ink);
            transform: skew(-10deg);
            line-height: 1.1;
        }
        [data-theme="dark"] .chapter-num {
            text-shadow: 1.5px 1.5px 0 #111111;
        }
        .chapter-num > span {
            display: inline-block;
            transform: skew(10deg);
        }
        .chapter h2 {
            flex-shrink: 0;
        }
        .chapter-line {
            flex: 1;
            height: 6px;
            background: var(--ink);
            min-width: 24px;
        }

        /* =====================================================================
           NAVIGATION (Sticky, 4px Bottom Border, ANGGA.DEV)
           ===================================================================== */
        .nav {
            position: sticky;
            top: 0;
            z-index: 500;
            background: var(--paper);
            border-bottom: 4px solid var(--ink);
            padding-top: env(safe-area-inset-top, 0px);
        }
        .nav-inner {
            min-height: var(--nav-h);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 8px;
            padding-bottom: 8px;
        }
        .brand {
            font-family: var(--font-display);
            font-size: 2rem;
            letter-spacing: 0.06em;
            line-height: 1;
            display: inline-flex;
            align-items: baseline;
            color: var(--ink);
            transition: transform 0.12s ease;
        }
        .brand:hover {
            transform: translate(-2px, -2px);
        }
        .brand-dot {
            color: var(--red);
            margin: 0 1px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-link {
            font-weight: 700;
            font-size: 0.94rem;
            padding: 7px 12px;
            border: 2px solid transparent;
            transition: transform 0.12s ease, background-color 0.12s ease, color 0.12s ease, border-color 0.12s ease;
        }
        .nav-link:hover,
        .nav-link.active {
            background: var(--red);
            color: var(--on-red);
            border-color: var(--ink);
            transform: translate(-2px, -2px);
            box-shadow: 3px 3px 0 var(--ink);
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .lang-switch {
            display: inline-flex;
            align-items: stretch;
            height: 40px;
            background: var(--panel);
            border: 3px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            overflow: hidden;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .lang-switch:hover {
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--ink);
        }
        .lang-opt {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 11px;
            border: none;
            background: transparent;
            color: var(--ink);
            font-family: var(--font-display);
            font-size: 1.05rem;
            letter-spacing: 0.06em;
            line-height: 1;
            cursor: pointer;
            transition: background-color 0.12s ease, color 0.12s ease;
        }
        .lang-opt + .lang-opt {
            border-left: 2.5px solid var(--ink);
        }
        .lang-opt:hover:not(.active) {
            background: var(--paper);
        }
        .lang-opt.active {
            background: var(--red);
            color: var(--on-red);
        }
        [data-theme="dark"] .lang-opt.active {
            text-shadow: 1px 1px 0 #111111;
        }
        .theme-btn,
        .menu-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 40px;
            padding: 0 12px;
            background: var(--panel);
            color: var(--ink);
            border: 3px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            cursor: pointer;
            font-family: var(--font-display);
            font-size: 1.05rem;
            letter-spacing: 0.05em;
            transition: transform 0.12s ease, box-shadow 0.12s ease, background-color 0.12s ease, color 0.12s ease;
        }
        .theme-btn:hover,
        .menu-btn:hover {
            background: var(--red);
            color: var(--on-red);
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--ink);
        }
        .menu-btn {
            display: none;
            width: 42px;
            padding: 0;
            position: relative;
        }
        .menu-btn.is-open {
            background: var(--red);
            color: var(--on-red);
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0 var(--ink);
        }
        .menu-bars {
            width: 20px;
            height: 15px;
            position: relative;
            display: block;
        }
        .menu-bars span {
            position: absolute;
            right: 0;
            height: 3px;
            background: currentColor;
            border-radius: 1px;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.16s ease, width 0.18s ease, top 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .menu-bars span:nth-child(1) {
            top: 0;
            width: 20px;
        }
        .menu-bars span:nth-child(2) {
            top: 6px;
            width: 15px;
        }
        .menu-bars span:nth-child(3) {
            top: 12px;
            width: 20px;
        }
        .menu-btn:hover .menu-bars span:nth-child(2) {
            width: 20px;
        }
        .menu-btn.is-open .menu-bars span:nth-child(1) {
            top: 6px;
            width: 20px;
            transform: rotate(45deg);
        }
        .menu-btn.is-open .menu-bars span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }
        .menu-btn.is-open .menu-bars span:nth-child(3) {
            top: 6px;
            width: 20px;
            transform: rotate(-45deg);
        }

        /* Mobile Manga Table-of-Contents Slide-In Drawer */
        .mobile-drawer-backdrop {
            position: fixed;
            inset: 0;
            z-index: 690;
            background-color: rgba(17, 17, 17, 0.72);
            background-image: radial-gradient(rgba(246, 241, 228, 0.09) 1px, transparent 1px);
            background-size: 8px 8px;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.22s ease, visibility 0.22s ease;
        }
        .mobile-drawer-backdrop.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .mobile-drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(86vw, 340px);
            z-index: 700;
            background-color: var(--paper);
            background-image: radial-gradient(var(--tone) 1.1px, transparent 1.1px);
            background-size: 10px 10px;
            border-left: 4px solid var(--ink);
            box-shadow: -8px 0 0 var(--ink);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding-top: env(safe-area-inset-top, 0px);
            padding-bottom: env(safe-area-inset-bottom, 0px);
            transform: translate3d(104%, 0, 0);
            visibility: hidden;
            pointer-events: none;
            will-change: transform;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.24s ease;
        }
        .mobile-drawer.open {
            transform: translate3d(0, 0, 0);
            visibility: visible;
            pointer-events: auto;
        }
        .drawer-head {
            position: relative;
            overflow: hidden;
            background: var(--panel);
            border-bottom: 4px solid var(--ink);
            padding: 16px 18px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .drawer-head::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(ellipse 72% 72% at 32% 50%, var(--panel) 32%, transparent 94%),
                repeating-conic-gradient(from 0deg at 32% 50%, var(--tone) 0deg 2deg, transparent 2deg 10deg);
            pointer-events: none;
            z-index: 0;
        }
        .drawer-head > * {
            position: relative;
            z-index: 1;
        }
        .drawer-head-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .drawer-kicker {
            display: inline-block;
            align-self: flex-start;
            font-family: var(--font-display);
            font-size: 0.92rem;
            letter-spacing: 0.08em;
            background: var(--red);
            color: var(--on-red);
            padding: 2px 9px 1px;
            border: 2px solid var(--ink);
            box-shadow: 2px 2px 0 var(--ink);
            line-height: 1.1;
        }
        [data-theme="dark"] .drawer-kicker {
            text-shadow: 1px 1px 0 #111111;
        }
        .drawer-brand {
            font-family: var(--font-display);
            font-size: 1.75rem;
            letter-spacing: 0.06em;
            line-height: 1;
            color: var(--ink);
        }
        .drawer-close {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--paper);
            color: var(--ink);
            border: 3px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            font-family: var(--font-display);
            font-size: 1.35rem;
            line-height: 1;
            cursor: pointer;
            transition: transform 0.12s ease, background-color 0.12s ease, color 0.12s ease, box-shadow 0.12s ease;
        }
        .drawer-close:hover {
            background: var(--red);
            color: var(--on-red);
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--ink);
        }
        .mobile-drawer-links {
            display: flex;
            flex-direction: column;
            gap: 9px;
            padding: 16px 16px 14px;
            flex: 1;
        }
        .drawer-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: var(--panel);
            color: var(--ink);
            border: 3px solid var(--ink);
            box-shadow: 4px 4px 0 var(--ink);
            transition: transform 0.12s ease, box-shadow 0.12s ease, background-color 0.12s ease, color 0.12s ease;
        }
        .drawer-item:hover,
        .drawer-item.active {
            background: var(--red);
            color: var(--on-red);
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0 var(--ink);
        }
        [data-theme="dark"] .drawer-item.active {
            text-shadow: 1px 1px 0 #111111;
        }
        .drawer-ch {
            flex-shrink: 0;
            min-width: 54px;
            text-align: center;
            font-family: var(--font-display);
            font-size: 0.94rem;
            letter-spacing: 0.06em;
            background: var(--ink);
            color: var(--panel);
            padding: 3px 7px 2px;
            border: 2px solid var(--ink);
            transform: skew(-8deg);
            line-height: 1.1;
        }
        .drawer-ch > span {
            display: inline-block;
            transform: skew(8deg);
        }
        .drawer-item:hover .drawer-ch,
        .drawer-item.active .drawer-ch {
            background: var(--panel);
            color: var(--ink);
            text-shadow: none;
        }
        .drawer-label {
            font-family: var(--font-display);
            font-size: 1.32rem;
            letter-spacing: 0.05em;
            line-height: 1.1;
            flex: 1;
        }
        .drawer-page {
            font-family: var(--font-display);
            font-size: 0.92rem;
            letter-spacing: 0.06em;
            opacity: 0.72;
            flex-shrink: 0;
        }
        .drawer-item:hover .drawer-page,
        .drawer-item.active .drawer-page {
            opacity: 1;
        }
        .drawer-foot {
            margin-top: auto;
            padding: 14px 16px 18px;
            border-top: 3px dashed var(--ink);
            background: var(--panel);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .drawer-status-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .drawer-sfx {
            font-family: var(--font-display);
            font-size: 1.25rem;
            color: var(--red);
            -webkit-text-stroke: 1px var(--ink);
            paint-order: stroke fill;
            transform: rotate(-6deg);
            line-height: 1;
        }
        .drawer-status-text {
            font-family: var(--font-display);
            font-size: 0.98rem;
            letter-spacing: 0.06em;
            color: var(--ink);
        }
        .drawer-socials {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
        }
        .drawer-social {
            text-align: center;
            font-family: var(--font-display);
            font-size: 0.92rem;
            letter-spacing: 0.05em;
            padding: 6px 4px 4px;
            background: var(--paper);
            color: var(--ink);
            border: 2.5px solid var(--ink);
            box-shadow: 2px 2px 0 var(--ink);
            transition: transform 0.12s ease, background-color 0.12s ease, color 0.12s ease;
        }
        .drawer-social:hover {
            background: var(--red);
            color: var(--on-red);
            transform: translate(-1px, -1px);
        }

        /* =====================================================================
           HERO (1.35fr : 1fr — Title Panel + Character Panel)
           ===================================================================== */
        .hero {
            padding-top: 28px;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 20px;
            align-items: stretch;
        }
        .hero-title-panel {
            padding: 30px 28px 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 16px;
        }
        .kicker {
            display: inline-block;
            align-self: flex-start;
            background: var(--ink);
            color: var(--panel);
            font-family: var(--font-display);
            font-size: 1.15rem;
            letter-spacing: 0.08em;
            padding: 5px 14px 3px;
            transform: rotate(-2deg);
            box-shadow: 4px 4px 0 var(--red);
        }
        .hero-name {
            color: var(--ink);
            text-shadow: 4px 4px 0 var(--paper), 7px 7px 0 var(--tone);
        }
        .hero-role {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-display);
            font-size: 1.55rem;
            letter-spacing: 0.08em;
            color: var(--red);
            -webkit-text-stroke: 1px var(--ink);
            paint-order: stroke fill;
        }
        .hero-role::before {
            content: '';
            display: inline-block;
            width: 24px;
            height: 4px;
            background: var(--ink);
        }

        /* Speech Bubble (.bubble) */
        .bubble {
            position: relative;
            background: var(--panel);
            border: 3px solid var(--ink);
            border-radius: 26px;
            padding: 16px 20px;
            margin-bottom: 14px;
            box-shadow: 4px 4px 0 var(--ink);
            color: var(--ink);
            font-size: 0.98rem;
            line-height: 1.55;
        }
        .bubble::before {
            content: '';
            position: absolute;
            left: 28px;
            bottom: -18px;
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 18px 16px 0 0;
            border-color: var(--ink) transparent transparent transparent;
        }
        .bubble::after {
            content: '';
            position: absolute;
            left: 31px;
            bottom: -11px;
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 13px 11px 0 0;
            border-color: var(--panel) transparent transparent transparent;
        }
        .hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 4px;
        }

        /* Character Panel */
        .hero-char-panel {
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            min-height: 360px;
        }
        .char-top-row {
            width: 100%;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }
        .char-sfx-top {
            font-size: 2.3rem;
            transform: rotate(-10deg);
        }
        .char-issue {
            font-family: var(--font-display);
            font-size: 1rem;
            letter-spacing: 0.08em;
            padding: 3px 10px 2px;
            border: 2px solid var(--ink);
            background: var(--panel);
        }
        .char-portrait-wrap {
            position: relative;
            width: min(100%, 270px);
            aspect-ratio: 4 / 5;
            border: 4px solid var(--ink);
            box-shadow: 6px 6px 0 var(--ink);
            background: var(--paper);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .char-portrait-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 85%;
            filter: contrast(1.06) saturate(1.05);
            transition: filter 0.18s ease, transform 0.22s ease;
        }
        .hero-char-panel:hover .char-portrait-img {
            filter: contrast(1.12) saturate(1.14);
            transform: scale(1.03);
        }
        .char-monogram-fallback {
            display: none;
            position: relative;
            z-index: 1;
            font-family: var(--font-display);
            font-size: 5.5rem;
            color: var(--ink);
            letter-spacing: 0.06em;
            line-height: 1;
        }
        .char-portrait-wrap.is-fallback .char-monogram-fallback {
            display: block;
        }
        .char-portrait-wrap.is-fallback .char-portrait-img {
            display: none;
        }
        .char-monogram-seal {
            position: absolute;
            top: 8px;
            left: 8px;
            z-index: 2;
            background: var(--panel);
            color: var(--ink);
            font-family: var(--font-display);
            font-size: 1.1rem;
            letter-spacing: 0.06em;
            padding: 3px 8px 1px;
            border: 2.5px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            line-height: 1.1;
        }
        .char-bottom-row {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .char-sfx-bot {
            font-size: 1.65rem;
            transform: rotate(-6deg);
        }
        .char-level {
            font-family: var(--font-display);
            font-size: 1.2rem;
            letter-spacing: 0.08em;
            background: var(--ink);
            color: var(--panel);
            padding: 4px 12px 2px;
            border: 2px solid var(--ink);
            box-shadow: 3px 3px 0 var(--red);
        }

        /* =====================================================================
           STATISTICS STRIP (4 Columns)
           ===================================================================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 22px;
        }
        .stat-box {
            padding: 18px 14px 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }
        .stat-num {
            font-family: var(--font-display);
            font-size: 3rem;
            line-height: 1.05;
            letter-spacing: 0.04em;
            color: var(--red);
            -webkit-text-stroke: 2px var(--ink);
            paint-order: stroke fill;
        }
        .stat-num--long {
            font-size: 2.2rem;
        }
        .stat-label {
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--ink);
        }

        /* =====================================================================
           BAB 1 — ABOUT (2 Equal Columns)
           ===================================================================== */
        .about-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .about-card {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .about-card h3 {
            font-size: 1.65rem;
            border-bottom: 3px solid var(--ink);
            padding-bottom: 8px;
        }
        .about-card p {
            color: var(--mute);
            font-size: 0.95rem;
        }
        .about-card .tag-list {
            margin-top: auto;
            padding-top: 6px;
        }

        /* =====================================================================
           BAB 2 — SERVICES (3 Columns, Alternating ±0.6° Tilt)
           ===================================================================== */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        .service-card {
            padding: 22px 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .service-card:nth-child(odd) {
            transform: rotate(-0.6deg);
        }
        .service-card:nth-child(even) {
            transform: rotate(0.6deg);
        }
        .service-card:hover {
            transform: rotate(0deg) translate(-2px, -2px);
            box-shadow: 9px 9px 0 var(--ink);
        }
        .service-num {
            display: inline-block;
            align-self: flex-start;
            font-family: var(--font-display);
            font-size: 1.05rem;
            letter-spacing: 0.06em;
            background: var(--ink);
            color: var(--panel);
            padding: 2px 9px 1px;
        }
        .service-card h3 {
            font-size: 1.48rem;
        }
        .service-card p {
            font-size: 0.92rem;
            color: var(--mute);
        }

        /* =====================================================================
           BAB 3 — CAREER STRIP (4 Columns Inside One Panel Frame)
           ===================================================================== */
        .career-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            overflow: hidden;
        }
        .career-cell {
            padding: 22px 18px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            border-right: 4px solid var(--ink);
        }
        .career-cell:last-child {
            border-right: none;
        }
        .career-badge {
            display: inline-block;
            align-self: flex-start;
            font-family: var(--font-display);
            font-size: 1.1rem;
            letter-spacing: 0.06em;
            padding: 4px 10px 2px;
            background: var(--ink);
            color: var(--panel);
            border: 2px solid var(--ink);
            line-height: 1.1;
        }
        .career-badge.is-levelup {
            background: var(--red);
            color: var(--on-red);
            box-shadow: 3px 3px 0 var(--ink);
            transform: rotate(-2deg);
        }
        [data-theme="dark"] .career-badge.is-levelup {
            text-shadow: 1.5px 1.5px 0 #111111;
        }
        .career-cell h3 {
            font-size: 1.42rem;
            margin-top: 2px;
        }
        .career-org {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--ink);
        }
        .career-desc {
            font-size: 0.9rem;
            color: var(--mute);
        }

        /* =====================================================================
           BAB 4 — PROJECTS (6-Column Manga Spread + Corner Halftone)
           ===================================================================== */
        .project-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        .filter-btn {
            font-family: var(--font-display);
            font-size: 1.12rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 6px 14px 4px;
            background: var(--panel);
            color: var(--ink);
            border: 3px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            cursor: pointer;
            transition: transform 0.12s ease, box-shadow 0.12s ease, background-color 0.12s ease, color 0.12s ease;
        }
        .filter-btn:hover {
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--ink);
        }
        .filter-btn.active {
            background: var(--red);
            color: var(--on-red);
        }
        [data-theme="dark"] .filter-btn.active {
            text-shadow: 1px 1px 0 #111111;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
        }
        .projects-grid.is-filtered {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        .project-card {
            grid-column: span 2;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .project-card.span-4 {
            grid-column: span 4;
        }
        .projects-grid.is-filtered .project-card,
        .projects-grid.is-filtered .project-card.span-4 {
            grid-column: auto;
        }
        .project-card::after {
            content: '';
            position: absolute;
            right: -14px;
            bottom: -14px;
            width: 136px;
            height: 136px;
            background-image: radial-gradient(var(--ink) 1.7px, transparent 1.7px);
            background-size: 9px 9px;
            opacity: 0.22;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }
        .project-card > * {
            position: relative;
            z-index: 1;
        }
        .project-card:hover {
            transform: translate(-2px, -2px);
            box-shadow: 9px 9px 0 var(--ink);
        }
        .project-thumb {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 10;
            border: 3px solid var(--ink);
            background-color: var(--paper);
            background-image: radial-gradient(var(--tone) 1px, transparent 1px);
            background-size: 9px 9px;
            overflow: hidden;
        }
        .project-card.span-4 .project-thumb {
            aspect-ratio: 16 / 7;
        }
        .projects-grid.is-filtered .project-card.span-4 .project-thumb {
            aspect-ratio: 16 / 10;
        }
        .project-thumb img {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-sizing: content-box;
            max-width: calc(100% - 24px);
            max-height: calc(100% - 24px);
            width: auto;
            height: auto;
            object-fit: contain;
            border: 2px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            background: var(--panel);
            filter: grayscale(100%) contrast(1.18) brightness(1.02);
            transition: filter 0.18s ease;
        }
        .project-card:hover .project-thumb img {
            filter: grayscale(15%) contrast(1.06);
        }
        .stamp {
            display: inline-block;
            align-self: flex-start;
            font-family: var(--font-display);
            font-size: 1.05rem;
            letter-spacing: 0.06em;
            padding: 3px 11px 2px;
            border: 2.5px solid var(--ink);
            transform: rotate(-3deg);
            line-height: 1.1;
        }
        .stamp.is-active {
            background: var(--red);
            color: var(--on-red);
            box-shadow: 3px 3px 0 var(--ink);
        }
        [data-theme="dark"] .stamp.is-active {
            text-shadow: 1px 1px 0 #111111;
        }
        .stamp.is-done {
            background: var(--panel);
            color: var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
        }
        .project-card h3 {
            font-size: 1.65rem;
        }
        .project-desc {
            font-size: 0.92rem;
            color: var(--mute);
        }
        .project-foot {
            margin-top: auto;
            padding-top: 10px;
            border-top: 2px dashed var(--ink);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .project-action {
            font-family: var(--font-display);
            font-size: 1.18rem;
            letter-spacing: 0.05em;
            color: var(--red);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: transform 0.12s ease;
        }
        .project-action:hover {
            transform: translateX(3px);
        }
        .project-soon {
            font-family: var(--font-display);
            font-size: 1.1rem;
            letter-spacing: 0.06em;
            color: var(--mute);
        }
        .project-open-hint {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--mute);
        }

        /* =====================================================================
           BAB 5 — CERTIFICATES (2 Columns, 7px Double Border)
           ===================================================================== */
        .certs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .cert-card {
            background: var(--panel);
            border: 7px double var(--ink);
            box-shadow: 7px 7px 0 var(--ink);
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .cert-card:hover {
            transform: translate(-2px, -2px);
            box-shadow: 9px 9px 0 var(--ink);
        }
        .cert-thumb {
            width: 100%;
            height: 200px;
            border: 3px solid var(--ink);
            background: var(--paper);
            overflow: hidden;
            padding: 6px;
        }
        .cert-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: grayscale(100%) contrast(1.15);
            transition: filter 0.18s ease;
        }
        .cert-card:hover .cert-thumb img {
            filter: grayscale(0%) contrast(1.03);
        }
        .cert-date {
            display: inline-block;
            align-self: flex-start;
            font-family: var(--font-display);
            font-size: 1.05rem;
            letter-spacing: 0.06em;
            background: var(--ink);
            color: var(--panel);
            padding: 3px 10px 2px;
        }
        .cert-card h3 {
            font-size: 1.6rem;
        }
        .cert-card p {
            font-size: 0.92rem;
            color: var(--mute);
        }
        .cert-actions {
            margin-top: auto;
            padding-top: 8px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        /* =====================================================================
           CLOSING — CONTACT PANEL (Full Speedlines, BERSAMBUNG...?, 4 Buttons)
           ===================================================================== */
        .contact-section {
            margin-top: 56px;
        }
        .contact-panel {
            padding: 40px 28px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }
        .contact-sfx {
            font-size: 2.2rem;
            transform: rotate(-8deg);
        }
        .contact-title {
            font-size: clamp(2.4rem, 7vw, 4.2rem);
            line-height: 1;
        }
        .contact-sub {
            max-width: 560px;
            font-size: 1rem;
            color: var(--mute);
        }
        .contact-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 8px;
        }
        .copy-email-inline {
            margin-top: 4px;
            background: transparent;
            border: 2px dashed var(--ink);
            padding: 6px 14px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--ink);
            cursor: pointer;
            transition: transform 0.12s ease, background-color 0.12s ease, color 0.12s ease;
        }
        .copy-email-inline:hover {
            background: var(--ink);
            color: var(--panel);
            transform: translate(-1px, -1px);
        }

        /* =====================================================================
           FOOTER — MANGA COLOPHON (奥付) COMPACT
           ===================================================================== */
        .footer {
            margin-top: 52px;
            border-top: 4px solid var(--ink);
            background-color: var(--panel);
            background-image: radial-gradient(var(--tone) 1px, transparent 1px);
            background-size: 12px 12px;
            padding: 26px 0 calc(24px + env(safe-area-inset-bottom, 0px));
        }
        .footer-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px 24px;
            flex-wrap: wrap;
        }
        .footer-brand {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .footer-brand-row {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .footer-logo {
            font-family: var(--font-display);
            font-size: 1.65rem;
            letter-spacing: 0.06em;
            line-height: 1;
            color: var(--ink);
            transition: color 0.14s ease;
        }
        .footer-logo:hover {
            color: var(--red);
        }
        .footer-vol {
            display: inline-block;
            font-family: var(--font-display);
            font-size: 0.88rem;
            letter-spacing: 0.08em;
            background: var(--ink);
            color: var(--panel);
            padding: 2px 8px 1px;
            line-height: 1.2;
        }
        .footer-meta {
            font-size: 0.84rem;
            color: var(--mute);
            line-height: 1.45;
        }
        .footer-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .footer-nav-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
            text-align: right;
        }
        .footer-nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px 14px;
        }
        .footer-nav a {
            font-family: var(--font-display);
            font-size: 1.04rem;
            letter-spacing: 0.06em;
            color: var(--ink);
            padding: 2px 2px 1px;
            border-bottom: 2px solid transparent;
            transition: color 0.12s ease, border-color 0.12s ease, transform 0.12s ease;
        }
        .footer-nav a:hover {
            color: var(--red);
            border-bottom-color: var(--red);
            transform: translateY(-1px);
        }
        .footer-craft {
            font-size: 0.8rem;
            color: var(--mute);
        }
        .footer-seal {
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1px;
            background: var(--panel);
            color: var(--red);
            border: 3px solid var(--red);
            box-shadow: 3px 3px 0 var(--ink);
            transform: rotate(-6deg);
            user-select: none;
            transition: transform 0.16s ease;
        }
        .footer-seal:hover {
            transform: rotate(0deg) scale(1.04);
        }
        .footer-seal-kanji {
            font-family: var(--font-body);
            font-size: 1.38rem;
            font-weight: 900;
            line-height: 1;
        }
        .footer-seal-sub {
            font-family: var(--font-display);
            font-size: 0.62rem;
            letter-spacing: 0.14em;
            line-height: 1;
        }
        .footer-bottom {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 2px dashed var(--ink);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px 16px;
            flex-wrap: wrap;
        }
        .footer-copy {
            font-family: var(--font-display);
            font-size: 1.15rem;
            letter-spacing: 0.06em;
            color: var(--ink);
        }
        .footer-domain {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--mute);
        }
        @media (max-width: 1259px) {
            .footer {
                padding-bottom: calc(92px + env(safe-area-inset-bottom, 0px));
            }
        }
        @media (max-width: 720px) {
            .footer-main {
                flex-direction: column;
                align-items: flex-start;
            }
            .footer-right {
                width: 100%;
                justify-content: space-between;
            }
            .footer-nav-col {
                align-items: flex-start;
                text-align: left;
            }
            .footer-copy {
                font-size: 1.02rem;
            }
        }

        /* =====================================================================
           FULL-PAGE MANGA READER MODAL (Projects & Certificates)
           ===================================================================== */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 900;
            background: rgba(17, 17, 17, 0.78);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }
        .modal-backdrop.open {
            display: flex;
        }
        .modal-panel {
            width: 100%;
            max-width: 720px;
            max-height: 90vh;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .modal-panel > * {
            flex-shrink: 0;
        }
        .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .modal-close {
            font-family: var(--font-display);
            font-size: 1.25rem;
            letter-spacing: 0.05em;
            padding: 4px 12px 2px;
            background: var(--paper);
            color: var(--ink);
            border: 3px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            cursor: pointer;
            transition: transform 0.12s ease, background-color 0.12s ease, color 0.12s ease;
        }
        .modal-close:hover {
            background: var(--red);
            color: var(--on-red);
            transform: translate(-1px, -1px);
        }
        .modal-media {
            flex-shrink: 0;
            width: 100%;
            border: 3px solid var(--ink);
            background-color: var(--paper);
            background-image: radial-gradient(var(--tone) 1px, transparent 1px);
            background-size: 9px 9px;
            padding: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-media img {
            display: block;
            max-width: 100%;
            max-height: min(46vh, 380px);
            width: auto;
            height: auto;
            object-fit: contain;
            border: 2.5px solid var(--ink);
            box-shadow: 4px 4px 0 var(--ink);
            background: var(--panel);
        }
        .modal-desc {
            color: var(--mute);
            font-size: 0.96rem;
        }
        .modal-case {
            background: var(--paper);
            border: 2.5px solid var(--ink);
            box-shadow: 4px 4px 0 var(--ink);
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .modal-case-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 14px;
            padding-bottom: 10px;
            border-bottom: 2px dashed var(--ink);
        }
        .modal-case-pill {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .modal-case-label {
            font-family: var(--font-display);
            font-size: 0.92rem;
            letter-spacing: 0.08em;
            color: var(--red);
            line-height: 1.15;
        }
        .modal-case-val {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.4;
        }
        .modal-case-points-wrap {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .modal-case-points {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .modal-case-points li {
            position: relative;
            padding-left: 16px;
            font-size: 0.88rem;
            color: var(--ink);
            line-height: 1.48;
        }
        .modal-case-points li::before {
            content: '▶';
            position: absolute;
            left: 0;
            top: 2px;
            font-size: 0.65rem;
            color: var(--red);
        }
        @media (max-width: 560px) {
            .modal-panel {
                padding: 18px 16px;
                gap: 12px;
            }
            .modal-media {
                padding: 10px;
            }
            .modal-media img {
                max-height: min(40vh, 280px);
            }
            .modal-case-meta {
                grid-template-columns: 1fr;
            }
        }
        .modal-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 12px;
            border-top: 2px dashed var(--ink);
        }

        /* =====================================================================
           BACK-TO-TOP PROGRESS RING (Manga Ink Edition — Zero Scroll Lag)
           ===================================================================== */
        .back-to-top {
            position: fixed;
            right: max(20px, env(safe-area-inset-right, 20px));
            bottom: max(20px, env(safe-area-inset-bottom, 20px));
            width: 58px;
            height: 58px;
            padding: 0;
            border-radius: 50%;
            background: var(--panel);
            color: var(--ink);
            border: 3px solid var(--ink);
            box-shadow: 4px 4px 0 var(--ink);
            z-index: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate3d(0, 14px, 0);
            contain: layout style;
            will-change: transform, opacity;
            transition: opacity 0.18s ease, visibility 0.18s ease, transform 0.18s ease, box-shadow 0.14s ease, color 0.14s ease;
        }
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translate3d(0, 0, 0);
        }
        .back-to-top:hover {
            transform: translate3d(-2px, -2px, 0);
            box-shadow: 6px 6px 0 var(--ink);
            color: var(--red);
        }
        .back-to-top.is-complete {
            color: var(--red);
        }
        .progress-ring {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
            pointer-events: none;
            overflow: visible;
        }
        .progress-ring__track {
            stroke: var(--tone);
            fill: none;
        }
        .progress-ring__circle {
            stroke: var(--red);
            fill: none;
            stroke-dasharray: 135.088;
            stroke-dashoffset: 135.088;
            stroke-linecap: round;
            opacity: 0;
            transition: none;
        }

        /* =====================================================================
           MANGA BGM MINIMALIST TOGGLE (Local Audio · Docked in Right Rail)
           ===================================================================== */
        .rail-divider {
            display: none;
        }
        .rail-bgm {
            width: 42px;
            height: 42px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--panel);
            color: var(--ink);
            border: 3px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            cursor: pointer;
            transition: transform 0.12s ease, background-color 0.12s ease, color 0.12s ease, box-shadow 0.12s ease;
        }
        .rail-bgm:hover {
            transform: translate(-2px, -1px);
            box-shadow: 4px 4px 0 var(--ink);
            color: var(--red);
        }
        .rail-bgm.is-awaiting {
            border-color: var(--red);
            color: var(--red);
            animation: bgmReadyPulse 1.5s ease-in-out infinite;
        }
        .rail-bgm.is-playing {
            background: var(--red);
            color: var(--on-red);
            border-color: var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
        }
        .rail-bgm.is-playing:hover {
            color: var(--on-red);
        }
        [data-theme="dark"] .rail-bgm.is-playing {
            text-shadow: 1px 1px 0 #111111;
        }
        .rail-bgm .bgm-eq {
            display: none;
            align-items: flex-end;
            gap: 2px;
            height: 12px;
        }
        .rail-bgm .bgm-eq span {
            width: 2.5px;
            height: 100%;
            background: currentColor;
            transform-origin: bottom center;
            animation: bgmBounce 0.72s ease-in-out infinite alternate;
        }
        .rail-bgm .bgm-eq span:nth-child(2) {
            animation-delay: 0.18s;
        }
        .rail-bgm .bgm-eq span:nth-child(3) {
            animation-delay: 0.34s;
        }
        .rail-bgm.is-playing .bgm-note {
            display: none;
        }
        .rail-bgm.is-playing .bgm-eq {
            display: inline-flex;
        }
        @keyframes bgmBounce {
            0% { transform: scaleY(0.28); }
            100% { transform: scaleY(1); }
        }
        @keyframes bgmReadyPulse {
            0%, 100% { box-shadow: 3px 3px 0 var(--ink); }
            50% { box-shadow: 3px 3px 0 var(--red); }
        }
        @media (min-width: 1260px) {
            .rail-divider {
                display: block;
                width: 24px;
                height: 0;
                border-top: 2px dashed var(--tone);
                margin: 2px 0;
            }
            .rail-bgm {
                width: 36px;
                height: 28px;
                background: var(--paper);
                border: 2px solid var(--ink);
                box-shadow: none;
            }
            .rail-bgm:hover,
            .rail-bgm.is-playing {
                box-shadow: 2px 2px 0 var(--ink);
            }
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            left: 50%;
            bottom: max(24px, env(safe-area-inset-bottom, 24px));
            transform: translate(-50%, 16px);
            background: var(--ink);
            color: var(--panel);
            border: 3px solid var(--ink);
            box-shadow: 4px 4px 0 var(--red);
            padding: 8px 18px;
            font-weight: 700;
            font-size: 0.9rem;
            opacity: 0;
            pointer-events: none;
            z-index: 1000;
            transition: opacity 0.18s ease, transform 0.18s ease;
        }
        .toast.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        /* =====================================================================
           RESPONSIVE BREAKPOINTS (Desain.md §6: ≤ 820px & ≤ 520px)
           ===================================================================== */
        @media (max-width: 820px) {
            .nav-links {
                display: none;
            }
            .menu-btn {
                display: inline-flex;
            }
            .hero-grid {
                grid-template-columns: 1fr;
            }
            .hero-char-panel {
                min-height: auto;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .about-grid {
                grid-template-columns: 1fr;
            }
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .career-strip {
                grid-template-columns: 1fr;
            }
            .career-cell {
                border-right: none;
                border-bottom: 4px solid var(--ink);
            }
            .career-cell:last-child {
                border-bottom: none;
            }
            .projects-grid {
                grid-template-columns: 1fr;
            }
            .project-card,
            .project-card.span-4 {
                grid-column: auto;
            }
            .project-card.span-4 .project-thumb {
                aspect-ratio: 16 / 10;
            }
            .certs-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {
            .services-grid {
                grid-template-columns: 1fr;
            }
            .service-card:nth-child(odd),
            .service-card:nth-child(even) {
                transform: none;
            }
            .chapter {
                flex-wrap: wrap;
                gap: 10px;
            }
            .chapter-line {
                flex-basis: 100%;
                height: 4px;
            }
            .hero-title-panel {
                padding: 22px 18px;
            }
            .contact-panel {
                padding: 28px 18px;
            }
            .stat-num {
                font-size: 2.5rem;
            }
            .stat-num--long {
                font-size: 1.75rem;
            }
            .brand {
                font-size: 1.7rem;
            }
            .nav-actions {
                gap: 6px;
            }
            .lang-opt {
                padding: 0 9px;
                font-size: 0.98rem;
            }
            .theme-btn {
                padding: 0 10px;
            }
            .theme-btn-label {
                display: none;
            }
        }

        /* =====================================================================
           MANGA EDITION EXTRAS (Folio, Tategaki, Status Sheet, SFX, Rail, Omake)
           ===================================================================== */
        .chapter-folio {
            flex-shrink: 0;
            font-family: var(--font-display);
            font-size: 0.98rem;
            letter-spacing: 0.08em;
            padding: 2px 9px 1px;
            border: 2.5px solid var(--ink);
            background: var(--panel);
            color: var(--ink);
            box-shadow: 2px 2px 0 var(--ink);
            line-height: 1.15;
        }
        .contact-folio {
            position: absolute;
            top: 14px;
            right: 16px;
            z-index: 2;
        }
        .manga-margin-text {
            display: none;
        }
        .chapter-rail {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: fixed;
            right: calc(max(20px, env(safe-area-inset-right, 20px)) + 8px);
            bottom: calc(max(20px, env(safe-area-inset-bottom, 20px)) + 68px);
            z-index: 600;
        }
        .rail-page,
        .rail-item {
            display: none;
        }
        @media (min-width: 1260px) {
            .manga-margin-text {
                display: flex;
                align-items: center;
                gap: 10px;
                position: fixed;
                left: 14px;
                top: 50%;
                transform: translateY(-50%);
                writing-mode: vertical-rl;
                text-orientation: mixed;
                font-family: var(--font-body);
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.22em;
                color: var(--ink);
                opacity: 0.36;
                border-left: 2px solid var(--tone);
                padding-left: 6px;
                pointer-events: none;
                user-select: none;
                z-index: 40;
            }
            .chapter-rail {
                gap: 6px;
                right: 16px;
                top: 50%;
                bottom: auto;
                transform: translateY(-50%);
                z-index: 450;
                background: var(--panel);
                border: 3px solid var(--ink);
                box-shadow: 4px 4px 0 var(--ink);
                padding: 8px 6px;
            }
            .rail-page {
                display: block;
            }
            .rail-item {
                display: inline-flex;
            }
        }
        .rail-page {
            font-family: var(--font-display);
            font-size: 0.85rem;
            letter-spacing: 0.06em;
            color: var(--panel);
            background: var(--ink);
            padding: 2px 6px 1px;
            line-height: 1.15;
            margin-bottom: 2px;
            white-space: nowrap;
        }
        .rail-item {
            width: 36px;
            height: 28px;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-size: 0.92rem;
            letter-spacing: 0.05em;
            color: var(--ink);
            background: var(--paper);
            border: 2px solid var(--ink);
            transition: transform 0.12s ease, background-color 0.12s ease, color 0.12s ease, box-shadow 0.12s ease;
        }
        .rail-item:hover {
            transform: translate(-2px, -1px);
            box-shadow: 2px 2px 0 var(--ink);
        }
        .rail-item.active {
            background: var(--red);
            color: var(--on-red);
            transform: translate(-2px, -1px);
            box-shadow: 3px 3px 0 var(--ink);
        }
        [data-theme="dark"] .rail-item.active {
            text-shadow: 1px 1px 0 #111111;
        }

        /* Character Status Sheet (Omake in BAB 1) */
        .status-sheet {
            margin-top: 20px;
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            overflow: hidden;
        }
        .status-sheet::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(var(--tone) 1px, transparent 1px);
            background-size: 10px 10px;
            opacity: 0.45;
            pointer-events: none;
            z-index: 0;
        }
        .status-sheet > * {
            position: relative;
            z-index: 1;
        }
        .status-sheet-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 3px solid var(--ink);
        }
        .status-sheet-title-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .status-kicker {
            font-family: var(--font-display);
            font-size: 1rem;
            letter-spacing: 0.08em;
            background: var(--red);
            color: var(--on-red);
            padding: 3px 10px 2px;
            border: 2.5px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            line-height: 1.1;
        }
        [data-theme="dark"] .status-kicker {
            text-shadow: 1px 1px 0 #111111;
        }
        .status-sheet-head h3 {
            font-size: 1.65rem;
        }
        .status-rank-badge {
            font-family: var(--font-display);
            font-size: 1.05rem;
            letter-spacing: 0.08em;
            background: var(--ink);
            color: var(--panel);
            padding: 3px 11px 2px;
            border: 2px solid var(--ink);
        }
        .status-sheet-body {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 22px;
            align-items: start;
        }
        .stat-meters {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }
        .stat-meter-row {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .stat-meter-meta {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
        }
        .stat-meter-name {
            font-family: var(--font-display);
            font-size: 1.12rem;
            letter-spacing: 0.06em;
            color: var(--ink);
        }
        .stat-meter-val {
            font-family: var(--font-display);
            font-size: 0.98rem;
            letter-spacing: 0.06em;
            color: var(--mute);
        }
        .stat-meter-val.is-max {
            color: var(--red);
        }
        .stat-meter-track {
            width: 100%;
            height: 15px;
            border: 2.5px solid var(--ink);
            background: var(--panel);
            box-shadow: 2px 2px 0 var(--ink);
            overflow: hidden;
        }
        .stat-meter-fill {
            height: 100%;
            width: var(--val, 80%);
            background-color: var(--ink);
            background-image: repeating-linear-gradient(
                -45deg,
                transparent 0 5px,
                var(--panel) 5px 7px
            );
            border-right: 2px solid var(--ink);
        }
        .stat-meter-fill.is-accent {
            background-color: var(--red);
            background-image: repeating-linear-gradient(
                -45deg,
                transparent 0 5px,
                rgba(255, 255, 255, 0.28) 5px 7px
            );
            border-right: none;
        }
        .spec-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .spec-box {
            background: var(--panel);
            border: 2.5px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            padding: 11px 12px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .spec-label {
            font-family: var(--font-display);
            font-size: 0.92rem;
            letter-spacing: 0.08em;
            color: var(--red);
        }
        .spec-value {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.35;
        }

        /* Author's Note / Omake Corner */
        .omake-note {
            margin-top: 24px;
            background: var(--panel);
            border: 3px dashed var(--ink);
            box-shadow: 6px 6px 0 var(--ink);
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .omake-avatar {
            flex-shrink: 0;
            width: 74px;
            height: 74px;
            border: 3px solid var(--ink);
            box-shadow: 4px 4px 0 var(--ink);
            background: var(--paper);
            overflow: hidden;
        }
        .omake-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 68% 58%;
            filter: contrast(1.06) saturate(1.05);
        }
        .omake-content {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }
        .omake-kicker {
            display: inline-block;
            align-self: flex-start;
            font-family: var(--font-display);
            font-size: 0.96rem;
            letter-spacing: 0.08em;
            background: var(--ink);
            color: var(--panel);
            padding: 2px 10px 1px;
        }
        .omake-text {
            font-size: 0.92rem;
            color: var(--mute);
            line-height: 1.6;
        }
        .omake-sign {
            font-family: var(--font-display);
            font-size: 1.05rem;
            letter-spacing: 0.06em;
            color: var(--red);
        }

        /* Interactive Click SFX Burst */
        .sfx-burst {
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1200;
            pointer-events: none;
            user-select: none;
            font-family: var(--font-display);
            font-size: 1.6rem;
            letter-spacing: 0.06em;
            line-height: 1;
            color: var(--red);
            -webkit-text-stroke: 1.5px var(--ink);
            paint-order: stroke fill;
            text-shadow: 3px 3px 0 var(--ink);
            will-change: transform, opacity;
            animation: sfxPop 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes sfxPop {
            0% {
                opacity: 0;
                transform: translate3d(-50%, -40%, 0) scale(0.55) rotate(-12deg);
            }
            24% {
                opacity: 1;
                transform: translate3d(-50%, -95%, 0) scale(1.15) rotate(-7deg);
            }
            100% {
                opacity: 0;
                transform: translate3d(-50%, -175%, 0) scale(0.95) rotate(-3deg);
            }
        }

        @media (max-width: 820px) {
            .status-sheet-body {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 520px) {
            .chapter-folio {
                margin-left: auto;
            }
            .chapter-line {
                order: 3;
            }
            .status-sheet {
                padding: 18px;
            }
            .spec-grid {
                grid-template-columns: 1fr;
            }
            .omake-note {
                flex-direction: column;
                align-items: flex-start;
                padding: 18px;
                gap: 14px;
            }
        }

        /* =====================================================================
           MANGA EDITION LOADING SCREEN (Tankōbon Cover Lift — Zero Lag)
           ===================================================================== */
        .manga-loader {
            position: fixed;
            inset: 0;
            z-index: 2000;
            background-color: var(--paper);
            background-image: radial-gradient(var(--tone) 1.25px, transparent 1.25px);
            background-size: 11px 11px;
            border-bottom: 5px solid var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
            transform: translate3d(0, 0, 0);
            will-change: transform;
            transition: transform 0.44s cubic-bezier(0.76, 0, 0.24, 1);
        }
        .manga-loader::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(ellipse 52% 52% at 50% 50%, var(--paper) 22%, transparent 90%),
                repeating-conic-gradient(from 0deg at 50% 50%, var(--tone) 0deg 2deg, transparent 2deg 9deg);
            pointer-events: none;
            z-index: 0;
        }
        .manga-loader.is-done {
            transform: translate3d(0, -104%, 0);
            pointer-events: none;
        }
        .manga-loader.is-hidden {
            display: none !important;
        }
        .loader-panel {
            position: relative;
            z-index: 1;
            width: min(92vw, 440px);
            background: var(--panel);
            border: 4px solid var(--ink);
            box-shadow: 9px 9px 0 var(--ink);
            padding: 24px 24px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            animation: loaderCardIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes loaderCardIn {
            from {
                opacity: 0;
                transform: translate3d(0, 14px, 0) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }
        .loader-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .loader-ep {
            display: inline-block;
            background: var(--red);
            color: var(--on-red);
            font-family: var(--font-display);
            font-size: 1.05rem;
            letter-spacing: 0.08em;
            padding: 3px 12px 2px;
            border: 2.5px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            transform: skew(-8deg);
            line-height: 1.1;
        }
        [data-theme="dark"] .loader-ep {
            text-shadow: 1px 1px 0 #111111;
        }
        .loader-ep > span {
            display: inline-block;
            transform: skew(8deg);
        }
        .loader-top-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .loader-vol {
            font-family: var(--font-display);
            font-size: 0.96rem;
            letter-spacing: 0.08em;
            padding: 2px 9px 1px;
            border: 2px solid var(--ink);
            background: var(--paper);
            color: var(--ink);
        }
        .loader-sfx {
            font-family: var(--font-display);
            font-size: 1.75rem;
            line-height: 1;
            color: var(--red);
            -webkit-text-stroke: 1.5px var(--ink);
            paint-order: stroke fill;
            text-shadow: 3px 3px 0 var(--ink);
            transform: rotate(-10deg);
            animation: loaderSfxBeat 0.55s ease-in-out infinite alternate;
        }
        @keyframes loaderSfxBeat {
            from { transform: rotate(-10deg) scale(1); }
            to { transform: rotate(-6deg) scale(1.08); }
        }
        .loader-brand-wrap {
            text-align: center;
            padding: 6px 0 4px;
            border-top: 2px dashed var(--ink);
            border-bottom: 2px dashed var(--ink);
        }
        .loader-brand {
            font-family: var(--font-display);
            font-size: clamp(2.8rem, 11vw, 3.7rem);
            letter-spacing: 0.06em;
            line-height: 1;
            color: var(--ink);
            text-shadow: 4px 4px 0 var(--paper), 7px 7px 0 var(--tone);
        }
        .loader-sub {
            margin-top: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--mute);
        }
        .loader-bar-wrap {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .loader-meta {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 10px;
        }
        .loader-status {
            font-family: var(--font-display);
            font-size: 1.08rem;
            letter-spacing: 0.07em;
            color: var(--ink);
        }
        .loader-pct {
            font-family: var(--font-display);
            font-size: 1.25rem;
            letter-spacing: 0.06em;
            color: var(--red);
        }
        .loader-track {
            width: 100%;
            height: 18px;
            border: 3px solid var(--ink);
            background: var(--paper);
            box-shadow: 3px 3px 0 var(--ink);
            overflow: hidden;
        }
        .loader-fill {
            width: 100%;
            height: 100%;
            background-color: var(--red);
            background-image: repeating-linear-gradient(
                -45deg,
                transparent 0 6px,
                rgba(255, 255, 255, 0.28) 6px 9px
            );
            transform-origin: left center;
            transform: scaleX(0);
            will-change: transform;
        }
        .loader-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 2px;
        }
        .loader-jp {
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: var(--mute);
        }
        .loader-skip {
            font-family: var(--font-display);
            font-size: 0.96rem;
            letter-spacing: 0.06em;
            padding: 3px 10px 2px;
            background: var(--paper);
            color: var(--ink);
            border: 2.5px solid var(--ink);
            box-shadow: 2px 2px 0 var(--ink);
            cursor: pointer;
            transition: transform 0.12s ease, background-color 0.12s ease, color 0.12s ease;
        }
        .loader-skip:hover {
            background: var(--red);
            color: var(--on-red);
            transform: translate(-1px, -1px);
        }
        .loader-enter-wrap {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            transition: grid-template-rows 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.24s ease;
        }
        .manga-loader.is-ready .loader-enter-wrap {
            grid-template-rows: 1fr;
            opacity: 1;
        }
        .loader-enter-inner {
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 2px 4px 6px;
        }
        .loader-enter-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px 10px;
            background: var(--red);
            color: var(--on-red);
            border: 3px solid var(--ink);
            box-shadow: 4px 4px 0 var(--ink);
            font-family: var(--font-display);
            font-size: 1.42rem;
            letter-spacing: 0.08em;
            line-height: 1.1;
            cursor: pointer;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        [data-theme="dark"] .loader-enter-btn {
            text-shadow: 1.5px 1.5px 0 #111111;
        }
        .loader-enter-btn:hover {
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0 var(--ink);
        }
        .loader-enter-btn:active {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0 var(--ink);
        }
        .loader-mute-btn {
            background: transparent;
            border: none;
            border-bottom: 1.5px dashed var(--mute);
            color: var(--mute);
            font-family: var(--font-body);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            padding: 2px 2px;
            cursor: pointer;
            transition: color 0.12s ease, border-color 0.12s ease;
        }
        .loader-mute-btn:hover {
            color: var(--ink);
            border-bottom-color: var(--ink);
        }
        .manga-loader.is-ready .loader-skip {
            display: none;
        }
        .manga-loader.is-ready .loader-foot {
            justify-content: center;
        }

        /* =====================================================================
           MANGA SCROLL REVEAL ANIMATIONS (GPU-Only · Zero Hover Conflict)
           ===================================================================== */
        .service-card:nth-child(odd) { --sr-rot: -0.6deg; }
        .service-card:nth-child(even) { --sr-rot: 0.6deg; }
        .stamp { --sr-rot: -3deg; }
        .contact-sfx { --sr-rot: -8deg; }
        .footer-seal { --sr-rot: -6deg; }

        /* 1. Manga Panel Snap-In */
        .sr-hidden {
            opacity: 0;
        }
        .sr-play {
            animation: mangaPanelSnap 0.46s cubic-bezier(0.22, 1, 0.36, 1) var(--sr-delay, 0ms) backwards;
        }
        @keyframes mangaPanelSnap {
            0% {
                opacity: 0;
                transform: translate3d(0, 26px, 0) scale(0.975) rotate(var(--sr-rot, 0deg));
            }
            72% {
                opacity: 1;
                transform: translate3d(0, -2px, 0) scale(1.004) rotate(var(--sr-rot, 0deg));
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1) rotate(var(--sr-rot, 0deg));
            }
        }

        /* Career Strip Cells Stagger inside Panel */
        .career-strip.sr-play .career-cell {
            animation: mangaCellSlide 0.42s cubic-bezier(0.22, 1, 0.36, 1) var(--cell-delay, 0ms) backwards;
        }
        .career-strip.sr-play .career-cell:nth-child(1) { --cell-delay: 40ms; }
        .career-strip.sr-play .career-cell:nth-child(2) { --cell-delay: 110ms; }
        .career-strip.sr-play .career-cell:nth-child(3) { --cell-delay: 180ms; }
        .career-strip.sr-play .career-cell:nth-child(4) { --cell-delay: 250ms; }
        @keyframes mangaCellSlide {
            0% {
                opacity: 0;
                transform: translate3d(0, 14px, 0);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        /* 2. Chapter Header Ink Slash */
        .chapter.sr-ch-hidden .chapter-num,
        .chapter.sr-ch-hidden h2,
        .chapter.sr-ch-hidden .chapter-folio {
            opacity: 0;
        }
        .chapter.sr-ch-hidden .chapter-line {
            transform-origin: left center;
            transform: scaleX(0);
        }
        .chapter.sr-ch-play .chapter-num {
            animation: mangaChapterPop 0.38s cubic-bezier(0.22, 1, 0.36, 1) backwards;
        }
        .chapter.sr-ch-play h2 {
            animation: mangaChapterTitle 0.38s cubic-bezier(0.22, 1, 0.36, 1) 55ms backwards;
        }
        .chapter.sr-ch-play .chapter-line {
            transform-origin: left center;
            animation: mangaInkSlash 0.54s cubic-bezier(0.16, 1, 0.3, 1) 90ms backwards;
        }
        .chapter.sr-ch-play .chapter-folio {
            animation: mangaFolioPop 0.32s cubic-bezier(0.22, 1, 0.36, 1) 290ms backwards;
        }
        @keyframes mangaChapterPop {
            0% {
                opacity: 0;
                transform: translate3d(-18px, 0, 0) skew(-10deg) scale(0.88);
            }
            70% {
                opacity: 1;
                transform: translate3d(2px, 0, 0) skew(-10deg) scale(1.03);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) skew(-10deg) scale(1);
            }
        }
        @keyframes mangaChapterTitle {
            0% {
                opacity: 0;
                transform: translate3d(-14px, 0, 0);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }
        @keyframes mangaInkSlash {
            0% {
                transform: scaleX(0);
            }
            100% {
                transform: scaleX(1);
            }
        }
        @keyframes mangaFolioPop {
            0% {
                opacity: 0;
                transform: translate3d(10px, 0, 0) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        /* 3. Character Status Sheet Power-Up Bars */
        .status-sheet.sr-hidden .stat-meter-fill {
            transform-origin: left center;
            transform: scaleX(0);
        }
        .status-sheet.sr-play .stat-meter-fill {
            transform-origin: left center;
            animation: mangaPowerBar 0.7s cubic-bezier(0.16, 1, 0.3, 1) var(--bar-delay, 120ms) backwards;
        }
        .status-sheet.sr-play .stat-meter-row:nth-child(1) .stat-meter-fill { --bar-delay: 120ms; }
        .status-sheet.sr-play .stat-meter-row:nth-child(2) .stat-meter-fill { --bar-delay: 200ms; }
        .status-sheet.sr-play .stat-meter-row:nth-child(3) .stat-meter-fill { --bar-delay: 280ms; }
        .status-sheet.sr-play .stat-meter-row:nth-child(4) .stat-meter-fill { --bar-delay: 360ms; }
        .status-sheet.sr-play .stat-meter-row:nth-child(5) .stat-meter-fill { --bar-delay: 450ms; }
        @keyframes mangaPowerBar {
            0% {
                transform: scaleX(0);
            }
            100% {
                transform: scaleX(1);
            }
        }

        /* 4. Stamp Slam (Project Stamps, Contact SFX & Footer 完 Seal) */
        .project-card.sr-play .stamp {
            animation: mangaStampSlam 0.42s cubic-bezier(0.22, 1, 0.36, 1) calc(var(--sr-delay, 0ms) + 170ms) backwards;
        }
        .contact-panel.sr-play .contact-sfx {
            animation: mangaStampSlam 0.46s cubic-bezier(0.22, 1, 0.36, 1) 140ms backwards;
        }
        .footer-main.sr-play .footer-seal {
            animation: mangaStampSlam 0.46s cubic-bezier(0.22, 1, 0.36, 1) 180ms backwards;
        }
        @keyframes mangaStampSlam {
            0% {
                opacity: 0;
                transform: scale(1.55) rotate(calc(var(--sr-rot, -3deg) - 10deg));
            }
            65% {
                opacity: 1;
                transform: scale(0.94) rotate(calc(var(--sr-rot, -3deg) + 1.5deg));
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(var(--sr-rot, -3deg));
            }
        }

        /* Accessibility: Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
            .manga-loader {
                display: none !important;
            }
            .sr-hidden,
            .chapter.sr-ch-hidden .chapter-num,
            .chapter.sr-ch-hidden h2,
            .chapter.sr-ch-hidden .chapter-folio,
            .chapter.sr-ch-hidden .chapter-line,
            .status-sheet.sr-hidden .stat-meter-fill {
                opacity: 1 !important;
                transform: none !important;
            }
            *, *::before, *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
            .service-card:nth-child(odd),
            .service-card:nth-child(even) {
                transform: none;
            }
        }
    </style>
    <noscript><style>.manga-loader{display:none!important;}</style></noscript>
</head>
<body>

    <!-- =================================================================
         MANGA EDITION LOADING SCREEN (Tankōbon Cover Opening)
         ================================================================= -->
    <div class="manga-loader" id="mangaLoader" role="status" aria-live="polite" aria-label="Memuat portofolio">
        <div class="loader-panel">
            <div class="loader-top">
                <span class="loader-ep"><span>EPISODE 01</span></span>
                <div class="loader-top-right">
                    <span class="loader-vol">VOL. 01</span>
                    <span class="loader-sfx" aria-hidden="true">ドン!</span>
                </div>
            </div>
            <div class="loader-brand-wrap">
                <div class="loader-brand">ANGGA<span class="brand-dot">.</span>LAB</div>
                <div class="loader-sub">ANGGA WIRANATA · WEB CRAFTSMAN</div>
            </div>
            <div class="loader-bar-wrap">
                <div class="loader-meta">
                    <span class="loader-status" id="loaderStatus">MEMUAT HALAMAN...</span>
                    <span class="loader-pct" id="loaderPct">00%</span>
                </div>
                <div class="loader-track">
                    <div class="loader-fill" id="loaderFill"></div>
                </div>
            </div>
            <div class="loader-enter-wrap" aria-hidden="true" id="loaderEnterWrap">
                <div class="loader-enter-inner">
                    <button type="button" class="loader-enter-btn" id="loaderEnter">▶ BUKA PORTOFOLIO ♪</button>
                    <button type="button" class="loader-mute-btn" id="loaderMuteEnter">Masuk tanpa suara</button>
                </div>
            </div>
            <div class="loader-foot">
                <span class="loader-jp" aria-hidden="true">アンガ・ウィラナタ 作品集</span>
                <button type="button" class="loader-skip" id="loaderSkip">LEWATI ▶</button>
            </div>
        </div>
    </div>

    <!-- =================================================================
         NAVIGASI
         ================================================================= -->
    <header class="nav">
        <div class="wrap nav-inner">
            <a href="#top" class="brand" aria-label="ANGGA.LAB Beranda">
                ANGGA<span class="brand-dot">.</span>LAB
            </a>

            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="#top" class="nav-link active" data-section="top" data-i18n="nav.home">Beranda</a>
                <a href="#about" class="nav-link" data-section="about" data-i18n="nav.about">Tentang</a>
                <a href="#projects" class="nav-link" data-section="projects" data-i18n="nav.projects">Proyek</a>
                <a href="#certs" class="nav-link" data-section="certs" data-i18n="nav.certs">Sertifikat</a>
                <a href="#contact" class="nav-link" data-section="contact" data-i18n="nav.contact">Kontak</a>
            </nav>

            <div class="nav-actions">
                <div class="lang-switch" id="langSwitch" role="group" aria-label="Pilih bahasa">
                    <button type="button" class="lang-opt active" data-lang="id" aria-pressed="true">ID</button>
                    <button type="button" class="lang-opt" data-lang="en" aria-pressed="false">EN</button>
                </div>
                <button type="button" class="theme-btn" id="themeToggle" aria-label="Ganti tema terang atau gelap">
                    <svg id="iconMoon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                    <svg id="iconSun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:none;" aria-hidden="true"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                    <span class="theme-btn-label" id="themeLabel">GELAP</span>
                </button>
                <button type="button" class="menu-btn" id="menuToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileDrawer">
                    <span class="menu-bars" aria-hidden="true"><span></span><span></span><span></span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Manga Table-of-Contents Drawer + Backdrop -->
    <div class="mobile-drawer-backdrop" id="drawerBackdrop" aria-hidden="true"></div>
    <aside class="mobile-drawer" id="mobileDrawer" aria-label="Daftar isi menu mobile" aria-hidden="true">
        <div class="drawer-head">
            <div class="drawer-head-info">
                <span class="drawer-kicker" data-i18n="drawer.kicker">VOL. 01 · DAFTAR ISI</span>
                <span class="drawer-brand">ANGGA<span class="brand-dot">.</span>LAB</span>
            </div>
            <button type="button" class="drawer-close" id="drawerClose" aria-label="Tutup menu navigasi">✕</button>
        </div>

        <nav class="mobile-drawer-links" aria-label="Navigasi Bab Mobile">
            <a href="#top" class="drawer-item active" data-drawer="top">
                <span class="drawer-ch"><span>EP.01</span></span>
                <span class="drawer-label" data-i18n="nav.home">Beranda</span>
                <span class="drawer-page">P.01 ▶</span>
            </a>
            <a href="#about" class="drawer-item" data-drawer="about">
                <span class="drawer-ch"><span data-i18n="ch1.num">BAB 1</span></span>
                <span class="drawer-label" data-i18n="nav.about">Tentang</span>
                <span class="drawer-page">P.02 ▶</span>
            </a>
            <a href="#services" class="drawer-item" data-drawer="services">
                <span class="drawer-ch"><span data-i18n="ch2.num">BAB 2</span></span>
                <span class="drawer-label" data-i18n="nav.services">Layanan</span>
                <span class="drawer-page">P.03 ▶</span>
            </a>
            <a href="#experience" class="drawer-item" data-drawer="experience">
                <span class="drawer-ch"><span data-i18n="ch3.num">BAB 3</span></span>
                <span class="drawer-label" data-i18n="nav.career">Karir</span>
                <span class="drawer-page">P.04 ▶</span>
            </a>
            <a href="#projects" class="drawer-item" data-drawer="projects">
                <span class="drawer-ch"><span data-i18n="ch4.num">BAB 4</span></span>
                <span class="drawer-label" data-i18n="nav.projects">Proyek</span>
                <span class="drawer-page">P.05 ▶</span>
            </a>
            <a href="#certs" class="drawer-item" data-drawer="certs">
                <span class="drawer-ch"><span data-i18n="ch5.num">BAB 5</span></span>
                <span class="drawer-label" data-i18n="nav.certs">Sertifikat</span>
                <span class="drawer-page">P.06 ▶</span>
            </a>
            <a href="#contact" class="drawer-item" data-drawer="contact">
                <span class="drawer-ch"><span data-i18n="drawer.end">PENUTUP</span></span>
                <span class="drawer-label" data-i18n="nav.contact">Kontak</span>
                <span class="drawer-page">P.07 ▶</span>
            </a>
        </nav>

        <div class="drawer-foot">
            <div class="drawer-status-row">
                <span class="drawer-sfx" aria-hidden="true">ドン!</span>
                <span class="drawer-status-text" data-i18n="drawer.status">SIAP KOLABORASI PROYEK BARU!</span>
            </div>
            <div class="drawer-socials">
                <a href="mailto:anggawiranatafti@gmail.com" class="drawer-social">EMAIL</a>
                <a href="https://github.com/kyraaa-dev" target="_blank" rel="noopener noreferrer" class="drawer-social">GITHUB</a>
                <a href="https://www.linkedin.com/in/angga-wiranata-320837420" target="_blank" rel="noopener noreferrer" class="drawer-social">IN</a>
                <a href="https://www.instagram.com/_anggawiranata" target="_blank" rel="noopener noreferrer" class="drawer-social">IG</a>
            </div>
        </div>
    </aside>

    <main class="wrap">
        <!-- =============================================================
             HERO — EPISODE 01
             ============================================================= -->
        <section id="top" class="hero">
            <div class="hero-grid">
                <!-- Panel Judul + Speedlines -->
                <div class="panel speedlines hero-title-panel">
                    <span class="kicker" data-i18n="hero.kicker">EPISODE 01 — PENGEMBANG WEB</span>
                    <h1 class="hero-name">{{ $settings['name'] ?? 'ANGGA WIRANATA' }}</h1>
                    <p class="hero-role">WEB CRAFTSMAN</p>
                    <div class="bubble" data-i18n="hero.bubble">
                        Meracik web modern yang cepat, bersih, dan berkarakter dengan Laravel &amp; React!
                    </div>
                    <div class="hero-cta">
                        <a href="#projects" class="btn" data-i18n="hero.cta.work">LIHAT KARYA</a>
                        <a href="#contact" class="btn alt" data-i18n="hero.cta.contact">HUBUNGI SAYA</a>
                    </div>
                </div>

                <!-- Panel Karakter + Radial Dots -->
                <div class="panel radials hero-char-panel">
                    <div class="char-top-row">
                        <span class="sfx char-sfx-top" aria-hidden="true">ドン!</span>
                        <span class="char-issue">VOL. 01</span>
                    </div>

                    <div class="char-portrait-wrap" id="portraitWrap">
                        <img
                            src="images/profile.jpg?v=2"
                            alt="Foto profil {{ $settings['name'] ?? 'Angga Wiranata' }}"
                            class="char-portrait-img"
                            decoding="async"
                            fetchpriority="high"
                            onerror="this.parentElement.classList.add('is-fallback')"
                        >
                        <span class="char-monogram-fallback" aria-hidden="true">{{ $settings['logo_initials'] ?? 'AW' }}</span>
                        <span class="char-monogram-seal" aria-hidden="true">{{ $settings['logo_initials'] ?? 'AW' }}</span>
                    </div>

                    <div class="char-bottom-row">
                        <span class="sfx char-sfx-bot" aria-hidden="true">ゴゴゴ</span>
                        <span class="char-level">LEVEL 05</span>
                    </div>
                </div>
            </div>

            <!-- Statistik (4 Kolom — Data Pasti) -->
            <div class="stats-grid" aria-label="Ringkasan Statistik">
                <div class="panel stat-box">
                    <span class="stat-num">{{ isset($projects) && count($projects) ? str_pad(count($projects), 2, '0', STR_PAD_LEFT) : '06' }}</span>
                    <span class="stat-label" data-i18n="stat.projects">PROYEK PILIHAN</span>
                </div>
                <div class="panel stat-box">
                    <span class="stat-num">02</span>
                    <span class="stat-label" data-i18n="stat.certs">SERTIFIKAT</span>
                </div>
                <div class="panel stat-box">
                    <span class="stat-num">2022</span>
                    <span class="stat-label" data-i18n="stat.freelance">MULAI FREELANCE</span>
                </div>
                <div class="panel stat-box">
                    <span class="stat-num stat-num--long">S.Kom ➜ M.Kom</span>
                    <span class="stat-label" data-i18n="stat.study">S2 SEDANG DITEMPUH</span>
                </div>
            </div>
        </section>

        <!-- =============================================================
             BAB 1 — LEBIH DEKAT DENGAN SAYA
             ============================================================= -->
        <section id="about" aria-labelledby="ch-about">
            <div class="chapter">
                <span class="chapter-num"><span data-i18n="ch1.num">BAB 1</span></span>
                <h2 id="ch-about" data-i18n="ch1.title">LEBIH DEKAT DENGAN SAYA</h2>
                <span class="chapter-line" aria-hidden="true"></span>
                <span class="chapter-folio" aria-hidden="true">P.02</span>
            </div>

            <div class="about-grid">
                <article class="panel about-card">
                    <h3 data-i18n="about.dev.title">SANG DEVELOPER</h3>
                    <p data-i18n="about.dev.p1">Saya Web Developer yang bersemangat membangun antarmuka web yang modern, cepat, dan mudah diakses. Fokus saya bukan hanya fungsionalitas, tetapi juga estetika visual yang memberi pengalaman terbaik bagi pengguna.</p>
                    <p data-i18n="about.dev.p2">Berbekal gelar S.Kom di bidang teknik informatika dan kini menempuh S2 (M.Kom), saya terus mengikuti teknologi terbaru dan menerapkannya di setiap proyek.</p>
                    <div class="tag-list">
                        <span class="tag">Frontend</span>
                        <span class="tag">Backend</span>
                        <span class="tag">Database</span>
                        <span class="tag">UI/UX</span>
                        <span class="tag">Mobile</span>
                        <span class="tag">DevOps</span>
                    </div>
                </article>

                <article class="panel about-card">
                    <h3 data-i18n="about.skills.title">JURUS ANDALAN</h3>
                    <p data-i18n="about.skills.p">Teknologi yang mendukung setiap proyek saya — dari arsitektur backend Laravel hingga antarmuka reaktif React dan Tailwind CSS.</p>
                    <div class="tag-list">
                        <span class="tag">Laravel</span>
                        <span class="tag">React.js</span>
                        <span class="tag">Tailwind CSS</span>
                        <span class="tag">JavaScript</span>
                        <span class="tag">TypeScript</span>
                        <span class="tag">PHP</span>
                        <span class="tag">MySQL</span>
                        <span class="tag">Livewire</span>
                        <span class="tag">Node.js</span>
                        <span class="tag">Figma</span>
                        <span class="tag">Git</span>
                    </div>
                </article>
            </div>

            <!-- Bonus Omake: Kartu Statistik Karakter -->
            <article class="panel status-sheet" aria-labelledby="ch-status-sheet">
                <div class="status-sheet-head">
                    <div class="status-sheet-title-wrap">
                        <span class="status-kicker" data-i18n="status.kicker">BONUS · STATUS SHEET</span>
                        <h3 id="ch-status-sheet" data-i18n="status.title">PROFIL KARAKTER</h3>
                    </div>
                    <span class="status-rank-badge">RANK S · LV. 05</span>
                </div>

                <div class="status-sheet-body">
                    <div class="stat-meters">
                        <div class="stat-meter-row">
                            <div class="stat-meter-meta">
                                <span class="stat-meter-name">LARAVEL &amp; PHP</span>
                                <span class="stat-meter-val">95 / 100</span>
                            </div>
                            <div class="stat-meter-track" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100" aria-label="Laravel and PHP 95%">
                                <div class="stat-meter-fill" style="--val: 95%;"></div>
                            </div>
                        </div>

                        <div class="stat-meter-row">
                            <div class="stat-meter-meta">
                                <span class="stat-meter-name">REACT &amp; TYPESCRIPT</span>
                                <span class="stat-meter-val">88 / 100</span>
                            </div>
                            <div class="stat-meter-track" role="progressbar" aria-valuenow="88" aria-valuemin="0" aria-valuemax="100" aria-label="React and TypeScript 88%">
                                <div class="stat-meter-fill" style="--val: 88%;"></div>
                            </div>
                        </div>

                        <div class="stat-meter-row">
                            <div class="stat-meter-meta">
                                <span class="stat-meter-name">UI/UX &amp; TAILWIND</span>
                                <span class="stat-meter-val">90 / 100</span>
                            </div>
                            <div class="stat-meter-track" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100" aria-label="UI/UX and Tailwind 90%">
                                <div class="stat-meter-fill" style="--val: 90%;"></div>
                            </div>
                        </div>

                        <div class="stat-meter-row">
                            <div class="stat-meter-meta">
                                <span class="stat-meter-name">MYSQL &amp; REST API</span>
                                <span class="stat-meter-val">86 / 100</span>
                            </div>
                            <div class="stat-meter-track" role="progressbar" aria-valuenow="86" aria-valuemin="0" aria-valuemax="100" aria-label="MySQL and REST API 86%">
                                <div class="stat-meter-fill" style="--val: 86%;"></div>
                            </div>
                        </div>

                        <div class="stat-meter-row">
                            <div class="stat-meter-meta">
                                <span class="stat-meter-name" data-i18n="status.coffee">BAHAN BAKAR KOPI</span>
                                <span class="stat-meter-val is-max">MAX!!</span>
                            </div>
                            <div class="stat-meter-track" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="Coffee Fuel MAX">
                                <div class="stat-meter-fill is-accent" style="--val: 100%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="spec-grid">
                        <div class="spec-box">
                            <span class="spec-label" data-i18n="spec.class.label">KELAS</span>
                            <span class="spec-value" data-i18n="spec.class.val">Full-Stack Craftsman</span>
                        </div>
                        <div class="spec-box">
                            <span class="spec-label" data-i18n="spec.base.label">MARKAS</span>
                            <span class="spec-value" data-i18n="spec.base.val">Kab. Banjar, Indonesia</span>
                        </div>
                        <div class="spec-box">
                            <span class="spec-label" data-i18n="spec.weapon.label">SENJATA UTAMA</span>
                            <span class="spec-value" data-i18n="spec.weapon.val">Laravel · React · MySQL</span>
                        </div>
                        <div class="spec-box">
                            <span class="spec-label" data-i18n="spec.quest.label">MISI AKTIF</span>
                            <span class="spec-value" data-i18n="spec.quest.val">Studi S2 M.Kom &amp; Freelance</span>
                        </div>
                    </div>
                </div>
            </article>
        </section>

        <!-- =============================================================
             BAB 2 — APA YANG SAYA LAKUKAN
             ============================================================= -->
        <section id="services" aria-labelledby="ch-services">
            <div class="chapter">
                <span class="chapter-num"><span data-i18n="ch2.num">BAB 2</span></span>
                <h2 id="ch-services" data-i18n="ch2.title">APA YANG SAYA LAKUKAN</h2>
                <span class="chapter-line" aria-hidden="true"></span>
                <span class="chapter-folio" aria-hidden="true">P.03</span>
            </div>

            <div class="services-grid">
                <article class="panel service-card">
                    <span class="service-num">01</span>
                    <h3>Frontend Architecture</h3>
                    <p data-i18n="srv.1">Antarmuka web interaktif dan mulus dengan teknologi modern berperforma tinggi.</p>
                </article>
                <article class="panel service-card">
                    <span class="service-num">02</span>
                    <h3>Responsive Design</h3>
                    <p data-i18n="srv.2">Tampil sempurna di Mobile, Tablet, dan Desktop.</p>
                </article>
                <article class="panel service-card">
                    <span class="service-num">03</span>
                    <h3>Backend Integration</h3>
                    <p data-i18n="srv.3">Menghubungkan antarmuka dengan database dan API pihak ketiga.</p>
                </article>
                <article class="panel service-card">
                    <span class="service-num">04</span>
                    <h3>API Development</h3>
                    <p data-i18n="srv.4">RESTful API yang aman, cepat, dan mudah diintegrasikan.</p>
                </article>
                <article class="panel service-card">
                    <span class="service-num">05</span>
                    <h3>UI/UX Prototyping</h3>
                    <p data-i18n="srv.5">Desain Figma atau Adobe XD menjadi kode bersih yang pixel-perfect.</p>
                </article>
                <article class="panel service-card">
                    <span class="service-num">06</span>
                    <h3>Performance Tuning</h3>
                    <p data-i18n="srv.6">Core Web Vitals dan praktik SEO terbaik agar situs Anda lebih bersinar.</p>
                </article>
            </div>
        </section>

        <!-- =============================================================
             BAB 3 — PERJALANAN KARIR (Strip 4 Kolom)
             ============================================================= -->
        <section id="experience" aria-labelledby="ch-experience">
            <div class="chapter">
                <span class="chapter-num"><span data-i18n="ch3.num">BAB 3</span></span>
                <h2 id="ch-experience" data-i18n="ch3.title">PERJALANAN KARIR</h2>
                <span class="chapter-line" aria-hidden="true"></span>
                <span class="chapter-folio" aria-hidden="true">P.04</span>
            </div>

            <div class="panel career-strip">
                <article class="career-cell">
                    <span class="career-badge">2016 – 2020</span>
                    <h3 data-i18n="career.1.title">S1 Teknik Informatika</h3>
                    <p class="career-org">Universitas Islam Kalimantan MAB</p>
                    <p class="career-desc" data-i18n="career.1.desc">Lulus dengan gelar S.Kom, fokus pada rekayasa perangkat lunak dan sistem informasi.</p>
                </article>
                <article class="career-cell">
                    <span class="career-badge">2022</span>
                    <h3 data-i18n="career.2.title">Pengadministrasian Umum</h3>
                    <p class="career-org">DP KORPRI Kab. Banjar</p>
                    <p class="career-desc" data-i18n="career.2.desc">Administrasi umum, pengelolaan data, dan dukungan operasional instansi.</p>
                </article>
                <article class="career-cell">
                    <span class="career-badge" data-i18n="career.3.badge">2022 – SEKARANG</span>
                    <h3>Freelance Web Developer</h3>
                    <p class="career-org">Self-Employed</p>
                    <p class="career-desc" data-i18n="career.3.desc">Mengembangkan aplikasi web modern dengan Laravel dan ekosistem JS.</p>
                </article>
                <article class="career-cell">
                    <span class="career-badge is-levelup">LEVEL UP!</span>
                    <h3 data-i18n="career.4.title">S2 Magister Komputer</h3>
                    <p class="career-org" data-i18n="career.4.org">Gelar M.Kom (sedang ditempuh)</p>
                    <p class="career-desc" data-i18n="career.4.desc">Melanjutkan studi magister untuk memperdalam keahlian di bidang ilmu komputer.</p>
                </article>
            </div>
        </section>

        <!-- =============================================================
             BAB 4 — PROYEK PILIHAN (Grid 6 Kolom: 2+2+2 / 2+2+2)
             ============================================================= -->
        <section id="projects" aria-labelledby="ch-projects">
            <div class="chapter">
                <span class="chapter-num"><span data-i18n="ch4.num">BAB 4</span></span>
                <h2 id="ch-projects" data-i18n="ch4.title">PROYEK PILIHAN</h2>
                <span class="chapter-line" aria-hidden="true"></span>
                <span class="chapter-folio" aria-hidden="true">P.05</span>
            </div>

            <div class="project-filters" role="group" aria-label="Filter proyek">
                <button type="button" class="filter-btn active" data-filter="all" data-i18n="filter.all">SEMUA (6)</button>
                <button type="button" class="filter-btn" data-filter="govtech">GOVTECH (4)</button>
                <button type="button" class="filter-btn" data-filter="webapp">WEB APP (2)</button>
                <button type="button" class="filter-btn" data-filter="selesai" data-i18n="filter.done">SELESAI (4)</button>
            </div>

            <div class="projects-grid" id="projectsGrid">
                <!-- Proyek 1: SIKORPRI-LDS (Lebar 2 Kolom) -->
                <article
                    class="panel project-card"
                    data-filter-tags="govtech selesai"
                    data-title="SIKORPRI-LDS"
                    data-status="SELESAI · GOVTECH"
                    data-status-en="COMPLETED · GOVTECH"
                    data-status-type="done"
                    data-img="images/project-sikorpri-lds.jpg"
                    data-desc="Sistem Informasi Persuratan, Disposisi Berjenjang &amp; Arsip Digital DP KORPRI Kab. Banjar: agenda otomatis, paraf &amp; TTD QR publik, serta label barcode 1D+QR sesuai Perbup Banjar No. 10/2024."
                    data-desc-en="Electronic Letter, Tiered Disposition &amp; Digital Archive System for DP KORPRI Banjar Regency: automated agenda, public QR verification, and 1D+QR barcode archiving."
                    data-role="Full-Stack Developer"
                    data-role-en="Full-Stack Developer"
                    data-impact="Sistem Internal DP KORPRI Kab. Banjar · Sesuai Perbup No. 10/2024"
                    data-impact-en="DP KORPRI Banjar Regency Internal System · Perbup No. 10/2024"
                    data-points="Penomoran &amp; buku agenda surat masuk/keluar otomatis secara digital|Alur paraf, disposisi berjenjang, serta verifikasi TTD berbasis QR publik|Cetak label arsip barcode 1D + QR untuk pelacakan berkas fisik secara cepat"
                    data-points-en="Automated digital numbering and incoming/outgoing mail ledger|Tiered disposition workflow, approval routing, and public QR signature verification|Printable 1D + QR archive barcode labels for fast physical document tracking"
                    data-tags="PHP 8,MySQL,Tailwind,QR &amp; Barcode"
                    data-link=""
                >
                    <div class="project-thumb">
                        <img src="images/project-sikorpri-lds.jpg" alt="Screenshot aplikasi SIKORPRI-LDS" loading="lazy" decoding="async">
                    </div>
                    <span class="stamp is-done" data-i18n="proj.status.done.gov">SELESAI · GOVTECH</span>
                    <h3>SIKORPRI-LDS</h3>
                    <p class="project-desc" data-i18n="proj.6.desc">Sistem Persuratan, Disposisi Berjenjang &amp; Arsip Barcode 1D+QR untuk DP KORPRI Kab. Banjar.</p>
                    <div class="tag-list">
                        <span class="tag">PHP 8</span>
                        <span class="tag">MySQL</span>
                        <span class="tag">Tailwind</span>
                        <span class="tag">QR/Barcode</span>
                    </div>
                    <div class="project-foot">
                        <span class="project-soon" data-i18n="proj.done">Selesai</span>
                        <span class="project-open-hint" data-i18n="proj.hint.short">Pratinjau</span>
                    </div>
                </article>

                <!-- Proyek 2: SILUKOR (Lebar 2 Kolom) -->
                <article
                    class="panel project-card"
                    data-filter-tags="govtech berjalan"
                    data-title="SILUKOR"
                    data-status="BERJALAN · GOVTECH"
                    data-status-en="ONGOING · GOVTECH"
                    data-status-type="active"
                    data-img="images/project-korpri.jpg"
                    data-desc="Sistem Informasi Layanan Usulan Keanggotaan KORPRI. Portal terpadu untuk mendigitalkan layanan, administrasi, dan kesejahteraan anggota KORPRI."
                    data-desc-en="KORPRI Membership Proposal Information System. An integrated portal to digitize member services, administration, and welfare."
                    data-role="Full-Stack Developer (Laravel &amp; Livewire)"
                    data-role-en="Full-Stack Developer (Laravel &amp; Livewire)"
                    data-impact="Digitalisasi Layanan Usulan &amp; Administrasi Anggota KORPRI"
                    data-impact-en="Digitizing KORPRI Member Proposals &amp; Administrative Services"
                    data-points="Portal pengajuan usulan keanggotaan &amp; kesejahteraan terpusat lintas unit|Pembaruan status usulan secara reaktif tanpa reload menggunakan Livewire|Validasi berkas &amp; pelacakan riwayat layanan anggota secara terstruktur"
                    data-points-en="Centralized membership &amp; welfare proposal portal across government units|Reactive proposal status updates without full page reloads via Livewire|Structured document verification and end-to-end service history tracking"
                    data-tags="Laravel,Livewire,MySQL,Tailwind"
                    data-link=""
                >
                    <div class="project-thumb">
                        <img src="images/project-korpri.jpg" alt="Screenshot aplikasi SILUKOR" loading="lazy" decoding="async">
                    </div>
                    <span class="stamp is-active" data-i18n="proj.status.active">BERJALAN · GOVTECH</span>
                    <h3>SILUKOR</h3>
                    <p class="project-desc" data-i18n="proj.1.desc">Sistem Informasi Layanan Usulan Keanggotaan KORPRI. Portal terpadu untuk mendigitalkan layanan, administrasi, dan kesejahteraan anggota.</p>
                    <div class="tag-list">
                        <span class="tag">Laravel</span>
                        <span class="tag">Livewire</span>
                        <span class="tag">MySQL</span>
                        <span class="tag">Tailwind</span>
                    </div>
                    <div class="project-foot">
                        <span class="project-soon" data-i18n="proj.soon">Segera Hadir</span>
                        <span class="project-open-hint" data-i18n="proj.hint.short">Pratinjau</span>
                    </div>
                </article>

                <!-- Proyek 3: SISDUKOR (Lebar 2 Kolom) -->
                <article
                    class="panel project-card"
                    data-filter-tags="govtech berjalan"
                    data-title="SISDUKOR"
                    data-status="BERJALAN · GOVTECH"
                    data-status-en="ONGOING · GOVTECH"
                    data-status-type="active"
                    data-img="images/duta-korpri.jpg"
                    data-desc="Sistem Informasi Duta KORPRI: platform kompetisi berstandar profesional mulai dari pendaftaran, penilaian, hingga penetapan juara."
                    data-desc-en="KORPRI Ambassador Information System: a professional competition platform covering registration, judging, and winner selection."
                    data-role="Full-Stack Developer (Laravel &amp; MySQL)"
                    data-role-en="Full-Stack Developer (Laravel &amp; MySQL)"
                    data-impact="Platform Kompetisi &amp; Seleksi Duta KORPRI Terpadu"
                    data-impact-en="Integrated KORPRI Ambassador Competition &amp; Selection Platform"
                    data-points="Pendaftaran peserta dan verifikasi berkas administrasi secara online|Panel penilaian juri multi-kriteria dengan perhitungan skor otomatis|Rekap peringkat transparan hingga penetapan pemenang tiap kategori"
                    data-points-en="Online participant registration and administrative document screening|Multi-criteria jury scoring dashboard with automated score aggregation|Transparent leaderboard recap through final category winner selection"
                    data-tags="Laravel,PHP,MySQL"
                    data-link=""
                >
                    <div class="project-thumb">
                        <img src="images/duta-korpri.jpg" alt="Screenshot aplikasi SISDUKOR" loading="lazy" decoding="async">
                    </div>
                    <span class="stamp is-active" data-i18n="proj.status.active">BERJALAN · GOVTECH</span>
                    <h3>SISDUKOR</h3>
                    <p class="project-desc" data-i18n="proj.2.desc">Sistem Informasi Duta KORPRI: pendaftaran, penilaian, hingga penetapan juara.</p>
                    <div class="tag-list">
                        <span class="tag">Laravel</span>
                        <span class="tag">PHP</span>
                        <span class="tag">MySQL</span>
                    </div>
                    <div class="project-foot">
                        <span class="project-soon" data-i18n="proj.soon">Segera Hadir</span>
                        <span class="project-open-hint" data-i18n="proj.hint.short">Pratinjau</span>
                    </div>
                </article>

                <!-- Proyek 4: KasFlow (Lebar 2 Kolom) -->
                <article
                    class="panel project-card"
                    data-filter-tags="webapp selesai"
                    data-title="KasFlow"
                    data-status="SELESAI · WEB APP"
                    data-status-en="COMPLETED · WEB APP"
                    data-status-type="done"
                    data-img="images/kasflow-app.jpg"
                    data-desc="Manajemen arus kas pribadi: catat pemasukan, pengeluaran, dan pantau kesehatan finansial secara real-time."
                    data-desc-en="Personal cash flow manager: record income, expenses, and monitor your financial health in real time."
                    data-role="Frontend Engineer (React &amp; TypeScript)"
                    data-role-en="Frontend Engineer (React &amp; TypeScript)"
                    data-impact="Aplikasi Web Publik · Pemantauan Arus Kas Real-Time"
                    data-impact-en="Public Web App · Real-Time Personal Cash Flow Tracking"
                    data-points="Pencatatan transaksi pemasukan &amp; pengeluaran cepat berbasis kategori|Ringkasan saldo, tren bulanan, dan indikator kesehatan finansial real-time|Antarmuka responsif dan ringan dibangun dengan TypeScript yang type-safe"
                    data-points-en="Fast categorized income and expense transaction logging|Live balance summary, monthly trends, and financial health indicators|Responsive, lightweight UI built with type-safe React and TypeScript"
                    data-tags="React,TypeScript,Tailwind"
                    data-link="https://kyraaa-dev.github.io/kasflow-app/"
                    data-link-label="Live Demo ▶"
                    data-link-label-en="Live Demo ▶"
                >
                    <div class="project-thumb">
                        <img src="images/kasflow-app.jpg" alt="Screenshot aplikasi KasFlow" loading="lazy" decoding="async">
                    </div>
                    <span class="stamp is-done" data-i18n="proj.status.done.web">SELESAI · WEB APP</span>
                    <h3>KasFlow</h3>
                    <p class="project-desc" data-i18n="proj.3.desc">Manajemen arus kas pribadi: catat pemasukan, pengeluaran, dan pantau kesehatan finansial real-time.</p>
                    <div class="tag-list">
                        <span class="tag">React</span>
                        <span class="tag">TypeScript</span>
                        <span class="tag">Tailwind</span>
                    </div>
                    <div class="project-foot">
                        <a href="https://kyraaa-dev.github.io/kasflow-app/" target="_blank" rel="noopener noreferrer" class="project-action">Live Demo ▶</a>
                        <span class="project-open-hint" data-i18n="proj.hint.short">Pratinjau</span>
                    </div>
                </article>

                <!-- Proyek 4: Jelajahin (Lebar 2 Kolom) -->
                <article
                    class="panel project-card"
                    data-filter-tags="webapp selesai"
                    data-title="Jelajahin"
                    data-status="SELESAI · WEB APP"
                    data-status-en="COMPLETED · WEB APP"
                    data-status-type="done"
                    data-img="images/project-travel.png"
                    data-desc="Asisten perjalanan AI untuk menjelajahi Indonesia: dilengkapi Itinerary Studio interaktif, ekspor PDF, eksplorasi destinasi, hingga cuaca real-time."
                    data-desc-en="AI travel assistant for exploring Indonesia: featuring an interactive Itinerary Studio, PDF export, destination discovery, and real-time weather."
                    data-role="Full-Stack &amp; AI Integration (React · Vercel)"
                    data-role-en="Full-Stack &amp; AI Integration (React · Vercel)"
                    data-impact="Aplikasi Web Publik · Perencana Wisata AI Indonesia"
                    data-impact-en="Public Web App · AI Travel Planner for Indonesia"
                    data-points="Itinerary Studio interaktif bertenaga AI untuk menyusun rencana perjalanan|Integrasi informasi cuaca real-time dan kurasi destinasi seluruh Indonesia|Fitur ekspor rencana perjalanan ke PDF siap simpan dan bagikan"
                    data-points-en="AI-powered interactive Itinerary Studio for custom trip planning|Real-time weather integration paired with curated Indonesian destinations|One-click PDF itinerary export ready to save and share offline"
                    data-tags="React,AI API,Vercel"
                    data-link="https://project-travel-six.vercel.app/"
                    data-link-label="Live Demo ▶"
                    data-link-label-en="Live Demo ▶"
                >
                    <div class="project-thumb">
                        <img src="images/project-travel.png" alt="Screenshot aplikasi Jelajahin" loading="lazy" decoding="async">
                    </div>
                    <span class="stamp is-done" data-i18n="proj.status.done.web">SELESAI · WEB APP</span>
                    <h3>Jelajahin</h3>
                    <p class="project-desc" data-i18n="proj.4.desc">Asisten perjalanan AI untuk menjelajahi Indonesia: Itinerary Studio interaktif, ekspor PDF, cuaca real-time.</p>
                    <div class="tag-list">
                        <span class="tag">React</span>
                        <span class="tag">AI API</span>
                        <span class="tag">Vercel</span>
                    </div>
                    <div class="project-foot">
                        <a href="https://project-travel-six.vercel.app/" target="_blank" rel="noopener noreferrer" class="project-action">Live Demo ▶</a>
                        <span class="project-open-hint" data-i18n="proj.hint.short">Pratinjau</span>
                    </div>
                </article>

                <!-- Proyek 5: E-MutZ KORPRI (Lebar 2 Kolom) -->
                <article
                    class="panel project-card"
                    data-filter-tags="govtech selesai"
                    data-title="E-MutZ KORPRI"
                    data-status="SELESAI · GOVTECH"
                    data-status-en="COMPLETED · GOVTECH"
                    data-status-type="done"
                    data-img="images/project-emutz.png"
                    data-desc="Rekapitulasi pemesanan seragam & atribut Mutz ASN per SKPD: pencatatan pesanan, manajemen stok & retur, cetak kwitansi, dan ekspor laporan data."
                    data-desc-en="ASN Mutz uniform & attribute ordering system per government unit: order tracking, stock & return management, receipt printing, and report export."
                    data-role="Full-Stack Developer (Laravel &amp; MySQL)"
                    data-role-en="Full-Stack Developer (Laravel &amp; MySQL)"
                    data-impact="Rekap Pemesanan &amp; Distribusi Seragam ASN per SKPD"
                    data-impact-en="ASN Uniform Ordering &amp; Distribution Recap Across Departments"
                    data-points="Pencatatan pemesanan seragam &amp; atribut Mutz ASN terstruktur per SKPD|Kontrol stok ukuran, pencatatan retur, serta penyesuaian distribusi otomatis|Cetak kwitansi transaksi dan ekspor laporan rekap siap audit"
                    data-points-en="Structured ASN Mutz uniform &amp; attribute ordering per government agency|Size inventory control, return logging, and automated distribution reconciliation|Printable transaction receipts and audit-ready summary report exports"
                    data-tags="Laravel,MySQL,Export"
                    data-link="https://github.com/kyraaa-dev/aplikasi-rekap-pemesanan"
                    data-link-label="Lihat Repo ▶"
                    data-link-label-en="View Repo ▶"
                >
                    <div class="project-thumb">
                        <img src="images/project-emutz.png" alt="Screenshot aplikasi E-MutZ KORPRI" loading="lazy" decoding="async">
                    </div>
                    <span class="stamp is-done" data-i18n="proj.status.done.gov">SELESAI · GOVTECH</span>
                    <h3>E-MutZ KORPRI</h3>
                    <p class="project-desc" data-i18n="proj.5.desc">Rekapitulasi pemesanan Mutz ASN per SKPD: stok &amp; retur, cetak kwitansi, ekspor laporan.</p>
                    <div class="tag-list">
                        <span class="tag">Laravel</span>
                        <span class="tag">MySQL</span>
                        <span class="tag">Export</span>
                    </div>
                    <div class="project-foot">
                        <a href="https://github.com/kyraaa-dev/aplikasi-rekap-pemesanan" target="_blank" rel="noopener noreferrer" class="project-action" data-i18n="proj.repo">Lihat Repo ▶</a>
                        <span class="project-open-hint" data-i18n="proj.hint.short">Pratinjau</span>
                    </div>
                </article>
            </div>
        </section>

        <!-- =============================================================
             BAB 5 — SERTIFIKASI (2 Kolom, Border Ganda 7px)
             ============================================================= -->
        <section id="certs" aria-labelledby="ch-certs">
            <div class="chapter">
                <span class="chapter-num"><span data-i18n="ch5.num">BAB 5</span></span>
                <h2 id="ch-certs" data-i18n="ch5.title">SERTIFIKASI</h2>
                <span class="chapter-line" aria-hidden="true"></span>
                <span class="chapter-folio" aria-hidden="true">P.06</span>
            </div>

            <div class="certs-grid">
                <article class="cert-card">
                    <div class="cert-thumb">
                        <img src="images/cert-revou.png" alt="Sertifikat RevoU Intro to Software Engineering" loading="lazy" decoding="async">
                    </div>
                    <span class="cert-date" data-i18n="cert.1.date">24 JULI 2026</span>
                    <h3>Intro to Software Engineering</h3>
                    <p data-i18n="cert.1.desc">PT Revolusi Cita Edukasi (RevoU). Sertifikat kehadiran kursus online 1 minggu.</p>
                    <div class="cert-actions">
                        <a href="images/cert-revou.png" target="_blank" rel="noopener noreferrer" class="project-action cert-preview-trigger" data-i18n="cert.detail" data-title="Intro to Software Engineering" data-status="24 JULI 2026 · REVOU" data-status-en="24 JULY 2026 · REVOU" data-img="images/cert-revou.png" data-desc="PT Revolusi Cita Edukasi (RevoU). Sertifikat kehadiran kursus online 1 minggu Intro to Software Engineering." data-desc-en="PT Revolusi Cita Edukasi (RevoU). Certificate of Attendance for the 1-week Intro to Software Engineering online course." data-link="images/cert-revou.png" data-link-label="Buka Gambar Penuh ▶" data-link-label-en="Open Full Image ▶">Lihat Detail ▶</a>
                    </div>
                </article>

                <article class="cert-card">
                    <div class="cert-thumb">
                        <img src="images/hacktiv8-ai.jpg" alt="Sertifikat Hacktiv8 AI Productivity for Developers" loading="lazy" decoding="async">
                    </div>
                    <span class="cert-date">06 SEPT 2026</span>
                    <h3>AI Productivity for Developers</h3>
                    <p data-i18n="cert.2.desc">Hacktiv8 Indonesia. Menyelesaikan program Maju Bareng AI beserta proyek akhirnya.</p>
                    <div class="cert-actions">
                        <a href="images/hacktiv8-ai.jpg" target="_blank" rel="noopener noreferrer" class="project-action cert-preview-trigger" data-i18n="cert.detail" data-title="AI Productivity for Developers" data-status="06 SEPT 2026 · HACKTIV8" data-status-en="06 SEPT 2026 · HACKTIV8" data-img="images/hacktiv8-ai.jpg" data-desc="Hacktiv8 Indonesia. Menyelesaikan program Maju Bareng AI beserta proyek akhir sebagai syarat kelulusan." data-desc-en="Hacktiv8 Indonesia. Completed the Maju Bareng AI program and final capstone project as a graduation requirement." data-link="images/hacktiv8-ai.jpg" data-link-label="Buka Gambar Penuh ▶" data-link-label-en="Open Full Image ▶">Lihat Detail ▶</a>
                    </div>
                </article>
            </div>
        </section>

        <!-- =============================================================
             PENUTUP — KONTAK (Garis Kecepatan Penuh + 4 Tombol)
             ============================================================= -->
        <section id="contact" class="contact-section" aria-labelledby="ch-contact">
            <div class="panel speedlines contact-panel">
                <span class="chapter-folio contact-folio" aria-hidden="true">P.07</span>
                <span class="sfx contact-sfx" aria-hidden="true">ドン!</span>
                <h2 id="ch-contact" class="contact-title" data-i18n="contact.title">BERSAMBUNG...?</h2>
                <p class="contact-sub" data-i18n="contact.sub">Tersedia untuk proyek baru. Mari tulis bab berikutnya bersama!</p>
                <div class="contact-buttons">
                    <a href="mailto:anggawiranatafti@gmail.com" class="btn">EMAIL</a>
                    <a href="https://github.com/kyraaa-dev" target="_blank" rel="noopener noreferrer" class="btn alt">GITHUB</a>
                    <a href="https://www.linkedin.com/in/angga-wiranata-320837420" target="_blank" rel="noopener noreferrer" class="btn alt">LINKEDIN</a>
                    <a href="https://www.instagram.com/_anggawiranata" target="_blank" rel="noopener noreferrer" class="btn alt">INSTAGRAM</a>
                </div>
                <button type="button" class="copy-email-inline" id="copyEmailBtn" data-i18n="contact.copy">
                    Salin alamat email: anggawiranatafti@gmail.com
                </button>
            </div>

            <!-- Pojok Catatan Mangaka (Author's Note / Omake Corner) -->
            <aside class="omake-note" aria-label="Catatan Mangaka">
                <div class="omake-avatar">
                    <img src="images/profile.jpg?v=2" alt="Avatar Angga Wiranata" loading="lazy" decoding="async">
                </div>
                <div class="omake-content">
                    <span class="omake-kicker" data-i18n="omake.kicker">CATATAN MANGAKA · OMAKE</span>
                    <p class="omake-text" data-i18n="omake.text">Terima kasih sudah membaca sampai halaman terakhir! Portofolio ini diracik sendiri tanpa framework berat supaya terasa ringan seperti membalik halaman komik. Butuh bantuan bangun aplikasi Laravel, React, atau sistem instansi? Kirim pesan saja — kopi sudah siap!</p>
                    <span class="omake-sign" data-i18n="omake.sign">— ANGGA WIRANATA · ANGGA.LAB VOL. 01</span>
                </div>
            </aside>
        </section>
    </main>

    <!-- =================================================================
         FOOTER — MANGA COLOPHON (奥付) COMPACT
         ================================================================= -->
    <footer class="footer">
        <div class="wrap">
            <div class="footer-main">
                <div class="footer-brand">
                    <div class="footer-brand-row">
                        <a href="#top" class="footer-logo">ANGGA.LAB</a>
                        <span class="footer-vol">VOL. 01 · 奥付</span>
                    </div>
                    <p class="footer-meta" data-i18n="footer.meta">Kab. Banjar, Indonesia · Web Craftsman &amp; Full-Stack Dev</p>
                </div>
                <div class="footer-right">
                    <div class="footer-nav-col">
                        <nav class="footer-nav" id="footerNav" aria-label="Navigasi cepat footer">
                            <a href="#top" data-i18n="nav.home">Beranda</a>
                            <a href="#about" data-i18n="nav.about">Tentang</a>
                            <a href="#projects" data-i18n="nav.projects">Proyek</a>
                            <a href="#certs" data-i18n="nav.certs">Sertifikat</a>
                        </nav>
                        <span class="footer-craft" data-i18n="footer.craft">Diracik dengan tinta, kopi &amp; kode — Edisi Manga</span>
                    </div>
                    <div class="footer-seal" aria-hidden="true" title="Tamat (Sementara)">
                        <span class="footer-seal-kanji">完</span>
                        <span class="footer-seal-sub">FIN</span>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="footer-copy" data-i18n="footer.text">&copy; 2026 ANGGA WIRANATA, S.KOM. — TAMAT (SEMENTARA)</p>
                <span class="footer-domain">anggawiranata.my.id</span>
            </div>
        </div>
    </footer>

    <!-- =================================================================
         MODAL PRATINJAU HALAMAN PENUH (Proyek & Sertifikat)
         ================================================================= -->
    <div class="modal-backdrop" id="readerModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="panel modal-panel">
            <div class="modal-head">
                <span class="stamp is-done" id="modalStamp">STATUS</span>
                <button type="button" class="modal-close" id="modalClose" aria-label="Tutup pratinjau" data-i18n="modal.close">TUTUP [ESC]</button>
            </div>
            <div class="modal-media">
                <img id="modalImg" src="" alt="Pratinjau">
            </div>
            <h3 id="modalTitle"></h3>
            <p class="modal-desc" id="modalDesc"></p>
            <div class="modal-case" id="modalCase" style="display:none;">
                <div class="modal-case-meta">
                    <div class="modal-case-pill">
                        <span class="modal-case-label" id="modalRoleLabel">PERAN</span>
                        <span class="modal-case-val" id="modalRole"></span>
                    </div>
                    <div class="modal-case-pill">
                        <span class="modal-case-label" id="modalImpactLabel">CAKUPAN &amp; DAMPAK</span>
                        <span class="modal-case-val" id="modalImpact"></span>
                    </div>
                </div>
                <div class="modal-case-points-wrap">
                    <span class="modal-case-label" id="modalFeaturesLabel">FITUR &amp; SOLUSI UTAMA</span>
                    <ul class="modal-case-points" id="modalPoints"></ul>
                </div>
            </div>
            <div class="tag-list" id="modalTags"></div>
            <div class="modal-foot">
                <a href="#" target="_blank" rel="noopener noreferrer" class="btn" id="modalLink" style="display:none;">LIHAT ▶</a>
                <span class="project-soon" id="modalSoon" style="display:none;" data-i18n="proj.soon">Segera Hadir</span>
            </div>
        </div>
    </div>

    <!-- Margin Vertikal Jepang (Tategaki — Desktop Wide Only) -->
    <div class="manga-margin-text" aria-hidden="true">アンガ・ウィラナタ 作品集 — VOL.01</div>

    <!-- Indikator Bab, Halaman & Tombol BGM Minimalis (Manga Chapter Rail — Sisi Kanan) -->
    <nav class="chapter-rail" id="chapterRail" aria-label="Daftar bab manga">
        <span class="rail-page" id="railPage">HAL. 1/7</span>
        <a href="#top" class="rail-item active" data-rail="top" title="Episode 01 — Beranda">EP</a>
        <a href="#about" class="rail-item" data-rail="about" title="Bab 1 — Tentang">01</a>
        <a href="#services" class="rail-item" data-rail="services" title="Bab 2 — Layanan">02</a>
        <a href="#experience" class="rail-item" data-rail="experience" title="Bab 3 — Karir">03</a>
        <a href="#projects" class="rail-item" data-rail="projects" title="Bab 4 — Proyek">04</a>
        <a href="#certs" class="rail-item" data-rail="certs" title="Bab 5 — Sertifikasi">05</a>
        <a href="#contact" class="rail-item" data-rail="contact" title="Penutup — Kontak">END</a>
        <span class="rail-divider" aria-hidden="true"></span>
        <button type="button" class="rail-bgm" id="bgmToggle" title="BGM: Putar / Jeda" aria-label="Putar musik BGM" aria-pressed="false">
            <svg class="bgm-note" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 18V5l12-2v13"></path>
                <circle cx="6" cy="18" r="3"></circle>
                <circle cx="18" cy="16" r="3"></circle>
            </svg>
            <span class="bgm-eq" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
    </nav>

    <audio id="bgmAudio" src="audio/bgm.mp3" preload="auto" loop></audio>

    <!-- Back-to-Top Progress Ring (Manga Edition) -->
    <button type="button" class="back-to-top" id="backToTop" aria-label="Kembali ke atas">
        <svg class="progress-ring" width="52" height="52" viewBox="0 0 52 52" aria-hidden="true">
            <circle class="progress-ring__track" stroke-width="5" r="21.5" cx="26" cy="26" />
            <circle class="progress-ring__circle" stroke-width="5" r="21.5" cx="26" cy="26" />
        </svg>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="position:relative;z-index:2;" aria-hidden="true">
            <line x1="12" y1="19" x2="12" y2="5"></line>
            <polyline points="5 12 12 5 19 12"></polyline>
        </svg>
    </button>

    <!-- Toast -->
    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script>
        (function() {
            const loader = document.getElementById('mangaLoader');
            if (!loader) return;
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced) {
                loader.classList.add('is-hidden');
                window.__mangaLoaderDone = true;
                return;
            }
            const fill = document.getElementById('loaderFill');
            const pctEl = document.getElementById('loaderPct');
            const statusEl = document.getElementById('loaderStatus');
            const skipBtn = document.getElementById('loaderSkip');
            const enterWrap = document.getElementById('loaderEnterWrap');
            const enterBtn = document.getElementById('loaderEnter');
            const muteEnterBtn = document.getElementById('loaderMuteEnter');
            const isEn = document.documentElement.getAttribute('data-lang') === 'en';
            const stages = isEn
                ? ['LOADING PAGES...', 'OPENING PANELS...', 'READY! ドン!']
                : ['MEMUAT HALAMAN...', 'MEMBUKA PANEL...', 'SIAP! ドン!'];
            if (statusEl) statusEl.textContent = stages[0];
            if (skipBtn) skipBtn.textContent = isEn ? 'SKIP ▶' : 'LEWATI ▶';
            if (enterBtn) enterBtn.textContent = isEn ? '▶ ENTER PORTFOLIO ♪' : '▶ BUKA PORTOFOLIO ♪';
            if (muteEnterBtn) muteEnterBtn.textContent = isEn ? 'Enter without sound' : 'Masuk tanpa suara';

            document.body.style.overflow = 'hidden';
            let ready = false;
            let dismissed = false;

            const markReady = () => {
                if (ready || dismissed) return;
                ready = true;
                if (fill) fill.style.transform = 'scaleX(1)';
                if (pctEl) pctEl.textContent = '100%';
                if (statusEl) statusEl.textContent = stages[2];
                if (enterWrap) enterWrap.setAttribute('aria-hidden', 'false');
                loader.classList.add('is-ready');
                if (enterBtn) {
                    try { enterBtn.focus({ preventScroll: true }); } catch (e) {}
                }
            };

            const finish = (withSound) => {
                if (dismissed) return;
                dismissed = true;
                window.__mangaLoaderDone = true;
                window.__mangaBgmUserMuted = !withSound;
                window.removeEventListener('keydown', onLoaderKey);
                if (withSound) {
                    if (typeof window.__mangaStartBgm === 'function') {
                        window.__mangaStartBgm();
                    } else {
                        const a = document.getElementById('bgmAudio');
                        if (a) {
                            a.volume = 0.6;
                            try { a.play(); } catch (e) {}
                        }
                    }
                }
                loader.classList.add('is-done');
                document.body.style.overflow = '';
                const hide = () => loader.classList.add('is-hidden');
                loader.addEventListener('transitionend', hide, { once: true });
                setTimeout(hide, 550);
            };

            const onLoaderKey = (e) => {
                if (!ready || dismissed || e.target === muteEnterBtn) return;
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    finish(true);
                }
            };
            window.addEventListener('keydown', onLoaderKey);

            if (skipBtn) skipBtn.addEventListener('click', () => finish(true));
            if (enterBtn) enterBtn.addEventListener('click', () => finish(true));
            if (muteEnterBtn) muteEnterBtn.addEventListener('click', () => finish(false));

            const duration = 820;
            const start = performance.now();
            const step = (now) => {
                if (dismissed || ready) return;
                const t = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - t, 3);
                const pct = Math.round(eased * 100);
                if (fill) fill.style.transform = 'scaleX(' + eased.toFixed(4) + ')';
                if (pctEl) pctEl.textContent = (pct < 10 ? '0' : '') + pct + '%';
                if (statusEl) {
                    statusEl.textContent = pct >= 95 ? stages[2] : (pct >= 45 ? stages[1] : stages[0]);
                }
                if (t < 1) {
                    requestAnimationFrame(step);
                } else {
                    markReady();
                }
            };
            requestAnimationFrame(step);
            setTimeout(markReady, 1800);
        })();

        document.addEventListener('DOMContentLoaded', () => {
            const html = document.documentElement;
            const themeToggle = document.getElementById('themeToggle');
            const themeLabel = document.getElementById('themeLabel');
            const iconMoon = document.getElementById('iconMoon');
            const iconSun = document.getElementById('iconSun');
            const themeMeta = document.getElementById('theme-color-meta');
            const langSwitch = document.getElementById('langSwitch');
            const langOpts = document.querySelectorAll('.lang-opt[data-lang]');
            const menuToggle = document.getElementById('menuToggle');
            const mobileDrawer = document.getElementById('mobileDrawer');
            const drawerBackdrop = document.getElementById('drawerBackdrop');
            const drawerClose = document.getElementById('drawerClose');
            const drawerItems = document.querySelectorAll('.drawer-item[data-drawer]');
            const modalCloseBtn = document.getElementById('modalClose');
            const backToTopBtn = document.getElementById('backToTop');
            const chapterRail = document.getElementById('chapterRail');
            const railPage = document.getElementById('railPage');
            const railItems = document.querySelectorAll('.rail-item[data-rail]');

            const I18N = {
                id: {
                    'nav.home': 'Beranda',
                    'nav.about': 'Tentang',
                    'nav.services': 'Layanan',
                    'nav.career': 'Karir',
                    'nav.projects': 'Proyek',
                    'nav.certs': 'Sertifikat',
                    'nav.contact': 'Kontak',
                    'drawer.kicker': 'VOL. 01 · DAFTAR ISI',
                    'drawer.end': 'PENUTUP',
                    'drawer.status': 'SIAP KOLABORASI PROYEK BARU!',
                    'hero.kicker': 'EPISODE 01 — PENGEMBANG WEB',
                    'hero.bubble': 'Meracik web modern yang cepat, bersih, dan berkarakter dengan Laravel & React!',
                    'hero.cta.work': 'LIHAT KARYA',
                    'hero.cta.contact': 'HUBUNGI SAYA',
                    'stat.projects': 'PROYEK PILIHAN',
                    'stat.certs': 'SERTIFIKAT',
                    'stat.freelance': 'MULAI FREELANCE',
                    'stat.study': 'S2 SEDANG DITEMPUH',
                    'ch1.num': 'BAB 1',
                    'ch1.title': 'LEBIH DEKAT DENGAN SAYA',
                    'about.dev.title': 'SANG DEVELOPER',
                    'about.dev.p1': 'Saya Web Developer yang bersemangat membangun antarmuka web yang modern, cepat, dan mudah diakses. Fokus saya bukan hanya fungsionalitas, tetapi juga estetika visual yang memberi pengalaman terbaik bagi pengguna.',
                    'about.dev.p2': 'Berbekal gelar S.Kom di bidang teknik informatika dan kini menempuh S2 (M.Kom), saya terus mengikuti teknologi terbaru dan menerapkannya di setiap proyek.',
                    'about.skills.title': 'JURUS ANDALAN',
                    'about.skills.p': 'Teknologi yang mendukung setiap proyek saya — dari arsitektur backend Laravel hingga antarmuka reaktif React dan Tailwind CSS.',
                    'status.kicker': 'BONUS · STATUS SHEET',
                    'status.title': 'PROFIL KARAKTER',
                    'status.coffee': 'BAHAN BAKAR KOPI',
                    'spec.class.label': 'KELAS',
                    'spec.class.val': 'Full-Stack Craftsman',
                    'spec.base.label': 'MARKAS',
                    'spec.base.val': 'Kab. Banjar, Indonesia',
                    'spec.weapon.label': 'SENJATA UTAMA',
                    'spec.weapon.val': 'Laravel · React · MySQL',
                    'spec.quest.label': 'MISI AKTIF',
                    'spec.quest.val': 'Studi S2 M.Kom & Freelance',
                    'ch2.num': 'BAB 2',
                    'ch2.title': 'APA YANG SAYA LAKUKAN',
                    'srv.1': 'Antarmuka web interaktif dan mulus dengan teknologi modern berperforma tinggi.',
                    'srv.2': 'Tampil sempurna di Mobile, Tablet, dan Desktop.',
                    'srv.3': 'Menghubungkan antarmuka dengan database dan API pihak ketiga.',
                    'srv.4': 'RESTful API yang aman, cepat, dan mudah diintegrasikan.',
                    'srv.5': 'Desain Figma atau Adobe XD menjadi kode bersih yang pixel-perfect.',
                    'srv.6': 'Core Web Vitals dan praktik SEO terbaik agar situs Anda lebih bersinar.',
                    'ch3.num': 'BAB 3',
                    'ch3.title': 'PERJALANAN KARIR',
                    'career.1.title': 'S1 Teknik Informatika',
                    'career.1.desc': 'Lulus dengan gelar S.Kom, fokus pada rekayasa perangkat lunak dan sistem informasi.',
                    'career.2.title': 'Pengadministrasian Umum',
                    'career.2.desc': 'Administrasi umum, pengelolaan data, dan dukungan operasional instansi.',
                    'career.3.badge': '2022 – SEKARANG',
                    'career.3.desc': 'Mengembangkan aplikasi web modern dengan Laravel dan ekosistem JS.',
                    'career.4.title': 'S2 Magister Komputer',
                    'career.4.org': 'Gelar M.Kom (sedang ditempuh)',
                    'career.4.desc': 'Melanjutkan studi magister untuk memperdalam keahlian di bidang ilmu komputer.',
                    'ch4.num': 'BAB 4',
                    'ch4.title': 'PROYEK PILIHAN',
                    'filter.all': 'SEMUA (6)',
                    'filter.done': 'SELESAI (4)',
                    'proj.status.active': 'BERJALAN · GOVTECH',
                    'proj.status.done.web': 'SELESAI · WEB APP',
                    'proj.status.done.gov': 'SELESAI · GOVTECH',
                    'proj.soon': 'Segera Hadir',
                    'proj.done': 'Selesai',
                    'proj.hint.full': 'Klik panel untuk pratinjau',
                    'proj.hint.short': 'Pratinjau',
                    'proj.repo': 'Lihat Repo ▶',
                    'proj.1.desc': 'Sistem Informasi Layanan Usulan Keanggotaan KORPRI. Portal terpadu untuk mendigitalkan layanan, administrasi, dan kesejahteraan anggota.',
                    'proj.2.desc': 'Sistem Informasi Duta KORPRI: pendaftaran, penilaian, hingga penetapan juara.',
                    'proj.3.desc': 'Manajemen arus kas pribadi: catat pemasukan, pengeluaran, dan pantau kesehatan finansial real-time.',
                    'proj.4.desc': 'Asisten perjalanan AI untuk menjelajahi Indonesia: Itinerary Studio interaktif, ekspor PDF, cuaca real-time.',
                    'proj.5.desc': 'Rekapitulasi pemesanan Mutz ASN per SKPD: stok & retur, cetak kwitansi, ekspor laporan.',
                    'proj.6.desc': 'Sistem Persuratan, Disposisi Berjenjang & Arsip Barcode 1D+QR untuk DP KORPRI Kab. Banjar.',
                    'ch5.num': 'BAB 5',
                    'ch5.title': 'SERTIFIKASI',
                    'cert.1.date': '24 JULI 2026',
                    'cert.1.desc': 'PT Revolusi Cita Edukasi (RevoU). Sertifikat kehadiran kursus online 1 minggu.',
                    'cert.2.desc': 'Hacktiv8 Indonesia. Menyelesaikan program Maju Bareng AI beserta proyek akhirnya.',
                    'cert.detail': 'Lihat Detail ▶',
                    'contact.title': 'BERSAMBUNG...?',
                    'contact.sub': 'Tersedia untuk proyek baru. Mari tulis bab berikutnya bersama!',
                    'contact.copy': 'Salin alamat email: anggawiranatafti@gmail.com',
                    'omake.kicker': 'CATATAN MANGAKA · OMAKE',
                    'omake.text': 'Terima kasih sudah membaca sampai halaman terakhir! Portofolio ini diracik sendiri tanpa framework berat supaya terasa ringan seperti membalik halaman komik. Butuh bantuan bangun aplikasi Laravel, React, atau sistem instansi? Kirim pesan saja — kopi sudah siap!',
                    'omake.sign': '— ANGGA WIRANATA · ANGGA.LAB VOL. 01',
                    'footer.meta': 'Kab. Banjar, Indonesia · Web Craftsman & Full-Stack Dev',
                    'footer.craft': 'Diracik dengan tinta, kopi & kode — Edisi Manga',
                    'footer.text': '© 2026 ANGGA WIRANATA, S.KOM. — TAMAT (SEMENTARA)',
                    'modal.close': 'TUTUP [ESC]'
                },
                en: {
                    'nav.home': 'Home',
                    'nav.about': 'About',
                    'nav.services': 'Services',
                    'nav.career': 'Career',
                    'nav.projects': 'Projects',
                    'nav.certs': 'Certificates',
                    'nav.contact': 'Contact',
                    'drawer.kicker': 'VOL. 01 · CONTENTS',
                    'drawer.end': 'OUTRO',
                    'drawer.status': 'OPEN FOR NEW PROJECTS!',
                    'hero.kicker': 'EPISODE 01 — WEB DEVELOPER',
                    'hero.bubble': 'Crafting fast, clean, and distinctive modern web apps with Laravel & React!',
                    'hero.cta.work': 'VIEW WORK',
                    'hero.cta.contact': 'CONTACT ME',
                    'stat.projects': 'FEATURED PROJECTS',
                    'stat.certs': 'CERTIFICATES',
                    'stat.freelance': 'FREELANCING SINCE',
                    'stat.study': 'MASTER\'S IN PROGRESS',
                    'ch1.num': 'CH. 01',
                    'ch1.title': 'GET TO KNOW ME',
                    'about.dev.title': 'THE DEVELOPER',
                    'about.dev.p1': 'I am a passionate Web Developer dedicated to building modern, fast, and accessible web interfaces. My focus goes beyond functionality — blending clean engineering with visual craft for the best user experience.',
                    'about.dev.p2': 'Holding a Bachelor\'s degree in Computer Science (S.Kom) and currently pursuing a Master\'s degree (M.Kom), I continuously embrace modern technologies and apply them across every project.',
                    'about.skills.title': 'SIGNATURE MOVES',
                    'about.skills.p': 'Core technologies powering my projects — from robust Laravel backend architecture to reactive React and Tailwind CSS interfaces.',
                    'status.kicker': 'OMAKE · STATUS SHEET',
                    'status.title': 'CHARACTER STATUS',
                    'status.coffee': 'COFFEE FUEL',
                    'spec.class.label': 'CLASS',
                    'spec.class.val': 'Full-Stack Craftsman',
                    'spec.base.label': 'HOME BASE',
                    'spec.base.val': 'Banjar Regency, Indonesia',
                    'spec.weapon.label': 'MAIN WEAPON',
                    'spec.weapon.val': 'Laravel · React · MySQL',
                    'spec.quest.label': 'ACTIVE QUEST',
                    'spec.quest.val': 'M.Kom Master\'s & Freelance',
                    'ch2.num': 'CH. 02',
                    'ch2.title': 'WHAT I DO',
                    'srv.1': 'Smooth, interactive web interfaces powered by modern high-performance technologies.',
                    'srv.2': 'Pixel-sharp layouts across Mobile, Tablet, and Desktop screens.',
                    'srv.3': 'Connecting frontends seamlessly with databases and third-party APIs.',
                    'srv.4': 'Secure, fast, and developer-friendly RESTful APIs built for integration.',
                    'srv.5': 'Turning Figma or Adobe XD designs into clean, pixel-perfect code.',
                    'srv.6': 'Core Web Vitals and SEO best practices so your website stands out.',
                    'ch3.num': 'CH. 03',
                    'ch3.title': 'CAREER JOURNEY',
                    'career.1.title': 'B.Sc. in Computer Science',
                    'career.1.desc': 'Graduated with an S.Kom degree, focusing on software engineering and information systems.',
                    'career.2.title': 'General Administration',
                    'career.2.desc': 'General administration, data management, and institutional operational support.',
                    'career.3.badge': '2022 – PRESENT',
                    'career.3.desc': 'Developing modern web applications with Laravel and the JavaScript ecosystem.',
                    'career.4.title': 'M.Sc. in Computer Science',
                    'career.4.org': 'M.Kom Degree (In Progress)',
                    'career.4.desc': 'Pursuing a Master\'s degree to deepen expertise in computer science.',
                    'ch4.num': 'CH. 04',
                    'ch4.title': 'FEATURED PROJECTS',
                    'filter.all': 'ALL (6)',
                    'filter.done': 'COMPLETED (4)',
                    'proj.status.active': 'ONGOING · GOVTECH',
                    'proj.status.done.web': 'COMPLETED · WEB APP',
                    'proj.status.done.gov': 'COMPLETED · GOVTECH',
                    'proj.soon': 'Coming Soon',
                    'proj.done': 'Completed',
                    'proj.hint.full': 'Click panel to preview',
                    'proj.hint.short': 'Preview',
                    'proj.repo': 'View Repo ▶',
                    'proj.1.desc': 'KORPRI Membership Proposal Information System. An integrated portal to digitize member services, administration, and welfare.',
                    'proj.2.desc': 'KORPRI Ambassador Information System: registration, judging, and winner selection.',
                    'proj.3.desc': 'Personal cash flow tracker: record income, expenses, and monitor financial health in real time.',
                    'proj.4.desc': 'AI travel companion for exploring Indonesia: interactive Itinerary Studio, PDF export, real-time weather.',
                    'proj.5.desc': 'ASN Mutz uniform ordering recap per department: stock & returns, receipt printing, report export.',
                    'proj.6.desc': 'Electronic Letter, Tiered Disposition & 1D+QR Barcode Archive System for DP KORPRI Banjar Regency.',
                    'ch5.num': 'CH. 05',
                    'ch5.title': 'CERTIFICATIONS',
                    'cert.1.date': '24 JULY 2026',
                    'cert.1.desc': 'PT Revolusi Cita Edukasi (RevoU). Certificate of Attendance for the 1-week online course.',
                    'cert.2.desc': 'Hacktiv8 Indonesia. Completed the Maju Bareng AI program along with its capstone project.',
                    'cert.detail': 'View Details ▶',
                    'contact.title': 'TO BE CONTINUED...?',
                    'contact.sub': 'Available for new projects. Let\'s write the next chapter together!',
                    'contact.copy': 'Copy email address: anggawiranatafti@gmail.com',
                    'omake.kicker': 'AUTHOR\'S NOTE · OMAKE',
                    'omake.text': 'Thanks for reading all the way to the final page! This portfolio was hand-crafted without heavy frameworks so it feels as snappy as flipping through manga pages. Need help building a Laravel, React, or institutional web app? Drop me a message — coffee\'s already brewed!',
                    'omake.sign': '— ANGGA WIRANATA · ANGGA.LAB VOL. 01',
                    'footer.meta': 'Banjar Regency, Indonesia · Web Craftsman & Full-Stack Dev',
                    'footer.craft': 'Crafted with ink, coffee & code — Manga Edition',
                    'footer.text': '© 2026 ANGGA WIRANATA, S.KOM. — THE END (FOR NOW)',
                    'modal.close': 'CLOSE [ESC]'
                }
            };

            const UI_TEXT = {
                id: {
                    docTitle: 'ANGGA WIRANATA | Web Craftsman — Edisi Manga',
                    themeLight: 'TERANG',
                    themeDark: 'GELAP',
                    themeAria: 'Ganti tema terang atau gelap',
                    langAria: 'Pilih bahasa',
                    menuAria: 'Buka menu navigasi',
                    drawerCloseAria: 'Tutup menu navigasi',
                    drawerAria: 'Daftar isi menu mobile',
                    modalCloseAria: 'Tutup pratinjau',
                    backToTopAria: 'Kembali ke atas',
                    railAria: 'Daftar bab manga',
                    bgmPlayAria: 'Putar musik BGM',
                    bgmPauseAria: 'Jeda musik BGM',
                    bgmPlayTitle: 'BGM: Klik untuk Putar',
                    bgmPauseTitle: 'BGM: Sedang Diputar (Klik untuk Jeda)',
                    footerNavAria: 'Navigasi cepat footer',
                    pagePrefix: 'HAL.',
                    railTitles: {
                        top: 'Episode 01 — Beranda',
                        about: 'Bab 1 — Tentang',
                        services: 'Bab 2 — Layanan',
                        experience: 'Bab 3 — Karir',
                        projects: 'Bab 4 — Proyek',
                        certs: 'Bab 5 — Sertifikasi',
                        contact: 'Penutup — Kontak'
                    },
                    previewAlt: 'Pratinjau',
                    openFallback: 'BUKA ▶',
                    modalRole: 'PERAN',
                    modalImpact: 'CAKUPAN & DAMPAK',
                    modalFeatures: 'FITUR & SOLUSI UTAMA',
                    modalInternalDone: 'Sistem Internal Instansi · Selesai',
                    modalInternalActive: 'Sistem Internal · Dalam Pengembangan',
                    copiedPrefix: 'Email disalin: ',
                    sfxCopied: 'コピー!'
                },
                en: {
                    docTitle: 'ANGGA WIRANATA | Web Craftsman — Manga Edition',
                    themeLight: 'LIGHT',
                    themeDark: 'DARK',
                    themeAria: 'Toggle light or dark theme',
                    langAria: 'Select language',
                    menuAria: 'Open navigation menu',
                    drawerCloseAria: 'Close navigation menu',
                    drawerAria: 'Mobile navigation menu',
                    modalCloseAria: 'Close preview',
                    backToTopAria: 'Back to top',
                    railAria: 'Manga chapter index',
                    bgmPlayAria: 'Play BGM music',
                    bgmPauseAria: 'Pause BGM music',
                    bgmPlayTitle: 'BGM: Click to Play',
                    bgmPauseTitle: 'BGM: Playing (Click to Pause)',
                    footerNavAria: 'Footer quick links',
                    pagePrefix: 'P.',
                    railTitles: {
                        top: 'Episode 01 — Home',
                        about: 'Ch. 01 — About',
                        services: 'Ch. 02 — Services',
                        experience: 'Ch. 03 — Career',
                        projects: 'Ch. 04 — Projects',
                        certs: 'Ch. 05 — Certificates',
                        contact: 'Outro — Contact'
                    },
                    previewAlt: 'Preview',
                    openFallback: 'OPEN ▶',
                    modalRole: 'ROLE',
                    modalImpact: 'SCOPE & IMPACT',
                    modalFeatures: 'KEY FEATURES & SOLUTIONS',
                    modalInternalDone: 'Internal GovTech System · Completed',
                    modalInternalActive: 'Internal System · In Development',
                    copiedPrefix: 'Email copied: ',
                    sfxCopied: 'COPIED!'
                }
            };

            const bgmToggle = document.getElementById('bgmToggle');
            const bgmAudio = document.getElementById('bgmAudio');
            const footerNav = document.getElementById('footerNav');

            let currentLang = html.getAttribute('data-lang') === 'en' ? 'en' : 'id';
            const CHAPTER_IDS = ['top', 'about', 'services', 'experience', 'projects', 'certs', 'contact'];
            let activePageNum = 1;

            const syncRailPage = () => {
                if (!railPage) return;
                const ui = UI_TEXT[currentLang] || UI_TEXT.id;
                railPage.textContent = ui.pagePrefix + ' ' + activePageNum + '/' + CHAPTER_IDS.length;
            };

            const syncThemeUI = (theme) => {
                const isDark = theme === 'dark';
                const ui = UI_TEXT[currentLang] || UI_TEXT.id;
                html.setAttribute('data-theme', theme);
                if (themeMeta) themeMeta.setAttribute('content', isDark ? '#121212' : '#f6f1e4');
                if (iconMoon) iconMoon.style.display = isDark ? 'none' : 'block';
                if (iconSun) iconSun.style.display = isDark ? 'block' : 'none';
                if (themeLabel) themeLabel.textContent = isDark ? ui.themeLight : ui.themeDark;
            };

            const applyLang = (lang) => {
                currentLang = lang === 'en' ? 'en' : 'id';
                const dict = I18N[currentLang];
                const ui = UI_TEXT[currentLang];
                html.lang = currentLang;
                html.setAttribute('data-lang', currentLang);
                document.title = ui.docTitle;

                document.querySelectorAll('[data-i18n]').forEach((el) => {
                    const key = el.getAttribute('data-i18n');
                    if (key && Object.prototype.hasOwnProperty.call(dict, key)) {
                        el.textContent = dict[key];
                    }
                });

                langOpts.forEach((btn) => {
                    const active = btn.getAttribute('data-lang') === currentLang;
                    btn.classList.toggle('active', active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                railItems.forEach((item) => {
                    const id = item.getAttribute('data-rail');
                    if (id && ui.railTitles[id]) {
                        item.setAttribute('title', ui.railTitles[id]);
                        item.setAttribute('aria-label', ui.railTitles[id]);
                    }
                });

                if (langSwitch) langSwitch.setAttribute('aria-label', ui.langAria);
                if (themeToggle) themeToggle.setAttribute('aria-label', ui.themeAria);
                if (menuToggle) menuToggle.setAttribute('aria-label', ui.menuAria);
                if (drawerClose) drawerClose.setAttribute('aria-label', ui.drawerCloseAria);
                if (mobileDrawer) mobileDrawer.setAttribute('aria-label', ui.drawerAria);
                if (modalCloseBtn) modalCloseBtn.setAttribute('aria-label', ui.modalCloseAria);
                if (backToTopBtn) backToTopBtn.setAttribute('aria-label', ui.backToTopAria);
                if (chapterRail) chapterRail.setAttribute('aria-label', ui.railAria);
                if (footerNav) footerNav.setAttribute('aria-label', ui.footerNavAria);

                syncRailPage();
                syncThemeUI(html.getAttribute('data-theme') || 'light');
                syncBgmUI();
            };

            // Manga BGM Local Audio (Instant Play on Cover Enter + Fade-In & 1-Click Toggle)
            const BGM_TARGET_VOL = 0.6;
            let bgmFadeRaf = null;
            let bgmUserPaused = Boolean(window.__mangaBgmUserMuted);
            let bgmUnlockArmed = false;

            const syncBgmUI = () => {
                if (!bgmToggle || !bgmAudio) return;
                const ui = UI_TEXT[currentLang] || UI_TEXT.id;
                const playing = !bgmAudio.paused && !bgmAudio.ended;
                bgmToggle.classList.toggle('is-playing', playing);
                if (playing) bgmToggle.classList.remove('is-awaiting');
                bgmToggle.setAttribute('aria-pressed', playing ? 'true' : 'false');
                bgmToggle.setAttribute('aria-label', playing ? ui.bgmPauseAria : ui.bgmPlayAria);
                bgmToggle.setAttribute('title', playing ? ui.bgmPauseTitle : ui.bgmPlayTitle);
            };

            const fadeBgmIn = (durationMs) => {
                if (!bgmAudio) return;
                if (bgmFadeRaf) cancelAnimationFrame(bgmFadeRaf);
                bgmAudio.volume = 0;
                const start = performance.now();
                const step = (now) => {
                    if (bgmAudio.paused) return;
                    const t = Math.min(1, (now - start) / durationMs);
                    bgmAudio.volume = +(t * BGM_TARGET_VOL).toFixed(3);
                    if (t < 1) {
                        bgmFadeRaf = requestAnimationFrame(step);
                    } else {
                        bgmFadeRaf = null;
                    }
                };
                bgmFadeRaf = requestAnimationFrame(step);
            };

            const disarmBgmUnlock = () => {
                if (!bgmUnlockArmed) return;
                bgmUnlockArmed = false;
                window.removeEventListener('pointerdown', onFirstGesture, true);
                window.removeEventListener('click', onFirstGesture, true);
                window.removeEventListener('keydown', onFirstGesture, true);
                if (bgmToggle) bgmToggle.classList.remove('is-awaiting');
            };

            const playBgm = (fadeMs) => {
                if (!bgmAudio) return Promise.resolve(false);
                bgmAudio.volume = 0;
                const p = bgmAudio.play();
                if (p && typeof p.then === 'function') {
                    return p.then(() => {
                        disarmBgmUnlock();
                        fadeBgmIn(fadeMs || 650);
                        syncBgmUI();
                        return true;
                    }).catch(() => {
                        syncBgmUI();
                        return false;
                    });
                }
                disarmBgmUnlock();
                fadeBgmIn(fadeMs || 650);
                syncBgmUI();
                return Promise.resolve(true);
            };

            const pauseBgm = () => {
                if (!bgmAudio) return;
                bgmUserPaused = true;
                disarmBgmUnlock();
                if (bgmFadeRaf) {
                    cancelAnimationFrame(bgmFadeRaf);
                    bgmFadeRaf = null;
                }
                bgmAudio.pause();
                syncBgmUI();
            };

            function onFirstGesture(e) {
                if (bgmUserPaused || !bgmAudio || !bgmAudio.paused) {
                    disarmBgmUnlock();
                    return;
                }
                if (e && e.target && e.target.closest && e.target.closest('#bgmToggle')) {
                    disarmBgmUnlock();
                    return;
                }
                playBgm(500).then((ok) => {
                    if (ok) disarmBgmUnlock();
                });
            }

            const armBgmUnlock = () => {
                if (bgmUnlockArmed || bgmUserPaused) return;
                bgmUnlockArmed = true;
                if (bgmToggle) bgmToggle.classList.add('is-awaiting');
                window.addEventListener('pointerdown', onFirstGesture, { capture: true, passive: true });
                window.addEventListener('click', onFirstGesture, { capture: true, passive: true });
                window.addEventListener('keydown', onFirstGesture, { capture: true, passive: true });
            };

            const startBgmAuto = () => {
                if (window.__mangaBgmUserMuted) {
                    bgmUserPaused = true;
                    return;
                }
                if (!bgmAudio || bgmUserPaused || !bgmAudio.paused) return;
                playBgm(300).then((ok) => {
                    if (!ok && !bgmUserPaused) armBgmUnlock();
                });
            };

            window.__mangaStartBgm = startBgmAuto;

            if (bgmAudio) {
                bgmAudio.addEventListener('play', syncBgmUI);
                bgmAudio.addEventListener('pause', syncBgmUI);
                bgmAudio.addEventListener('ended', syncBgmUI);
            }

            if (bgmToggle && bgmAudio) {
                bgmToggle.addEventListener('click', () => {
                    if (bgmAudio.paused) {
                        bgmUserPaused = false;
                        playBgm(400);
                    } else {
                        pauseBgm();
                    }
                });
            }

            applyLang(currentLang);
            if (window.__mangaLoaderDone) startBgmAuto();

            // Interactive Click SFX Burst (GPU-Only, Respects Reduced Motion)
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const defaultSfxPool = ['ドン!', 'カチッ!', 'ババン!'];
            let sfxIdx = 0;

            const spawnSfx = (e, label) => {
                if (prefersReducedMotion) return;
                let x = e && typeof e.clientX === 'number' ? e.clientX : 0;
                let y = e && typeof e.clientY === 'number' ? e.clientY : 0;
                if (x === 0 && y === 0 && e && e.currentTarget && e.currentTarget.getBoundingClientRect) {
                    const rect = e.currentTarget.getBoundingClientRect();
                    x = rect.left + rect.width / 2;
                    y = rect.top + rect.height / 2;
                }
                const burst = document.createElement('span');
                burst.className = 'sfx-burst';
                burst.setAttribute('aria-hidden', 'true');
                burst.textContent = label || defaultSfxPool[sfxIdx++ % defaultSfxPool.length];
                burst.style.left = x + 'px';
                burst.style.top = y + 'px';
                document.body.appendChild(burst);
                const cleanup = () => { if (burst.parentNode) burst.parentNode.removeChild(burst); };
                burst.addEventListener('animationend', cleanup, { once: true });
                setTimeout(cleanup, 520);
            };

            document.addEventListener('click', (e) => {
                if (prefersReducedMotion) return;
                const ui = UI_TEXT[currentLang] || UI_TEXT.id;
                if (e.target.closest('#copyEmailBtn')) {
                    spawnSfx(e, ui.sfxCopied);
                } else if (e.target.closest('#themeToggle')) {
                    spawnSfx(e, 'ピカッ!');
                } else if (e.target.closest('#bgmToggle')) {
                    spawnSfx(e, '♪ ジャン!');
                } else if (e.target.closest('.lang-opt')) {
                    spawnSfx(e, 'ポン!');
                } else if (e.target.closest('.filter-btn, #menuToggle, #drawerClose')) {
                    spawnSfx(e, 'シュッ!');
                } else if (e.target.closest('.btn, .project-action, .project-card, .rail-item, .drawer-item, .footer-nav a')) {
                    spawnSfx(e);
                }
            });

            langOpts.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nextLang = btn.getAttribute('data-lang');
                    if (nextLang && nextLang !== currentLang) {
                        applyLang(nextLang);
                        try { localStorage.setItem('manga_lang', nextLang); } catch (e) {}
                    }
                });
            });

            if (themeToggle) {
                themeToggle.addEventListener('click', () => {
                    const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                    syncThemeUI(next);
                    try { localStorage.setItem('manga_theme', next); } catch (e) {}
                });
            }

            // Mobile Manga Table-of-Contents Slide-In Drawer
            const modal = document.getElementById('readerModal');
            const setDrawerOpen = (open) => {
                if (!mobileDrawer || !menuToggle) return;
                mobileDrawer.classList.toggle('open', open);
                mobileDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
                if (drawerBackdrop) drawerBackdrop.classList.toggle('open', open);
                menuToggle.classList.toggle('is-open', open);
                menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) {
                    document.body.style.overflow = 'hidden';
                } else if (!modal || !modal.classList.contains('open')) {
                    document.body.style.overflow = '';
                }
            };

            if (menuToggle && mobileDrawer) {
                menuToggle.addEventListener('click', () => {
                    setDrawerOpen(!mobileDrawer.classList.contains('open'));
                });
                if (drawerClose) drawerClose.addEventListener('click', () => setDrawerOpen(false));
                if (drawerBackdrop) drawerBackdrop.addEventListener('click', () => setDrawerOpen(false));
                mobileDrawer.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', () => setDrawerOpen(false));
                });
                window.addEventListener('resize', () => {
                    if (window.innerWidth > 820 && mobileDrawer.classList.contains('open')) {
                        setDrawerOpen(false);
                    }
                }, { passive: true });
            }

            // Active Section Indicator & Manga Chapter Tracker (Zero Scroll-Listener Overhead)
            const navLinks = document.querySelectorAll('.nav-link[data-section]');
            if ('IntersectionObserver' in window) {
                const setActive = (id) => {
                    const navKey = (id === 'services' || id === 'experience') ? 'about' : id;
                    navLinks.forEach((a) => {
                        a.classList.toggle('active', a.getAttribute('data-section') === navKey);
                    });
                    railItems.forEach((item) => {
                        item.classList.toggle('active', item.getAttribute('data-rail') === id);
                    });
                    drawerItems.forEach((item) => {
                        item.classList.toggle('active', item.getAttribute('data-drawer') === id);
                    });
                    const idx = CHAPTER_IDS.indexOf(id);
                    if (idx !== -1) {
                        activePageNum = idx + 1;
                        syncRailPage();
                    }
                };
                const sections = CHAPTER_IDS
                    .map((id) => ({ id, el: document.getElementById(id) }))
                    .filter((s) => s.el);

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) setActive(entry.target.id);
                    });
                }, { rootMargin: '-28% 0px -56% 0px', threshold: 0 });

                sections.forEach((s) => observer.observe(s.el));
            }

            // Manga Scroll Animations (1-4: Panel Snap-In, Chapter Ink Slash, Status Power-Up & Stamp Slam)
            if ('IntersectionObserver' in window && !prefersReducedMotion) {
                const armReveal = (el, hiddenCls, playCls, delayMs) => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight * 0.94) return;
                    if (delayMs) el.style.setProperty('--sr-delay', delayMs + 'ms');
                    el.classList.add(hiddenCls);
                    el.setAttribute('data-sr-play', playCls);
                    el.setAttribute('data-sr-hidden', hiddenCls);
                    revealObserver.observe(el);
                };

                const revealObserver = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const hiddenCls = el.getAttribute('data-sr-hidden');
                        const playCls = el.getAttribute('data-sr-play');
                        if (hiddenCls) el.classList.remove(hiddenCls);
                        if (playCls) el.classList.add(playCls);
                        obs.unobserve(el);
                    });
                }, { threshold: 0.04, rootMargin: '0px 0px -12px 0px' });

                document.querySelectorAll('.chapter').forEach((ch) => {
                    armReveal(ch, 'sr-ch-hidden', 'sr-ch-play', 0);
                });

                const revealGroups = [
                    { sel: '.stat-box', step: 55, mod: 4 },
                    { sel: '.about-card', step: 75, mod: 2 },
                    { sel: '.status-sheet', step: 0, mod: 1 },
                    { sel: '.service-card', step: 55, mod: 3 },
                    { sel: '.career-strip', step: 0, mod: 1 },
                    { sel: '.project-filters', step: 0, mod: 1 },
                    { sel: '.project-card', step: 65, mod: 3 },
                    { sel: '.cert-card', step: 80, mod: 2 },
                    { sel: '.contact-panel, .omake-note', step: 90, mod: 2 },
                    { sel: '.footer-main, .footer-bottom', step: 70, mod: 2 }
                ];

                revealGroups.forEach((grp) => {
                    document.querySelectorAll(grp.sel).forEach((el, idx) => {
                        const delay = grp.step ? (idx % grp.mod) * grp.step : 0;
                        armReveal(el, 'sr-hidden', 'sr-play', delay);
                    });
                });
            }

            // Project Category Filter
            const filterBtns = document.querySelectorAll('.filter-btn');
            const projectsGrid = document.getElementById('projectsGrid');
            const projectCards = document.querySelectorAll('.project-card');

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');
                    const filter = btn.getAttribute('data-filter');
                    if (projectsGrid) projectsGrid.classList.toggle('is-filtered', filter !== 'all');
                    projectCards.forEach((card) => {
                        const tags = card.getAttribute('data-filter-tags') || '';
                        const visible = filter === 'all' || tags.includes(filter);
                        card.style.display = visible ? 'flex' : 'none';
                        if (visible && card.classList.contains('sr-hidden')) {
                            card.classList.remove('sr-hidden');
                            card.classList.add('sr-play');
                        }
                    });
                });
            });

            // Full-Page Manga Reader Modal (Projects & Certificates + Case-Study Highlights)
            const modalClose = modalCloseBtn;
            const modalStamp = document.getElementById('modalStamp');
            const modalImg = document.getElementById('modalImg');
            const modalTitle = document.getElementById('modalTitle');
            const modalDesc = document.getElementById('modalDesc');
            const modalCase = document.getElementById('modalCase');
            const modalRoleLabel = document.getElementById('modalRoleLabel');
            const modalRole = document.getElementById('modalRole');
            const modalImpactLabel = document.getElementById('modalImpactLabel');
            const modalImpact = document.getElementById('modalImpact');
            const modalFeaturesLabel = document.getElementById('modalFeaturesLabel');
            const modalPoints = document.getElementById('modalPoints');
            const modalTags = document.getElementById('modalTags');
            const modalLink = document.getElementById('modalLink');
            const modalSoon = document.getElementById('modalSoon');

            const getAttr = (el, base) => {
                if (currentLang === 'en') {
                    const enVal = el.getAttribute(base + '-en');
                    if (enVal !== null) return enVal;
                }
                return el.getAttribute(base);
            };

            const closeModal = () => {
                if (!modal || !modal.classList.contains('open')) return;
                modal.classList.remove('open');
                document.body.style.overflow = '';
            };

            const openModal = (data) => {
                if (!modal) return;
                const ui = UI_TEXT[currentLang] || UI_TEXT.id;
                modalStamp.textContent = data.status || '';
                modalStamp.className = 'stamp ' + (data.statusType === 'active' ? 'is-active' : 'is-done');
                modalImg.src = data.img || '';
                modalImg.alt = data.title || ui.previewAlt;
                modalTitle.textContent = data.title || '';
                modalDesc.textContent = data.desc || '';

                if (modalCase) {
                    const hasCase = Boolean((data.role && data.role.trim()) || (data.impact && data.impact.trim()) || (data.points && data.points.trim()));
                    if (hasCase) {
                        if (modalRoleLabel) modalRoleLabel.textContent = ui.modalRole;
                        if (modalRole) modalRole.textContent = data.role || '';
                        if (modalImpactLabel) modalImpactLabel.textContent = ui.modalImpact;
                        if (modalImpact) modalImpact.textContent = data.impact || '';
                        if (modalFeaturesLabel) modalFeaturesLabel.textContent = ui.modalFeatures;
                        if (modalPoints) {
                            modalPoints.textContent = '';
                            const fragPts = document.createDocumentFragment();
                            (data.points || '').split('|').forEach((pt) => {
                                const cleanPt = pt.trim();
                                if (!cleanPt) return;
                                const li = document.createElement('li');
                                li.textContent = cleanPt;
                                fragPts.appendChild(li);
                            });
                            modalPoints.appendChild(fragPts);
                        }
                        modalCase.style.display = 'flex';
                    } else {
                        modalCase.style.display = 'none';
                    }
                }

                modalTags.textContent = '';
                if (data.tags && data.tags.trim()) {
                    const frag = document.createDocumentFragment();
                    data.tags.split(',').forEach((t) => {
                        const clean = t.trim();
                        if (!clean) return;
                        const span = document.createElement('span');
                        span.className = 'tag';
                        span.textContent = clean;
                        frag.appendChild(span);
                    });
                    modalTags.appendChild(frag);
                    modalTags.style.display = 'flex';
                } else {
                    modalTags.style.display = 'none';
                }

                if (data.link) {
                    modalLink.href = data.link;
                    modalLink.textContent = data.linkLabel || ui.openFallback;
                    modalLink.style.display = 'inline-flex';
                    modalSoon.style.display = 'none';
                } else {
                    modalLink.style.display = 'none';
                    modalSoon.textContent = data.statusType === 'done'
                        ? ui.modalInternalDone
                        : ui.modalInternalActive;
                    modalSoon.style.display = 'inline-block';
                }

                modal.classList.add('open');
                const modalPanelEl = modal.querySelector('.modal-panel');
                if (modalPanelEl) modalPanelEl.scrollTop = 0;
                document.body.style.overflow = 'hidden';
            };

            projectCards.forEach((card) => {
                card.addEventListener('click', (e) => {
                    if (e.target.closest('a[href]')) return;
                    openModal({
                        title: card.getAttribute('data-title'),
                        status: getAttr(card, 'data-status'),
                        statusType: card.getAttribute('data-status-type'),
                        img: card.getAttribute('data-img'),
                        desc: getAttr(card, 'data-desc'),
                        role: getAttr(card, 'data-role'),
                        impact: getAttr(card, 'data-impact'),
                        points: getAttr(card, 'data-points'),
                        tags: card.getAttribute('data-tags'),
                        link: card.getAttribute('data-link'),
                        linkLabel: getAttr(card, 'data-link-label')
                    });
                });
            });

            document.querySelectorAll('.cert-preview-trigger').forEach((trigger) => {
                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    openModal({
                        title: trigger.getAttribute('data-title'),
                        status: getAttr(trigger, 'data-status'),
                        statusType: 'done',
                        img: trigger.getAttribute('data-img'),
                        desc: getAttr(trigger, 'data-desc'),
                        tags: '',
                        link: trigger.getAttribute('data-link'),
                        linkLabel: getAttr(trigger, 'data-link-label')
                    });
                });
            });

            if (modalClose) modalClose.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
            }
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeModal();
                    if (mobileDrawer && mobileDrawer.classList.contains('open')) setDrawerOpen(false);
                }
            });

            // 1-Click Copy Email + Toast
            const toast = document.getElementById('toast');
            let toastTimer = null;
            const showToast = (msg) => {
                if (!toast) return;
                toast.textContent = msg;
                toast.classList.add('show');
                if (toastTimer) clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.remove('show'), 2400);
            };

            const copyBtn = document.getElementById('copyEmailBtn');
            if (copyBtn) {
                copyBtn.addEventListener('click', () => {
                    const email = 'anggawiranatafti@gmail.com';
                    const ui = UI_TEXT[currentLang] || UI_TEXT.id;
                    const done = () => showToast(ui.copiedPrefix + email);
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(email).then(done).catch(() => {
                            const ta = document.createElement('textarea');
                            ta.value = email;
                            ta.style.position = 'fixed';
                            ta.style.opacity = '0';
                            document.body.appendChild(ta);
                            ta.select();
                            try { document.execCommand('copy'); done(); } catch (err) {}
                            document.body.removeChild(ta);
                        });
                    } else {
                        const ta = document.createElement('textarea');
                        ta.value = email;
                        ta.style.position = 'fixed';
                        ta.style.opacity = '0';
                        document.body.appendChild(ta);
                        ta.select();
                        try { document.execCommand('copy'); done(); } catch (err) {}
                        document.body.removeChild(ta);
                    }
                });
            }

            // Back-to-Top Progress Ring (rAF-Coalesced, Cached Height, Zero Layout Thrash)
            const backToTop = backToTopBtn;
            if (backToTop) {
                const circle = backToTop.querySelector('.progress-ring__circle');
                const radius = (circle && circle.r && circle.r.baseVal.value) ? circle.r.baseVal.value : 21.5;
                const circumference = 2 * Math.PI * radius;

                if (circle) {
                    const dash = circumference.toFixed(3);
                    circle.style.strokeDasharray = dash + ' ' + dash;
                    circle.style.strokeDashoffset = dash;
                }

                let visible = false;
                let complete = false;
                let maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
                let lastOffset = circumference;
                let rafPending = false;

                const recalc = () => {
                    maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
                };

                const update = () => {
                    rafPending = false;
                    const y = window.scrollY || document.documentElement.scrollTop || 0;
                    const shouldShow = y > 160;
                    if (shouldShow !== visible) {
                        visible = shouldShow;
                        backToTop.classList.toggle('visible', visible);
                    }
                    const progress = Math.min(1, Math.max(0, y / maxScroll));
                    const isComplete = progress >= 0.985;
                    if (isComplete !== complete) {
                        complete = isComplete;
                        backToTop.classList.toggle('is-complete', complete);
                    }
                    if (circle && (visible || lastOffset !== circumference)) {
                        const offset = circumference * (1 - progress);
                        if (Math.abs(offset - lastOffset) > 0.05 || progress === 0 || progress === 1) {
                            lastOffset = offset;
                            circle.style.strokeDashoffset = offset.toFixed(2);
                            circle.style.opacity = progress > 0.005 ? '1' : '0';
                        }
                    }
                };

                const onScroll = () => {
                    if (!rafPending) {
                        rafPending = true;
                        requestAnimationFrame(update);
                    }
                };

                window.addEventListener('scroll', onScroll, { passive: true });
                window.addEventListener('resize', () => { recalc(); onScroll(); }, { passive: true });
                window.addEventListener('load', () => { recalc(); update(); }, { once: true });

                if ('ResizeObserver' in window) {
                    new ResizeObserver(() => { recalc(); onScroll(); }).observe(document.body);
                }

                update();

                backToTop.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        });
    </script>
</body>
</html>
