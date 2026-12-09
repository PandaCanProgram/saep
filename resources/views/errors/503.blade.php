<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#1c3153">
    <title>Maintenance in progress — SAEP</title>
    <link rel="icon" href="{{ asset(config('society.assets.logo')) }}" type="image/jpeg">
    <style>
        :root { color-scheme: light; --ink: #1c3153; --accent: #30328c; --yellow: #fff100; --muted: #5f6e85; --line: #e1e6ef; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; min-height: 100svh; display: grid; place-items: center; padding: 40px 24px; background: #f4f6fa; color: var(--ink); font-family: 'Segoe UI', Arial, sans-serif; -webkit-font-smoothing: antialiased; }
        main { width: min(100%, 720px); overflow: hidden; background: white; border: 1px solid var(--line); border-top: 4px solid var(--ink); border-radius: 12px; box-shadow: 0 20px 70px #1c315308; }
        .brand { display: flex; align-items: center; gap: 15px; padding: 30px 40px; border-bottom: 1px solid var(--line); }
        .brand img { width: 64px; height: 64px; object-fit: contain; flex-shrink: 0; }
        .brand strong { display: block; font-size: 24px; line-height: 1.2; letter-spacing: -.025em; }
        .brand p { margin: 5px 0 0; color: var(--muted); font-size: 12px; line-height: 1.5; }
        .message { padding: 50px 40px 45px; }
        .status { display: inline-flex; align-items: center; gap: 9px; margin: 0 0 24px; padding: 7px 12px; background: #f0f2fa; color: var(--accent); border: 1px solid #e0e4f3; border-radius: 30px; font-size: 12px; font-weight: 600; }
        .status::before { content: ''; display: block; width: 8px; height: 8px; background: var(--yellow); border: 1px solid #9c9400; border-radius: 50%; }
        h1 { font-size: clamp(36px, 6vw, 54px); line-height: 1.1; letter-spacing: -.05em; font-weight: 600; margin: 0 0 22px; max-width: 510px; }
        h1::after { content: ''; display: block; width: 46px; height: 4px; background: var(--yellow); margin-top: 25px; }
        .description { max-width: 510px; margin: 0; color: var(--muted); font-size: 16px; line-height: 1.8; }
        .actions { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; margin-top: 30px; }
        .button { display: inline-flex; align-items: center; justify-content: center; gap: 14px; min-height: 46px; padding: 12px 20px; color: white; background: var(--ink); border: 1px solid var(--ink); border-radius: 5px; text-decoration: none; font-size: 14px; font-weight: 600; }
        .button:hover { background: var(--accent); border-color: var(--accent); }
        .button svg { width: 17px; height: 17px; }
        .contact { font-size: 13px; color: var(--muted); line-height: 1.6; margin: 0; }
        .contact a { display: block; color: var(--accent); text-decoration: underline; text-underline-offset: 3px; overflow-wrap: anywhere; }
        a:focus-visible { outline: 3px solid var(--accent); outline-offset: 4px; }
        footer { padding: 20px 40px; background: #fafbfe; border-top: 1px solid var(--line); color: var(--muted); font-size: 12px; line-height: 1.6; }
        @media (max-width: 480px) {
            body { padding: 24px 16px; }
            .brand { padding: 24px; gap: 12px; }
            .brand img { width: 52px; height: 52px; }
            .brand strong { font-size: 22px; }
            .brand p { font-size: 11px; }
            .message { padding: 34px 24px; }
            .description { font-size: 15px; }
            .actions { gap: 20px; }
            footer { padding: 18px 24px; }
        }
    </style>
</head>
<body>
    <main aria-labelledby="maintenance-title">
        <header class="brand">
            <img src="{{ asset(config('society.assets.logo')) }}" width="64" height="64" alt="SAEP official emblem">
            <div><strong>SAEP</strong><p>Society of Aerospace Engineers<br>of the Philippines</p></div>
        </header>
        <section class="message">
            <p class="status">Maintenance in progress</p>
            <h1 id="maintenance-title">We’ll be back soon.</h1>
            <p class="description">We’re making a few improvements to the SAEP website. Please check back soon for stories, updates, and more from our aerospace community.</p>
            <div class="actions">
                <a class="button" href="{{ url('/') }}">Check again <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5"></path><path d="M6.1 7a7 7 0 0 1 11.5-1L20 9M4 15l2.4 3A7 7 0 0 0 17.9 17"></path></svg></a>
                <p class="contact">For inquiries, reach us at<a href="mailto:{{ config('society.email') }}">{{ config('society.email') }}</a></p>
            </div>
        </section>
        <footer>Thank you for your patience and for being part of the SAEP community.</footer>
    </main>
</body>
</html>
