<?php
// AU Electronics - Flagship Storefront & Management Dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AU Electronics — Beyond the Best | Kigali, Rwanda</title>
    <meta name="description" content="AU Electronics is Kigali's premier technology showroom for smartphones, laptops, studio audio, gaming consoles and accessories. Flagship store on KN 48 Street, Kigali, Rwanda.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/react@18/umd/react.production.min.js" crossorigin></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js" crossorigin></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

    <style>
        :root {
            --background: #FFFFFF;
            --foreground: #141416;
            --card: #F7F7F8;
            --primary: #F5A623;
            --primary-foreground: #000000;
            --muted: #F3F4F6;
            --muted-foreground: #6B7280;
            --border: #E5E7EB;
            --showroom: #0F0F11;
            --inverse: #FFFFFF;
            --subtle: #9CA3AF;
        }

        * {
            box-sizing: border-box;
            border-color: var(--border);
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--foreground);
            font-family: 'Manrope', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        button, a, input, select {
            -webkit-tap-highlight-color: transparent;
            font-family: inherit;
        }

        a { text-decoration: none; color: inherit; }
        button { cursor: pointer; }

        .container-au {
            width: min(1280px, calc(100% - 96px));
            margin-inline: auto;
        }

        /* 1. Announcement */
        .announcement {
            background: var(--showroom);
            color: var(--inverse);
            font-size: 10px;
            text-align: center;
            padding: 9px 20px;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        /* 2. Site Header */
        .site-header {
            height: 88px;
            background: var(--background);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 40;
            backdrop-filter: blur(10px);
        }

        .header-inner {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .brand-logo {
            width: 146px;
            height: 73px;
            object-fit: contain;
            transition: transform 0.2s;
        }
        .brand-logo:hover {
            transform: scale(1.02);
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 29px;
            font-size: 12px;
            font-weight: 600;
        }

        .main-nav a, .main-nav button {
            height: 88px;
            display: flex;
            align-items: center;
            position: relative;
            background: none;
            border: none;
            font-size: 12px;
            font-weight: 600;
            color: inherit;
            cursor: pointer;
            transition: color 0.2s;
        }

        .main-nav a.active::after, .main-nav button.active::after {
            content: '';
            height: 2px;
            background: var(--primary);
            position: absolute;
            bottom: 22px;
            left: 0;
            right: 0;
        }

        .main-nav a:hover, .main-nav button:hover {
            color: var(--muted-foreground);
        }

        .header-tools {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            background: transparent;
            border: 1px solid transparent;
            color: var(--foreground);
            transition: all 0.2s;
            position: relative;
        }
        .btn-icon:hover {
            background: var(--muted);
            border-color: var(--border);
        }

        /* 3. Hero Section (Image 1 Match) */
        .hero {
            position: relative;
            height: 600px;
            overflow: hidden;
            background: #0D0D0F;
            color: var(--inverse);
            display: flex;
            align-items: center;
        }

        .hero-bg-img {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: auto;
            max-width: 56%;
            object-fit: contain;
            object-position: right center;
            z-index: 1;
            transition: opacity 0.4s ease;
        }

        .hero-bg-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, #0D0D0F 44%, rgba(13,13,15,0.65) 58%, transparent 74%);
            z-index: 2;
        }

        .hero-inner {
            position: relative;
            height: 100%;
            display: flex;
            align-items: center;
            z-index: 10;
        }

        .hero-copy {
            width: 52%;
            animation: enter .85s ease-out both;
        }

        .eyebrow {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: 1.5px;
            color: var(--primary);
        }

        .eyebrow::before {
            content: '';
            height: 2px;
            width: 30px;
            background: var(--primary);
        }

        .hero h1 {
            font-size: 58px;
            font-weight: 600;
            line-height: 1.12;
            margin: 24px 0 20px;
            letter-spacing: -0.02em;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero-copy > p {
            color: #A3A3A8;
            font-size: 14px;
            line-height: 1.9;
            max-width: 380px;
            margin: 0;
        }

        .hero-actions {
            display: flex;
            gap: 18px;
            align-items: center;
            margin-top: 32px;
        }

        .btn-showroom {
            background: var(--primary);
            color: var(--primary-foreground);
            font-size: 12px;
            font-weight: 700;
            padding: 13px 26px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            transition: all 0.2s;
        }
        .btn-showroom:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-cinema {
            background: transparent;
            color: var(--inverse);
            font-size: 12px;
            font-weight: 600;
            padding: 13px 24px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            transition: all 0.2s;
        }
        .btn-cinema:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--inverse);
        }

        .hero-caption {
            position: absolute;
            bottom: 25px;
            right: 48px;
            color: #71717A;
            font-size: 10px;
            letter-spacing: 0.5px;
            z-index: 10;
        }

        .hero-bottom {
            position: absolute;
            left: 0;
            bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 10px;
            color: #71717A;
            letter-spacing: 1px;
            z-index: 10;
        }

        .hero-bottom span {
            width: 34px;
            height: 2px;
            background: var(--primary);
        }

        /* 4. Section Common */
        .section {
            padding-block: 64px;
        }

        .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .section-kicker {
            font-size: 9px;
            color: var(--muted-foreground);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
        }

        .section-heading h2, .trust-title {
            font-size: 34px;
            font-weight: 600;
            line-height: 1.25;
            letter-spacing: -0.01em;
            margin: 0;
        }

        .section-heading p {
            color: var(--muted-foreground);
            font-size: 13px;
            margin-top: 8px;
        }

        .text-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .text-link:hover {
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        /* 5. Category Grid (Image 2 Match) */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .category-item {
            position: relative;
            overflow: hidden;
            background: var(--card);
            min-height: 345px;
            border-radius: 4px;
            border: 1px solid var(--border);
            cursor: pointer;
            transition: all 0.3s;
        }
        .category-item:hover {
            border-color: #D1D5DB;
            transform: translateY(-2px);
        }

        .category-item img {
            position: absolute;
            right: 0;
            bottom: 22px;
            width: 66%;
            height: 62%;
            object-fit: contain;
            object-position: right bottom;
            mix-blend-mode: multiply;
            transition: transform .5s ease;
            z-index: 1;
        }
        .category-item:hover img {
            transform: scale(1.04);
        }

        .category-copy {
            position: relative;
            padding: 26px;
            z-index: 2;
        }

        .category-copy small {
            color: var(--muted-foreground);
            font-size: 10px;
            display: block;
            margin-bottom: 8px;
        }

        .category-copy h3 {
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }

        .category-arrow {
            position: absolute;
            left: 26px;
            bottom: 26px;
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 50%;
            background: var(--background);
            transition: all 0.2s;
            font-size: 14px;
            z-index: 2;
        }
        .category-item:hover .category-arrow {
            background: var(--showroom);
            color: var(--inverse);
            border-color: var(--showroom);
        }

        /* 6. Product Grid */
        .products-section {
            border-top: 1px solid var(--border);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
        }

        .product-grid > article {
            display: flex;
            flex-direction: column;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--background);
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }
        .product-grid > article:hover {
            border-color: #d1d5db;
            box-shadow: 0 10px 28px rgb(24 24 27 / 8%);
            transform: translateY(-2px);
        }

        .product-image {
            background: var(--card);
            aspect-ratio: 1;
            position: relative;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image img {
            width: 90%;
            height: 90%;
            object-fit: contain;
            transition: transform .5s ease;
        }
        .product-image:hover img {
            transform: scale(1.06);
        }

        .model-tag {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: .6rem .75rem;
            background: color-mix(in oklab, var(--foreground) 85%, transparent);
            color: var(--background);
            font-weight: 800;
            font-size: .85rem;
            line-height: 1.15;
            letter-spacing: -.01em;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            gap: .15rem;
        }
        .model-tag small {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--primary);
        }

        .stock-badge {
            position: absolute;
            left: 12px;
            top: 12px;
            font-size: 8px;
            font-weight: 800;
            background: var(--background);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 3px 6px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .product-copy {
            padding-top: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-copy h3 {
            font-size: 14px;
            font-weight: 700;
            margin: 5px 0 6px;
            cursor: pointer;
            transition: color 0.2s;
            min-height: 2.6em;
        }
        .product-copy h3:hover {
            color: var(--primary);
        }

        .product-copy .spec {
            color: var(--muted-foreground);
            font-size: 11px;
            line-height: 1.4;
            margin: 0;
            min-height: 3.2em;
        }

        .product-copy .price {
            font-size: 15px;
            font-weight: 800;
            margin-top: 14px;
            color: var(--foreground);
        }

        .availability {
            font-size: 10px;
            color: #059669;
            display: flex;
            gap: 6px;
            align-items: center;
            margin-top: 6px;
            font-weight: 600;
        }
        .availability::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #059669;
        }

        .product-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 14px;
            border-top: 1px solid var(--border);
            padding-top: 12px;
        }

        .btn-add-cart {
            width: auto;
            height: 32px;
            border-radius: 4px;
            border: 1px solid #F04B3A;
            background: #F04B3A;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            font-size: 16px;
            padding: 0 10px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }
        .btn-add-cart:hover {
            background: #DD3F30;
            border-color: #DD3F30;
            color: #FFFFFF;
        }

        /* 7. Showcase Section (Image 3 Match) */
        .showcase {
            position: relative;
            height: 490px;
            overflow: hidden;
            background: #0D0D0F;
            color: var(--inverse);
            display: flex;
            align-items: center;
        }

        .showcase-bg-img {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: auto;
            max-width: 64%;
            object-fit: cover;
            object-position: right center;
            z-index: 1;
        }

        .showcase-bg-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, #0D0D0F 40%, rgba(13,13,15,0.75) 54%, transparent 72%);
            z-index: 2;
        }

        .showcase .container-au {
            height: 100%;
            position: relative;
            display: flex;
            align-items: center;
            z-index: 10;
        }

        .showcase-copy {
            max-width: 420px;
        }

        .showcase h2 {
            font-size: 46px;
            line-height: 1.15;
            font-weight: 600;
            margin: 20px 0 18px;
            letter-spacing: -0.01em;
        }

        .showcase p {
            font-size: 13px;
            color: #A3A3A8;
            line-height: 1.9;
            margin-bottom: 28px;
        }

        /* 8. Campaign Banner (Image 4 Match) */
        .campaign {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            padding: 38px 0;
            border-bottom: 1px solid var(--border);
        }

        .campaign h2 {
            font-size: 26px;
            font-weight: 600;
            margin: 8px 0 6px;
        }

        .campaign p {
            font-size: 12px;
            color: var(--muted-foreground);
            margin: 0;
        }

        .btn-stay-loop {
            background: var(--background);
            border: 1px solid var(--border);
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-stay-loop:hover {
            border-color: var(--foreground);
        }

        /* 9. Trust Grid (Image 4 Match) */
        .trust-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 35px;
            margin-top: 38px;
        }

        .trust-item svg {
            width: 24px;
            height: 24px;
            stroke-width: 1.6;
            margin-bottom: 16px;
            color: var(--foreground);
        }

        .trust-item h3 {
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 8px;
        }

        .trust-item p {
            font-size: 11px;
            color: var(--muted-foreground);
            line-height: 1.8;
            margin: 0;
        }

        /* 10. Social Section (Image 4 Match) */
        .social-section {
            background: var(--card);
            padding: 48px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .social-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .social-inner h2 {
            font-size: 28px;
            font-weight: 600;
            margin: 0 0 8px;
        }

        .social-inner p {
            color: var(--muted-foreground);
            font-size: 12px;
            margin: 0;
        }

        .social-links {
            display: flex;
            gap: 16px;
        }

        .social-link {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid var(--border);
            padding: 14px 24px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            background: var(--background);
            transition: all 0.2s;
        }
        .social-link:hover {
            border-color: var(--foreground);
            transform: translateY(-1px);
        }

        /* 11. Footer */
        footer {
            background: var(--showroom);
            color: var(--inverse);
            padding: 55px 0 0;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.3fr;
            gap: 50px;
            padding-bottom: 45px;
        }

        .footer-brand img {
            width: 165px;
            height: 82px;
            background: var(--background);
            object-fit: contain;
            border-radius: 4px;
            padding: 4px;
        }

        .footer-brand p {
            color: var(--subtle);
            font-size: 11px;
            line-height: 1.9;
            margin-top: 16px;
        }

        .footer-grid h3 {
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 20px;
            margin-top: 14px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .footer-grid a, .footer-grid .contact-line {
            display: block;
            font-size: 11px;
            color: var(--subtle);
            margin-bottom: 12px;
            transition: color 0.2s;
        }
        .footer-grid a:hover {
            color: var(--primary);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            padding: 22px 0;
            display: flex;
            justify-content: space-between;
            gap: 20px;
            color: var(--subtle);
            font-size: 10px;
        }

        .cart-row {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--border);
        }
        .cart-row img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            background: var(--card);
            border-radius: 4px;
            padding: 4px;
        }

        @keyframes enter {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media(max-width: 1050px) {
            .container-au { width: calc(100% - 56px); }
            .hero h1 { font-size: 48px; }
            .hero-copy { width: 60%; }
            .product-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media(max-width: 768px) {
            .container-au { width: calc(100% - 36px); }
            .main-nav { display: none; }
            .hero { height: auto; padding-block: 60px; }
            .hero-bg-img, .hero-bg-gradient { display: none; }
            .hero-copy { width: 100%; }
            .hero h1 { font-size: 38px; }
            .hero-inner { display: block; }
            .hero-bottom { position: static; margin-top: 32px; }
            .hero > .hero-caption { display: none; }
            .category-grid { grid-template-columns: 1fr; }
            .product-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
            .showcase-bg-img, .showcase-bg-gradient { display: none; }
            .trust-grid { grid-template-columns: 1fr 1fr; }
            .footer-grid { grid-template-columns: 1fr; gap: 30px; }
            .social-inner { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <noscript>
        <div style="max-width:560px;margin:15vh auto;padding:24px;font:16px system-ui;border:1px solid #F5A623;border-radius:12px;background:#FFF8EC;color:#171717">
            <strong>JavaScript is turned off.</strong>
            AU Electronics needs JavaScript to show products, your bag and checkout.
            Please turn JavaScript on in your browser settings and reload this page.
        </div>
    </noscript>
    <div id="root"></div>
    <script>
        /*
         * CSRF protection (client side). Every request that changes data (POST, PUT,
         * PATCH, DELETE) to this site carries the session's token in X-CSRF-Token.
         * The server sends its current token in the same header on every API response,
         * and answers 403 with csrf_failed and a fresh token when ours has expired: we then retry once.
         */
        (function () {
            var nativeFetch = window.fetch.bind(window);
            var csrfToken = '';
            function sameOrigin(target) {
                try { return new URL(target, location.href).origin === location.origin; } catch (e) { return false; }
            }
            function remember(res) {
                var t = res.headers.get('X-CSRF-Token');
                if (t) csrfToken = t;
                return res;
            }
            function sendWithToken(url, opts) {
                var o = Object.assign({}, opts || {});
                var headers = new Headers(o.headers || {});
                headers.set('X-CSRF-Token', csrfToken);
                o.headers = headers;
                o.credentials = 'same-origin';
                return nativeFetch(url, o).then(remember);
            }
            window.fetch = function (url, opts) {
                var target = typeof url === 'string' ? url : (url && url.url) || '';
                var method = ((opts && opts.method) || 'GET').toUpperCase();
                if (!sameOrigin(target)) return nativeFetch(url, opts);
                if (method === 'GET' || method === 'HEAD') return nativeFetch(url, opts).then(remember);
                var ready = csrfToken ? Promise.resolve() : nativeFetch('api/auth.php').then(remember);
                return ready
                    .then(function () { return sendWithToken(url, opts); })
                    .then(function (res) {
                        if (res.status !== 403) return res;
                        return res.clone().json().then(function (body) {
                            return body && body.csrf_failed ? sendWithToken(url, opts) : res;
                        }, function () { return res; });
                    });
            };

            // Sign-in and the bag need cookies and site storage; say so if they are switched off.
            function storageWorks() {
                try { localStorage.setItem('au_probe', '1'); localStorage.removeItem('au_probe'); return true; } catch (e) { return false; }
            }
            document.addEventListener('DOMContentLoaded', function () {
                if (navigator.cookieEnabled && storageWorks()) return;
                var note = document.createElement('div');
                note.setAttribute('role', 'alert');
                note.style.cssText = 'position:fixed;left:0;right:0;bottom:0;z-index:9999;padding:12px 16px;background:#18181B;color:#fff;font:14px system-ui;text-align:center';
                note.textContent = 'Cookies or site storage are turned off in your browser. You can browse products, but signing in and keeping items in your bag need them. Please allow cookies for this site and reload.';
                document.body.appendChild(note);
            });
        })();
    </script>

    <script type="text/babel">
        const { useState, useEffect, useMemo, useRef } = React;

        const formatRWF = (amount) => {
            return new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(amount) + ' RWF';
        };

        const DEFAULT_SETTINGS = {
            announcementBadge: 'BEYOND THE BEST',
            announcement: 'Your technology destination in Kigali, Rwanda',
            brandName: 'AU Electronics',
            logo: 'public/assets/au-electronics-logo.png',
            heroSlides: [
                {
                    id: '01',
                    eyebrow: 'THE NEXT CHAPTER OF TECHNOLOGY',
                    titleTop: 'AU Electronics.',
                    titleHighlight: 'Beyond the\nBest.',
                    copy: 'Extraordinary technology. Everyday possibilities. Discover phones, electronics and accessories that move your world forward.',
                    image: 'public/assets/clean-hero-phones.jpg',
                    caption: 'Flagship Technology Showroom · Kigali, Rwanda',
                    ctaText: 'Explore Products',
                    ctaCategory: 'all'
                },
                {
                    id: '02',
                    eyebrow: 'WORKSTATIONS & CREATOR SERIES',
                    titleTop: 'Power & Poise.',
                    titleHighlight: 'Built to\nMove.',
                    copy: 'Explore laptops, tablets and Wi-Fi equipment. Contact AU Electronics to confirm availability and warranty terms for a specific item.',
                    image: 'public/assets/clean-laptop-scene.jpg',
                    caption: 'Pro Workstations & Electronics · KN 48 Street',
                    ctaText: 'Explore Laptops',
                    ctaCategory: 'laptops'
                }
            ],
            categoriesHeading: {
                kicker: 'FIND YOUR EVERYDAY EXTRAORDINARY',
                title: 'Your world. Upgraded.'
            },
            categoryCards: [
                {
                    key: 'phones',
                    title: 'Phones',
                    subtitle: 'A world in your hands.',
                    image: 'public/assets/cat-phone-full.png',
                    filterCategory: 'phones'
                },
                {
                    key: 'electronics',
                    title: 'Electronics',
                    subtitle: 'Laptops, tablets and Wi-Fi routers.',
                    image: 'public/assets/cat-laptop-full.png',
                    filterCategory: 'electronics-hub'
                },
                {
                    key: 'accessories',
                    title: 'Accessories',
                    subtitle: 'The finishing touch.',
                    image: 'public/assets/cat-headphones-full.png',
                    filterCategory: 'accessories'
                }
            ],
            showcase: {
                eyebrow: 'LIGHT ON WEIGHT. BIG ON POSSIBILITY.',
                title: 'Made to go\nfurther.',
                copy: 'From the first idea to the final detail. Discover a new perspective on work, creativity and everything in between.',
                image: 'public/assets/clean-laptop-scene.jpg',
                ctaText: 'Explore Laptops',
                ctaCategory: 'laptops',
                caption: 'AU Electronics Workstation Range · Kigali'
            },
            campaign: {
                kicker: 'SOMETHING TO LOOK FORWARD TO',
                title: 'The next great thing starts here.',
                copy: 'Ask the AU Electronics team about current stock and new arrivals.',
                ctaText: 'Ask about new arrivals'
            },
            contact: {
                address: 'KN 48 Street, Kigali, Rwanda',
                phone: '0787 485 447',
                whatsapp: '250787485447',
                email: 'support@auelectronics.rw',
                instagram: 'https://www.instagram.com/au_electronicis/',
                tiktok: 'https://www.tiktok.com/@au_electronics'
            },
            coupons: []
        };

        function App() {
            const [products, setProducts] = useState([]);
            const [siteSettings, setSiteSettings] = useState(DEFAULT_SETTINGS);
            const [currentUser, setCurrentUser] = useState(null);
            const [isAdmin, setIsAdmin] = useState(false);
            const [loading, setLoading] = useState(true);
            const [activeCategory, setActiveCategory] = useState('all');
            const [activeBrand, setActiveBrand] = useState('all');
            const [sortBy, setSortBy] = useState('featured');
            const [productPage, setProductPage] = useState(1);
            const productsPerPage = 12;
            const [searchQuery, setSearchQuery] = useState('');
            const [priceFilter, setPriceFilter] = useState(4000000);
            const [heroSlide, setHeroSlide] = useState(0);
            const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
            const searchInputRef = useRef(null);

            // Cart & Wishlist State
            const [cart, setCart] = useState(() => {
                try {
                    const saved = localStorage.getItem('au_cart');
                    return saved ? JSON.parse(saved) : [];
                } catch(e) { return []; }
            });
            const [wishlist, setWishlist] = useState(() => {
                try {
                    const saved = localStorage.getItem('au_wishlist');
                    return saved ? JSON.parse(saved) : [];
                } catch(e) { return []; }
            });
            const [cartOpen, setCartOpen] = useState(false);
            const [coupon, setCoupon] = useState('');
            const [appliedCoupon, setAppliedCoupon] = useState(null);
            const [toastMsg, setToastMsg] = useState('');

            // Modals
            const [selectedProduct, setSelectedProduct] = useState(null);
            const [selectedVariantId, setSelectedVariantId] = useState('');
            const [checkoutOpen, setCheckoutOpen] = useState(false);
            const [trackingOpen, setTrackingOpen] = useState(false);
            const [matchmakerOpen, setMatchmakerOpen] = useState(false);
            const [alertsOpen, setAlertsOpen] = useState(false);
            const [legalModal, setLegalModal] = useState(null);
            const [accountOpen, setAccountOpen] = useState(false);
            const [adminOpen, setAdminOpen] = useState(false);
            const [adminInitialTab, setAdminInitialTab] = useState('orders');
            const [confirmedOrder, setConfirmedOrder] = useState(null);

            const showToast = (msg) => {
                setToastMsg(msg);
                setTimeout(() => setToastMsg(''), 2800);
            };

            const goToCatalog = (cat) => {
                if (cat !== undefined) {
                    setActiveCategory(cat);
                    setActiveBrand('all');
                }
                setMobileMenuOpen(false);
                setTimeout(() => {
                    const el = document.getElementById('catalog');
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                }, 40);
            };

            const focusSearch = () => {
                const el = document.getElementById('catalog');
                if (el) el.scrollIntoView({ behavior: 'smooth' });
                setTimeout(() => searchInputRef.current?.focus(), 350);
            };

            // Fetch products, settings, and active session
            const loadProducts = async () => {
                setLoading(true);
                try {
                    const res = await fetch('api/products.php');
                    const data = await res.json();
                    if (data.status === 'success' && data.products) {
                        setProducts(data.products);
                    }
                } catch (e) {
                    console.error('Error loading products:', e);
                } finally {
                    setLoading(false);
                }
            };

            const loadSettings = async () => {
                try {
                    const res = await fetch('api/settings.php');
                    const data = await res.json();
                    if (data.status === 'success' && data.settings) {
                        setSiteSettings(data.settings);
                    }
                } catch (e) {}
            };

            const loadSession = async () => {
                try {
                    const res = await fetch('api/auth.php');
                    const data = await res.json();
                    if (data.status === 'success') {
                        setCurrentUser(data.user || null);
                        setIsAdmin(Boolean(data.is_admin));
                    }
                } catch (e) {}
            };

            useEffect(() => {
                loadProducts();
                loadSettings();
                loadSession();
                if (window.location.pathname.endsWith('/backoffice.php')) {
                    setAdminOpen(true);
                } else if (window.location.hash === '#account') {
                    setAccountOpen(true);
                }
            }, []);

            useEffect(() => {
                try { localStorage.setItem('au_cart', JSON.stringify(cart)); } catch (e) {}
            }, [cart]);

            useEffect(() => {
                try { localStorage.setItem('au_wishlist', JSON.stringify(wishlist)); } catch (e) {}
            }, [wishlist]);

            const toggleWishlist = (product) => {
                setWishlist(prev => {
                    const exists = prev.includes(product.id);
                    showToast(exists ? 'Removed from wishlist' : 'Saved to wishlist');
                    return exists ? prev.filter(id => id !== product.id) : [...prev, product.id];
                });
            };

            const handleLogout = async () => {
                await fetch('api/auth.php?action=logout', { method: 'POST' });
                setCurrentUser(null);
                setIsAdmin(false);
                showToast('Signed out');
            };

            const cartLineKey = (product) => `${product.id}::${product.variant_id || ''}`;
            const openProduct = (product) => {
                setSelectedProduct(product);
                setSelectedVariantId(product.variants?.find(v => Number(v.stock) > 0)?.id || product.variants?.[0]?.id || '');
            };
            const addToCart = (product, variant = null) => {
                const chosenVariant = variant || product.variants?.find(v => Number(v.stock) > 0) || null;
                const cartProduct = chosenVariant ? {
                    ...product,
                    price: Number(chosenVariant.price),
                    stock: Number(chosenVariant.stock),
                    variant_id: chosenVariant.id,
                    variant_label: `${chosenVariant.color} · ${chosenVariant.storage}`
                } : product;
                if (cartProduct.stock <= 0) {
                    showToast('This item is currently out of stock.');
                    return;
                }
                setCart(prev => {
                    const key = cartLineKey(cartProduct);
                    const exists = prev.find(i => cartLineKey(i.product) === key);
                    if (exists) {
                        if (exists.quantity >= cartProduct.stock) {
                            showToast(`Only ${cartProduct.stock} units available in stock.`);
                            return prev;
                        }
                        return prev.map(i => cartLineKey(i.product) === key ? { ...i, quantity: i.quantity + 1 } : i);
                    }
                    return [...prev, { product: cartProduct, quantity: 1 }];
                });
                setCartOpen(true);
            };

            const changeQty = (key, delta) => {
                setCart(prev => prev.map(i => {
                    if (cartLineKey(i.product) === key) {
                        const n = i.quantity + delta;
                        if (n > (i.product.stock || 99)) {
                            showToast(`Max available stock (${i.product.stock}) reached.`);
                            return i;
                        }
                        return n > 0 ? { ...i, quantity: n } : null;
                    }
                    return i;
                }).filter(Boolean));
            };


            const cartCount = cart.reduce((n, i) => n + i.quantity, 0);
            const subtotal = cart.reduce((sum, i) => sum + (i.product.price * i.quantity), 0);
            const selectedVariant = selectedProduct?.variants?.find(v => v.id === selectedVariantId) || null;

            // Recalculated from the bag, so it stays right when items or quantities change.
            const couponBase = !appliedCoupon ? 0 : cart
                .filter(i => !appliedCoupon.product_id || i.product.id === appliedCoupon.product_id)
                .reduce((sum, i) => sum + (i.product.price * i.quantity), 0);
            const discount = !appliedCoupon ? 0 : appliedCoupon.type === 'percent'
                ? Math.round(couponBase * Math.min(100, Number(appliedCoupon.value)) / 100)
                : Math.min(Number(appliedCoupon.value), couponBase);
            // Some coupons (e.g. HOLIDAY) also remove the delivery fee while their product is in the bag.
            const freeDelivery = Boolean(appliedCoupon?.free_delivery) && discount > 0;

            const applyCoupon = async () => {
                const c = coupon.trim().toUpperCase();
                if (!c) { showToast('Enter a coupon code first.'); return; }
                try {
                    const res = await fetch(`api/settings.php?action=coupon&code=${encodeURIComponent(c)}`);
                    const data = await res.json();
                    if (data.status !== 'success') {
                        setAppliedCoupon(null);
                        showToast(data.message || 'This coupon code is not valid.');
                        return;
                    }
                    const found = data.coupon;
                    if (found.product_id && !cart.some(i => i.product.id === found.product_id)) {
                        setAppliedCoupon(null);
                        const target = products.find(p => p.id === found.product_id);
                        showToast(`${found.code} only works on ${target ? target.name : 'a product that is not in your bag'}.`);
                        return;
                    }
                    setAppliedCoupon(found);
                    showToast(`${found.code} applied!`);
                } catch (e) {
                    showToast('Could not check the coupon. Please try again.');
                }
            };

            const matchesCategory = (p, cat) => {
                if (cat === 'all') return true;
                if (cat === 'electronics-hub') {
                    return ['laptops', 'electronics'].includes(p.category.toLowerCase());
                }
                return p.category.toLowerCase() === cat.toLowerCase();
            };

            const availableBrands = useMemo(() => {
                const brands = new Set(
                    products
                        .filter(p => matchesCategory(p, activeCategory))
                        .map(p => p.brand)
                        .filter(Boolean)
                );
                return ['all', ...Array.from(brands).sort()];
            }, [products, activeCategory]);

            // Filtered & Sorted Products
            const filteredProducts = useMemo(() => {
                const list = products.filter(p => {
                    if (!matchesCategory(p, activeCategory)) return false;
                    if (activeBrand !== 'all' && p.brand.toLowerCase() !== activeBrand.toLowerCase()) return false;
                    if (p.price > priceFilter) return false;
                    if (searchQuery.trim()) {
                        const q = searchQuery.toLowerCase();
                        if (
                            !p.name.toLowerCase().includes(q) &&
                            !p.specs.toLowerCase().includes(q) &&
                            !(p.brand || '').toLowerCase().includes(q) &&
                            !(p.category || '').toLowerCase().includes(q)
                        ) {
                            return false;
                        }
                    }
                    return true;
                });

                if (sortBy === 'price-asc') return [...list].sort((a, b) => a.price - b.price);
                if (sortBy === 'price-desc') return [...list].sort((a, b) => b.price - a.price);
                return list;
            }, [products, activeCategory, activeBrand, priceFilter, searchQuery, sortBy]);

            const pageCount = Math.max(1, Math.ceil(filteredProducts.length / productsPerPage));
            const pageProducts = filteredProducts.slice((productPage - 1) * productsPerPage, productPage * productsPerPage);
            useEffect(() => { setProductPage(1); }, [activeCategory, activeBrand, priceFilter, searchQuery, sortBy]);
            useEffect(() => { if (productPage > pageCount) setProductPage(pageCount); }, [productPage, pageCount]);

            const slides = (siteSettings.heroSlides && siteSettings.heroSlides.length > 0) ? siteSettings.heroSlides : DEFAULT_SETTINGS.heroSlides;
            const currentSlide = slides[heroSlide % slides.length];
            const catCards = (siteSettings.categoryCards && siteSettings.categoryCards.length > 0) ? siteSettings.categoryCards : DEFAULT_SETTINGS.categoryCards;
            const showcaseCfg = siteSettings.showcase || DEFAULT_SETTINGS.showcase;
            const campaignCfg = siteSettings.campaign || DEFAULT_SETTINGS.campaign;
            const contactCfg = siteSettings.contact || DEFAULT_SETTINGS.contact;

            return (
                <div>
                    {/* Toast Notification */}
                    {toastMsg && (
                        <div className="fixed top-6 right-6 z-[60] bg-[#18181B] text-white border border-[#F5A623]/40 px-4 py-2.5 rounded shadow-xl text-xs font-semibold flex items-center gap-2">
                            <span className="w-2 h-2 rounded-full bg-[#F5A623]"></span>
                            {toastMsg}
                        </div>
                    )}

                    {/* 1. Original Announcement Bar */}
                    <div className="announcement">
                        {siteSettings.announcementBadge || 'BEYOND THE BEST'} <span className="mx-2 text-[#F5A623]">—</span> {siteSettings.announcement}
                    </div>

                    {/* 2. Original Site Header with recovered Original Logo */}
                    <header className="site-header">
                        <div className="container-au header-inner">
                            <a href="#" onClick={(e) => { e.preventDefault(); setActiveCategory('all'); setActiveBrand('all'); setSearchQuery(''); window.scrollTo({ top: 0, behavior: 'smooth' }); }} className="flex items-center">
                                <img
                                    className="brand-logo"
                                    src={siteSettings.logo || 'public/assets/au-electronics-logo.png'}
                                    alt={`${siteSettings.brandName || 'AU Electronics'} — Beyond the Best`}
                                />
                            </a>

                            <nav className="main-nav">
                                <a href="#" className={activeCategory === 'all' && !searchQuery ? 'active' : ''} onClick={(e) => { e.preventDefault(); setActiveCategory('all'); setActiveBrand('all'); setSearchQuery(''); window.scrollTo({ top: 0, behavior: 'smooth' }); }}>
                                    Home
                                </a>
                                <button className={activeCategory === 'phones' ? 'active' : ''} onClick={() => { setSearchQuery(''); goToCatalog('phones'); }}>
                                    Phones
                                </button>
                                <button className={activeCategory === 'electronics-hub' || activeCategory === 'laptops' || activeCategory === 'electronics' ? 'active' : ''} onClick={() => { setSearchQuery(''); goToCatalog('electronics-hub'); }}>
                                    Electronics
                                </button>
                                <button className={activeCategory === 'accessories' ? 'active' : ''} onClick={() => { setSearchQuery(''); goToCatalog('accessories'); }}>
                                    Accessories
                                </button>
                                <button onClick={() => setMatchmakerOpen(true)}>
                                    Find Your Device
                                </button>
                                <button onClick={() => setTrackingOpen(true)}>
                                    Track Order
                                </button>
                            </nav>

                            <div className="header-tools">
                                <button
                                    className="btn-icon"
                                    title="Search"
                                    onClick={focusSearch}
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="w-[18px] h-[18px]">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </button>

                                <button
                                    className="btn-icon"
                                    title={currentUser ? `Account (${currentUser.full_name})` : 'Sign In / Create Account'}
                                    onClick={() => setAccountOpen(true)}
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="w-[18px] h-[18px]">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    {wishlist.length > 0 && (
                                        <span className="absolute -top-1 -right-1 rounded-full bg-[#18181B] text-white text-[8px] font-bold w-3.5 h-3.5 flex items-center justify-center">
                                            {wishlist.length}
                                        </span>
                                    )}
                                </button>

                                <button
                                    className="btn-icon"
                                    title="Cart"
                                    aria-label="Open cart"
                                    onClick={() => setCartOpen(true)}
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="w-[18px] h-[18px]">
                                        <circle cx="9" cy="21" r="1"></circle>
                                        <circle cx="20" cy="21" r="1"></circle>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                    </svg>
                                    {cartCount > 0 && (
                                        <span className="absolute -top-1 -right-1 rounded-full bg-[#F5A623] text-black text-[9px] font-extrabold w-4 h-4 flex items-center justify-center">
                                            {cartCount}
                                        </span>
                                    )}
                                </button>

                                <button
                                    className="hidden sm:inline-flex items-center px-2.5 py-1.5 rounded border border-[#E5E7EB] text-[11px] font-semibold hover:border-black transition-colors"
                                    onClick={() => setAccountOpen(true)}
                                >
                                    {currentUser ? `Hi, ${currentUser.full_name.split(' ')[0]}` : 'Sign In'}
                                </button>

<button
                                    className="btn-icon md:hidden"
                                    title="Menu"
                                    onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="w-5 h-5">
                                        <line x1="3" y1="6" x2="21" y2="6"></line>
                                        <line x1="3" y1="12" x2="21" y2="12"></line>
                                        <line x1="3" y1="18" x2="21" y2="18"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {mobileMenuOpen && (
                            <div className="md:hidden bg-white border-t border-[#E5E7EB] px-5 py-4 space-y-2 text-xs font-semibold shadow-lg">
                                <button className="block w-full text-left py-2 border-b border-gray-100" onClick={() => goToCatalog('all')}>All Products</button>
                                <button className="block w-full text-left py-2 border-b border-gray-100" onClick={() => goToCatalog('phones')}>Phones</button>
                                <button className="block w-full text-left py-2 border-b border-gray-100" onClick={() => goToCatalog('electronics-hub')}>Electronics &amp; Laptops</button>
                                <button className="block w-full text-left py-2 border-b border-gray-100" onClick={() => goToCatalog('accessories')}>Accessories</button>
                                <button className="block w-full text-left py-2 border-b border-gray-100 text-[#F5A623]" onClick={() => { setMobileMenuOpen(false); setMatchmakerOpen(true); }}>Find Your Device</button>
                                <button className="block w-full text-left py-2 border-b border-gray-100" onClick={() => { setMobileMenuOpen(false); setTrackingOpen(true); }}>Track Order</button>
                                <button className="block w-full text-left py-2" onClick={() => { setMobileMenuOpen(false); setAccountOpen(true); }}>
                                    {currentUser ? `My Account (${currentUser.full_name})` : 'Sign In / Create Account'}
                                </button>
                            </div>
                        )}
                    </header>

                    {/* 3. Hero Section (Image 1 Exact Match) */}
                    <section className="hero">
                        <img
                            className="hero-bg-img"
                            src={currentSlide.image}
                            alt={siteSettings.brandName || 'AU Electronics Showroom'}
                        />
                        <div className="hero-bg-gradient"></div>
                        <div className="container-au hero-inner">
                            <div className="hero-copy">
                                <div className="eyebrow">{currentSlide.eyebrow}</div>
                                <h1>
                                    {currentSlide.titleTop}<br />
                                    <span>{(currentSlide.titleHighlight || '').split('\n').map((line, i) => (
                                        <React.Fragment key={i}>{i > 0 && <br />}{line}</React.Fragment>
                                    ))}</span>
                                </h1>
                                <p>{currentSlide.copy}</p>
                                <div className="hero-actions">
                                    <button
                                        className="btn-showroom"
                                        onClick={() => goToCatalog(currentSlide.ctaCategory || 'all')}
                                    >
                                        {currentSlide.ctaText || 'Explore Products'} &rarr;
                                    </button>
                                    <button
                                        className="btn-cinema"
                                        onClick={() => setMatchmakerOpen(true)}
                                    >
                                        Discover More ↗
                                    </button>
                                </div>
                            </div>
                            <div className="hero-bottom">
                                <span />
                                <button
                                    onClick={() => setHeroSlide(prev => (prev + 1) % slides.length)}
                                    className="bg-transparent border-none text-inherit tracking-wider hover:text-white transition-colors"
                                    title="Switch showcase slide"
                                >
                                    {currentSlide.id || `0${(heroSlide % slides.length) + 1}`} / 0{slides.length}
                                </button>
                                <button
                                    onClick={() => document.getElementById('categories')?.scrollIntoView({ behavior: 'smooth' })}
                                    className="bg-transparent border-none text-inherit hover:text-white transition-colors px-1"
                                    title="Scroll to categories"
                                >
                                    ↓
                                </button>
                            </div>
                        </div>
                        <span className="hero-caption">{currentSlide.caption}</span>
                    </section>

                    {/* 4. Category Section (Image 2 Exact Match) */}
                    <section id="categories" className="section container-au">
                        <div className="section-heading">
                            <div>
                                <div className="section-kicker">{siteSettings.categoriesHeading?.kicker || 'FIND YOUR EVERYDAY EXTRAORDINARY'}</div>
                                <h2>{siteSettings.categoriesHeading?.title || 'Your world. Upgraded.'}</h2>
                            </div>
                            <span
                                className="text-link"
                                onClick={() => goToCatalog('all')}
                            >
                                Explore all categories ↗
                            </span>
                        </div>
                        <div className="category-grid">
                            {catCards.map((card, idx) => (
                                <div key={card.key || idx} className="category-item" onClick={() => goToCatalog(card.filterCategory || 'all')}>
                                    <img src={card.image} alt={card.title} />
                                    <div className="category-copy">
                                        <small>{card.subtitle}</small>
                                        <h3>{card.title}</h3>
                                    </div>
                                    <span className="category-arrow">↗</span>
                                </div>
                            ))}
                        </div>
                    </section>

                    {/* 5. Standout Technology (Product Grid) */}
                    <section id="catalog" className="section products-section">
                        <div className="container-au">
                            <div className="section-heading">
                                <div>
                                    <div className="section-kicker">Worth a closer look</div>
                                    <h2>Standout technology.</h2>
                                    <p>Browse {filteredProducts.length} products listed in the AU Electronics Kigali catalog.</p>
                                </div>

                                <div className="flex flex-wrap items-center gap-2.5">
                                    <select
                                        value={activeBrand}
                                        onChange={(e) => setActiveBrand(e.target.value)}
                                        className="border border-[#E5E7EB] rounded px-2.5 py-1.5 text-xs bg-white text-foreground focus:outline-none focus:border-[#F5A623]"
                                    >
                                        {availableBrands.map(b => (
                                            <option key={b} value={b}>{b === 'all' ? 'All Brands' : b}</option>
                                        ))}
                                    </select>
                                    <select
                                        value={sortBy}
                                        onChange={(e) => setSortBy(e.target.value)}
                                        className="border border-[#E5E7EB] rounded px-2.5 py-1.5 text-xs bg-white text-foreground focus:outline-none focus:border-[#F5A623]"
                                    >
                                        <option value="featured">Sort: Featured</option>
                                        <option value="price-asc">Price: Low to High</option>
                                        <option value="price-desc">Price: High to Low</option>
                                    </select>
                                    <input
                                        ref={searchInputRef}
                                        type="text"
                                        placeholder="Search phones, laptops, audio..."
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                        className="border border-[#E5E7EB] rounded px-3 py-1.5 text-xs text-foreground bg-white w-48 sm:w-56 focus:outline-none focus:border-[#F5A623]"
                                    />
                                    {searchQuery && (
                                        <button onClick={() => setSearchQuery('')} className="text-xs text-[#9CA3AF] hover:text-black">✕</button>
                                    )}
                                </div>
                            </div>

                            {/* Category Filter Pills */}
                            <div className="flex flex-wrap items-center justify-between gap-3 mb-6 pb-2">
                                <div className="flex gap-2 overflow-x-auto pb-1">
                                    {[
                                        { key: 'all', label: 'All Products' },
                                        { key: 'phones', label: 'Phones' },
                                        { key: 'electronics-hub', label: 'Laptops & Electronics' },
                                        { key: 'laptops', label: 'Laptops' },
                                        { key: 'electronics', label: 'TVs & Routers' },
                                        { key: 'audio', label: 'Audio' },
                                        { key: 'gaming', label: 'Gaming' },
                                        { key: 'accessories', label: 'Accessories' }
                                    ].map(cat => (
                                        <button
                                            key={cat.key}
                                            onClick={() => { setActiveCategory(cat.key); setActiveBrand('all'); }}
                                            className={`px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all ${
                                                activeCategory === cat.key
                                                    ? 'bg-[#18181B] text-white'
                                                    : 'bg-[#F3F4F6] text-[#6B7280] hover:bg-[#E5E7EB]'
                                            }`}
                                        >
                                            {cat.label}
                                        </button>
                                    ))}
                                </div>

                                <div className="flex items-center gap-2 text-[11px] text-[#6B7280]">
                                    <span>Max: <strong className="text-foreground">{formatRWF(priceFilter)}</strong></span>
                                    <input
                                        type="range"
                                        min="100000"
                                        max="4000000"
                                        step="100000"
                                        value={priceFilter}
                                        onChange={(e) => setPriceFilter(Number(e.target.value))}
                                        className="w-24 accent-[#F5A623]"
                                    />
                                </div>
                            </div>

                            {loading ? (
                                <div className="py-20 text-center text-sm text-[#9CA3AF]">
                                    Connecting to AU Electronics database...
                                </div>
                            ) : filteredProducts.length === 0 ? (
                                <div className="py-16 text-center text-[#6B7280] text-sm space-y-3">
                                    <div>No products found matching your current filters.</div>
                                    <button
                                        onClick={() => { setActiveCategory('all'); setActiveBrand('all'); setSearchQuery(''); setPriceFilter(4000000); }}
                                        className="px-4 py-1.5 rounded border text-xs font-semibold text-foreground hover:bg-gray-50"
                                    >
                                        Reset Filters
                                    </button>
                                </div>
                            ) : (
                                <div className="product-grid">
                                    {pageProducts.map(p => {
                                        const inWish = wishlist.includes(p.id);
                                        const inStock = Number(p.stock) > 0;
                                        const outOfStock = !inStock;
                                        const lowStock = inStock && p.stock <= 5;
                                        return (
                                            <article key={p.id}>
                                                <div className="product-image">
                                                    <img
                                                        src={p.image}
                                                        alt={p.name}
                                                        onClick={() => openProduct(p)}
                                                        className="cursor-pointer"
                                                    />
                                                    {p.compare_at_price > p.price && <span className="absolute top-2 left-2 rounded bg-[#F04B3A] px-2 py-1 text-[10px] font-bold text-white">SAVE {Math.round((1 - p.price / p.compare_at_price) * 100)}%</span>}
                                                    <span className={`stock-badge ${outOfStock ? 'text-red-700 bg-red-50 border-red-200' : lowStock ? 'text-amber-700 bg-amber-50 border-amber-200' : 'text-emerald-700 bg-emerald-50 border-emerald-200'}`}>
                                                        {outOfStock ? 'OUT OF STOCK' : lowStock ? `ONLY ${p.stock} LEFT` : 'IN STOCK'}
                                                    </span>
                                                    <div className="absolute top-2 right-2 flex flex-col gap-1">
                                                        <button
                                                            onClick={() => toggleWishlist(p)}
                                                            title={inWish ? 'Remove from wishlist' : 'Save to wishlist'}
                                                            className={`w-7 h-7 rounded text-xs flex items-center justify-center border transition-colors ${
                                                                inWish ? 'bg-rose-50 text-rose-600 border-rose-200' : 'bg-white text-gray-400 border-gray-200 hover:border-black'
                                                            }`}
                                                        >
                                                            {inWish ? '♥' : '♡'}
                                                        </button>
                                                    </div>
                                                    <span className="model-tag">
                                                        {p.brand && <small>{p.brand}</small>}
                                                        {p.name.split(' ').slice(0, 4).join(' ')}
                                                    </span>
                                                </div>

                                                <div className="product-copy">
                                                    <span className="section-kicker">{p.brand ? `${p.brand} · ` : ''}{p.category}</span>
                                                    <h3 onClick={() => openProduct(p)}>{p.name}</h3>
                                                    <p className="spec">{p.specs}</p>
                                                    <p className="price">{p.variants?.length ? `From ${formatRWF(Math.min(...p.variants.map(v => Number(v.price))))}` : formatRWF(p.price)}</p>
                                                    {p.compare_at_price > p.price && <p className="-mt-2 text-xs text-gray-500"><s>{formatRWF(p.compare_at_price)}</s> <span className="font-bold text-[#F04B3A]">Sale</span></p>}
                                                    <p className={`availability ${outOfStock ? '!text-red-600' : ''}`}>
                                                        {outOfStock ? 'Currently out of stock' : 'In stock · Order online for delivery'}
                                                    </p>

                                                    <div className="product-actions">
                                                        <span
                                                            className="text-link text-xs"
                                                            onClick={() => openProduct(p)}
                                                        >
                                                            View details ↗
                                                        </span>
                                                        {p.variants?.length ? <button
                                                            className="btn-add-cart"
                                                            onClick={() => openProduct(p)}
                                                        >Choose options</button> : <button
                                                            className="btn-add-cart disabled:opacity-40 disabled:cursor-not-allowed"
                                                            title={outOfStock ? 'Out of stock' : 'Add to cart'}
                                                            disabled={outOfStock}
                                                            onClick={() => addToCart(p)}
                                                        >
                                                            {outOfStock ? 'Unavailable' : 'Add to cart'}
                                                        </button>}
                                                    </div>
                                                </div>
                                            </article>
                                        );
                                    })}
                                </div>
                            )}
                            {filteredProducts.length > productsPerPage && (
                                <nav aria-label="Product pages" className="mt-8 flex flex-wrap items-center justify-center gap-2">
                                    <button onClick={() => setProductPage(p => Math.max(1, p - 1))} disabled={productPage === 1} className="rounded border px-3 py-2 text-sm disabled:opacity-40">Previous</button>
                                    {Array.from({ length: pageCount }, (_, i) => i + 1).map(page => (
                                        <button key={page} onClick={() => setProductPage(page)} aria-current={productPage === page ? 'page' : undefined} className={`rounded border px-3 py-2 text-sm ${productPage === page ? 'border-[#18181B] bg-[#18181B] text-white' : 'hover:bg-gray-50'}`}>{page}</button>
                                    ))}
                                    <button onClick={() => setProductPage(p => Math.min(pageCount, p + 1))} disabled={productPage === pageCount} className="rounded border px-3 py-2 text-sm disabled:opacity-40">Next</button>
                                    <span className="w-full text-center text-xs text-gray-500">Showing {(productPage - 1) * productsPerPage + 1}–{Math.min(productPage * productsPerPage, filteredProducts.length)} of {filteredProducts.length} products</span>
                                </nav>
                            )}
                        </div>
                    </section>

                    {/* 6. Laptop Showcase Section (Image 3 Exact Match) */}
                    <section className="showcase">
                        <img
                            className="showcase-bg-img"
                            src={showcaseCfg.image || 'public/assets/clean-laptop-scene.jpg'}
                            alt="AU Electronics Workstation"
                        />
                        <div className="showcase-bg-gradient"></div>
                        <div className="container-au">
                            <div className="showcase-copy">
                                <div className="eyebrow">{showcaseCfg.eyebrow}</div>
                                <h2>
                                    {(showcaseCfg.title || '').split('\n').map((line, i) => (
                                        <React.Fragment key={i}>{i > 0 && <br />}{line}</React.Fragment>
                                    ))}
                                </h2>
                                <p>{showcaseCfg.copy}</p>
                                <button
                                    className="btn-showroom"
                                    onClick={() => goToCatalog(showcaseCfg.ctaCategory || 'laptops')}
                                >
                                    {showcaseCfg.ctaText || 'Explore Laptops'} &rarr;
                                </button>
                            </div>
                        </div>
                        <span className="hero-caption">{showcaseCfg.caption}</span>
                    </section>

                    {/* 7. Campaign Banner (Image 4 Match) */}
                    <div className="container-au campaign">
                        <div>
                            <div className="section-kicker">{campaignCfg.kicker}</div>
                            <h2>{campaignCfg.title}</h2>
                            <p>{campaignCfg.copy}</p>
                        </div>
                        <button
                            className="btn-stay-loop"
                            onClick={() => setAlertsOpen(true)}
                        >
                            {campaignCfg.ctaText || 'Stay in the loop'} ↗
                        </button>
                    </div>

                    {/* 8. Trust Grid (Image 4 Match) */}
                    <section className="section container-au">
                        <div className="section-kicker">THE AU ELECTRONICS EXPERIENCE</div>
                        <h2 className="trust-title">Great technology. A personal touch.</h2>
                        <div className="trust-grid">
                            <div className="trust-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <h3>Product confidence</h3>
                                <p>Ask our team about product authenticity and specifications.</p>
                            </div>
                            <div className="trust-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <h3>Payment options</h3>
                                <p>Pay by card, MTN MoMo or Airtel Money, or with cash on delivery.</p>
                                <button type="button" onClick={() => setLegalModal('payment')} className="inline-block mt-2 bg-transparent border-none p-0 text-sm font-semibold underline underline-offset-4 hover:text-[#F5A623] transition-colors">How to pay</button>
                            </div>
                            <div className="trust-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                <h3>Across Rwanda</h3>
                                <p>2,000 RWF in Kigali, 5,000 RWF to main towns in each province, or free showroom pickup.</p>
                                <button type="button" onClick={() => setLegalModal('delivery')} className="inline-block mt-2 bg-transparent border-none p-0 text-sm font-semibold underline underline-offset-4 hover:text-[#F5A623] transition-colors">Delivery details</button>
                            </div>
                            <div className="trust-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <h3>Let’s talk technology</h3>
                                <p>Connect with our team to find your next device.</p>
                            </div>
                        </div>
                    </section>

                    {/* 10. Social Section (Image 4 Match) */}
                    <section className="social-section">
                        <div className="container-au social-inner">
                            <div>
                                <div className="section-kicker">A LITTLE CLOSER TO AU</div>
                                <h2>Follow the extraordinary.</h2>
                                <p>Fresh perspectives. New discoveries. Find us on social.</p>
                            </div>
                            <div className="social-links">
                                <a className="social-link" href={contactCfg.instagram || 'https://www.instagram.com/au_electronicis/'} target="_blank" rel="noreferrer">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className="w-5 h-5"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                                    Instagram ↗
                                </a>
                                <a className="social-link" href={contactCfg.tiktok || 'https://www.tiktok.com/@au_electronics'} target="_blank" rel="noreferrer">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className="w-5 h-5"><path d="M14 3v12a4 4 0 1 1-4-4M14 3c0 4 3 6 6 6"></path></svg>
                                    TikTok ↗
                                </a>
                            </div>
                        </div>
                    </section>

                    {/* 11. Footer */}
                    <footer>
                        <div className="container-au">
                            <div className="footer-grid">
                                <div className="footer-brand">
                                    <img
                                        src={siteSettings.logo || 'public/assets/au-electronics-logo.png'}
                                        alt={siteSettings.brandName || 'AU Electronics'}
                                    />
                                    <p>
                                        Beyond the Best.<br />
                                        Technology for the way you live.<br />
                                        {contactCfg.address}
                                    </p>
                                </div>
                                <div>
                                    <h3>Explore</h3>
                                    <a href="#" onClick={(e) => { e.preventDefault(); goToCatalog('phones'); }}>Phones</a>
                                    <a href="#" onClick={(e) => { e.preventDefault(); goToCatalog('electronics-hub'); }}>Electronics</a>
                                    <a href="#" onClick={(e) => { e.preventDefault(); goToCatalog('accessories'); }}>Accessories</a>
                                    <a href="#" onClick={(e) => { e.preventDefault(); setAccountOpen(true); }}>{currentUser ? 'My Account' : 'Customer Sign In'}</a>
                                </div>
                                <div>
                                    <h3>Here to help</h3>
                                    <a href="#" onClick={(e) => { e.preventDefault(); setTrackingOpen(true); }}>Track My Order</a>
                                    <a href="#" onClick={(e) => { e.preventDefault(); setLegalModal('delivery'); }}>Delivery Information</a>
                                    <a href="#" onClick={(e) => { e.preventDefault(); setLegalModal('payment'); }}>Payment Information</a>
                                </div>
                                <div>
                                    <h3>Stay connected</h3>
                                    <a href={contactCfg.instagram} target="_blank" rel="noreferrer">Instagram ↗</a>
                                    <a href={contactCfg.tiktok} target="_blank" rel="noreferrer">TikTok ↗</a>
                                    <a href={`tel:+${contactCfg.whatsapp}`}>Call {contactCfg.phone}</a>
                                    <a href={`https://wa.me/${contactCfg.whatsapp}`} target="_blank" rel="noreferrer">WhatsApp ↗</a>
                                    <span className="contact-line">{contactCfg.address}</span>
                                </div>
                            </div>

                            <div className="footer-bottom">
                                <span>© 2026 {siteSettings.brandName || 'AU Electronics'} Ltd. All rights reserved.</span>
                                <div className="flex gap-6">
                                    <button onClick={() => setLegalModal('privacy')} className="bg-transparent border-none text-inherit hover:text-[#F5A623] transition-colors">Privacy policy</button>
                                    <button onClick={() => setLegalModal('terms')} className="bg-transparent border-none text-inherit hover:text-[#F5A623] transition-colors">Terms &amp; conditions</button>
                                    <span>Kigali, Rwanda</span>
                                </div>
                            </div>
                        </div>
                    </footer>

                    {/* ================= MODALS & ACTIVE FUNCTIONALITY ================= */}

                    {/* SHOPPING BAG DRAWER */}
                    {cartOpen && (
                        <div className="fixed inset-0 z-50 bg-black/60 flex justify-end backdrop-blur-sm">
                            <div className="w-full max-w-md bg-white h-full flex flex-col justify-between shadow-2xl p-6">
                                <div className="flex justify-between items-center border-b border-[#E5E7EB] pb-4">
                                    <h3 className="font-bold text-base text-foreground">Your Cart ({cartCount})</h3>
                                    <button onClick={() => setCartOpen(false)} className="text-xl text-[#9CA3AF] hover:text-black">✕</button>
                                </div>

                                <div className="flex-1 overflow-y-auto py-4 space-y-3">
                                    {cart.length === 0 ? (
                                        <div className="text-center py-16 text-sm text-[#9CA3AF]">
                                            Your bag is empty.
                                        </div>
                                    ) : (
                                        cart.map(i => (
                                            <div key={cartLineKey(i.product)} className="cart-row">
                                                <img src={i.product.image} alt={i.product.name} />
                                                <div className="flex-1">
                                                    <h4 className="text-xs font-bold text-foreground">{i.product.name}</h4>
                                                    {i.product.variant_label && <div className="text-[11px] text-gray-600 mt-1">{i.product.variant_label}</div>}
                                                    <div className="text-xs text-[#F5A623] font-extrabold mt-1">{formatRWF(i.product.price)} each</div>
                                                    <div className="text-[11px] font-semibold text-gray-700 mt-1">Line total: {formatRWF(i.product.price * i.quantity)}</div>
                                                    <div className="flex items-center gap-2 mt-2">
                                                        <button aria-label={`Decrease ${i.product.name} quantity`} onClick={() => changeQty(cartLineKey(i.product), -1)} className="w-7 h-7 border rounded text-xs">−</button>
                                                        <span className="text-xs font-bold px-1">{i.quantity}</span>
                                                        <button aria-label={`Increase ${i.product.name} quantity`} disabled={i.quantity >= i.product.stock} onClick={() => changeQty(cartLineKey(i.product), 1)} className="w-7 h-7 border rounded text-xs disabled:opacity-40">+</button>
                                                    </div>
                                                </div>
                                                <button onClick={() => changeQty(cartLineKey(i.product), -i.quantity)} className="text-xs text-[#9CA3AF] hover:text-red-500">✕</button>
                                            </div>
                                        ))
                                    )}
                                </div>

                                {cart.length > 0 && (
                                    <div className="border-t border-[#E5E7EB] pt-4 space-y-3">
                                        <div className="flex gap-2">
                                            <input
                                                type="text"
                                                placeholder="Coupon code"
                                                value={coupon}
                                                onChange={(e) => { setCoupon(e.target.value); setAppliedCoupon(null); }}
                                                className="border border-[#E5E7EB] rounded px-3 py-1.5 text-xs flex-1 uppercase"
                                            />
                                            <button onClick={applyCoupon} className="bg-[#18181B] text-white text-xs font-bold px-3 py-1.5 rounded">
                                                Apply
                                            </button>
                                        </div>

                                        <div className="space-y-1 text-xs text-[#6B7280]">
                                            <div className="flex justify-between">
                                                <span>Subtotal</span>
                                                <span className="font-bold text-foreground">{formatRWF(subtotal)}</span>
                                            </div>
                                            {discount > 0 && (
                                                <div className="flex justify-between text-emerald-600 font-bold">
                                                    <span>Coupon {appliedCoupon?.code}</span>
                                                    <span>-{formatRWF(discount)}</span>
                                                </div>
                                            )}
                                            <div className="flex justify-between">
                                                <span>Estimated Kigali Delivery</span>
                                                {freeDelivery
                                                    ? <span className="text-emerald-600 font-bold">FREE with {appliedCoupon.code}</span>
                                                    : <span>2,000 RWF</span>}
                                            </div>
                                            <div className="flex justify-between text-sm font-extrabold text-foreground pt-2 border-t">
                                                <span>Total</span>
                                                <span className="text-[#F5A623]">{formatRWF(Math.max(0, subtotal - discount + (freeDelivery ? 0 : 2000)))}</span>
                                            </div>
                                        </div>

                                        <button
                                            onClick={() => {
                                                setCartOpen(false);
                                                setCheckoutOpen(true);
                                            }}
                                            className="w-full bg-[#18181B] text-white hover:bg-black font-bold py-3 rounded text-xs transition-colors"
                                        >
                                            Continue to checkout · {cartCount} item{cartCount === 1 ? '' : 's'} &rarr;
                                        </button>
                                    </div>
                                )}
                            </div>
                        </div>
                    )}

                    {/* PRODUCT DETAIL MODAL */}
                    {selectedProduct && (
                        <div className="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4 backdrop-blur-sm">
                            <div className="bg-white rounded-lg max-w-xl w-full p-6 relative shadow-2xl space-y-4">
                                <button onClick={() => setSelectedProduct(null)} className="absolute top-4 right-4 text-xl text-[#9CA3AF] hover:text-black">✕</button>
                                <div className="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                                    <div className="bg-[#F9FAFB] rounded p-6 aspect-square flex items-center justify-center border border-[#E5E7EB]">
                                        <img src={selectedProduct.image} alt={selectedProduct.name} className="w-full h-full object-contain mix-blend-multiply" />
                                    </div>
                                    <div className="space-y-3">
                                        <div className="flex items-center justify-between">
                                            <span className="text-[10px] font-bold text-[#F5A623] uppercase tracking-wider">{selectedProduct.brand} · {selectedProduct.category}</span>
                                        </div>
                                        <h3 className="text-base font-bold text-foreground">{selectedProduct.name}</h3>
                                        <p className="text-xs text-[#6B7280]">{selectedVariant ? `${selectedVariant.storage} · ${selectedVariant.color} · ${selectedProduct.specs.replace(/^\d+\s*GB\s*[·•]\s*[^·•]+\s*[·•]\s*/, '')}` : selectedProduct.specs}</p>
                                        {selectedProduct.variants?.length > 0 && (
                                            <div className="space-y-3 pt-1">
                                                <div>
                                                    <div className="mb-1.5 text-xs font-bold text-gray-700">Color: {selectedVariant?.color}</div>
                                                    <div className="flex flex-wrap gap-2">
                                                        {[...new Map(selectedProduct.variants.map(v => [v.color, v])).values()].map(colorOption => {
                                                            const active = selectedVariant?.color === colorOption.color;
                                                            const match = selectedProduct.variants.filter(v => v.color === colorOption.color && v.storage === selectedVariant?.storage);
                                                            return <button type="button" key={colorOption.color} aria-pressed={active} onClick={() => setSelectedVariantId((match.find(v => Number(v.stock) > 0) || match[0])?.id || selectedVariantId)} className={`flex items-center gap-2 rounded border px-2.5 py-1.5 text-xs ${active ? 'border-[#F04B3A] ring-1 ring-[#F04B3A]' : 'border-gray-300'}`}>
                                                                <span className="h-4 w-4 rounded-full border border-black/15" style={{backgroundColor: colorOption.color_hex}} />{colorOption.color}
                                                            </button>;
                                                        })}
                                                    </div>
                                                </div>
                                                <div>
                                                    <div className="mb-1.5 text-xs font-bold text-gray-700">Storage</div>
                                                    <div className="flex flex-wrap gap-2">
                                                        {[...new Set(selectedProduct.variants.map(v => v.storage))].map(storage => {
                                                            const active = selectedVariant?.storage === storage;
                                                            const match = selectedProduct.variants.filter(v => v.storage === storage && v.color === selectedVariant?.color);
                                                            return <button type="button" key={storage} aria-pressed={active} onClick={() => setSelectedVariantId((match.find(v => Number(v.stock) > 0) || match[0])?.id || selectedVariantId)} className={`rounded border px-3 py-2 text-xs font-semibold ${active ? 'border-[#F04B3A] bg-rose-50 text-[#F04B3A]' : 'border-gray-300 text-gray-700'}`}>{storage}</button>;
                                                        })}
                                                    </div>
                                                </div>
                                            </div>
                                        )}
                                        <div className="flex items-baseline gap-2 text-xl font-extrabold text-foreground">
                                            {formatRWF(selectedVariant?.price ?? selectedProduct.price)}
                                            {!selectedVariant && selectedProduct.compare_at_price > selectedProduct.price && <s className="text-sm font-medium text-gray-400">{formatRWF(selectedProduct.compare_at_price)}</s>}
                                        </div>
                                        <p className="text-xs text-[#6B7280] leading-relaxed">{selectedProduct.description}</p>
                                        <div className={`text-xs font-semibold pt-2 border-t ${(selectedVariant?.stock ?? selectedProduct.stock) > 0 ? 'text-emerald-700' : 'text-red-600'}`}>
                                            {(selectedVariant?.stock ?? selectedProduct.stock) > 0
                                                ? '✓ In stock · Order online for delivery'
                                                : '✕ Currently out of stock'}
                                        </div>
                                        <div className="flex gap-2">
                                            <button
                                                disabled={(selectedVariant?.stock ?? selectedProduct.stock) <= 0}
                                                onClick={() => {
                                                    addToCart(selectedProduct, selectedVariant);
                                                    setSelectedProduct(null);
                                                }}
                                                className="flex-1 bg-[#F04B3A] hover:bg-[#DD3F30] text-white font-bold py-2.5 rounded text-xs disabled:opacity-40"
                                            >
                                                {(selectedVariant?.stock ?? selectedProduct.stock) > 0 ? 'Add to cart' : 'Out of Stock'}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* CHECKOUT MODAL */}
                    {checkoutOpen && (
                        <CheckoutDialog
                            cart={cart}
                            subtotal={subtotal}
                            discount={discount}
                            couponCode={discount > 0 ? appliedCoupon.code : ''}
                            freeDelivery={freeDelivery}
                            currentUser={currentUser}
                            onClose={() => setCheckoutOpen(false)}
                            onSuccess={(order) => {
                                setConfirmedOrder(order);
                                setCheckoutOpen(false);
                                setCart([]);
                                setAppliedCoupon(null);
                                setCoupon('');
                                loadProducts();
                            }}
                        />
                    )}

                    {/* ORDER CONFIRMATION MODAL */}
                    {confirmedOrder && (
                        <div className="fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4 backdrop-blur-sm">
                            <div className="bg-white rounded-lg max-w-md w-full p-6 text-center space-y-4 shadow-2xl">
                                <div className="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 text-2xl flex items-center justify-center mx-auto">✓</div>
                                <h3 className="text-lg font-bold text-foreground">Order Successfully Placed!</h3>
                                <p className="text-xs text-[#6B7280]">
                                    Order Reference: <strong className="text-black font-extrabold select-all">{confirmedOrder.order_ref}</strong>
                                </p>
                                <div className="bg-[#F9FAFB] border border-[#E5E7EB] p-3 rounded text-left text-xs space-y-1">
                                    <div><strong>Name:</strong> {confirmedOrder.customer_name}</div>
                                    <div><strong>Phone:</strong> {confirmedOrder.customer_phone}</div>
                                    <div><strong>Delivery:</strong> {confirmedOrder.delivery_district} · {confirmedOrder.delivery_address}</div>
                                    <div><strong>Total:</strong> {formatRWF(confirmedOrder.total_amount)}</div>
                                    <div><strong>Payment:</strong> {confirmedOrder.payment_method} ({confirmedOrder.payment_status})</div>
                                </div>
                                <div className="flex gap-2">
                                    <a
                                        href={`https://wa.me/${contactCfg.whatsapp}?text=Hello%20AU%20Electronics%2C%20I%20placed%20order%20${confirmedOrder.order_ref}.`}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="flex-1 bg-emerald-600 text-white font-bold text-xs py-2.5 rounded text-center"
                                    >
                                        Message us on WhatsApp
                                    </a>
                                    <button
                                        onClick={() => {
                                            setConfirmedOrder(null);
                                            setTrackingOpen(true);
                                        }}
                                        className="flex-1 bg-[#18181B] text-white font-bold text-xs py-2.5 rounded"
                                    >
                                        Track Order
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* TRACKING MODAL */}
                    {trackingOpen && (
                        <TrackingDialog onClose={() => setTrackingOpen(false)} />
                    )}
                    {/* MATCHMAKER MODAL */}
                    {matchmakerOpen && (
                        <MatchmakerDialog
                            products={products}
                            onClose={() => setMatchmakerOpen(false)}
                            onAdd={(p) => {
                                addToCart(p);
                                setMatchmakerOpen(false);
                            }}
                        />
                    )}

                    {/* STAY IN THE LOOP MODAL */}
                    {alertsOpen && (
                        <StayInLoopDialog onClose={() => setAlertsOpen(false)} />
                    )}

                    {/* LEGAL / POLICY MODAL */}
                    {legalModal && (
                        <div className="fixed inset-0 z-[60] bg-black/75 flex items-center justify-center p-4 backdrop-blur-sm">
                            <div className="bg-white rounded-lg max-w-lg w-full p-6 relative shadow-2xl space-y-3 text-xs leading-relaxed max-h-[90vh] overflow-y-auto">
                                <button onClick={() => setLegalModal(null)} className="absolute top-4 right-4 text-xl text-[#9CA3AF]">✕</button>
                                <h3 className="text-base font-bold border-b pb-2">
                                    {{ privacy: 'Privacy Policy — AU Electronics Ltd', terms: 'Terms & Conditions — AU Electronics Ltd', payment: 'Payment Information', delivery: 'Delivery Information' }[legalModal]}
                                </h3>
                                {legalModal === 'payment' ? (
                                    <div className="space-y-3 text-[#4B5563]">
                                        <p>Choose how to pay at checkout:</p>
                                        <div className="border rounded p-3"><strong className="block text-foreground">Mobile money</strong>MTN MoMo or Airtel Money, paid online through NardoPay.</div>
                                        <div className="border rounded p-3"><strong className="block text-foreground">Card</strong>Visa or Mastercard, paid online through NardoPay.</div>
                                        <div className="border rounded p-3"><strong className="block text-foreground">Cash on delivery</strong>Pay when your order arrives. There is no extra payment fee.</div>
                                        <p><strong>Online payment fee:</strong> NardoPay adds its own processing fee to card and mobile money payments. You see the full amount before you pay.</p>
                                        <p><strong>After you pay:</strong> we confirm the payment with NardoPay before your order is marked paid. Use your order reference and phone number to check it.</p>
                                        <button type="button" onClick={() => { setLegalModal(null); setTrackingOpen(true); }} className="w-full bg-[#18181B] text-white font-bold py-2.5 rounded">Track my order</button>
                                    </div>
                                ) : legalModal === 'delivery' ? (
                                    <div className="space-y-3 text-[#4B5563]">
                                        <p>Choose your area at checkout and the fee is added to your total:</p>
                                        <div className="border rounded divide-y">
                                            <div className="flex justify-between gap-4 p-3"><span>Kigali: Gasabo, Kicukiro and Nyarugenge</span><strong className="shrink-0 text-foreground">2,000 RWF</strong></div>
                                            <div className="flex justify-between gap-4 p-3"><span>Musanze, Rubavu, Huye and Rwamagana / Kayonza</span><strong className="shrink-0 text-foreground">5,000 RWF</strong></div>
                                            <div className="flex justify-between gap-4 p-3"><span>Showroom pickup: {contactCfg.address}</span><strong className="shrink-0 text-foreground">Free</strong></div>
                                        </div>
                                        <p>Give a phone number that is switched on, so we can reach you about your delivery. You can follow your order with its reference and that phone number.</p>
                                        <button type="button" onClick={() => { setLegalModal(null); setTrackingOpen(true); }} className="w-full bg-[#18181B] text-white font-bold py-2.5 rounded">Track my order</button>
                                    </div>
                                ) : legalModal === 'privacy' ? (
                                    <div className="space-y-2 text-[#4B5563]">
                                        <p>AU Electronics Ltd ({contactCfg.address}) respects your privacy and handles personal data in line with Rwanda's Law N° 058/2021 on the protection of personal data and privacy.</p>
                                        <p><strong>What we collect:</strong> your name, phone number, email address, district and delivery address when you create an account or place an order, and the items you order.</p>
                                        <p><strong>Why:</strong> only to process and deliver your orders, confirm payments, and contact you about your order.</p>
                                        <p><strong>Who we share it with:</strong> NardoPay (only for online card or mobile-money payments) and the courier delivering your order. We never sell your data.</p>
                                        <p><strong>How we protect it:</strong> passwords are stored only as secure one-way hashes, sign-in is protected against repeated guessing, and only authorised staff can see orders.</p>
                                        <p><strong>Cookies and storage:</strong> we use one session cookie to keep you signed in, and your browser's storage to remember your bag and wishlist. We do not use advertising or tracking cookies.</p>
                                        <p><strong>Your rights:</strong> you can view and correct your details under My Account, and ask us to delete your account by contacting {contactCfg.email} or {contactCfg.phone}.</p>
                                    </div>
                                ) : (
                                    <div className="space-y-2 text-[#4B5563]">
                                        <p><strong>Accounts:</strong> you must give true details and keep your password private. You are responsible for orders placed from your account. We may deactivate accounts used for fraud or abuse.</p>
                                        <p><strong>Prices and stock:</strong> prices are in Rwandan francs (RWF). An order is confirmed only after we check stock; if an item is unavailable we contact you and refund any payment.</p>
                                        <p><strong>Payment:</strong> pay online by card or mobile money through NardoPay (NardoPay adds its own fee, shown before you pay), or in cash on delivery. Online orders are processed once the payment is confirmed.</p>
                                        <p><strong>Delivery:</strong> fees are shown at checkout before you order. Someone must be reachable on the phone number given.</p>
                                        <p><strong>Warranty and product protection:</strong> products carry the manufacturer's warranty where one applies. Confirm the warranty for a specific item with us before ordering and keep your receipt.</p>
                                        <p><strong>Returns:</strong> check items when they arrive and tell us about any damage or wrong item straight away. Contact {contactCfg.phone} to arrange a return or exchange.</p>
                                        <p><strong>Coupons:</strong> a coupon applies only to the products it names and cannot be exchanged for cash.</p>
                                    </div>
                                )}
                            </div>
                        </div>
                    )}

                    {/* CUSTOMER ACCOUNT & AUTH MODAL */}
                    {accountOpen && (
                        <AccountDialog
                            currentUser={currentUser}
                            wishlistProducts={products.filter(p => wishlist.includes(p.id))}
                            onAuthSuccess={(user, adminFlag) => {
                                setCurrentUser(user);
                                setIsAdmin(Boolean(adminFlag));
                            }}
                            onLogout={handleLogout}
                            onAddToCart={addToCart}
                            onToggleWishlist={toggleWishlist}
                            onClose={() => setAccountOpen(false)}
                            onShowLegal={setLegalModal}
                            onToast={showToast}
                        />
                    )}

                    {/* ADMIN DASHBOARD MODAL */}
                    {adminOpen && (
                        <AdminDialog
                            products={products}
                            siteSettings={siteSettings}
                            isAdmin={isAdmin}
                            initialTab={adminInitialTab}
                            onAdminUnlock={() => { setIsAdmin(true); loadSession(); }}
                            onAdminExpired={() => { setIsAdmin(false); setCurrentUser(null); }}
                            onSettingsSaved={(newCfg) => setSiteSettings(newCfg)}
                            onClose={() => setAdminOpen(false)}
                            onRefresh={loadProducts}
                            onToast={showToast}
                        />
                    )}
                </div>
            );
        }

        // ================= REUSABLE MEDIA PICKER / UPLOADER =================

        function ImageField({ label, value, onChange, onToast }) {
            const [uploading, setUploading] = useState(false);
            const [galleryOpen, setGalleryOpen] = useState(false);
            const [gallery, setGallery] = useState([]);

            const handleFile = async (e) => {
                const file = e.target.files?.[0];
                if (!file) return;
                setUploading(true);
                try {
                    const fd = new FormData();
                    fd.append('image', file);
                    const res = await fetch('api/upload.php', { method: 'POST', body: fd });
                    const d = await res.json();
                    if (d.status === 'success' && d.path) {
                        onChange(d.path);
                        onToast && onToast('Image uploaded!');
                    } else {
                        alert(d.message || 'Image upload failed.');
                    }
                } catch (err) {
                    alert('Upload error.');
                } finally {
                    setUploading(false);
                    e.target.value = '';
                }
            };

            const openGallery = async () => {
                if (!galleryOpen) {
                    try {
                        const res = await fetch('api/upload.php');
                        const d = await res.json();
                        if (d.status === 'success') setGallery(d.images || []);
                    } catch (e) {}
                }
                setGalleryOpen(!galleryOpen);
            };

            return (
                <div className="space-y-1.5 border rounded p-2.5 bg-white">
                    {label && <div className="text-[11px] font-bold text-gray-700">{label}</div>}
                    <div className="flex items-center gap-2.5">
                        <div className="w-14 h-14 border rounded bg-[#F9FAFB] flex items-center justify-center overflow-hidden shrink-0">
                            {value ? (
                                <img src={value} alt="Preview" className="w-full h-full object-contain" />
                            ) : (
                                <span className="text-[10px] text-gray-400">No img</span>
                            )}
                        </div>
                        <div className="flex-1 space-y-1.5 min-w-0">
                            <input
                                type="text"
                                value={value || ''}
                                onChange={(e) => onChange(e.target.value)}
                                placeholder="public/assets/... or image URL"
                                className="w-full border p-1.5 rounded text-[11px]"
                            />
                            <div className="flex flex-wrap gap-1.5">
                                <label className="cursor-pointer bg-[#18181B] text-white px-2.5 py-1 rounded text-[10px] font-bold hover:opacity-90">
                                    {uploading ? 'Uploading...' : 'Upload Picture'}
                                    <input type="file" accept="image/*" onChange={handleFile} className="hidden" disabled={uploading} />
                                </label>
                                <button type="button" onClick={openGallery} className="border px-2.5 py-1 rounded text-[10px] font-semibold bg-gray-50 hover:bg-gray-100">
                                    {galleryOpen ? 'Hide Gallery' : 'Choose Existing Asset'}
                                </button>
                            </div>
                        </div>
                    </div>
                    {galleryOpen && (
                        <div className="grid grid-cols-5 sm:grid-cols-8 gap-1.5 pt-2 border-t max-h-40 overflow-y-auto">
                            {gallery.map(img => (
                                <button
                                    type="button"
                                    key={img.path}
                                    onClick={() => { onChange(img.path); setGalleryOpen(false); }}
                                    title={img.name}
                                    className={`border rounded p-1 bg-[#F9FAFB] hover:border-[#F5A623] ${value === img.path ? 'ring-2 ring-[#F5A623]' : ''}`}
                                >
                                    <img src={img.path} alt={img.name} className="w-full h-10 object-contain" />
                                </button>
                            ))}
                        </div>
                    )}
                </div>
            );
        }

        // ================= CUSTOMER ACCOUNT & AUTH DIALOG =================

        function AccountDialog({ currentUser, wishlistProducts, onAuthSuccess, onLogout, onAddToCart, onToggleWishlist, onClose, onToast, onShowLegal }) {
            const [authTab, setAuthTab] = useState('login');
            const [dashTab, setDashTab] = useState('orders');
            const [email, setEmail] = useState('');
            const [password, setPassword] = useState('');
            const [regData, setRegData] = useState({ full_name: '', email: '', phone: '', district: 'Gasabo', address: '', password: '', password_confirm: '', accept_terms: false });
            const [busy, setBusy] = useState(false);
            const [err, setErr] = useState('');
            const [myOrders, setMyOrders] = useState([]);
            const [profileForm, setProfileForm] = useState({
                full_name: currentUser?.full_name || '',
                phone: currentUser?.phone || '',
                district: currentUser?.district || 'Gasabo',
                address: currentUser?.address || ''
            });

            useEffect(() => {
                if (currentUser) {
                    setProfileForm({
                        full_name: currentUser.full_name || '',
                        phone: currentUser.phone || '',
                        district: currentUser.district || 'Gasabo',
                        address: currentUser.address || ''
                    });
                    fetchMyOrders();
                }
            }, [currentUser]);

            const fetchMyOrders = async () => {
                try {
                    const res = await fetch('api/auth.php?action=my_orders');
                    const d = await res.json();
                    if (d.status === 'success') setMyOrders(d.orders || []);
                } catch (e) {}
            };

            const submitLogin = async (e) => {
                e.preventDefault();
                setErr('');
                setBusy(true);
                try {
                    const res = await fetch('api/auth.php?action=login', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ email, password })
                    });
                    const d = await res.json();
                    if (d.status === 'success' && d.user) {
                        onAuthSuccess(d.user, d.is_admin);
                        onToast(`Welcome back, ${d.user.full_name}!`);
                    } else {
                        setErr(d.message || 'Sign in failed.');
                    }
                } catch (e) {
                    setErr('Network error while signing in.');
                } finally {
                    setBusy(false);
                }
            };

            const submitRegister = async (e) => {
                e.preventDefault();
                setErr('');
                // Quick checks here for instant feedback; the server checks everything again.
                if (regData.password.length < 8 || !/[A-Za-z]/.test(regData.password) || !/\d/.test(regData.password)) {
                    setErr('Your password must be at least 8 characters and contain a letter and a number.');
                    return;
                }
                if (regData.password !== regData.password_confirm) {
                    setErr('The two passwords do not match.');
                    return;
                }
                if (!regData.accept_terms) {
                    setErr('Please accept the Terms & Conditions and Privacy Policy.');
                    return;
                }
                setBusy(true);
                try {
                    const res = await fetch('api/auth.php?action=register', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(regData)
                    });
                    const d = await res.json();
                    if (d.status === 'success' && d.user) {
                        onAuthSuccess(d.user, d.is_admin);
                        onToast('Account created & signed in!');
                    } else {
                        setErr(d.message || 'Registration failed.');
                    }
                } catch (e) {
                    setErr('Network error while creating account.');
                } finally {
                    setBusy(false);
                }
            };

            const saveProfile = async (e) => {
                e.preventDefault();
                setBusy(true);
                try {
                    const res = await fetch('api/auth.php', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(profileForm)
                    });
                    const d = await res.json();
                    if (d.status === 'success' && d.user) {
                        onAuthSuccess(d.user, d.user.role === 'admin');
                        onToast('Profile updated!');
                    } else {
                        alert(d.message || 'Could not save profile.');
                    }
                } finally {
                    setBusy(false);
                }
            };

            return (
                <div className="fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4 backdrop-blur-sm">
                    <div className="bg-white rounded-lg max-w-2xl w-full p-6 space-y-4 relative shadow-2xl max-h-[88vh] overflow-y-auto">
                        <button onClick={onClose} className="absolute top-4 right-4 text-xl text-[#9CA3AF] hover:text-black">✕</button>

                        {!currentUser ? (
                            <div className="space-y-4">
                                <div className="flex gap-2 border-b pb-3 pr-8">
                                    <button onClick={() => { setAuthTab('login'); setErr(''); }} className={`px-4 py-1.5 rounded text-xs font-bold ${authTab === 'login' ? 'bg-[#18181B] text-white' : 'bg-gray-100 text-gray-700'}`}>
                                        Sign In
                                    </button>
                                    <button onClick={() => { setAuthTab('register'); setErr(''); }} className={`px-4 py-1.5 rounded text-xs font-bold ${authTab === 'register' ? 'bg-[#18181B] text-white' : 'bg-gray-100 text-gray-700'}`}>
                                        Create Customer Account
                                    </button>
                                </div>

                                {authTab === 'login' ? (
                                    <form onSubmit={submitLogin} className="space-y-3 text-xs max-w-md mx-auto py-2">
                                        {err && <div className="p-2 bg-red-50 border border-red-200 text-red-700 rounded">{err}</div>}
                                        <div>
                                            <label className="block font-semibold mb-1">Email or Phone Number</label>
                                            <input type="text" required placeholder="Email or phone number" value={email} onChange={e=>setEmail(e.target.value)} className="w-full border p-2 rounded" />
                                        </div>
                                        <div>
                                            <label className="block font-semibold mb-1">Password</label>
                                            <input type="password" required placeholder="••••••••" value={password} onChange={e=>setPassword(e.target.value)} className="w-full border p-2 rounded" />
                                        </div>
                                        <button type="submit" disabled={busy} className="w-full bg-[#18181B] text-white font-bold py-2.5 rounded">
                                            {busy ? 'Signing In...' : 'Sign In'}
                                        </button>
                                    </form>
                                ) : (
                                    <form onSubmit={submitRegister} className="space-y-3 text-xs max-w-md mx-auto py-2">
                                        {err && <div className="p-2 bg-red-50 border border-red-200 text-red-700 rounded">{err}</div>}
                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                            <div>
                                                <label className="block font-semibold mb-1">Full Name *</label>
                                                <input type="text" required minLength={2} maxLength={100} autoComplete="name" value={regData.full_name} onChange={e=>setRegData({...regData, full_name: e.target.value})} className="w-full border p-2 rounded" />
                                            </div>
                                            <div>
                                                <label className="block font-semibold mb-1">Phone (MTN / Airtel) *</label>
                                                <input type="tel" required placeholder="078..." maxLength={16} autoComplete="tel" value={regData.phone} onChange={e=>setRegData({...regData, phone: e.target.value})} className="w-full border p-2 rounded" />
                                            </div>
                                        </div>
                                        <div>
                                            <label className="block font-semibold mb-1">Email Address *</label>
                                            <input type="email" required maxLength={128} autoComplete="email" value={regData.email} onChange={e=>setRegData({...regData, email: e.target.value})} className="w-full border p-2 rounded" />
                                        </div>
                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                            <div>
                                                <label className="block font-semibold mb-1">Default District</label>
                                                <select value={regData.district} onChange={e=>setRegData({...regData, district: e.target.value})} className="w-full border p-2 rounded">
                                                    <option value="Gasabo">Gasabo</option>
                                                    <option value="Kicukiro">Kicukiro</option>
                                                    <option value="Nyarugenge">Nyarugenge</option>
                                                    <option value="Musanze">Musanze</option>
                                                    <option value="Rubavu">Rubavu</option>
                                                    <option value="Huye">Huye</option>
                                                    <option value="Rwamagana">Rwamagana</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label className="block font-semibold mb-1">Street / Landmark</label>
                                                <input type="text" placeholder="e.g. KG 14 Ave" value={regData.address} onChange={e=>setRegData({...regData, address: e.target.value})} className="w-full border p-2 rounded" />
                                            </div>
                                        </div>
                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                            <div>
                                                <label className="block font-semibold mb-1">Password *</label>
                                                <input type="password" required minLength={8} maxLength={72} autoComplete="new-password" value={regData.password} onChange={e=>setRegData({...regData, password: e.target.value})} className="w-full border p-2 rounded" />
                                            </div>
                                            <div>
                                                <label className="block font-semibold mb-1">Confirm Password *</label>
                                                <input type="password" required minLength={8} maxLength={72} autoComplete="new-password" value={regData.password_confirm} onChange={e=>setRegData({...regData, password_confirm: e.target.value})} className="w-full border p-2 rounded" />
                                            </div>
                                        </div>
                                        <p className="text-[11px] text-gray-500">At least 8 characters, with at least one letter and one number.</p>
                                        <label className="flex items-start gap-2 text-[11px] text-gray-700">
                                            <input type="checkbox" required checked={regData.accept_terms} onChange={e=>setRegData({...regData, accept_terms: e.target.checked})} className="mt-0.5" />
                                            <span>I agree to the <button type="button" onClick={() => onShowLegal && onShowLegal('terms')} className="underline font-semibold">Terms &amp; Conditions</button> and the <button type="button" onClick={() => onShowLegal && onShowLegal('privacy')} className="underline font-semibold">Privacy Policy</button>.</span>
                                        </label>
                                        <button type="submit" disabled={busy} className="w-full bg-[#18181B] text-white font-bold py-2.5 rounded">
                                            {busy ? 'Creating Account...' : 'Create Account & Sign In'}
                                        </button>
                                    </form>
                                )}
                            </div>
                        ) : (
                            <div className="space-y-4 text-xs">
                                <div className="flex flex-wrap items-center justify-between gap-3 border-b pb-3 pr-8">
                                    <div>
                                        <div className="flex items-center gap-2">
                                            <h3 className="text-base font-bold">{currentUser.full_name}</h3>

                                        </div>
                                        <div className="text-[#6B7280]">{currentUser.email} · {currentUser.phone}</div>
                                    </div>
                                    <div className="flex gap-2">
                                        {currentUser.role === 'admin' && (
                                            <a href="backoffice.php" className="bg-[#F5A623] text-black px-3 py-1.5 rounded font-bold">Manage Store</a>
                                        )}
                                        <button onClick={() => { onLogout(); onClose(); }} className="border px-3 py-1.5 rounded font-semibold text-red-600 hover:bg-red-50">
                                            Sign Out
                                        </button>
                                    </div>
                                </div>

                                <div className="flex gap-1.5">
                                    {[
                                        { id: 'orders', label: `My Orders (${myOrders.length})` },
                                        { id: 'profile', label: 'Profile & Address' },
                                        { id: 'wishlist', label: `Wishlist (${wishlistProducts.length})` }
                                    ].map(t => (
                                        <button
                                            key={t.id}
                                            onClick={() => setDashTab(t.id)}
                                            className={`px-3 py-1.5 rounded font-semibold ${dashTab === t.id ? 'bg-[#18181B] text-white' : 'bg-gray-100 text-gray-700'}`}
                                        >
                                            {t.label}
                                        </button>
                                    ))}
                                </div>

                                {dashTab === 'orders' ? (
                                    <div className="space-y-2 max-h-80 overflow-y-auto">
                                        {myOrders.length === 0 ? (
                                            <p className="py-8 text-center text-gray-500">You haven’t placed any orders yet.</p>
                                        ) : myOrders.map(o => (
                                            <div key={o.order_ref} className="border rounded p-3 bg-[#F9FAFB] space-y-1">
                                                <div className="flex justify-between font-bold">
                                                    <span>{o.order_ref}</span>
                                                    <span className="text-emerald-700">{o.order_status}</span>
                                                </div>
                                                <div className="text-[#6B7280]">{o.delivery_district} · {o.delivery_address}</div>
                                                {o.items && o.items.length > 0 && (
                                                    <div className="text-gray-700">{o.items.map(i => `${i.quantity}× ${i.product_name}`).join(', ')}</div>
                                                )}
                                                <div className="flex justify-between pt-1 border-t font-semibold">
                                                    <span>{o.payment_method} ({o.payment_status})</span>
                                                    <span>{formatRWF(o.total_amount)}</span>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                ) : dashTab === 'profile' ? (
                                    <form onSubmit={saveProfile} className="space-y-3 max-w-md">
                                        <div>
                                            <label className="block font-semibold mb-1">Full Name</label>
                                            <input type="text" required value={profileForm.full_name} onChange={e=>setProfileForm({...profileForm, full_name: e.target.value})} className="w-full border p-2 rounded" />
                                        </div>
                                        <div>
                                            <label className="block font-semibold mb-1">Phone Number</label>
                                            <input type="tel" required value={profileForm.phone} onChange={e=>setProfileForm({...profileForm, phone: e.target.value})} className="w-full border p-2 rounded" />
                                        </div>
                                        <div>
                                            <label className="block font-semibold mb-1">Default District</label>
                                            <select value={profileForm.district} onChange={e=>setProfileForm({...profileForm, district: e.target.value})} className="w-full border p-2 rounded">
                                                <option value="Gasabo">Gasabo</option>
                                                <option value="Kicukiro">Kicukiro</option>
                                                <option value="Nyarugenge">Nyarugenge</option>
                                                <option value="Showroom Pickup">Showroom Pickup</option>
                                                <option value="Musanze">Musanze</option>
                                                <option value="Rubavu">Rubavu</option>
                                                <option value="Huye">Huye</option>
                                                <option value="Rwamagana">Rwamagana</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label className="block font-semibold mb-1">Default Delivery Address</label>
                                            <input type="text" value={profileForm.address} onChange={e=>setProfileForm({...profileForm, address: e.target.value})} className="w-full border p-2 rounded" />
                                        </div>
                                        <button type="submit" disabled={busy} className="bg-[#18181B] text-white font-bold px-5 py-2 rounded">
                                            {busy ? 'Saving...' : 'Save Profile'}
                                        </button>
                                    </form>
                                ) : (
                                    <div className="space-y-2 max-h-80 overflow-y-auto">
                                        {wishlistProducts.length === 0 ? (
                                            <p className="py-8 text-center text-gray-500">Tap ♡ on any product card to save it here.</p>
                                        ) : wishlistProducts.map(p => (
                                            <div key={p.id} className="flex items-center justify-between gap-3 border p-2.5 rounded bg-[#F9FAFB]">
                                                <img src={p.image} alt={p.name} className="w-10 h-10 object-contain" />
                                                <div className="flex-1 min-w-0">
                                                    <div className="font-bold truncate">{p.name}</div>
                                                    <div className="text-[#6B7280]">{formatRWF(p.price)}</div>
                                                </div>
                                                <button onClick={() => { onAddToCart(p); onClose(); }} className="bg-[#F04B3A] hover:bg-[#DD3F30] text-white px-3 py-1 rounded font-bold">Add to cart</button>
                                                <button onClick={() => onToggleWishlist(p)} className="text-red-500 px-1">✕</button>
                                            </div>
                                        ))}
                                    </div>
                                )}
                            </div>
                        )}
                    </div>
                </div>
            );
        }

        // ================= SUB-DIALOGS =================

        function StayInLoopDialog({ onClose }) {
            return (
                <div className="fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4 backdrop-blur-sm">
                    <div className="bg-white rounded-lg max-w-md w-full p-6 space-y-4 relative shadow-2xl">
                        <button onClick={onClose} className="absolute top-4 right-4 text-xl text-[#9CA3AF]">✕</button>
                        <h3 className="text-base font-bold border-b pb-2">Ask about new arrivals</h3>
                        <p className="text-xs text-[#6B7280]">For current stock and new arrival information, contact the AU Electronics team directly.</p>
                        <a href="https://wa.me/250787485447?text=Hello%20AU%20Electronics%2C%20please%20share%20current%20stock%20and%20new%20arrival%20information." target="_blank" rel="noreferrer" className="block w-full bg-emerald-600 text-center text-white font-bold py-2.5 rounded text-xs">
                            Message AU Electronics on WhatsApp ↗
                        </a>
                    </div>
                </div>
            );
        }

        function CheckoutDialog({ cart, subtotal, discount, couponCode, freeDelivery, currentUser, onClose, onSuccess }) {
            const [name, setName] = useState(currentUser?.full_name || '');
            const [phone, setPhone] = useState(currentUser?.phone || '');
            const [email, setEmail] = useState(currentUser?.email || '');
            const [district, setDistrict] = useState(currentUser?.district || 'Gasabo');
            const [address, setAddress] = useState(currentUser?.address || '');
            const [pm, setPm] = useState('Cash on Delivery');
            const [momoPhone, setMomoPhone] = useState(currentUser?.phone || '');
            const [onlinePaymentAvailable, setOnlinePaymentAvailable] = useState(false);
            const [pendingOnlineOrder, setPendingOnlineOrder] = useState(null);
            const redirectingToPayment = useRef(false);
            const [loading, setLoading] = useState(false);
            const [orderError, setOrderError] = useState('');

            useEffect(() => {
                fetch('api/payments.php?action=config')
                    .then(res => res.json())
                    .then(data => {
                        const enabled = data.status === 'success' && data.online_enabled === true;
                        setOnlinePaymentAvailable(enabled);
                        if (enabled) setPm('NardoPay (Mobile Money / Card)');
                        else setPm('Cash on Delivery');
                    })
                    .catch(() => setPm('Cash on Delivery'));
            }, []);

            // Pressing Back from NardoPay can restore this page with the button still loading.
            useEffect(() => {
                const release = (e) => { if (e.persisted) { redirectingToPayment.current = false; setLoading(false); } };
                window.addEventListener('pageshow', release);
                return () => window.removeEventListener('pageshow', release);
            }, []);

            const standardFee = district === 'Showroom Pickup'
                ? 0
                : ['Gasabo', 'Kicukiro', 'Nyarugenge'].includes(district)
                    ? 2000
                    : 5000;
            // The server applies the same rule; this only shows it before ordering.
            const deliveryFee = freeDelivery ? 0 : standardFee;

            const deliveryMethod = district === 'Showroom Pickup'
                ? 'Showroom Pickup (KN 48 St)'
                : standardFee === 2000
                    ? 'Standard Kigali Courier'
                    : 'Rwanda Inter-District Express';

            const totalAmount = Math.max(0, subtotal - discount + deliveryFee);

            const startOnlinePayment = async (order) => {
                setPendingOnlineOrder(order);
                try {
                    const paymentRes = await fetch('api/payments.php?action=initialize', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ order_ref: order.order_ref })
                    });
                    const paymentData = await paymentRes.json();
                    if (paymentData.status === 'success' && paymentData.checkout_url) {
                        // Keep the button loading until NardoPay opens; release it if the redirect stalls.
                        redirectingToPayment.current = true;
                        setTimeout(() => { redirectingToPayment.current = false; setLoading(false); }, 15000);
                        window.location.assign(paymentData.checkout_url);
                        return;
                    }
                    if (paymentData.order_state === 'cancelled') setPendingOnlineOrder(null);
                    setOrderError((paymentData.message || 'Payment could not be started. Please try again.') + ' Order reference: ' + order.order_ref + '.');
                } catch(e) {
                    setOrderError('We could not reach the payment page. Your order ' + order.order_ref + ' is saved. Check your connection and tap Pay again.');
                }
            };

            const handleOrder = async () => {
                if (!name.trim() || !phone.trim() || (district !== 'Showroom Pickup' && !address.trim())) {
                    setOrderError('Please enter your name, phone number, and delivery address.');
                    return;
                }
                if (pm === 'NardoPay (Mobile Money / Card)' && !email.trim()) {
                    setOrderError('Please enter your email address for the secure payment receipt.');
                    return;
                }
                setOrderError('');
                setLoading(true);
                try {
                    if (pendingOnlineOrder) {
                        await startOnlinePayment(pendingOnlineOrder);
                        return;
                    }
                    const payload = {
                        customer_name: name.trim(),
                        customer_phone: phone.trim(),
                        customer_email: email.trim(),
                        delivery_district: district,
                        delivery_address: district === 'Showroom Pickup' ? 'KN 48 Street Showroom, Kigali' : address.trim(),
                        delivery_method: deliveryMethod,
                        delivery_fee: deliveryFee,
                        payment_method: pm,
                        payment_phone: momoPhone.trim() || phone.trim(),
                        discount: discount,
                        coupon_code: couponCode,
                        items: cart.map(i => ({
                            product_id: i.product.id,
                            variant_id: i.product.variant_id || '',
                            product_name: i.product.name,
                            price: i.product.price,
                            quantity: i.quantity
                        }))
                    };
                    const res = await fetch('api/orders.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (data.status === 'success' && data.order) {
                        if (pm === 'NardoPay (Mobile Money / Card)') {
                            await startOnlinePayment(data.order);
                            return;
                        }
                        onSuccess(data.order);
                    } else {
                        setOrderError(data.message || 'We could not place your order. Please try again.');
                    }
                } catch(e) {
                    setOrderError('We could not connect to place your order. Please check your connection and try again.');
                } finally {
                    if (!redirectingToPayment.current) setLoading(false);
                }
            };

            return (
                <div className="fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4 backdrop-blur-sm">
                    <div className="bg-white rounded-lg max-w-md w-full p-6 space-y-3 shadow-2xl relative max-h-[90vh] overflow-y-auto">
                        <button onClick={onClose} className="absolute top-4 right-4 text-xl text-[#9CA3AF]">✕</button>
                        <h3 className="text-base font-bold border-b pb-2">Checkout — Kigali &amp; Rwanda</h3>
                        <div className="space-y-3 text-xs">
                            <div className="grid grid-cols-2 gap-2">
                                <div>
                                    <label className="block font-semibold mb-1">Full Name *</label>
                                    <input type="text" placeholder="e.g. Alain M." value={name} onChange={e=>setName(e.target.value)} className="w-full border p-2 rounded" />
                                </div>
                                <div>
                                    <label className="block font-semibold mb-1">Phone (MTN / Airtel) *</label>
                                    <input type="tel" placeholder="078... / 073..." value={phone} onChange={e=>setPhone(e.target.value)} className="w-full border p-2 rounded" />
                                </div>
                            </div>
                            <div>
                                <label className="block font-semibold mb-1">Delivery Area / District</label>
                                <select value={district} onChange={e=>setDistrict(e.target.value)} className="w-full border p-2 rounded">
                                    <option value="Gasabo">Gasabo — Kacyiru, Remera, Kimihurura (2,000 RWF)</option>
                                    <option value="Kicukiro">Kicukiro — Niboye, Kanombe, Kagarama (2,000 RWF)</option>
                                    <option value="Nyarugenge">Nyarugenge — CBD, Kiyovu, Nyamirambo (2,000 RWF)</option>
                                    <option value="Showroom Pickup">Showroom Pickup — KN 48 St, Kigali (FREE)</option>
                                    <option value="Musanze">Northern Province — Musanze (5,000 RWF)</option>
                                    <option value="Rubavu">Western Province — Rubavu / Gisenyi (5,000 RWF)</option>
                                    <option value="Huye">Southern Province — Huye / Butare (5,000 RWF)</option>
                                    <option value="Rwamagana">Eastern Province — Rwamagana / Kayonza (5,000 RWF)</option>
                                </select>
                            </div>
                            {district !== 'Showroom Pickup' && (
                                <div>
                                    <label className="block font-semibold mb-1">Street / Landmark Address *</label>
                                    <input type="text" placeholder="e.g. KG 178 St, Near Kigali Heights" value={address} onChange={e=>setAddress(e.target.value)} className="w-full border p-2 rounded" />
                                </div>
                            )}
                            <div>
                                <label className="block font-semibold mb-1">Email {pm === 'NardoPay (Mobile Money / Card)' ? '*' : '(optional, for receipt)'}</label>
                                <input type="email" placeholder="name@example.com" value={email} onChange={e=>setEmail(e.target.value)} className="w-full border p-2 rounded" />
                            </div>
                            <div>
                                <label className="block font-semibold mb-1">Payment Method</label>
                                <div className="grid grid-cols-2 gap-1.5">
                                    {(onlinePaymentAvailable ? ['NardoPay (Mobile Money / Card)', 'Cash on Delivery'] : ['Cash on Delivery']).map(opt => (
                                        <button
                                            type="button"
                                            key={opt}
                                            onClick={() => setPm(opt)}
                                            disabled={!!pendingOnlineOrder}
                                            className={`p-2 rounded border text-[10px] font-bold transition-colors ${pm === opt ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white text-gray-700 hover:bg-gray-50'}`}
                                        >
                                            {opt === 'NardoPay (Mobile Money / Card)' ? 'Mobile Money / Card' : 'Cash on Delivery'}
                                        </button>
                                    ))}
                                </div>
                                {!onlinePaymentAvailable && <p className="mt-2 text-[11px] text-gray-500">Secure online payment is being configured. Cash on delivery is available for now.</p>}
                            </div>
                            {pm === 'NardoPay (Mobile Money / Card)' && (
                                <div className="bg-amber-50 border border-amber-200 p-3 rounded space-y-2 text-[11px]">
                                    <div className="font-bold text-amber-900">Secure payment with NardoPay</div>
                                    <p className="text-amber-800">Choose Visa, Mastercard, MTN MoMo or Airtel Money on NardoPay’s secure checkout. Your order will only be marked paid after the payment is verified.</p>
                                    <p className="text-amber-900 font-semibold">NardoPay adds its own processing fee to the total below. You will see the exact amount before you pay. Cash on delivery has no extra fee.</p>
                                    <input
                                        type="tel"
                                        placeholder="Payment phone number (if different)"
                                        value={momoPhone}
                                        onChange={e=>setMomoPhone(e.target.value)}
                                        className="w-full border border-amber-300 bg-white p-1.5 rounded text-xs"
                                    />
                                </div>
                            )}
                            <div className="p-3 bg-[#F9FAFB] rounded border text-[11px] space-y-1">
                                <div className="font-bold text-gray-900 pb-1">Order summary · {cart.reduce((n, item) => n + item.quantity, 0)} items</div>
                                {cart.map(item => <div key={item.product.id} className="flex justify-between gap-3"><span className="truncate">{item.product.name} × {item.quantity}</span><strong className="shrink-0">{formatRWF(item.product.price * item.quantity)}</strong></div>)}
                                <div className="flex justify-between border-t pt-1"><span>Subtotal</span><strong>{formatRWF(subtotal)}</strong></div>
                                {discount > 0 && <div className="flex justify-between text-emerald-700"><span>Discount</span><strong>-{formatRWF(discount)}</strong></div>}
                                <div className="flex justify-between"><span>{deliveryMethod}</span><strong>{deliveryFee === 0 ? (freeDelivery && standardFee > 0 ? `FREE with ${couponCode}` : 'FREE') : formatRWF(deliveryFee)}</strong></div>
                                <div className="flex justify-between text-sm font-extrabold text-foreground pt-1 border-t">
                                    <span>Total</span>
                                    <span className="text-[#F5A623]">{formatRWF(totalAmount)}</span>
                                </div>
                            </div>
                            {pm === 'Cash on Delivery' && (
                                <p className="bg-gray-50 border p-3 rounded text-[11px] text-gray-700">
                                    Payment is due when your order is delivered. The order remains unpaid until AU Electronics confirms collection.
                                </p>
                            )}
                            {orderError && <p role="alert" className="rounded border border-red-200 bg-red-50 p-3 text-xs text-red-700">{orderError}</p>}
                            <button
                                disabled={loading}
                                onClick={handleOrder}
                                className="w-full bg-[#18181B] text-white font-bold py-2.5 rounded text-xs hover:bg-black"
                            >
                                {loading ? (pendingOnlineOrder ? 'Opening NardoPay...' : 'Placing Order...') : (pendingOnlineOrder || pm === 'NardoPay (Mobile Money / Card)') ? 'Pay ' + formatRWF(pendingOnlineOrder ? Number(pendingOnlineOrder.total_amount) : totalAmount) + ' with NardoPay' : 'Confirm & Place Order'}
                            </button>
                        </div>
                    </div>
                </div>
            );
        }

        function TrackingDialog({ onClose }) {
            const [ref, setRef] = useState('');
            const [phone, setPhone] = useState('');
            const [order, setOrder] = useState(null);
            const [error, setError] = useState('');
            const [busy, setBusy] = useState(false);

            const track = async (e) => {
                e.preventDefault();
                if (!ref.trim() || !phone.trim()) return;
                setError('');
                setBusy(true);
                try {
                    const res = await fetch(`api/orders.php?ref=${encodeURIComponent(ref.trim())}&phone=${encodeURIComponent(phone.trim())}`);
                    const data = await res.json();
                    if (data.status === 'success' && data.order) {
                        setOrder(data.order);
                    } else {
                        setOrder(null);
                        setError(data.message || 'We could not find an order matching those details.');
                    }
                } catch(e) {
                    setError('Error connecting to order tracking service.');
                } finally {
                    setBusy(false);
                }
            };

            const steps = ['Processing', 'Out for Delivery', 'Delivered'];
            const currentIdx = order ? steps.indexOf(order.order_status) : -1;

            return (
                <div className="fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4 backdrop-blur-sm">
                    <div className="bg-white rounded-lg max-w-md w-full p-6 space-y-4 relative shadow-2xl">
                        <button onClick={onClose} className="absolute top-4 right-4 text-xl text-[#9CA3AF]">✕</button>
                        <h3 className="text-base font-bold border-b pb-2">Track Order Status</h3>
                        <form onSubmit={track} className="grid grid-cols-1 sm:grid-cols-[1fr_1fr_auto] gap-2">
                            <input
                                type="text"
                                placeholder="Order Reference (e.g. AU-2026-XXXXXXXX)"
                                value={ref}
                                onChange={e=>setRef(e.target.value)}
                                className="border p-2 rounded text-xs flex-1 uppercase"
                            />
                            <input type="tel" required autoComplete="tel" placeholder="Phone used at checkout" value={phone} onChange={e=>setPhone(e.target.value)} className="border p-2 rounded text-xs flex-1" />
                            <button type="submit" disabled={busy} className="bg-[#18181B] text-white px-4 py-2 rounded text-xs font-bold">
                                {busy ? '...' : 'Track'}
                            </button>
                        </form>
                        {error && <p className="text-xs text-red-600">{error}</p>}
                        {order && (
                            <div className="bg-[#F9FAFB] border p-4 rounded text-xs space-y-3">
                                <div className="flex justify-between font-bold">
                                    <span>{order.order_ref}</span>
                                    <span className={order.order_status === 'Cancelled' ? 'text-red-600' : 'text-emerald-600'}>
                                        {order.order_status}
                                    </span>
                                </div>

                                {order.order_status !== 'Cancelled' && (
                                    <div className="grid grid-cols-3 gap-1 pt-1">
                                        {steps.map((s, idx) => (
                                            <div key={s} className="text-center">
                                                <div className={`h-1.5 rounded-full mb-1 ${idx <= currentIdx ? 'bg-[#F5A623]' : 'bg-gray-200'}`}></div>
                                                <span className={`text-[10px] ${idx <= currentIdx ? 'font-bold text-black' : 'text-gray-400'}`}>{s}</span>
                                            </div>
                                        ))}
                                    </div>
                                )}

                                <div className="space-y-1 text-[#6B7280]">
                                    <div><strong>Delivery area:</strong> {order.delivery_district}</div>
                                    <div><strong>Payment:</strong> {order.payment_method} ({order.payment_status})</div>
                                    <div><strong>Total:</strong> <strong className="text-foreground">{formatRWF(order.total_amount)}</strong></div>
                                </div>

                                {order.items && order.items.length > 0 && (
                                    <div className="border-t pt-2 space-y-1">
                                        <div className="font-bold text-foreground">Ordered Items:</div>
                                        {order.items.map((it, idx) => (
                                            <div key={idx} className="flex justify-between text-[#4B5563]">
                                                <span>{it.quantity}× {it.product_name}</span>
                                                <span>{formatRWF((it.subtotal || it.price * it.quantity))}</span>
                                            </div>
                                        ))}
                                    </div>
                                )}
                            </div>
                        )}
                    </div>
                </div>
            );
        }

        function MatchmakerDialog({ products, onClose, onAdd }) {
            const [budget, setBudget] = useState(1500000);
            const [cat, setCat] = useState('All');

            const matches = useMemo(() => {
                return products
                    .filter(p => p.stock > 0)
                    .filter(p => cat === 'All' || p.category.toLowerCase() === cat.toLowerCase())
                    .filter(p => p.price <= budget * 1.1)
                    .sort((a, b) => Math.abs(a.price - budget * 0.8) - Math.abs(b.price - budget * 0.8))
                    .slice(0, 4);
            }, [products, budget, cat]);

            return (
                <div className="fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4 backdrop-blur-sm">
                    <div className="bg-white rounded-lg max-w-md w-full p-6 space-y-4 relative shadow-2xl">
                        <button onClick={onClose} className="absolute top-4 right-4 text-xl text-[#9CA3AF]">✕</button>
                        <h3 className="text-base font-bold border-b pb-2">Find Your Device — Guided Matchmaker</h3>
                        <div className="space-y-3 text-xs">
                            <div className="flex gap-1.5 flex-wrap">
                                {['All', 'Phones', 'Laptops', 'Audio', 'Gaming', 'Accessories'].map(c => (
                                    <button
                                        key={c}
                                        onClick={() => setCat(c)}
                                        className={`px-2.5 py-1 rounded text-[11px] font-semibold ${cat === c ? 'bg-[#18181B] text-white' : 'bg-gray-100 text-gray-600'}`}
                                    >
                                        {c}
                                    </button>
                                ))}
                            </div>
                            <label className="block font-semibold">Select your budget (RWF):</label>
                            <input
                                type="range"
                                min="100000"
                                max="3500000"
                                step="100000"
                                value={budget}
                                onChange={e=>setBudget(Number(e.target.value))}
                                className="w-full accent-[#F5A623]"
                            />
                            <div className="font-extrabold text-[#F5A623] text-sm text-center">Up to {formatRWF(budget)}</div>
                            <div className="space-y-2 pt-2 border-t max-h-60 overflow-y-auto">
                                <h4 className="font-bold text-foreground">Top Recommendations ({matches.length}):</h4>
                                {matches.length === 0 ? (
                                    <p className="text-gray-500 py-3">Try increasing your budget or choosing "All" categories.</p>
                                ) : matches.map(p => (
                                    <div key={p.id} className="flex justify-between items-center gap-3 p-2 border rounded bg-[#F9FAFB]">
                                        <img src={p.image} alt={p.name} className="w-10 h-10 object-contain" />
                                        <div className="flex-1 min-w-0">
                                            <div className="font-bold truncate">{p.name}</div>
                                            <div className="text-[#6B7280]">{formatRWF(p.price)} · {p.brand}</div>
                                        </div>
                                        <button onClick={()=>onAdd(p)} className="bg-[#F04B3A] hover:bg-[#DD3F30] text-white px-3 py-1.5 rounded text-xs font-bold shrink-0">
                                            Add to cart
                                        </button>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            );
        }

        <?php if (!empty($isBackoffice)): ?>
        function AdminDialog({ products, siteSettings, isAdmin, initialTab, onAdminUnlock, onAdminExpired, onSettingsSaved, onClose, onRefresh, onToast }) {
            const [adminEmail, setAdminEmail] = useState('');
            const [adminPass, setAdminPass] = useState('');
            const [auth, setAuth] = useState(Boolean(isAdmin));
            const [tab, setTab] = useState(initialTab || 'orders');
            const [orders, setOrders] = useState([]);
            const [users, setUsers] = useState([]);
            const [prodSearch, setProdSearch] = useState('');

            // Full Product Editor (Create or Edit Everything including Image)
            const emptyProd = { id: '', name: '', category: 'Phones', brand: '', specs: '', price: '', stock: 0, stock_verified: 0, image: 'public/assets/phone-titanium.svg', description: '', featured: 0 };
            const [editingProd, setEditingProd] = useState(null);
            const [showCreateForm, setShowCreateForm] = useState(false);
            const [newProd, setNewProd] = useState(emptyProd);

            // Site Settings CMS Draft
            const [cmsDraft, setCmsDraft] = useState(() => JSON.parse(JSON.stringify(siteSettings || DEFAULT_SETTINGS)));
            const [savingCms, setSavingCms] = useState(false);

            useEffect(() => {
                setCmsDraft(JSON.parse(JSON.stringify(siteSettings || DEFAULT_SETTINGS)));
            }, [siteSettings]);

            useEffect(() => {
                if (isAdmin) {
                    setAuth(true);
                    fetchOrders();
                    fetchUsers();
                }
            }, [isAdmin]);

            // Coupons are only sent to signed-in staff, so load the full settings after sign-in.
            useEffect(() => {
                if (!auth) return;
                fetch('api/settings.php').then(r => r.json()).then(d => {
                    if (d.status === 'success' && d.settings?.coupons) onSettingsSaved(d.settings);
                }).catch(() => {});
                // Keep the sign-in alive while the panel is open.
                const keepAlive = setInterval(() => fetch('api/auth.php').catch(() => {}), 5 * 60 * 1000);
                return () => clearInterval(keepAlive);
            }, [auth]);

            // Sends an admin change and always explains a failure. Returns null when it did not work.
            const adminRequest = async (url, options, failMessage) => {
                try {
                    const res = await fetch(url, options);
                    const d = await res.json();
                    if (d.status === 'success') return d;
                    if (res.status === 403 || res.status === 401) {
                        setAuth(false);
                        onAdminExpired && onAdminExpired();
                        alert('Your sign-in has expired. Please sign in again, then save once more. What you typed is kept.');
                    } else {
                        alert(d.message || failMessage);
                    }
                } catch (e) {
                    alert(failMessage + ' Check your internet connection and try again.');
                }
                return null;
            };

            const loginWithCreds = async (e) => {
                e.preventDefault();
                const res = await fetch('api/auth.php?action=login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: adminEmail, password: adminPass })
                });
                const d = await res.json();
                if (d.status === 'success' && d.is_admin) {
                    setAuth(true);
                    onAdminUnlock && onAdminUnlock();
                    fetchOrders();
                    fetchUsers();
                    onToast && onToast('Signed in');
                } else {
                    alert(d.message || 'Sign in failed.');
                }
            };

            const fetchOrders = async () => {
                try {
                    const res = await fetch('api/orders.php');
                    const d = await res.json();
                    if (d.status === 'success') setOrders(d.orders || []);
                } catch(e){}
            };

            const fetchUsers = async () => {
                try {
                    const res = await fetch('api/auth.php?action=users');
                    const d = await res.json();
                    if (d.status === 'success') setUsers(d.users || []);
                } catch(e){}
            };

            const updateOrderField = async (ref, fields) => {
                const res = await fetch('api/orders.php', {
                    method: 'PATCH',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ order_ref: ref, ...fields })
                });
                const d = await res.json();
                if (d.status === 'success') {
                    fetchOrders();
                    onToast && onToast(`Updated ${ref}`);
                } else {
                    alert(d.message || 'Update failed');
                }
            };

            const saveFullProduct = async (e) => {
                e.preventDefault();
                if (!editingProd) return;
                const hasVariants = editingProd.variants?.length > 0;
                const variants = (editingProd.variants || []).map(v => ({ ...v, price: Number(v.price) }));
                const d = await adminRequest('api/products.php', {
                    method: 'PUT',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        id: editingProd.id,
                        name: editingProd.name,
                        category: editingProd.category,
                        brand: editingProd.brand,
                        specs: editingProd.specs,
                        price: hasVariants ? Math.min(...variants.map(v => v.price)) : Number(editingProd.price),
                        ...(hasVariants ? { variants } : {}),
                        stock: Number(editingProd.stock),
                        stock_verified: editingProd.stock_verified ? 1 : 0,
                        image: editingProd.image,
                        description: editingProd.description,
                        featured: Number(editingProd.featured) ? 1 : 0
                    })
                }, 'The product could not be updated.');
                if (d) {
                    setEditingProd(null);
                    onRefresh();
                    onToast && onToast('Product & image updated!');
                }
            };

            const deleteProduct = async (id, name) => {
                if (!confirm(`Delete "${name}" from showroom catalog?`)) return;
                const d = await adminRequest(`api/products.php?id=${encodeURIComponent(id)}`, { method: 'DELETE' }, 'The product could not be deleted.');
                if (d) {
                    if (editingProd?.id === id) setEditingProd(null);
                    onRefresh();
                    onToast && onToast('Product deleted');
                }
            };

            const createProduct = async (e) => {
                e.preventDefault();
                if (!newProd.name || !newProd.price) return;
                const d = await adminRequest('api/products.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        ...newProd,
                        price: Number(newProd.price),
                        stock: Number(newProd.stock),
                        stock_verified: newProd.stock_verified ? 1 : 0,
                        featured: newProd.featured ? 1 : 0
                    })
                }, 'The product could not be added.');
                if (d) {
                    setNewProd(emptyProd);
                    setShowCreateForm(false);
                    onRefresh();
                    onToast && onToast('New product added!');
                }
            };

            const saveCmsSettings = async () => {
                setSavingCms(true);
                try {
                    const d = await adminRequest('api/settings.php', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(cmsDraft)
                    }, 'The site settings could not be saved.');
                    if (d && d.settings) {
                        onSettingsSaved(d.settings);
                        onToast && onToast('Storefront content & pictures saved!');
                    }
                } finally {
                    setSavingCms(false);
                }
            };

            const resetCmsSettings = async () => {
                if (!confirm('Reset all storefront banners, text, and pictures back to defaults?')) return;
                const res = await fetch('api/settings.php?action=reset', { method: 'POST' });
                const d = await res.json();
                if (d.status === 'success' && d.settings) {
                    setCmsDraft(d.settings);
                    onSettingsSaved(d.settings);
                    onToast && onToast('Site settings reset to defaults');
                }
            };

            const toggleUserRole = async (u) => {
                const nextRole = u.role === 'admin' ? 'customer' : 'admin';
                const res = await fetch('api/auth.php?action=admin_update_user', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: u.id, role: nextRole })
                });
                const d = await res.json();
                if (d.status === 'success') {
                    fetchUsers();
                    onToast && onToast(`${u.full_name} is now ${nextRole}`);
                } else {
                    alert(d.message || 'Update failed');
                }
            };

            // Deactivated accounts cannot sign in; reactivating restores access.
            const toggleUserStatus = async (u) => {
                const nextStatus = (u.status || 'active') === 'active' ? 'disabled' : 'active';
                if (nextStatus === 'disabled' && !confirm(`Deactivate ${u.full_name}? They will not be able to sign in until you reactivate the account.`)) return;
                const res = await fetch('api/auth.php?action=admin_update_user', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: u.id, status: nextStatus })
                });
                const d = await res.json();
                if (d.status === 'success') {
                    fetchUsers();
                    onToast && onToast(`${u.full_name} is now ${nextStatus === 'active' ? 'active' : 'deactivated'}`);
                } else {
                    alert(d.message || 'Update failed');
                }
            };

            const removeUser = async (u) => {
                if (!confirm(`Delete user "${u.full_name}" (${u.email})?`)) return;
                const res = await fetch(`api/auth.php?id=${u.id}`, { method: 'DELETE' });
                const d = await res.json();
                if (d.status === 'success') {
                    fetchUsers();
                    onToast && onToast('User removed');
                } else {
                    alert(d.message || 'Could not remove user.');
                }
            };

            const totalRevenue = orders.filter(o => o.order_status !== 'Cancelled').reduce((s, o) => s + Number(o.total_amount || 0), 0);
            const lowStockItems = products.filter(p => Number(p.stock_verified) === 1 && p.stock <= 5);

            return (
                <div className="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4 backdrop-blur-sm">
                    <div className="bg-white rounded-lg max-w-5xl w-full p-6 space-y-4 relative shadow-2xl max-h-[90vh] overflow-y-auto">
                        <button onClick={onClose} className="absolute top-4 right-4 text-xl text-[#9CA3AF] hover:text-black">✕</button>
                        <div className="flex flex-wrap items-center justify-between gap-3 border-b pb-3 pr-8">
                            <div>
                                <h3 className="text-base font-bold">AU Electronics Full Admin Studio</h3>
                                <p className="text-[11px] text-gray-500">Full edit control over products, images, banners, text, orders, coupons &amp; users</p>
                            </div>
                            {auth && (
                                <div className="flex flex-wrap gap-1.5 text-xs">
                                    {[
                                        { id: 'orders', label: `Orders (${orders.length})` },
                                        { id: 'inventory', label: `Products & Pictures (${products.length})` },
                                        { id: 'cms', label: 'Site Content & Pictures' },
                                        { id: 'users', label: `Users (${users.length})` },
                                        { id: 'overview', label: 'Sales & Reports' }
                                    ].map(t => (
                                        <button
                                            key={t.id}
                                            onClick={() => setTab(t.id)}
                                            className={`px-3 py-1.5 rounded font-semibold ${tab === t.id ? 'bg-[#18181B] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'}`}
                                        >
                                            {t.label}
                                        </button>
                                    ))}
                                </div>
                            )}
                        </div>

                        {!auth ? (
                            <div className="py-6 max-w-md mx-auto text-xs">
                                <form onSubmit={loginWithCreds} className="border rounded p-4 bg-[#F9FAFB] space-y-2.5">
                                    <div className="font-bold text-sm">Store Staff Sign In</div>
                                    <input type="text" autoComplete="username" placeholder="Email or phone" value={adminEmail} onChange={e=>setAdminEmail(e.target.value)} className="w-full border p-2 rounded bg-white" />
                                    <input type="password" placeholder="Password" value={adminPass} onChange={e=>setAdminPass(e.target.value)} className="w-full border p-2 rounded bg-white" />
                                    <button type="submit" className="w-full bg-[#F5A623] text-black py-2 rounded font-bold">Sign In</button>
                                </form>
                            </div>
                        ) : tab === 'orders' ? (
                            <div className="space-y-3 text-xs">
                                {orders.length === 0 ? (
                                    <p className="text-center py-8 text-gray-500">No orders placed yet.</p>
                                ) : orders.map(o => (
                                    <div key={o.order_ref} className="border p-3 rounded bg-[#F9FAFB] space-y-2">
                                        <div className="flex flex-wrap justify-between gap-2 font-bold">
                                            <span>{o.order_ref} — {o.customer_name} ({o.customer_phone})</span>
                                            <span className="text-emerald-700">{formatRWF(o.total_amount)}</span>
                                        </div>
                                        <div className="text-[#6B7280]">{o.delivery_district} • {o.delivery_address} • {o.payment_method} ({o.payment_status})</div>
                                        {o.items && o.items.length > 0 && (
                                            <div className="text-[11px] text-gray-700 bg-white border rounded p-2">
                                                Items: {o.items.map(i => `${i.quantity}× ${i.product_name}`).join(', ')}
                                            </div>
                                        )}
                                        <div className="flex flex-wrap gap-2 pt-1 border-t items-center">
                                            <span className="text-[10px] text-gray-500 font-semibold">Delivery:</span>
                                            {['Processing', 'Out for Delivery', 'Delivered', 'Cancelled'].map(stg => (
                                                <button
                                                    key={stg}
                                                    onClick={()=>updateOrderField(o.order_ref, { order_status: stg })}
                                                    className={`px-2 py-0.5 rounded text-[10px] font-bold ${o.order_status === stg ? 'bg-black text-white' : 'bg-gray-200 text-gray-700'}`}
                                                >
                                                    {stg}
                                                </button>
                                            ))}
                                            <span className="text-[10px] text-gray-500 font-semibold ml-2">Payment:</span>
                                            {['Pending', 'Paid (MoMo Verified)', 'Paid (Cash)'].map(pst => (
                                                <button
                                                    key={pst}
                                                    onClick={()=>updateOrderField(o.order_ref, { payment_status: pst })}
                                                    className={`px-2 py-0.5 rounded text-[10px] font-bold ${o.payment_status === pst ? 'bg-emerald-700 text-white' : 'bg-gray-200 text-gray-700'}`}
                                                >
                                                    {pst}
                                                </button>
                                            ))}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : tab === 'inventory' ? (
                            <div className="space-y-4 text-xs">
                                <div className="flex flex-wrap items-center justify-between gap-2">
                                    <input type="text" placeholder="Search catalog by name, brand, or category..." value={prodSearch} onChange={e=>setProdSearch(e.target.value)} className="border p-2 rounded flex-1 min-w-[200px]" />
                                    <button onClick={() => { setShowCreateForm(!showCreateForm); setEditingProd(null); }} className="bg-[#18181B] text-white px-4 py-2 rounded font-bold">
                                        {showCreateForm ? 'Close New Form' : '+ Add New Product'}
                                    </button>
                                </div>

                                {showCreateForm && (
                                    <form onSubmit={createProduct} className="bg-[#F9FAFB] border p-4 rounded space-y-3">
                                        <div className="font-bold text-sm">Add New Product (with Picture Upload)</div>
                                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                            <input type="text" required placeholder="Product Name *" value={newProd.name} onChange={e=>setNewProd({...newProd, name: e.target.value})} className="border p-2 rounded bg-white" />
                                            <select value={newProd.category} onChange={e=>setNewProd({...newProd, category: e.target.value})} className="border p-2 rounded bg-white">
                                                {['Phones', 'Laptops', 'Electronics', 'Audio', 'Gaming', 'Accessories'].map(c => <option key={c}>{c}</option>)}
                                            </select>
                                            <input type="text" placeholder="Brand (e.g. Apple)" value={newProd.brand} onChange={e=>setNewProd({...newProd, brand: e.target.value})} className="border p-2 rounded bg-white" />
                                            <input type="number" required placeholder="Price (RWF) *" value={newProd.price} onChange={e=>setNewProd({...newProd, price: e.target.value})} className="border p-2 rounded bg-white" />
                                            <input type="number" required placeholder="Stock Qty *" value={newProd.stock} onChange={e=>setNewProd({...newProd, stock: e.target.value})} className="border p-2 rounded bg-white" />
                                            <label className="flex items-center gap-2 text-xs font-semibold">
                                                <input type="checkbox" checked={Boolean(newProd.stock_verified)} onChange={e=>setNewProd({...newProd, stock_verified: e.target.checked ? 1 : 0})} />
                                                I physically confirmed this stock count
                                            </label>
                                            <input type="text" placeholder="Key Specs" value={newProd.specs} onChange={e=>setNewProd({...newProd, specs: e.target.value})} className="border p-2 rounded bg-white" />
                                        </div>
                                        <textarea rows="2" placeholder="Full Product Description" value={newProd.description} onChange={e=>setNewProd({...newProd, description: e.target.value})} className="w-full border p-2 rounded bg-white"></textarea>
                                        <ImageField label="Product Picture" value={newProd.image} onChange={(val) => setNewProd({...newProd, image: val})} onToast={onToast} />
                                        <div className="flex items-center justify-between">
                                            <label className="flex items-center gap-2 font-semibold">
                                                <input type="checkbox" checked={Boolean(newProd.featured)} onChange={e=>setNewProd({...newProd, featured: e.target.checked ? 1 : 0})} />
                                                Featured Product
                                            </label>
                                            <button type="submit" className="bg-[#F5A623] text-black px-5 py-2 rounded font-bold">Create Product</button>
                                        </div>
                                    </form>
                                )}

                                {editingProd && (
                                    <form onSubmit={saveFullProduct} className="bg-amber-50/70 border border-amber-300 p-4 rounded space-y-3">
                                        <div className="flex justify-between items-center">
                                            <div className="font-bold text-sm">Editing Everything: {editingProd.name}</div>
                                            <button type="button" onClick={() => setEditingProd(null)} className="text-gray-500 hover:text-black">Cancel ✕</button>
                                        </div>
                                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                            <div>
                                                <label className="block text-[10px] font-bold mb-1">Product Name</label>
                                                <input type="text" required value={editingProd.name} onChange={e=>setEditingProd({...editingProd, name: e.target.value})} className="w-full border p-2 rounded bg-white" />
                                            </div>
                                            <div>
                                                <label className="block text-[10px] font-bold mb-1">Category</label>
                                                <select value={editingProd.category} onChange={e=>setEditingProd({...editingProd, category: e.target.value})} className="w-full border p-2 rounded bg-white">
                                                    {['Phones', 'Laptops', 'Electronics', 'Audio', 'Gaming', 'Accessories'].map(c => <option key={c}>{c}</option>)}
                                                </select>
                                            </div>
                                            <div>
                                                <label className="block text-[10px] font-bold mb-1">Brand</label>
                                                <input type="text" value={editingProd.brand} onChange={e=>setEditingProd({...editingProd, brand: e.target.value})} className="w-full border p-2 rounded bg-white" />
                                            </div>
                                            <div>
                                                <label className="block text-[10px] font-bold mb-1">Price (RWF)</label>
                                                {editingProd.variants?.length > 0 ? (
                                                    <p className="p-2 text-gray-600">Set per option below</p>
                                                ) : (
                                                    <input type="number" min="1" required value={editingProd.price} onChange={e=>setEditingProd({...editingProd, price: e.target.value})} className="w-full border p-2 rounded bg-white" />
                                                )}
                                            </div>
                                            <div>
                                                <label className="block text-[10px] font-bold mb-1">Stock Quantity</label>
                                                <input type="number" required value={editingProd.stock} onChange={e=>setEditingProd({...editingProd, stock: e.target.value})} className="w-full border p-2 rounded bg-white" />
                                            </div>
                                        </div>
                                        <div>
                                            {editingProd.variants?.length > 0 && (
                                                <div className="mb-3">
                                                    <div className="text-[10px] font-bold mb-1">Price per option (RWF)</div>
                                                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                                        {editingProd.variants.map(v => (
                                                            <label key={v.id} className="block text-[10px]">
                                                                {v.color} · {v.storage}
                                                                <input type="number" min="1" required value={v.price} onChange={e=>setEditingProd({...editingProd, variants: editingProd.variants.map(x => x.id === v.id ? { ...x, price: e.target.value } : x)})} className="w-full border p-2 rounded bg-white text-xs" />
                                                            </label>
                                                        ))}
                                                    </div>
                                                </div>
                                            )}
                                            <label className="block text-[10px] font-bold mb-1">Technical Specs</label>
                                            <input type="text" value={editingProd.specs} onChange={e=>setEditingProd({...editingProd, specs: e.target.value})} className="w-full border p-2 rounded bg-white" />
                                        </div>
                                        <div>
                                            <label className="block text-[10px] font-bold mb-1">Full Description</label>
                                            <textarea rows="2" value={editingProd.description || ''} onChange={e=>setEditingProd({...editingProd, description: e.target.value})} className="w-full border p-2 rounded bg-white"></textarea>
                                        </div>
                                        <ImageField label="Product Picture (Upload or Pick from Gallery)" value={editingProd.image} onChange={(val) => setEditingProd({...editingProd, image: val})} onToast={onToast} />
                                        <div className="flex items-center justify-between pt-1">
                                            <label className="flex items-center gap-2 font-semibold">
                                                <input type="checkbox" checked={Boolean(Number(editingProd.stock_verified))} onChange={e=>setEditingProd({...editingProd, stock_verified: e.target.checked ? 1 : 0})} />
                                                I physically confirmed this stock count
                                            </label>
                                            <label className="flex items-center gap-2 font-semibold">
                                                <input type="checkbox" checked={Boolean(editingProd.featured)} onChange={e=>setEditingProd({...editingProd, featured: e.target.checked ? 1 : 0})} />
                                                Featured in Showroom
                                            </label>
                                            <button type="submit" className="bg-emerald-600 text-white px-5 py-2 rounded font-bold">Save All Changes</button>
                                        </div>
                                    </form>
                                )}

                                <div className="space-y-1.5 max-h-80 overflow-y-auto">
                                    {products.filter(p => (p.name + ' ' + p.brand + ' ' + p.category).toLowerCase().includes(prodSearch.toLowerCase())).map(p => (
                                        <div key={p.id} className="flex flex-wrap items-center justify-between gap-2 border p-2.5 rounded bg-white">
                                            <div className="flex items-center gap-2.5 min-w-0 flex-1">
                                                <img src={p.image} alt="" className="w-10 h-10 object-contain bg-[#F9FAFB] border rounded p-0.5" />
                                                <div className="min-w-0">
                                                    <div className="font-bold truncate">{p.name}</div>
                                                    <div className="text-[10px] text-gray-500">{p.brand} · {p.category}</div>
                                                </div>
                                            </div>
                                            <div className="flex items-center gap-3">
                                                <span className="font-bold">{formatRWF(p.price)}</span>
                                                <span className={`px-2 py-0.5 rounded text-[10px] font-bold ${Number(p.stock_verified) !== 1 ? 'bg-gray-100 text-gray-700' : p.stock <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-700'}`}>
                                                    {Number(p.stock_verified) !== 1 ? 'Stock unverified' : `Stock: ${p.stock}`}
                                                </span>
                                                <button onClick={() => { setEditingProd({...p}); setShowCreateForm(false); }} className="bg-[#18181B] text-white px-2.5 py-1 rounded text-[11px] font-semibold">Edit Everything</button>
                                                <button onClick={() => deleteProduct(p.id, p.name)} className="text-red-600 hover:underline font-semibold">Delete</button>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        ) : tab === 'cms' ? (
                            <div className="space-y-4 text-xs">
                                <div className="flex flex-wrap items-center justify-between gap-2 bg-[#F9FAFB] border p-3 rounded">
                                    <div>
                                        <div className="font-bold text-sm">Edit Storefront Copy, Banners, Pictures &amp; Coupons</div>
                                        <div className="text-[#6B7280]">Changes publish live to the AU Electronics storefront immediately.</div>
                                    </div>
                                    <div className="flex gap-2">
                                        <button type="button" onClick={resetCmsSettings} className="border px-3 py-1.5 rounded font-semibold text-gray-700 hover:bg-gray-100">Reset Defaults</button>
                                        <button type="button" disabled={savingCms} onClick={saveCmsSettings} className="bg-emerald-600 text-white px-4 py-1.5 rounded font-bold">
                                            {savingCms ? 'Saving...' : 'Save All Site Changes'}
                                        </button>
                                    </div>
                                </div>

                                {/* Brand & Announcement */}
                                <div className="border rounded p-3 space-y-2.5">
                                    <div className="font-bold text-sm border-b pb-1">1. Header, Logo &amp; Announcement Bar</div>
                                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                        <div>
                                            <label className="block text-[10px] font-bold mb-1">Brand Name</label>
                                            <input type="text" value={cmsDraft.brandName || ''} onChange={e=>setCmsDraft({...cmsDraft, brandName: e.target.value})} className="w-full border p-1.5 rounded" />
                                        </div>
                                        <div>
                                            <label className="block text-[10px] font-bold mb-1">Top Badge</label>
                                            <input type="text" value={cmsDraft.announcementBadge || ''} onChange={e=>setCmsDraft({...cmsDraft, announcementBadge: e.target.value})} className="w-full border p-1.5 rounded" />
                                        </div>
                                        <div>
                                            <label className="block text-[10px] font-bold mb-1">Announcement Message</label>
                                            <input type="text" value={cmsDraft.announcement || ''} onChange={e=>setCmsDraft({...cmsDraft, announcement: e.target.value})} className="w-full border p-1.5 rounded" />
                                        </div>
                                    </div>
                                    <ImageField label="Storefront Logo Picture" value={cmsDraft.logo} onChange={(val)=>setCmsDraft({...cmsDraft, logo: val})} onToast={onToast} />
                                </div>

                                {/* Hero Slides */}
                                <div className="border rounded p-3 space-y-3">
                                    <div className="font-bold text-sm border-b pb-1">2. Hero Showcase Slides (Text &amp; Background Pictures)</div>
                                    {(cmsDraft.heroSlides || []).map((slide, idx) => (
                                        <div key={idx} className="bg-[#F9FAFB] border rounded p-3 space-y-2">
                                            <div className="font-bold text-[11px]">Hero Slide 0{idx + 1}</div>
                                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                <input type="text" placeholder="Eyebrow" value={slide.eyebrow || ''} onChange={e => {
                                                    const next = [...cmsDraft.heroSlides];
                                                    next[idx] = { ...slide, eyebrow: e.target.value };
                                                    setCmsDraft({ ...cmsDraft, heroSlides: next });
                                                }} className="border p-1.5 rounded bg-white" />
                                                <input type="text" placeholder="Headline Top" value={slide.titleTop || ''} onChange={e => {
                                                    const next = [...cmsDraft.heroSlides];
                                                    next[idx] = { ...slide, titleTop: e.target.value };
                                                    setCmsDraft({ ...cmsDraft, heroSlides: next });
                                                }} className="border p-1.5 rounded bg-white" />
                                                <input type="text" placeholder="Highlighted Line (use \n for break)" value={(slide.titleHighlight || '').replace(/\n/g, '\\n')} onChange={e => {
                                                    const next = [...cmsDraft.heroSlides];
                                                    next[idx] = { ...slide, titleHighlight: e.target.value.replace(/\\n/g, '\n') };
                                                    setCmsDraft({ ...cmsDraft, heroSlides: next });
                                                }} className="border p-1.5 rounded bg-white" />
                                                <input type="text" placeholder="Button Label" value={slide.ctaText || ''} onChange={e => {
                                                    const next = [...cmsDraft.heroSlides];
                                                    next[idx] = { ...slide, ctaText: e.target.value };
                                                    setCmsDraft({ ...cmsDraft, heroSlides: next });
                                                }} className="border p-1.5 rounded bg-white" />
                                            </div>
                                            <input type="text" placeholder="Subheadline Copy" value={slide.copy || ''} onChange={e => {
                                                const next = [...cmsDraft.heroSlides];
                                                next[idx] = { ...slide, copy: e.target.value };
                                                setCmsDraft({ ...cmsDraft, heroSlides: next });
                                            }} className="w-full border p-1.5 rounded bg-white" />
                                            <ImageField label={`Hero Slide 0${idx + 1} Picture`} value={slide.image} onChange={(val) => {
                                                const next = [...cmsDraft.heroSlides];
                                                next[idx] = { ...slide, image: val };
                                                setCmsDraft({ ...cmsDraft, heroSlides: next });
                                            }} onToast={onToast} />
                                        </div>
                                    ))}
                                </div>

                                {/* Category Cards */}
                                <div className="border rounded p-3 space-y-3">
                                    <div className="font-bold text-sm border-b pb-1">3. Category Cards &amp; Pictures</div>
                                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        {(cmsDraft.categoryCards || []).map((card, idx) => (
                                            <div key={idx} className="bg-[#F9FAFB] border rounded p-2.5 space-y-2">
                                                <input type="text" placeholder="Card Title" value={card.title || ''} onChange={e => {
                                                    const next = [...cmsDraft.categoryCards];
                                                    next[idx] = { ...card, title: e.target.value };
                                                    setCmsDraft({ ...cmsDraft, categoryCards: next });
                                                }} className="w-full border p-1.5 rounded bg-white font-bold" />
                                                <input type="text" placeholder="Subtitle" value={card.subtitle || ''} onChange={e => {
                                                    const next = [...cmsDraft.categoryCards];
                                                    next[idx] = { ...card, subtitle: e.target.value };
                                                    setCmsDraft({ ...cmsDraft, categoryCards: next });
                                                }} className="w-full border p-1.5 rounded bg-white" />
                                                <ImageField label="Card Picture" value={card.image} onChange={(val) => {
                                                    const next = [...cmsDraft.categoryCards];
                                                    next[idx] = { ...card, image: val };
                                                    setCmsDraft({ ...cmsDraft, categoryCards: next });
                                                }} onToast={onToast} />
                                            </div>
                                        ))}
                                    </div>
                                </div>

                                {/* Laptop Showcase Banner */}
                                <div className="border rounded p-3 space-y-2.5">
                                    <div className="font-bold text-sm border-b pb-1">4. Workstation / Feature Showcase Banner</div>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        <input type="text" placeholder="Eyebrow" value={cmsDraft.showcase?.eyebrow || ''} onChange={e => setCmsDraft({ ...cmsDraft, showcase: { ...cmsDraft.showcase, eyebrow: e.target.value } })} className="border p-1.5 rounded" />
                                        <input type="text" placeholder="Title (use \n for break)" value={(cmsDraft.showcase?.title || '').replace(/\n/g, '\\n')} onChange={e => setCmsDraft({ ...cmsDraft, showcase: { ...cmsDraft.showcase, title: e.target.value.replace(/\\n/g, '\n') } })} className="border p-1.5 rounded" />
                                        <input type="text" placeholder="Button Label" value={cmsDraft.showcase?.ctaText || ''} onChange={e => setCmsDraft({ ...cmsDraft, showcase: { ...cmsDraft.showcase, ctaText: e.target.value } })} className="border p-1.5 rounded" />
                                        <input type="text" placeholder="Caption" value={cmsDraft.showcase?.caption || ''} onChange={e => setCmsDraft({ ...cmsDraft, showcase: { ...cmsDraft.showcase, caption: e.target.value } })} className="border p-1.5 rounded" />
                                    </div>
                                    <input type="text" placeholder="Description" value={cmsDraft.showcase?.copy || ''} onChange={e => setCmsDraft({ ...cmsDraft, showcase: { ...cmsDraft.showcase, copy: e.target.value } })} className="w-full border p-1.5 rounded" />
                                    <ImageField label="Showcase Background Picture" value={cmsDraft.showcase?.image} onChange={(val) => setCmsDraft({ ...cmsDraft, showcase: { ...cmsDraft.showcase, image: val } })} onToast={onToast} />
                                </div>

                                {/* Contact, Campaign & Coupons */}
                                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div className="border rounded p-3 space-y-2">
                                        <div className="font-bold text-sm border-b pb-1">5. Contact, WhatsApp &amp; Social</div>
                                        <input type="text" placeholder="Store Address" value={cmsDraft.contact?.address || ''} onChange={e => setCmsDraft({ ...cmsDraft, contact: { ...cmsDraft.contact, address: e.target.value } })} className="w-full border p-1.5 rounded" />
                                        <div className="grid grid-cols-2 gap-2">
                                            <input type="text" placeholder="Display Phone" value={cmsDraft.contact?.phone || ''} onChange={e => setCmsDraft({ ...cmsDraft, contact: { ...cmsDraft.contact, phone: e.target.value } })} className="border p-1.5 rounded" />
                                            <input type="text" placeholder="WhatsApp Digits (250...)" value={cmsDraft.contact?.whatsapp || ''} onChange={e => setCmsDraft({ ...cmsDraft, contact: { ...cmsDraft.contact, whatsapp: e.target.value } })} className="border p-1.5 rounded" />
                                        </div>
                                        <input type="text" placeholder="Instagram URL" value={cmsDraft.contact?.instagram || ''} onChange={e => setCmsDraft({ ...cmsDraft, contact: { ...cmsDraft.contact, instagram: e.target.value } })} className="w-full border p-1.5 rounded" />
                                        <input type="text" placeholder="TikTok URL" value={cmsDraft.contact?.tiktok || ''} onChange={e => setCmsDraft({ ...cmsDraft, contact: { ...cmsDraft.contact, tiktok: e.target.value } })} className="w-full border p-1.5 rounded" />
                                    </div>

                                    <div className="border rounded p-3 space-y-2">
                                        <div className="flex justify-between items-center border-b pb-1">
                                            <div className="font-bold text-sm">6. Discount Coupons</div>
                                            <button type="button" onClick={() => setCmsDraft({ ...cmsDraft, coupons: [...(cmsDraft.coupons || []), { code: 'NEWDEAL', type: 'percent', value: 10, active: true }] })} className="text-[11px] font-bold text-[#F5A623]">+ Add Coupon</button>
                                        </div>
                                        <div className="space-y-1.5">
                                            {(cmsDraft.coupons || []).map((cp, idx) => (
                                                <div key={idx} className="flex flex-wrap items-center gap-1.5">
                                                    <input type="text" aria-label="Coupon code" value={cp.code} onChange={e => {
                                                        const next = [...cmsDraft.coupons];
                                                        next[idx] = { ...cp, code: e.target.value.toUpperCase() };
                                                        setCmsDraft({ ...cmsDraft, coupons: next });
                                                    }} className="border p-1 rounded w-28 uppercase font-bold" />
                                                    <select value={cp.type} onChange={e => {
                                                        const next = [...cmsDraft.coupons];
                                                        next[idx] = { ...cp, type: e.target.value };
                                                        setCmsDraft({ ...cmsDraft, coupons: next });
                                                    }} className="border p-1 rounded">
                                                        <option value="percent">%</option>
                                                        <option value="fixed">RWF</option>
                                                    </select>
                                                    <input type="number" value={cp.value} onChange={e => {
                                                        const next = [...cmsDraft.coupons];
                                                        next[idx] = { ...cp, value: Number(e.target.value) };
                                                        setCmsDraft({ ...cmsDraft, coupons: next });
                                                    }} className="border p-1 rounded w-20" />
                                                    <select aria-label="Coupon applies to" value={cp.product_id || ''} onChange={e => {
                                                        const next = [...cmsDraft.coupons];
                                                        next[idx] = { ...cp, product_id: e.target.value };
                                                        setCmsDraft({ ...cmsDraft, coupons: next });
                                                    }} className="border p-1 rounded flex-1 min-w-[120px] max-w-[220px]">
                                                        <option value="">All products</option>
                                                        {products.map(p => <option key={p.id} value={p.id}>{p.name}</option>)}
                                                    </select>
                                                    <label className="flex items-center gap-1 text-[11px] whitespace-nowrap">
                                                        <input type="checkbox" checked={Boolean(cp.free_delivery)} onChange={e => {
                                                            const next = [...cmsDraft.coupons];
                                                            next[idx] = { ...cp, free_delivery: e.target.checked };
                                                            setCmsDraft({ ...cmsDraft, coupons: next });
                                                        }} />
                                                        Free delivery
                                                    </label>
                                                    <button type="button" aria-label="Remove coupon" onClick={() => {
                                                        const next = cmsDraft.coupons.filter((_, i) => i !== idx);
                                                        setCmsDraft({ ...cmsDraft, coupons: next });
                                                    }} className="text-red-500 px-1">✕</button>
                                                </div>
                                            ))}
                                        </div>
                                        <div className="pt-2 border-t space-y-1.5">
                                            <div className="font-bold text-[11px]">Campaign Banner Title</div>
                                            <input type="text" value={cmsDraft.campaign?.title || ''} onChange={e => setCmsDraft({ ...cmsDraft, campaign: { ...cmsDraft.campaign, title: e.target.value } })} className="w-full border p-1.5 rounded" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ) : tab === 'users' ? (
                            <div className="space-y-3 text-xs">
                                <div className="space-y-2">
                                    {users.map(u => (
                                        <div key={u.id} className="flex flex-wrap items-center justify-between gap-2 border rounded p-3 bg-[#F9FAFB]">
                                            <div>
                                                <div className="font-bold flex items-center gap-2">
                                                    <span>{u.full_name}</span>
                                                    <span className={`px-2 py-0.5 rounded text-[10px] font-bold uppercase ${u.role === 'admin' ? 'bg-[#F5A623] text-black' : 'bg-gray-200 text-gray-800'}`}>
                                                        {u.role}
                                                    </span>
                                                    {(u.status || 'active') !== 'active' && (
                                                        <span className="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-red-100 text-red-700">Deactivated</span>
                                                    )}
                                                </div>
                                                <div className="text-[#6B7280]">{u.email} · {u.phone} · {u.district} ({u.address})</div>
                                            </div>
                                            <div className="flex items-center gap-2">
                                                <button onClick={() => toggleUserRole(u)} className="border bg-white px-2.5 py-1 rounded font-semibold hover:border-black">
                                                    Switch to {u.role === 'admin' ? 'Customer' : 'Admin'}
                                                </button>
                                                <button onClick={() => toggleUserStatus(u)} className="border bg-white px-2.5 py-1 rounded font-semibold hover:border-black">
                                                    {(u.status || 'active') === 'active' ? 'Deactivate' : 'Reactivate'}
                                                </button>
                                                <button onClick={() => removeUser(u)} className="text-red-600 hover:underline font-semibold">
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        ) : (
                            <div className="space-y-4 text-xs">
                                <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div className="border rounded p-4 bg-[#F9FAFB]">
                                        <div className="text-gray-500 uppercase text-[10px] font-bold">Total Sales Revenue</div>
                                        <div className="text-lg font-extrabold text-emerald-700 mt-1">{formatRWF(totalRevenue)}</div>
                                    </div>
                                    <div className="border rounded p-4 bg-[#F9FAFB]">
                                        <div className="text-gray-500 uppercase text-[10px] font-bold">Total Orders</div>
                                        <div className="text-lg font-extrabold mt-1">{orders.length}</div>
                                    </div>
                                    <div className="border rounded p-4 bg-[#F9FAFB]">
                                        <div className="text-gray-500 uppercase text-[10px] font-bold">Active Catalog Stock</div>
                                        <div className="text-lg font-extrabold mt-1">{products.filter(p => Number(p.stock_verified) === 1).reduce((s, p) => s + Number(p.stock || 0), 0)} verified units ({products.filter(p => Number(p.stock_verified) === 1).length} of {products.length} SKUs confirmed)</div>
                                    </div>
                                </div>
                                <div className="border rounded p-4">
                                    <div className="font-bold mb-2">Low Stock Alerts (≤ 5 units)</div>
                                    {lowStockItems.length === 0 ? (
                                        <p className="text-emerald-700">All catalog items are well stocked.</p>
                                    ) : lowStockItems.map(p => (
                                        <div key={p.id} className="flex justify-between py-1 border-b last:border-none">
                                            <span>{p.name} ({p.brand})</span>
                                            <span className="font-bold text-amber-700">{p.stock} left</span>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            );
        }

        <?php endif; ?>

        ReactDOM.createRoot(document.getElementById('root')).render(<App />);
    </script>
</body>
</html>
