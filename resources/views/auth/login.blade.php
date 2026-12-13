<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#f0fdf4">
    <title>{{ ucfirst(tenant('id')) }} POS — Staff Login</title>

    <style>
        :root {
            --green-900: #14532d;
            --green-800: #166534;
            --green-700: #15803d;
            --green-600: #16a34a;
            --green-500: #22c55e;
            --green-100: #dcfce7;
            --green-50: #f0fdf4;

            --n-900: #17231b;
            --n-700: #37483c;
            --n-600: #526257;
            --n-500: #718076;
            --n-400: #9aa89e;
            --n-300: #cbd5ce;
            --n-200: #e2e9e4;
            --n-100: #f1f5f2;
            --n-50: #f8faf8;

            --red-700: #b91c1c;
            --red-600: #dc2626;
            --red-200: #fecaca;
            --red-50: #fef2f2;

            --radius: 10px;

            --pin-h: 58px;
            --key-h: 60px;
            --btn-h: 52px;
            --dot: 12px;
            --dot-gap: 14px;

            --safe-top: env(safe-area-inset-top, 0px);
            --safe-bottom: env(safe-area-inset-bottom, 0px);
            --safe-left: env(safe-area-inset-left, 0px);
            --safe-right: env(safe-area-inset-right, 0px);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            height: 100%;
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        body {
            margin: 0;
            min-height: 100%;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system,
                "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: var(--n-900);
            background: var(--n-100);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            -webkit-tap-highlight-color: transparent;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            margin: -1px;
            padding: 0;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* ============================================================
           SHELL
           ============================================================ */

        .shell {
            min-height: 100dvh;
            display: block;
        }

        /* ============================================================
           IMAGE PANEL
           ============================================================ */

        .visual {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            gap: 32px;
            color: #ffffff;
            background:
                linear-gradient(
                    180deg,
                    rgba(9, 30, 16, .48) 0%,
                    rgba(9, 30, 16, .30) 40%,
                    rgba(9, 30, 16, .82) 100%
                ),
                url('https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1600&q=85')
                center / cover no-repeat,
                #14532d;
        }

        .visual-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -.01em;
        }

        .visual-mark {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: #ffffff;
            color: var(--green-800);
            font-size: 18px;
            font-weight: 800;
        }

        .visual-footer {
            font-size: 12px;
            color: rgba(255, 255, 255, .75);
        }

        /* ============================================================
           FORM SIDE
           ============================================================ */

        .page {
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 24px;
            padding:
                calc(24px + var(--safe-top))
                calc(16px + var(--safe-right))
                calc(24px + var(--safe-bottom))
                calc(16px + var(--safe-left));
        }

        .card {
            width: 100%;
            max-width: 400px;
            padding: clamp(28px, 5vw, 40px);
            background: #ffffff;
            border: 1px solid var(--n-200);
            border-radius: 14px;
            box-shadow: none;
            text-align: center;
        }

        /* Brand */

        .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--green-700);
            color: #ffffff;
            font-size: 20px;
            font-weight: 800;
        }

        .brand-name {
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -.005em;
            color: var(--green-800);
        }

        /* Heading */

        .heading {
            margin: 0 0 6px;
            font-size: 24px;
            line-height: 1.25;
            font-weight: 750;
            letter-spacing: -.02em;
            color: var(--n-900);
        }

        .subheading {
            margin: 0 0 28px;
            font-size: 14px;
            line-height: 1.5;
            color: var(--n-500);
        }

        /* Error */

        .error {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 18px;
            padding: 11px 14px;
            border: 1px solid var(--red-200);
            border-radius: var(--radius);
            background: var(--red-50);
            color: var(--red-700);
            font-size: 14px;
            line-height: 1.45;
            text-align: center;
        }

        .error svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            color: var(--red-600);
        }

        /* Form layout */

        .form-main {
            margin-bottom: 18px;
        }

        .form-submit {
            margin: 0;
        }

        .field-label {
            display: block;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 700;
            color: var(--n-700);
            text-align: center;
        }

        /* PIN display */

        .pin-display {
            display: flex;
            align-items: center;
            justify-content: center;
            height: var(--pin-h);
            padding: 0 16px;
            border: 1px solid var(--n-300);
            border-radius: var(--radius);
            background: var(--n-50);
            transition: border-color .18s ease, background .18s ease;
        }

        .pin-display.is-active {
            border-color: var(--green-700);
            background: #ffffff;
        }

        .pin-display.is-invalid {
            border-color: var(--red-600);
            background: var(--red-50);
        }

        .pin-display.shake {
            animation: shake .35s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            40% { transform: translateX(5px); }
            60% { transform: translateX(-3px); }
            80% { transform: translateX(2px); }
        }

        .dots {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--dot-gap);
        }

        .dot {
            width: var(--dot);
            height: var(--dot);
            border: 1.5px solid var(--n-300);
            border-radius: 50%;
            background: transparent;
            transition: background .12s ease, border-color .12s ease;
        }

        .dot.is-filled {
            border-color: var(--green-700);
            background: var(--green-700);
        }

        .pin-display.is-invalid .dot {
            border-color: var(--red-600);
        }

        .pin-display.is-invalid .dot.is-filled {
            background: var(--red-600);
        }

        .hint {
            margin: 10px 0 0;
            font-size: 13px;
            line-height: 1.45;
            color: var(--n-500);
            text-align: center;
        }

        .hint.is-error {
            color: var(--red-700);
        }

        /* Hidden PIN field */

        .pin-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
            border: 0;
            padding: 0;
        }

        /* ============================================================
           KEYPAD
           ============================================================ */

        .keypad {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .key {
            height: var(--key-h);
            display: grid;
            place-items: center;
            padding: 0;
            border: 1px solid var(--n-200);
            border-radius: 12px;
            background: #ffffff;
            color: var(--n-900);
            font-family: inherit;
            font-size: 22px;
            font-weight: 650;
            font-variant-numeric: tabular-nums;
            box-shadow: none;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease, color .15s ease;
            touch-action: manipulation;
            -webkit-user-select: none;
            user-select: none;
        }

        .key:active {
            background: var(--green-50);
            border-color: var(--green-600);
            color: var(--green-800);
        }

        .key:focus-visible {
            outline: none;
            border-color: var(--green-700);
        }

        .key-fn {
            background: var(--n-50);
            color: var(--n-600);
            font-size: 14px;
        }

        .key svg {
            width: 24px;
            height: 24px;
        }

        @media (hover: hover) {
            .key:hover {
                background: var(--green-50);
                border-color: var(--green-600);
                color: var(--green-800);
            }

            .key-fn:hover {
                background: var(--green-100);
                border-color: var(--green-600);
                color: var(--green-800);
            }
        }

        .form.is-loading .keypad {
            opacity: .6;
            pointer-events: none;
        }

        /* ============================================================
           SUBMIT BUTTON
           ============================================================ */

        .login-button {
            width: 100%;
            height: var(--btn-h);
            border: 1px solid var(--green-700);
            border-radius: var(--radius);
            background: var(--green-700);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease;
            touch-action: manipulation;
        }

        .login-button:hover {
            background: var(--green-800);
            border-color: var(--green-800);
        }

        .login-button:focus-visible {
            outline: none;
            border-color: var(--green-900);
        }

        .login-button:disabled {
            opacity: .7;
            cursor: not-allowed;
        }

        .login-button-inner {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .spinner {
            display: none;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, .35);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        .login-button.is-loading .spinner {
            display: inline-block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Footer */

        .page-footer {
            font-size: 12px;
            line-height: 1.5;
            text-align: center;
            color: var(--n-500);
        }

        /* ============================================================
           DARK MODE
           ============================================================ */

        html.dark,
        body.dark,
        [data-theme="dark"],
        [data-bs-theme="dark"] {
            color-scheme: dark;

            --n-900: #e5eee8;
            --n-700: #c7d5cb;
            --n-600: #aebdb2;
            --n-500: #9aaba0;
            --n-400: #829488;
            --n-300: #405346;
            --n-200: #2b3b30;
            --n-100: #17231b;
            --n-50: #1c3023;

            --green-50: #1c3023;
            --green-100: #24452e;
        }

        html.dark body,
        body.dark,
        [data-theme="dark"],
        [data-bs-theme="dark"] {
            background: #111a14;
            color: #e5eee8;
        }

        html.dark .page,
        body.dark .page,
        [data-theme="dark"] .page,
        [data-bs-theme="dark"] .page {
            background: #111a14;
        }

        html.dark .card,
        body.dark .card,
        [data-theme="dark"] .card,
        [data-bs-theme="dark"] .card {
            background: #17231b;
            border-color: #2b3b30;
            box-shadow: none;
        }

        html.dark .brand-mark,
        body.dark .brand-mark,
        [data-theme="dark"] .brand-mark,
        [data-bs-theme="dark"] .brand-mark {
            background: var(--green-700);
            color: #ffffff;
        }

        html.dark .brand-name,
        body.dark .brand-name,
        [data-theme="dark"] .brand-name,
        [data-bs-theme="dark"] .brand-name {
            color: #4ade80;
        }

        html.dark .heading,
        body.dark .heading,
        [data-theme="dark"] .heading,
        [data-bs-theme="dark"] .heading {
            color: #e5eee8;
        }

        html.dark .pin-display,
        body.dark .pin-display,
        [data-theme="dark"] .pin-display,
        [data-bs-theme="dark"] .pin-display {
            background: #111a14;
            border-color: #405346;
        }

        html.dark .pin-display.is-active,
        body.dark .pin-display.is-active,
        [data-theme="dark"] .pin-display.is-active,
        [data-bs-theme="dark"] .pin-display.is-active {
            background: #172b1e;
            border-color: #4ade80;
        }

        html.dark .key,
        body.dark .key,
        [data-theme="dark"] .key,
        [data-bs-theme="dark"] .key {
            background: #1c3023;
            border-color: #2b3b30;
            color: #e5eee8;
        }

        html.dark .key-fn,
        body.dark .key-fn,
        [data-theme="dark"] .key-fn,
        [data-bs-theme="dark"] .key-fn {
            background: #17231b;
            color: #aebdb2;
        }

        html.dark .key:hover,
        body.dark .key:hover,
        [data-theme="dark"] .key:hover,
        [data-bs-theme="dark"] .key:hover {
            background: #24452e;
            border-color: #4ade80;
            color: #4ade80;
        }

        html.dark .login-button,
        body.dark .login-button,
        [data-theme="dark"] .login-button,
        [data-bs-theme="dark"] .login-button {
            background: #15803d;
            border-color: #15803d;
            color: #ffffff;
        }

        html.dark .login-button:hover,
        body.dark .login-button:hover,
        [data-theme="dark"] .login-button:hover,
        [data-bs-theme="dark"] .login-button:hover {
            background: #166534;
            border-color: #166534;
        }

        html.dark .page-footer,
        body.dark .page-footer,
        [data-theme="dark"] .page-footer,
        [data-bs-theme="dark"] .page-footer {
            color: #9aaba0;
        }

        /* ============================================================
           RESPONSIVE
           ============================================================ */

        @media (max-width: 479px) {
            body {
                background: #ffffff;
            }

            .page {
                justify-content: space-between;
                gap: 16px;
                padding-left: calc(20px + var(--safe-left));
                padding-right: calc(20px + var(--safe-right));
            }

            .card {
                margin: auto 0;
                padding: 0;
                max-width: 440px;
                border: 0;
                border-radius: 0;
                box-shadow: none;
                background: transparent;
            }

            .page-footer {
                margin-top: auto;
            }

            .brand {
                flex-direction: row;
                justify-content: center;
                gap: 10px;
                margin-bottom: 16px;
            }

            .brand-mark {
                width: 36px;
                height: 36px;
                border-radius: 9px;
                font-size: 16px;
            }

            .brand-name {
                font-size: 16px;
                color: var(--green-800);
            }

            .subheading {
                margin-bottom: 20px;
            }
        }

        @media (max-width: 359px) {
            :root {
                --key-h: 50px;
                --pin-h: 50px;
                --btn-h: 46px;
                --dot: 11px;
                --dot-gap: 11px;
            }

            .heading {
                font-size: 21px;
            }

            .keypad {
                gap: 8px;
            }
        }

        @media (max-height: 780px) {
            :root {
                --key-h: 52px;
                --pin-h: 52px;
                --btn-h: 48px;
            }

            .subheading {
                margin-bottom: 20px;
            }

            .form-main {
                margin-bottom: 14px;
            }

            .keypad {
                gap: 8px;
                margin-bottom: 16px;
            }
        }

        @media (max-height: 640px) {
            :root {
                --key-h: 46px;
                --pin-h: 46px;
                --btn-h: 44px;
            }

            .page {
                justify-content: flex-start;
                gap: 16px;
                padding-top: calc(16px + var(--safe-top));
                padding-bottom: calc(16px + var(--safe-bottom));
            }

            .card {
                padding-top: 20px;
                padding-bottom: 20px;
            }

            .brand {
                flex-direction: row;
                justify-content: center;
                margin-bottom: 12px;
                gap: 10px;
            }

            .brand-mark {
                width: 32px;
                height: 32px;
                font-size: 15px;
                border-radius: 8px;
            }

            .heading {
                font-size: 20px;
            }

            .subheading {
                margin-bottom: 14px;
            }

            .field-label {
                margin-bottom: 8px;
            }

            .hint {
                margin-top: 6px;
            }

            .keypad {
                gap: 6px;
                margin-bottom: 12px;
            }

            .key {
                font-size: 19px;
            }
        }

        @media (max-height: 520px) and (orientation: landscape) {
            :root {
                --key-h: 42px;
                --pin-h: 44px;
                --btn-h: 44px;
            }

            .card {
                max-width: 600px;
                padding-top: 14px;
                padding-bottom: 14px;
            }

            .brand,
            .subheading,
            .page-footer {
                display: none;
            }

            .heading {
                font-size: 18px;
                margin-bottom: 12px;
            }

            .form {
                display: grid;
                grid-template-columns: 1fr 1fr;
                grid-template-areas:
                    "main keypad"
                    "submit keypad";
                grid-template-rows: auto 1fr;
                column-gap: 20px;
                align-items: start;
            }

            .form-main {
                grid-area: main;
                margin-bottom: 12px;
            }

            .keypad {
                grid-area: keypad;
                margin-bottom: 0;
            }

            .form-submit {
                grid-area: submit;
            }
        }

        /* Large screens */

        @media (min-width: 1024px) {
            body {
                background: #ffffff;
            }

            .shell {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .visual {
                display: flex;
                position: sticky;
                top: 0;
                height: 100dvh;
                padding:
                    calc(clamp(32px, 4vw, 56px) + var(--safe-top))
                    clamp(32px, 4vw, 56px)
                    calc(clamp(32px, 4vw, 56px) + var(--safe-bottom))
                    calc(clamp(32px, 4vw, 56px) + var(--safe-left));
            }

            .page {
                justify-content: center;
                background: #ffffff;
                padding:
                    calc(32px + var(--safe-top))
                    calc(clamp(32px, 5vw, 96px) + var(--safe-right))
                    calc(32px + var(--safe-bottom))
                    clamp(32px, 5vw, 96px);
            }

            .card {
                max-width: 400px;
                padding: 0;
                background: transparent;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .brand,
            .page-footer {
                display: none;
            }

            .heading {
                font-size: 28px;
                margin-bottom: 8px;
            }

            .subheading {
                font-size: 15px;
                margin-bottom: 28px;
            }
        }

        @media (min-width: 1440px) {
            .shell {
                grid-template-columns: 1.25fr 1fr;
            }

            .card {
                max-width: 420px;
            }
        }

        @media (min-width: 1920px) and (min-height: 900px) {
            :root {
                --pin-h: 66px;
                --key-h: 72px;
                --btn-h: 58px;
                --dot: 14px;
                --dot-gap: 18px;
            }

            .shell {
                grid-template-columns: 1.3fr 1fr;
            }

            .card {
                max-width: 480px;
            }

            .visual-brand {
                font-size: 19px;
            }

            .visual-mark {
                width: 44px;
                height: 44px;
                font-size: 20px;
            }

            .visual-footer {
                font-size: 13px;
            }

            .heading {
                font-size: 32px;
            }

            .subheading,
            .hint {
                font-size: 16px;
            }

            .keypad {
                gap: 12px;
            }

            .key {
                font-size: 26px;
            }

            .key-fn {
                font-size: 15px;
            }

            .login-button {
                font-size: 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<div class="shell">

    <!-- Image panel (large screens only) -->
    <aside class="visual" aria-hidden="true">
        <div class="visual-brand">
            <span class="visual-mark">P</span>
            <span>{{ ucfirst(tenant('id')) }} POS</span>
        </div>

        <div class="visual-footer">
            &copy; {{ date('Y') }} {{ ucfirst(tenant('id')) }} POS
        </div>
    </aside>

    <!-- Sign in -->
    <div class="page">

        <main class="card">

            <div class="brand">
                <span class="brand-mark" aria-hidden="true">P</span>
                <span class="brand-name">{{ ucfirst(tenant('id')) }} POS</span>
            </div>

            <h1 class="heading">Staff sign in</h1>
            <p class="subheading">Enter your PIN to continue.</p>

            <form method="POST" action="{{ route('login') }}" id="loginForm" class="form" novalidate>
                @csrf

                <div class="form-main">
                    @if ($errors->any())
                        <div class="error" role="alert">
                            <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <span class="field-label" id="pinLabel">Staff PIN</span>

                    <div class="pin-display {{ $errors->any() ? 'is-invalid' : '' }}"
                         id="pinDisplay"
                         role="group"
                         aria-labelledby="pinLabel"
                         aria-describedby="pinHint">

                        <span class="dots" id="pinDots" aria-hidden="true">
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                        </span>

                        <span class="sr-only" id="pinStatus" aria-live="polite">No digits entered</span>
                    </div>

                    <p class="hint" id="pinHint">4 to 8 digits</p>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="pin-hidden"
                        inputmode="none"
                        autocomplete="off"
                        maxlength="8"
                        tabindex="-1"
                        aria-hidden="true"
                        readonly
                    >
                </div>

                <div class="keypad" role="group" aria-label="PIN keypad">
                    <button type="button" class="key" data-key="1">1</button>
                    <button type="button" class="key" data-key="2">2</button>
                    <button type="button" class="key" data-key="3">3</button>
                    <button type="button" class="key" data-key="4">4</button>
                    <button type="button" class="key" data-key="5">5</button>
                    <button type="button" class="key" data-key="6">6</button>
                    <button type="button" class="key" data-key="7">7</button>
                    <button type="button" class="key" data-key="8">8</button>
                    <button type="button" class="key" data-key="9">9</button>

                    <button type="button" class="key key-fn" data-action="clear" aria-label="Clear PIN">
                        Clear
                    </button>

                    <button type="button" class="key" data-key="0">0</button>

                    <button type="button" class="key key-fn" data-action="back" aria-label="Delete last digit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 9.75L14.25 12m0 0l2.25 2.25M14.25 12l2.25-2.25M14.25 12L12 14.25m-2.58 4.92l-6.375-6.375a1.125 1.125 0 010-1.59L9.42 4.83c.211-.211.498-.33.796-.33H19.5a2.25 2.25 0 012.25 2.25v10.5a2.25 2.25 0 01-2.25 2.25h-9.284c-.298 0-.585-.119-.796-.33z"/>
                        </svg>
                    </button>
                </div>

                <div class="form-submit">
                    <button type="submit" class="login-button" id="loginButton">
                        <span class="login-button-inner">
                            <span class="spinner" aria-hidden="true"></span>
                            <span class="btn-label">Sign in</span>
                        </span>
                    </button>
                </div>
            </form>

        </main>

        <footer class="page-footer">
            &copy; {{ date('Y') }} {{ ucfirst(tenant('id')) }} POS
        </footer>

    </div>

</div>

<script>
    (function () {
        const MIN = 4, MAX = 8, MIN_SLOTS = 6;
        const HINT = '4 to 8 digits';

        const form = document.getElementById('loginForm');
        const hidden = document.getElementById('password');
        const display = document.getElementById('pinDisplay');
        const dots = document.getElementById('pinDots');
        const status = document.getElementById('pinStatus');
        const hint = document.getElementById('pinHint');
        const keypad = form.querySelector('.keypad');
        const button = document.getElementById('loginButton');

        let pin = '';
        let submitted = false;

        function render() {
            const count = Math.min(MAX, Math.max(MIN_SLOTS, pin.length));

            if (dots.children.length !== count) {
                dots.innerHTML = '';

                for (let i = 0; i < count; i++) {
                    const dot = document.createElement('span');
                    dot.className = 'dot';
                    dots.appendChild(dot);
                }
            }

            Array.prototype.forEach.call(dots.children, function (dot, index) {
                dot.classList.toggle('is-filled', index < pin.length);
            });

            display.classList.toggle('is-active', pin.length > 0);
            hidden.value = pin;

            status.textContent = pin.length
                ? pin.length + (pin.length === 1 ? ' digit entered' : ' digits entered')
                : 'No digits entered';
        }

        function clearError() {
            display.classList.remove('is-invalid', 'shake');
            hint.classList.remove('is-error');
            hint.textContent = HINT;
        }

        function showError() {
            display.classList.add('is-invalid');
            display.classList.remove('shake');

            void display.offsetWidth;

            display.classList.add('shake');
            hint.classList.add('is-error');
            hint.textContent = 'PIN must be 4 to 8 digits';
        }

        function setLoading(isLoading) {
            submitted = isLoading;
            button.disabled = isLoading;
            button.classList.toggle('is-loading', isLoading);
            form.classList.toggle('is-loading', isLoading);

            button.querySelector('.btn-label').textContent =
                isLoading ? 'Signing in…' : 'Sign in';
        }

        function submitForm() {
            if (form.requestSubmit) {
                form.requestSubmit();
            } else {
                form.submit();
            }
        }

        function autoSubmitIfFull() {
            if (pin.length === MAX) {
                setLoading(true);
                setTimeout(submitForm, 150);
            }
        }

        function addDigit(digit) {
            if (submitted || pin.length >= MAX) return;

            pin += digit;
            clearError();
            render();
            autoSubmitIfFull();
        }

        function backspace() {
            if (submitted) return;

            pin = pin.slice(0, -1);
            clearError();
            render();
        }

        function clearAll() {
            if (submitted) return;

            pin = '';
            clearError();
            render();
        }

        /* On-screen keypad */
        keypad.addEventListener('click', function (event) {
            const key = event.target.closest('.key');

            if (!key) return;

            if (key.dataset.key) {
                addDigit(key.dataset.key);
            } else if (key.dataset.action === 'back') {
                backspace();
            } else if (key.dataset.action === 'clear') {
                clearAll();
            }

            if (event.detail > 0) {
                key.blur();
            }
        });

        /* Physical keyboard / numpad */
        document.addEventListener('keydown', function (event) {
            if (event.ctrlKey || event.metaKey || event.altKey) return;

            if (/^\d$/.test(event.key)) {
                event.preventDefault();
                addDigit(event.key);
            } else if (event.key === 'Backspace') {
                event.preventDefault();
                backspace();
            } else if (event.key === 'Escape') {
                clearAll();
            } else if (event.key === 'Enter') {
                if (event.target.closest && event.target.closest('button')) return;

                event.preventDefault();

                if (!submitted) {
                    submitForm();
                }
            }
        });

        /* Paste a PIN */
        document.addEventListener('paste', function (event) {
            const text = (event.clipboardData || window.clipboardData).getData('text');
            const digits = text.replace(/\D/g, '').slice(0, MAX);

            if (!digits || submitted) return;

            event.preventDefault();

            pin = digits;
            clearError();
            render();
            autoSubmitIfFull();
        });

        /* Form validation */
        form.addEventListener('submit', function (event) {
            if (pin.length < MIN || pin.length > MAX) {
                event.preventDefault();
                setLoading(false);
                showError();
                return;
            }

            hidden.value = pin;
            setLoading(true);
        });

        /* Back/forward cache */
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                pin = '';
                setLoading(false);
                clearError();
                render();
            }
        });

        render();
    })();
</script>

</body>
</html>