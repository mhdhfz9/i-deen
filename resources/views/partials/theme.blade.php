<style>
    :root {
        --page-max: 72rem;
        --glass-bg: rgba(255, 255, 255, 0.48);
        --glass-bg-strong: rgba(255, 255, 255, 0.72);
        --glass-bg-soft: rgba(255, 255, 255, 0.32);
        --glass-border: rgba(255, 255, 255, 0.72);
        --glass-edge: rgba(148, 163, 184, 0.22);
        --glass-shadow: 0 10px 40px rgba(15, 23, 42, 0.07);
        --glass-inner: inset 0 1px 0 rgba(255, 255, 255, 0.92);
        --glass-inner-soft: inset 0 1px 0 rgba(255, 255, 255, 0.55);
        --radius-card: 1.25rem;
    }

    html,
    body {
        min-height: 100vh;
    }

    body.app-body {
        font-family:
            -apple-system,
            BlinkMacSystemFont,
            'SF Pro Text',
            'Segoe UI',
            system-ui,
            sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        color: #0f172a;
        letter-spacing: -0.015em;
        font-size: 15px;
        line-height: 1.5;
    }

    body {
        background:
            radial-gradient(1100px 620px at -12% -8%, rgba(99, 102, 241, 0.16), transparent 58%),
            radial-gradient(920px 520px at 108% 4%, rgba(168, 85, 247, 0.12), transparent 52%),
            radial-gradient(880px 560px at 52% 108%, rgba(59, 130, 246, 0.1), transparent 58%),
            linear-gradient(180deg, #f1f5f9 0%, #ffffff 52%, #f8fafc 100%);
        background-attachment: fixed;
    }

    [x-cloak] {
        display: none !important;
    }

    /* Page frame — satu lebar konsisten untuk semua halaman */
    .app-shell {
        width: 100%;
        max-width: var(--page-max);
        margin-left: auto;
        margin-right: auto;
        padding-left: 1rem;
        padding-right: 1rem;
    }

    @media (min-width: 640px) {
        .app-shell {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    }

    @media (min-width: 1024px) {
        .app-shell {
            padding-left: 2rem;
            padding-right: 2rem;
        }
    }

    .app-main {
        padding-top: 2.5rem;
        padding-bottom: 3rem;
    }

    .app-auth {
        padding: 1rem;
        display: flex;
        min-height: 100vh;
        align-items: center;
        justify-content: center;
    }

    .app-brand {
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: -0.03em;
        color: #4f46e5;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .app-brand:hover {
        color: #4338ca;
    }

    .app-nav-actions {
        display: flex;
        flex: 1;
        align-items: center;
        justify-content: flex-end;
        gap: 1rem;
    }

    .app-nav-link {
        font-size: 0.8125rem;
        font-weight: 700;
        color: #64748b;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .app-nav-link:hover {
        color: #ef4444;
    }

    .app-nav-link--accent:hover {
        color: #4f46e5;
    }

    .app-nav-sep {
        margin: 0 0.125rem;
        color: #e2e8f0;
        user-select: none;
    }

    /* Navigation bar — iOS translucent strip */
    .glass-nav {
        background: rgba(255, 255, 255, 0.58);
        backdrop-filter: blur(22px) saturate(190%);
        -webkit-backdrop-filter: blur(22px) saturate(190%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.65);
        box-shadow: var(--glass-inner-soft), 0 1px 24px rgba(15, 23, 42, 0.05);
    }

    /* Liquid glass surfaces */
    .glass {
        background: var(--glass-bg);
        backdrop-filter: blur(22px) saturate(185%);
        -webkit-backdrop-filter: blur(22px) saturate(185%);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-card);
        box-shadow: var(--glass-inner), var(--glass-shadow);
    }

    .glass-strong {
        background: var(--glass-bg-strong);
        backdrop-filter: blur(26px) saturate(190%);
        -webkit-backdrop-filter: blur(26px) saturate(190%);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-card);
        box-shadow: var(--glass-inner), var(--glass-shadow);
    }

    .glass-soft {
        background: var(--glass-bg-soft);
        backdrop-filter: blur(16px) saturate(175%);
        -webkit-backdrop-filter: blur(16px) saturate(175%);
        border: 1px solid rgba(255, 255, 255, 0.55);
        border-radius: calc(var(--radius-card) - 4px);
        box-shadow: var(--glass-inner-soft), 0 6px 24px rgba(15, 23, 42, 0.05);
    }

    .glass-input {
        background: rgba(255, 255, 255, 0.72) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 0.625rem;
    }

    .glass-input:focus {
        background: rgba(255, 255, 255, 0.94) !important;
        outline: none;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.22);
    }

    /* Tajuk halaman yang konsisten */
    .app-page-title {
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -0.035em;
        color: #0f172a;
        line-height: 1.2;
    }

    .app-page-meta {
        margin-top: 0.375rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: #4f46e5;
    }

    .app-page-desc {
        margin-top: 0.25rem;
        font-size: 0.875rem;
        color: #64748b;
    }
</style>
