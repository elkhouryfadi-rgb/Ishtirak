
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#161b25">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/reader.webmanifest">
    <title>Ishtirak | Mobile Reader</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <style>
        /* Same design tokens as the dashboard (public/css/payments.css), so the phone app looks like the rest of Ishtirak. */
        :root {
            --bg: #f2f3f6; --surface: #ffffff; --sunk: #e9ebf0; --fg: #1a2130; --muted: #5e6778; --line: #d9dde4;
            --side: #161b25; --side-fg: #c9cfda; --side-muted: #7f8899;
            --accent: #e09200; --accent-ink: #1d1300; --accent-soft: #fdf1d6;
            --ok: #1d8a4b; --ok-soft: #e0f3e7; --warn: #b25a07; --warn-soft: #fdebd4; --bad: #c23a2b; --bad-soft: #fbe2de;
            --f-display: "Space Grotesk", system-ui, sans-serif; --f-body: "Inter", system-ui, sans-serif; --f-mono: "JetBrains Mono", ui-monospace, monospace;

            /* names the markup below still uses */
            --border: var(--line);
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #11141a; --surface: #191e27; --sunk: #222834; --fg: #e6e9ef; --muted: #9ba4b3; --line: #2c3340;
                --side: #0b0e13; --side-fg: #c9cfda; --side-muted: #727b8c;
                --accent: #f2aa2a; --accent-ink: #1d1300; --accent-soft: #3a2b0f;
                --ok: #4cc483; --ok-soft: #153123; --warn: #f2a352; --warn-soft: #3a2614; --bad: #f06c5d; --bad-soft: #3a1a17;
                color-scheme: dark;
            }
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--fg);
            font-family: var(--f-body);
            font-size: 14px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        button, input, textarea {
            font: inherit;
            color: inherit;
        }

        button {
            cursor: pointer;
        }

        button:focus-visible,
        input:focus-visible,
        textarea:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .app {
            max-width: 540px;
            margin: auto;
            min-height: 100vh;
        }

        .header {
            background: var(--side);
            color: #fff;
            padding: 24px 22px 32px;
            border-radius: 0 0 14px 14px;
        }

        .topbar,
        .flex-between,
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-family: var(--f-display);
            font-size: 1.2rem;
            font-weight: 700;
        }

        .brand .logo {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--accent);
            display: grid;
            place-items: center;
            flex: none;
        }

        .brand .logo svg {
            width: 18px;
            height: 18px;
            fill: var(--accent-ink);
        }

        .demo-label {
            font: 600 .65rem/1 var(--f-mono);
            letter-spacing: .08em;
            border: 1px solid var(--side-muted);
            border-radius: 999px;
            padding: 7px 10px;
            color: var(--side-fg);
        }

        .reader-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .reader-header-actions form {
            margin: 0;
        }

        .topbar .reader-logout-button {
            background: transparent;
            border: 1px solid var(--side-muted);
            border-radius: 7px;
            color: #fff;
            padding: 6px 12px;
            font: inherit;
            font-size: .8rem;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
        }

        .topbar .reader-logout-button:hover,
        .topbar .reader-logout-button:focus-visible {
            background: rgba(255, 255, 255, 0.1);
            border-color: #fff;
        }

        @media (max-width: 420px) {
            .reader-header-actions .demo-label {
                display: none;
            }
        }

        .eyebrow {
            font: 600 .68rem/1 var(--f-mono);
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--side-fg);
            margin-top: 28px;
        }

        h1, h2, .big-number, .detail-number,
        .consumption-number {
            font-family: var(--f-display);
        }

        h1 {
            font-size: clamp(26px, 7vw, 32px);
            letter-spacing: -.5px;
            margin: 9px 0;
            line-height: 1.15;
        }

        .header-description {
            color: var(--side-fg);
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }

        main {
            padding: 20px 16px 50px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 13px;
        }

        .label {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .big-number,
        .detail-number,
        .consumption-number,
        .queue-stat-number,
        .queue-measure-value,
        .queue-count {
            font-family: var(--f-mono);
            font-variant-numeric: tabular-nums;
        }

        .big-number {
            font-size: 30px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            background: var(--sunk);
            overflow: hidden;
            margin: 17px 0 12px;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: var(--ok);
            transition: width .3s ease;
        }

        .primary-button {
            display: block;
            width: 100%;
            min-height: 48px;
            margin-top: 20px;
            border: 1px solid var(--accent);
            border-radius: 7px;
            background: var(--accent);
            color: var(--accent-ink);
            font-size: 14px;
            font-weight: 600;
            text-align: center;
        }

        .primary-button:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .section-heading {
            margin: 28px 0 14px;
        }

        .section-heading h2 {
            font-size: 1.1rem;
            margin: 0;
        }

        .search-input,
        .reading-input,
        .note-input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: var(--bg);
            padding: 13px 14px;
            color: var(--fg);
        }

        .search-input:focus,
        .reading-input:focus,
        .note-input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .search-input {
            font-size: 14px;
            margin-bottom: 15px;
        }

        .subscriber {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            text-align: left;
            color: var(--fg);
        }

        .subscriber:active {
            transform: scale(.99);
        }

        .subscriber-info {
            min-width: 0;
        }

        .subscriber-name {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .subscriber-location {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .badge {
            font: 600 .7rem var(--f-mono);
            padding: 4px 9px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .badge-pending {
            background: var(--warn-soft);
            color: var(--warn);
        }

        .badge-saved {
            background: var(--ok-soft);
            color: var(--ok);
        }

        .connection {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 12px;
        }

        .connection-online {
            background: var(--ok-soft);
            color: var(--ok);
        }

        .connection-offline {
            background: var(--warn-soft);
            color: var(--warn);
        }

        .connection-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        .offline-ready {
            font-size: 12px;
            color: var(--muted);
            padding: 2px 4px 13px;
        }

        /* hon l pending queue men nafs l IndexedDB */
        .queue-open {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--surface);
            padding: 16px 18px;
            color: var(--fg);
            text-align: left;
            margin: 0 0 14px;
        }

        .queue-open-copy {
            flex: 1;
            min-width: 0;
        }

        .queue-open-title {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .queue-open-detail {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .queue-count {
            min-width: 35px;
            height: 35px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--warn-soft);
            color: var(--warn);
            font-weight: 700;
        }

        .queue-intro {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .queue-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 17px;
        }

        .queue-stat {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 13px;
            background: var(--bg);
        }

        .queue-stat-number {
            display: block;
            font-weight: 700;
            font-size: 22px;
            margin-top: 4px;
        }

        .queue-filters {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 9px;
            margin: 19px 0 13px;
        }

        .queue-filter {
            min-height: 43px;
            padding: 9px 12px;
            border-radius: 7px;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .queue-filter[aria-pressed="true"] {
            background: var(--accent);
            color: var(--accent-ink);
            border-color: var(--accent);
        }

        .queue-item-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 9px;
        }

        .queue-item-heading .subscriber-name {
            margin-bottom: 5px;
        }

        .badge-attention {
            background: var(--bad-soft);
            color: var(--bad);
        }

        .queue-measures {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 7px;
            margin-top: 16px;
            padding: 14px 0;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        .queue-measure-label {
            color: var(--muted);
            font-size: 10px;
        }

        .queue-measure-value {
            margin-top: 5px;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .queue-recorded {
            color: var(--muted);
            font-size: 11px;
            margin-top: 13px;
        }

        .queue-note {
            font-size: 12px;
            line-height: 1.6;
            border-radius: 8px;
            padding: 12px;
            background: var(--bad-soft);
            color: var(--bad);
            margin-top: 12px;
            overflow-wrap: anywhere;
        }

        .queue-edit {
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: var(--surface);
            color: var(--fg);
            font-size: 12px;
            font-weight: 700;
        }

        .queue-edit:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .sync-preview-json {
            margin: 13px 0 0;
            padding: 12px;
            max-height: 300px;
            overflow: auto;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--bg);
            font: 11px/1.5 var(--f-mono);
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .back-button {
            background: transparent;
            border: none;
            color: var(--muted);
            padding: 12px 0;
            font-size: 13px;
            font-weight: 600;
        }

        .reading-title {
            font-size: 24px;
            letter-spacing: -.4px;
            margin: 14px 0 7px;
        }

        .reading-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: 24px 0 18px;
        }

        .detail-box {
            border-radius: 10px;
            background: var(--surface);
            border: 1px solid var(--line);
            padding: 15px;
        }

        .detail-number {
            font-weight: 700;
            font-size: 22px;
            margin-top: 7px;
        }

        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .reading-input {
            font-family: var(--f-mono);
            font-size: 26px;
            font-weight: 700;
            letter-spacing: .03em;
        }

        .note-input {
            min-height: 90px;
            resize: vertical;
            font-size: 13px;
        }

        .consumption-card {
            margin-top: 17px;
            background: var(--side);
            border-radius: 10px;
            padding: 20px;
            color: #fff;
        }

        .consumption-number {
            font-size: 29px;
            font-weight: 700;
            margin-top: 7px;
        }

        .message {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 15px;
        }

        .message-warning {
            background: var(--warn-soft);
            color: var(--warn);
        }

        .message-error {
            background: var(--bad-soft);
            color: var(--bad);
        }

        .message-success {
            background: var(--ok-soft);
            color: var(--ok);
        }

        .hint {
            text-align: center;
            font-size: 11px;
            color: var(--muted);
            line-height: 1.7;
            margin-top: 22px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: var(--muted);
            font-size: 13px;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 380px) {
            .header {
                padding-left: 18px;
                padding-right: 18px;
            }

            main {
                padding-left: 12px;
                padding-right: 12px;
            }
        }
    </style>
</head>

<body>
<div class="app">

    <header class="header">
        <div class="topbar">
            <div class="brand">
                <span class="logo" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg></span>
                <span>Ishtirak</span>
            </div>
            <div class="reader-header-actions">
                <span class="demo-label">READER WORKSPACE</span>
                <form id="reader-logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="reader-logout-button">Log out</button>
                </form>
            </div>
        </div>

        <div class="eyebrow" id="reader-eyebrow">Loading route...</div>

        <h1 id="page-title">Ready for your round?</h1>

        <p class="header-description" id="header-description">
            Your subscribers, readings, and progress in one place.
        </p>
    </header>

    <main>

        <section id="reader-local-protection-screen" class="hidden">
            <div class="card">
                <h2 id="reader-local-protection-title" style="font-size:20px;margin:0 0 10px">
                    Protect your saved readings
                </h2>
                <p class="label" id="reader-local-protection-help" style="line-height:1.6">
                    Use a private passphrase to encrypt readings stored on this device.
                </p>
                <form id="reader-local-protection-form" autocomplete="off">
                    <label class="field-label" for="reader-local-phrase">Local reading passphrase (12+ characters)</label>
                    <input id="reader-local-phrase" type="password" class="search-input"
                           minlength="12" maxlength="128" required autocomplete="new-password">
                    <div id="reader-local-confirm-area">
                        <label class="field-label" for="reader-local-confirm">Confirm passphrase</label>
                        <input id="reader-local-confirm" type="password" class="search-input"
                               minlength="12" maxlength="128" autocomplete="new-password">
                    </div>
                    <button id="reader-local-protection-button" class="primary-button" type="submit">
                        Protect and open readings
                    </button>
                </form>
                <p id="reader-local-protection-message" class="label" role="status"
                   aria-live="polite" style="line-height:1.6;margin-top:12px"></p>
                <p class="hint" style="text-align:left">
                    Keep this passphrase private. It is not your account password.
                    A forgotten passphrase cannot be recovered from the browser.
                    Never delete site storage while readings are pending.
                </p>
            </div>
        </section>

        <section id="dashboard-screen" class="hidden">

            <div id="connection-status" class="connection connection-online">
                <span class="connection-dot"></span>
                <span id="connection-text">Checking connection...</span>
            </div>

            <div id="offline-ready-status" class="offline-ready"
                 role="status" aria-live="polite">
                Preparing offline access...
            </div>

            <div class="card">
                <div class="flex-between">
                    <div>
                        <div class="label">
                            <span id="route-progress-label">Monthly progress</span>
                        </div>
                        <div class="big-number" id="progress-number">
                            0 / 0
                        </div>
                    </div>

                    <span class="badge badge-pending" id="progress-badge">
                        Not started
                    </span>
                </div>

                <div class="progress">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>

                <div class="label" id="remaining-text">
                    Loading subscribers...
                </div>

                <button class="primary-button" id="start-button" type="button" disabled>
                    Record a reading
                </button>
            </div>

            <button id="open-pending-button" class="queue-open" type="button" disabled>
                <span class="queue-open-copy">
                    <span class="queue-open-title" style="display:block">Pending sync</span>
                    <span class="queue-open-detail" style="display:block">
                        Review readings saved on this device
                    </span>
                </span>
                <span class="queue-count" id="dashboard-pending-count">0</span>
                <span aria-hidden="true">→</span>
            </button>

            <div class="section-heading">
                <h2>My subscribers</h2>
                <span class="label" id="subscriber-count">
                    Loading subscribers...
                </span>
            </div>

            <input
                class="search-input"
                id="subscriber-search"
                type="search"
                placeholder="Search name, building, or meter..."
                aria-label="Search subscribers"
            >

            <div id="subscriber-list"></div>

            <p class="hint">
                Assigned route · Live subscriber data<br>
                New readings are saved locally first. Select Sync to send them.
            </p>

            <div class="card" id="offline-setup-card" style="margin-top:20px">
                <h2 style="margin:0 0 10px;font-size:19px">Secure offline review</h2>
                <p class="label" style="line-height:1.6">
                    Protect a copy of your assigned route with a separate offline passphrase.
                    You can review it without internet for up to 7 days.
                </p>
                <form id="offline-setup-form" autocomplete="off">
                    <label class="field-label" for="offline-phrase" style="margin-top:15px">Offline passphrase (12+ characters)</label>
                    <input class="search-input" type="password" id="offline-phrase"
                           minlength="12" maxlength="128" required autocomplete="new-password">
                    <label class="field-label" for="offline-phrase-confirm">Confirm offline passphrase</label>
                    <input class="search-input" type="password" id="offline-phrase-confirm"
                           minlength="12" maxlength="128" required autocomplete="new-password">
                    <button class="primary-button" id="offline-enable-button" type="submit">
                        Enable secure offline review
                    </button>
                </form>
                <p class="label" id="offline-setup-message" role="status" aria-live="polite"
                   style="line-height:1.6;margin-top:12px">
                    Not configured on this device.
                </p>
                <p class="hint" style="text-align:left">
                    Keep this passphrase private. If forgotten, your encrypted offline copy
                    cannot be unlocked. Online readings remain unchanged.
                </p>
                <div id="offline-import-area" class="hidden"
                     style="border-top:1px solid var(--border);margin-top:20px;padding-top:16px">
                    <h3 style="font-size:17px;margin:0 0 8px">Import saved offline readings</h3>
                    <p class="label" style="line-height:1.6">
                        Back online? Unlock your saved readings and add them to Pending sync.
                        Nothing is sent to the server until you choose Sync.
                    </p>
                    <form id="offline-import-form" autocomplete="off">
                        <label class="field-label" for="offline-import-phrase">
                            Offline passphrase
                        </label>
                        <input class="search-input" type="password" id="offline-import-phrase"
                               minlength="12" maxlength="128" required autocomplete="new-password">
                        <button class="primary-button" id="offline-import-button" type="submit">
                            Import into Pending sync
                        </button>
                    </form>
                    <p class="label" id="offline-import-message" role="status" aria-live="polite"
                       style="line-height:1.6;margin-top:12px">
                        Encrypted copies are kept on this device as a recovery backup.
                    </p>
                </div>
                <div id="offline-renew-area" class="hidden"
                     style="border-top:1px solid var(--border);margin-top:20px;padding-top:16px">
                    <h3 style="font-size:17px;margin:0 0 8px">Renew offline access</h3>
                    <p class="label" style="line-height:1.6">
                        While signed in and online, renew the seven-day offline window.
                        Your saved encrypted readings stay unchanged. If your assigned route
                        or billing month changed, renewal will stop safely.
                    </p>
                    <form id="offline-renew-form" autocomplete="off">
                        <label class="field-label" for="offline-renew-phrase">Offline passphrase</label>
                        <input class="search-input" type="password" id="offline-renew-phrase"
                               minlength="12" maxlength="128" required autocomplete="new-password">
                        <button class="primary-button" id="offline-renew-button" type="submit">
                            Renew 7-day offline access
                        </button>
                    </form>
                    <p class="label" id="offline-renew-message" role="status" aria-live="polite"
                       style="line-height:1.6;margin-top:12px">
                        Renewal requires an active Reader session and your current offline passphrase.
                    </p>
                </div>
            </div>
        </section>

        <section id="pending-screen" class="hidden">

            <button class="back-button" id="pending-back-button" type="button">
                ← Back to dashboard
            </button>

            <div class="card">
                <div class="flex-between">
                    <h2 style="margin:0; font-size:21px">Pending readings</h2>
                    <span class="badge badge-pending" id="queue-total-badge">
                        0 to send
                    </span>
                </div>
                <p class="queue-intro">
                    Review saved readings and retry those awaiting confirmation.
                    These readings are awaiting server confirmation.
                </p>
                <div class="queue-stats">
                    <div class="queue-stat">
                        <div class="label">Waiting to sync</div>
                        <span id="queue-count" class="queue-stat-number">0</span>
                    </div>
                    <div class="queue-stat">
                        <div class="label">Needs attention</div>
                        <span id="queue-attention-count" class="queue-stat-number">0</span>
                    </div>
                </div>
            </div>

            <div class="queue-filters" role="group" aria-label="Pending readings filter">
                <button id="queue-filter-all" class="queue-filter"
                        type="button" aria-pressed="true">All pending</button>
                <button id="queue-filter-flagged" class="queue-filter"
                        type="button" aria-pressed="false">Needs attention</button>
            </div>

            <div id="pending-list" aria-live="polite"></div>

            <!-- Manual synchronization with server confirmation -->
            <button class="primary-button" id="sync-readings-button"
                    type="button" disabled>
                No readings to sync
            </button>

            <button class="queue-edit" id="preview-sync-button"
                    type="button" disabled>
                Preview API batch (nothing is sent)
            </button>

            <div id="sync-preview-message"
                 class="message message-success hidden"
                 role="status" aria-live="polite"></div>

            <details id="sync-preview-details" class="card hidden"
                     style="margin-top:13px">
                <summary style="cursor:pointer;font-size:13px;font-weight:700">
                    View prepared sync JSON
                </summary>
                <pre id="sync-preview-json" class="sync-preview-json"></pre>
            </details>

            <div class="message message-warning" role="note">
                <strong>Manual synchronization.</strong>
                Pending readings stay on this device until confirmed by the server.
                Synchronization starts only when you select Sync.
            </div>

            <p class="hint">
                This queue belongs to your authenticated Reader account.
                Server-confirmed readings are marked as synced.
            </p>
        </section>

        <section id="reading-screen" class="hidden">

            <button class="back-button" id="back-button" type="button">
                ← Back to subscribers
            </button>

            <h2 class="reading-title" id="selected-name">
                Subscriber
            </h2>

            <p class="label" id="selected-location"></p>

            <div class="reading-details">
                <div class="detail-box">
                    <div class="label">Previous reading</div>
                    <div class="detail-number" id="previous-reading">
                        0.0
                    </div>
                    <div class="label">kWh</div>
                </div>

                <div class="detail-box">
                    <div class="label">Meter number</div>
                    <div class="detail-number"
                         style="font-size:19px"
                         id="meter-number">
                        M-001
                    </div>
                </div>
            </div>

            <form id="reading-form">
                <div class="card">
                    <label for="current-reading" class="field-label">
                        Current meter reading
                    </label>

                    <input
                        id="current-reading"
                        class="reading-input"
                        type="number"
                        min="0"
                        max="9999999.9"
                        step="0.1"
                        inputmode="decimal"
                        placeholder="0.0"
                        required
                    >

                    <div class="label" style="margin-top:10px">
                        Enter the number displayed on the electricity meter.
                    </div>

                    <div id="reading-warning"
                         class="message message-warning hidden">
                        This reading is lower than the previous reading.
                        Add an explanation to continue.
                    </div>

                    <div id="note-section"
                         class="hidden"
                         style="margin-top:18px">

                        <label for="reading-note" class="field-label">
                            Explanation
                        </label>

                        <textarea
                            id="reading-note"
                            class="note-input"
                            maxlength="255"
                            placeholder="Example: Meter was replaced"
                        ></textarea>
                    </div>
                </div>

                <div class="consumption-card">
                    <div class="label" style="color:var(--side-fg)">
                        Calculated consumption
                    </div>
                    <div class="consumption-number" id="consumption-value">
                        0.0 kWh
                    </div>
                </div>

                <div id="form-message"
                     class="message message-error hidden"
                     role="alert"></div>

                <button class="primary-button"
                        id="save-button"
                        type="submit">
                    Save reading on this device
                </button>
            </form>

            <p class="hint">
                Readings are saved on this device first. Open Pending sync to
                send them when connected.
            </p>
        </section>

        <div id="success-message"
             class="message message-success hidden"
             role="status"></div>

    </main>
</div>

<script src="/reader-vault.js"></script>
<script src="/reader-secure-local.js"></script>
<script>
    "use strict";

    const subscribers = [];
    let period = null;
    let authenticatedReaderId = null;
    let assignedRouteName = null;

    let database = null;
    let secureLocalSession = null;
    let savedReadings = new Map();
    let selectedSubscriber = null;
    let readingReturnScreen = "dashboard";
    let queueFilter = "all";
    let syncInProgress = false;

    function element(id) {
        return document.getElementById(id);
    }

    function show(id) {
        element(id).classList.remove("hidden");
    }

    function hide(id) {
        element(id).classList.add("hidden");
    }

    function formatValue(value) {
        return Number(value).toFixed(1);
    }



    // hon mnefta7 l DB lal readings offline
    function openDatabase() {
        return new Promise((resolve, reject) => {
            if (!window.indexedDB) {
                reject(new Error("IndexedDB is not available."));
                return;
            }

            const request = indexedDB.open(
                "ishtirak_reader_live_v2_" + authenticatedReaderId,
                2
            );

            request.onupgradeneeded = () => {
                const db = request.result;

                if (!db.objectStoreNames.contains("readings")) {
                    db.createObjectStore("readings", { keyPath: "id" });
                }
                if (!db.objectStoreNames.contains("readings_protected")) {
                    db.createObjectStore("readings_protected", { keyPath: "id" });
                }
                if (!db.objectStoreNames.contains("encryption_meta")) {
                    db.createObjectStore("encryption_meta", { keyPath: "id" });
                }
            };

            request.onsuccess = () => resolve(request.result);

            request.onerror = () => reject(
                request.error || new Error("Database could not open.")
            );
            request.onblocked = () => reject(
                new Error("Close other Reader tabs before upgrading local storage.")
            );
        });
    }

    // hon l readings byedallo encrypted, l key bel memory bas
    async function storeReading(reading) {
        if (!database || !secureLocalSession) {
            throw new Error("Unlock protected local storage before saving.");
        }
        await ReaderSecureLocal.put(database, secureLocalSession, reading);
    }

    async function unlockProtectedReadings(event) {
        event.preventDefault();
        const button = element("reader-local-protection-button");
        const phraseField = element("reader-local-phrase");
        const confirmation = element("reader-local-confirm");
        const message = element("reader-local-protection-message");
        const phrase = phraseField.value;
        phraseField.value = "";
        button.disabled = true;
        try {
            if (!database || !authenticatedReaderId) {
                throw new Error("Sign in and load your Reader route before unlocking.");
            }
            const hasProtection = !!(await ReaderSecureLocal.metadata(database));
            if (!hasProtection && phrase !== confirmation.value) {
                throw new Error("Passphrases do not match. Nothing changed.");
            }
            const session = hasProtection
                ? await ReaderSecureLocal.unlock(database, authenticatedReaderId, phrase)
                : await ReaderSecureLocal.migrate(database, authenticatedReaderId, phrase);
            secureLocalSession = session;
            savedReadings = new Map(session.readings
                .filter(reading =>
                    reading.reader_id === authenticatedReaderId &&
                    reading.period === period &&
                    subscribers.some(item => item.id === reading.subscriber_id) &&
                    reading.id === readingKey(reading.subscriber_id))
                .map(reading => [reading.id, reading]));
            hide("reader-local-protection-screen");
            element("start-button").disabled = subscribers.length === 0;
            element("open-pending-button").disabled = false;
            openDashboard();
            await refreshSecureOfflineSetup();
        } catch (error) {
            secureLocalSession = null;
            message.textContent = error?.message || "Unable to unlock readings. No data was changed.";
        } finally {
            phraseField.value = "";
            confirmation.value = "";
            button.disabled = false;
        }
    }

    async function displayLocalProtectionPrompt() {
        if (!window.ReaderSecureLocal?.supported()) {
            throw new Error("Secure local encryption is not available in this browser.");
        }
        const protectedAlready = !!(await ReaderSecureLocal.metadata(database));
        element("reader-local-protection-title").textContent = protectedAlready
            ? "Unlock your saved readings"
            : "Protect your saved readings";
        element("reader-local-protection-help").textContent = protectedAlready
            ? "Enter your local reading passphrase to open saved readings on this device."
            : "Your existing readings will be encrypted and verified before old local copies are removed. Use a private passphrase of at least 12 characters.";
        element("reader-local-confirm-area").classList.toggle("hidden", protectedAlready);
        element("reader-local-confirm").required = !protectedAlready;
        element("reader-local-protection-button").textContent = protectedAlready
            ? "Unlock saved readings"
            : "Protect and open readings";
        element("reader-local-protection-message").textContent = "";
        hide("dashboard-screen");
        hide("pending-screen");
        hide("reading-screen");
        show("reader-local-protection-screen");
    }

    function readingKey(subscriberId) {
        return `${authenticatedReaderId}:${period}:${subscriberId}`;
    }

    function getReading(subscriberId) {
        return savedReadings.get(readingKey(subscriberId));
    }

    function pendingEntries() {
        // nafs l IndexedDB, ma 3anna store tene
        return subscribers
            .map(subscriber => ({ subscriber, reading: getReading(subscriber.id) }))
            .filter(entry => entry.reading && entry.reading.sync_status === "pending");
    }

    // iza conflict m2akkad, ma mn3id sync
    function retryablePendingEntries() {
        return pendingEntries().filter(({ reading }) =>
            reading.sync_error !== "SUBSCRIBER_PERIOD_CONFLICT"
        );
    }

    // hon preview lal batch bas, ma fi API request

    function preparePendingSyncBatch(entries = pendingEntries()) {
        // Prepare only the supplied batch.

        if (!entries.length) {
            throw new Error("There are no pending readings to preview.");
        }

        if (entries.length > 50) {
            throw new Error("A sync batch can contain at most 50 readings.");
        }

        const seenUuids = new Set();
        const seenSubscribers = new Set();

        const readings = entries.map(({ reading }) => {
            const value = Number(reading.current_value);
            const note = typeof reading.note === "string"
                ? reading.note.trim()
                : "";

            if (
                reading.period !== period ||
                !Number.isInteger(reading.subscriber_id) ||
                reading.subscriber_id <= 0 ||
                typeof reading.client_uuid !== "string" ||
                !/^[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}$/i.test(reading.client_uuid) ||
                !Number.isFinite(value) ||
                value < 0 ||
                value > 9999999.9 ||
                !Number.isInteger(value * 10) ||
                note.length > 255 ||
                typeof reading.recorded_at !== "string" ||
                !Number.isFinite(Date.parse(reading.recorded_at))
            ) {
                throw new Error("One of the locally saved readings is invalid. Review it before syncing.");
            }

            if (
                seenUuids.has(reading.client_uuid) ||
                seenSubscribers.has(reading.subscriber_id)
            ) {
                throw new Error("The pending queue contains duplicate reading identifiers.");
            }

            seenUuids.add(reading.client_uuid);
            seenSubscribers.add(reading.subscriber_id);

            return {
                client_uuid: reading.client_uuid,
                subscriber_id: reading.subscriber_id,
                current_value: value.toFixed(1),
                note: note || null,
                recorded_at: reading.recorded_at
            };
        });

        return { period, readings };
    }

    async function syncPendingReadings() {
        if (syncInProgress) return;

        const display = (text, isError = false) => {
            const message = element("sync-preview-message");
            message.className = isError
                ? "message message-error"
                : "message message-success";
            message.textContent = text;
        };

        if (!database || !authenticatedReaderId || !period) {
            display("Load your assigned route before syncing.", true);
            return;
        }

        const entries = retryablePendingEntries();

        if (!entries.length) {
            display(
                pendingEntries().length
                    ? "The remaining reading has a server conflict. Do not retry; contact the office to review it. Your local encrypted copy is preserved."
                    : "There are no pending readings to synchronize.",
                pendingEntries().length > 0
            );
            return;
        }

        const csrfToken =
            document.querySelector('meta[name="csrf-token"]')?.content;

        if (!csrfToken || csrfToken.includes("{{")) {
            display(
                "Security token unavailable. Reload the page while online.",
                true
            );
            return;
        }

        syncInProgress = true;
        let failure = null;
        let serverRejections = 0;

        try {
            renderPending();

            for (let offset = 0; offset < entries.length; offset += 50) {
                const batch = entries.slice(offset, offset + 50);
                const payload = preparePendingSyncBatch(batch);

                // Preserve uncertain delivery before sending.
                // Never permit edits under a possibly delivered UUID.
                for (const { reading } of batch) {
                    const current = getReading(reading.subscriber_id);

                    if (
                        !current ||
                        current.client_uuid !== reading.client_uuid ||
                        current.sync_status !== "pending"
                    ) {
                        throw new Error(
                            "A local reading changed. Reopen the queue and retry."
                        );
                    }

                    const attempted = {
                        ...current,
                        sync_attempted: true,
                        sync_error: null
                    };

                    await storeReading(attempted);
                    savedReadings.set(attempted.id, attempted);
                }

                const response = await fetch(
                    "/api/reader/readings/sync",
                    {
                        method: "POST",
                        credentials: "same-origin",
                        cache: "no-store",
                        headers: {
                            "Accept": "application/json",
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify(payload)
                    }
                );

                if (!response.ok) {
                    if ([401, 403, 419].includes(response.status)) {
                        throw new Error(
                            "Your session is no longer authorized. Sign in again before retrying."
                        );
                    }

                    throw new Error(
                        `Server returned HTTP ${response.status}.`
                    );
                }

                const data = await response.json();

                if (
                    !data ||
                    !["completed", "partial", "rejected"].includes(data.status) ||
                    data.total !== batch.length ||
                    !Array.isArray(data.results) ||
                    data.results.length !== batch.length
                ) {
                    throw new Error(
                        "Unexpected server response. Readings remain available for retry."
                    );
                }

                const byUuid = new Map();

                const outgoingUuids = new Set(
                    payload.readings.map(item => item.client_uuid)
                );

                for (const result of data.results) {
                    if (
                        !result ||
                        !outgoingUuids.has(result.client_uuid) ||
                        !["created", "duplicate", "rejected"].includes(result.status) ||
                        byUuid.has(result.client_uuid)
                    ) {
                        throw new Error(
                            "Server confirmation could not be verified. Retry safely."
                        );
                    }

                    byUuid.set(result.client_uuid, result);
                }

                // Store acknowledgements individually.
                // Only created or duplicate means confirmed.
                for (const { reading } of batch) {
                    const result = byUuid.get(reading.client_uuid);
                    const current = getReading(reading.subscriber_id);

                    if (
                        !result ||
                        !current ||
                        current.client_uuid !== reading.client_uuid
                    ) {
                        throw new Error(
                            "A reading confirmation could not be matched. Retry safely."
                        );
                    }

                    const confirmed =
                        result.status === "created" ||
                        result.status === "duplicate";

                    const updated = confirmed
                        ? {
                            ...current,
                            sync_status: "synced",
                            sync_attempted: true,
                            sync_error: null,
                            synced_at: new Date().toISOString()
                        }
                        : {
                            ...current,
                            sync_status: "pending",
                            sync_attempted: result.retryable === true,
                            sync_error: typeof result.code === "string"
                                ? result.code
                                : "REJECTED"
                        };

                    await storeReading(updated);
                    savedReadings.set(updated.id, updated);

                    if (!confirmed) {
                        serverRejections++;
                    }
                }
            }
        } catch (error) {
            console.error("Reader sync failed:", error);

            failure = error instanceof Error
                ? error.message
                : "Unexpected synchronization failure.";
        } finally {
            syncInProgress = false;

            renderPending();
            updateProgress();
            renderSubscribers();

            const confirmed = entries.filter(({ reading }) =>
                getReading(reading.subscriber_id)?.sync_status === "synced"
            ).length;

            const remaining = entries.length - confirmed;

            if (failure) {
                display(
                    `Sync interrupted: ${failure} ${confirmed} confirmed; ` +
                    `${remaining} still pending. Some requests may have ` +
                    "reached the server. Retry pending readings using the same IDs.",
                    true
                );
            } else if (serverRejections > 0) {
                display(
                    `${confirmed} reading(s) confirmed; ${remaining} ` +
                    "still pending. Review server errors before retrying.",
                    true
                );
            } else {
                display(
                    `${confirmed} reading(s) confirmed by the server. ` +
                    "No pending readings remain."
                );
            }
        }
    }
    function previewSyncBatch() {
        const message = element("sync-preview-message");
        const details = element("sync-preview-details");

        hide("sync-preview-details");
        details.open = false;

        try {
            const totalPending = retryablePendingEntries().length;
            const payload = preparePendingSyncBatch(
                retryablePendingEntries().slice(0, 50)
            );

            element("sync-preview-json").textContent =
                JSON.stringify(payload, null, 2);

            message.className = "message message-success";
            message.textContent =
                `Previewing ${payload.readings.length} of ${totalPending} pending reading(s) for ${payload.period}. ` +
                "Preview only: nothing was sent, and every reading is still pending.";

            show("sync-preview-details");
        } catch (error) {
            message.className = "message message-error";
            message.textContent = error.message;
        }
    }

    // connection w progress

    function updateConnection() {
        const status = element("connection-status");
        const text = element("connection-text");

        if (navigator.onLine) {
            status.className = "connection connection-online";
            text.textContent =
                authenticatedReaderId
                    ? "Online · Assigned route loaded"
                    : "Online · Connecting to assigned route";
        } else {
            status.className = "connection connection-offline";
            text.textContent =
                authenticatedReaderId
                    ? "Offline · Keep this page open to save readings"
                    : "Offline · Reconnect to load your route";
        }
    }

    function updateProgress() {
        const completed = subscribers.filter(
            subscriber => getReading(subscriber.id)
        ).length;

        const total = subscribers.length;
        const remaining = total - completed;

        element("progress-number").textContent =
            `${completed} / ${total}`;

        element("progress-fill").style.width =
            `${total ? (completed / total) * 100 : 0}%`;

        element("remaining-text").textContent =
            remaining === 0
                ? "All readings recorded on this device"
                : `${remaining} subscriber${remaining === 1 ? "" : "s"} remaining`;

        const badge = element("progress-badge");

        badge.textContent = completed === 0
            ? "Not started"
            : remaining === 0
                ? "Readings recorded"
                : "In progress";

        badge.className = completed === total
            ? "badge badge-saved"
            : "badge badge-pending";

        element("start-button").textContent =
            remaining === 0
                ? "Review readings"
                : "Record a reading";

        const queued = pendingEntries().length;
        element("dashboard-pending-count").textContent = String(queued);
        element("open-pending-button").setAttribute(
            "aria-label", `Review ${queued} pending readings`
        );
    }

    // subscriber cards

    function createSubscriberCard(subscriber) {
        const reading = getReading(subscriber.id);

        const button = document.createElement("button");
        button.type = "button";
        button.className = "card subscriber";

        const info = document.createElement("div");
        info.className = "subscriber-info";

        const name = document.createElement("div");
        name.className = "subscriber-name";
        name.textContent = subscriber.name;

        const location = document.createElement("div");
        location.className = "subscriber-location";
        location.textContent =
            `${subscriber.building} · Meter ${subscriber.meter}`;

        info.append(name, location);

        const badge = document.createElement("span");
        badge.className = "badge badge-pending";
        badge.textContent = !reading
            ? "Needs reading"
            : reading.sync_status === "synced"
                ? "Synced"
                : reading.sync_attempted
                    ? "Retry sync"
                    : "Pending sync";

        badge.className = reading?.sync_status === "synced"
            ? "badge badge-saved"
            : "badge badge-pending";

        button.append(info, badge);

        button.addEventListener("click", () => {
            openReading(subscriber);
        });

        return button;
    }

    function renderSubscribers() {
        const search = element("subscriber-search")
            .value
            .trim()
            .toLowerCase();

        const matching = subscribers.filter(subscriber =>
            `${subscriber.name} ${subscriber.building} ${subscriber.meter}`
                .toLowerCase()
                .includes(search)
        );

        const list = element("subscriber-list");
        list.replaceChildren();

        if (matching.length === 0) {
            const empty = document.createElement("div");
            empty.className = "card empty";
            empty.textContent = "No subscribers match your search.";
            list.append(empty);
            return;
        }

        matching.forEach(subscriber => {
            list.append(createSubscriberCard(subscriber));
        });
    }

    // pending sync preview bas, ma fi send

    function appendText(parent, className, value, tag = "div") {
        const item = document.createElement(tag);
        item.className = className;
        item.textContent = value;
        parent.append(item);
        return item;
    }

    function makeQueueCard({ subscriber, reading }) {
        const card = document.createElement("article");
        card.className = "card";

        const top = document.createElement("div");
        top.className = "queue-item-heading";
        const identity = document.createElement("div");
        appendText(identity, "subscriber-name", subscriber.name);
        appendText(identity, "subscriber-location",
            `${subscriber.building} · Meter ${subscriber.meter}`);
        top.append(identity);
        const needsAttention = reading.is_flagged || Boolean(reading.sync_error);
        appendText(top,
            needsAttention ? "badge badge-attention" : "badge badge-pending",
            needsAttention ? "Needs attention" : "Pending sync", "span");
        card.append(top);

        const measures = document.createElement("div");
        measures.className = "queue-measures";
        const values = [
            ["Previous", `${formatValue(reading.previous_value)} kWh`],
            ["Current", `${formatValue(reading.current_value)} kWh`],
            ["Used", `${formatValue(reading.consumption_kwh)} kWh`]
        ];
        values.forEach(([label, value]) => {
            const column = document.createElement("div");
            appendText(column, "queue-measure-label", label);
            appendText(column, "queue-measure-value", value);
            measures.append(column);
        });
        card.append(measures);

        const date = new Date(reading.recorded_at);
        if (!Number.isNaN(date.getTime())) {
            const displayTime = new Intl.DateTimeFormat(undefined, {
                month: "short", day: "numeric", hour: "numeric", minute: "2-digit"
            }).format(date);
            appendText(card, "queue-recorded", `Saved locally · ${displayTime}`);
        }

        if (reading.is_flagged) {
            appendText(card, "queue-note",
                `Lower than previous reading · Note: ${reading.note || "Explanation missing"}`);
        }

        if (reading.sync_error) {
            appendText(
                card,
                "queue-note",
                `Server response: ${reading.sync_error}`
            );
        } else if (reading.sync_attempted) {
            appendText(
                card,
                "queue-note",
                "Previous delivery is uncertain. Retry before editing."
            );
        }

        const edit = document.createElement("button");
        edit.type = "button";
        edit.className = "queue-edit";
        if (reading.sync_error === "SUBSCRIBER_PERIOD_CONFLICT") {
            edit.textContent = "Server conflict · Contact office for review";
            edit.disabled = true;
        } else {
            edit.textContent = "Review or edit local reading →";
            edit.addEventListener("click", () => openReading(subscriber, "pending"));
        }
        card.append(edit);
        return card;
    }

    function renderPending() {
        const entries = pendingEntries();
        const retryable = retryablePendingEntries();
        const flagged = entries.filter(entry =>
            entry.reading.is_flagged || Boolean(entry.reading.sync_error)
        );

        const syncButton = element("sync-readings-button");

        syncButton.disabled =
            syncInProgress ||
            retryable.length === 0 ||
            !authenticatedReaderId ||
            !database;

        syncButton.textContent = syncInProgress
            ? "Synchronizing..."
            : retryable.length > 0
                ? `Sync ${retryable.length} pending reading(s)`
                : entries.length > 0
                    ? "Server conflict · Needs review"
                    : "No readings to sync";

        // iza tghayyar chi, mn3id l preview
        hide("sync-preview-message");
        hide("sync-preview-details");
        element("sync-preview-details").open = false;
        element("preview-sync-button").disabled = retryable.length === 0;

        element("queue-count").textContent = String(retryable.length);
        element("queue-attention-count").textContent = String(flagged.length);
        element("queue-total-badge").textContent = retryable.length
            ? `${retryable.length} to send`
            : entries.length
                ? `${entries.length} needs review`
                : "0 to send";

        element("queue-filter-all").setAttribute(
            "aria-pressed", String(queueFilter === "all")
        );
        element("queue-filter-flagged").setAttribute(
            "aria-pressed", String(queueFilter === "flagged")
        );

        const list = element("pending-list");
        list.replaceChildren();
        const shown = queueFilter === "flagged" ? flagged : entries;

        if (!shown.length) {
            const empty = document.createElement("div");
            empty.className = "card empty";
            empty.textContent = entries.length === 0
                ? "No pending readings yet. Record a reading to see it here."
                : "No pending readings need attention.";
            list.append(empty);
            return;
        }

        shown.forEach(entry => list.append(makeQueueCard(entry)));
    }

    function openPending() {
        selectedSubscriber = null;
        hide("dashboard-screen");
        hide("reading-screen");
        hide("success-message");
        show("pending-screen");

        element("page-title").textContent = "Ready to sync?";
        element("header-description").textContent =
            "Review your saved readings before sending them.";
        renderPending();
        window.scrollTo(0, 0);
    }

    // screen navigation

    function openDashboard() {
        selectedSubscriber = null;

        show("dashboard-screen");
        hide("reading-screen");
        hide("pending-screen");

        element("page-title").textContent =
            "Ready for your round?";

        element("header-description").textContent =
            "Your subscribers, readings, and progress in one place.";

        updateConnection();
        updateProgress();
        renderSubscribers();

        window.scrollTo(0, 0);
    }

    function openReading(subscriber, returnScreen = "dashboard") {
        selectedSubscriber = subscriber;
        readingReturnScreen = returnScreen;

        hide("dashboard-screen");
        hide("pending-screen");
        hide("success-message");
        show("reading-screen");

        element("page-title").textContent =
            "Record a reading.";

        element("header-description").textContent =
            "One subscriber. One accurate reading.";

        element("selected-name").textContent = subscriber.name;
        element("selected-location").textContent = subscriber.building;

        element("previous-reading").textContent =
            formatValue(subscriber.previous);

        element("meter-number").textContent = subscriber.meter;

        const existing = getReading(subscriber.id);

        element("current-reading").value =
            existing ? existing.current_value : "";

        element("reading-note").value =
            existing ? existing.note : "";

        const locked = existing?.sync_status === "synced" ||
            existing?.sync_attempted === true;

        element("save-button").textContent =
            existing?.sync_status === "synced"
                ? "Already synced to server"
                : existing?.sync_attempted
                    ? "Retry synchronization before editing"
                    : existing
                        ? "Update local reading"
                        : "Save reading on this device";

        element("save-button").disabled = locked;
        element("current-reading").readOnly = locked;
        element("reading-note").readOnly = locked;

        hide("form-message");

        updateConsumption();
        window.scrollTo(0, 0);
    }

    // mncheck l reading abel l save

    function updateConsumption() {
        if (!selectedSubscriber) return;

        const raw = element("current-reading").value;
        const value = Number(raw);

        const valid =
            raw !== "" &&
            Number.isFinite(value) &&
            value >= 0;

        const isLower =
            valid && value < selectedSubscriber.previous;

        element("consumption-value").textContent = valid
            ? `${formatValue(
                Math.max(value - selectedSubscriber.previous, 0)
              )} kWh`
            : "0.0 kWh";

        if (isLower) {
            show("reading-warning");
            show("note-section");
        } else {
            hide("reading-warning");
            hide("note-section");
        }
    }

    function showFormError(message) {
        const box = element("form-message");
        box.textContent = message;
        show("form-message");
    }

    async function saveReading(event) {
        event.preventDefault();
        hide("form-message");

        if (syncInProgress) {
            showFormError("Synchronization is running. Try again when it finishes.");
            return;
        }

        if (!selectedSubscriber) return;

        const raw = element("current-reading").value.trim();
        const value = Number(raw);
        const note = element("reading-note").value.trim();

        if (
            !/^\d{1,7}(\.\d)?$/.test(raw) ||
            !Number.isFinite(value) ||
            value > 9999999.9
        ) {
            showFormError(
                "Enter a valid, non-negative meter reading with at most one decimal place."
            );
            return;
        }

        const isLower = value < selectedSubscriber.previous;

        if (note.length > 255) {
            showFormError("The explanation must not exceed 255 characters.");
            return;
        }

        if (isLower && !note) {
            showFormError(
                "This reading is lower than the previous one. An explanation is required."
            );
            return;
        }

        if (!database) {
            showFormError(
                "Local storage is unavailable. The reading has not been saved."
            );
            return;
        }

        const oldReading = getReading(selectedSubscriber.id);

        if (oldReading?.sync_status === "synced") {
            showFormError("This reading is confirmed on the server and cannot be edited locally.");
            return;
        }

        if (oldReading?.sync_attempted === true) {
            showFormError("This reading may have reached the server. Retry synchronization before editing.");
            return;
        }

        if (!oldReading && !window.crypto?.randomUUID) {
            showFormError(
                "Secure ID generation is unavailable. The reading was not saved."
            );
            return;
        }

        const reading = {
            id: readingKey(selectedSubscriber.id),
            reader_id: authenticatedReaderId,
            client_uuid:
                oldReading?.client_uuid || crypto.randomUUID(),
            subscriber_id: selectedSubscriber.id,
            period: period,
            previous_value: selectedSubscriber.previous,
            current_value: value,
            consumption_kwh: Math.max(
                value - selectedSubscriber.previous,
                0
            ),
            is_flagged: isLower,
            note: isLower ? note : "",
            recorded_at:
                oldReading?.recorded_at || new Date().toISOString(),
            sync_status: "pending"
        };

        const button = element("save-button");
        button.disabled = true;
        button.textContent = "Saving...";

        try {
            await storeReading(reading);

            savedReadings.set(reading.id, reading);

            if (readingReturnScreen === "pending") {
                openPending();
            } else {
                openDashboard();
            }

            element("success-message").textContent =
                "Reading saved on this device. It has not been sent to the server.";

            show("success-message");

        } catch (error) {
            console.error("Local reading save failed:", error);

            showFormError(
                "Unable to save this reading. Please try again."
            );
        } finally {
            button.disabled = false;
        }
    }

    function importedReadingMatches(existing, entry) {
        return existing && existing.id === entry.id &&
            existing.client_uuid === entry.client_uuid &&
            existing.reader_id === entry.reader_id &&
            existing.subscriber_id === entry.subscriber_id &&
            existing.period === entry.period &&
            existing.previous_value === entry.previous_value &&
            existing.current_value === entry.current_value &&
            existing.consumption_kwh === entry.consumption_kwh &&
            existing.is_flagged === entry.is_flagged &&
            existing.note === entry.note &&
            existing.recorded_at === entry.recorded_at &&
            ["pending", "synced"].includes(existing.sync_status);
    }

    function verifyOfflineImport(session, entries, live) {
        if (session.reader_id !== authenticatedReaderId ||
            session.period !== period ||
            session.snapshot.route_name !== assignedRouteName ||
            live.reader_id !== authenticatedReaderId ||
            live.period !== period ||
            live.route?.name !== assignedRouteName ||
            !Array.isArray(live.subscribers)) {
            throw new Error("Route or billing period changed. Import stopped; encrypted copies preserved.");
        }
        const current = new Map(live.subscribers.map(item => [item.id, item]));
        if (current.size !== live.subscribers.length) {
            throw new Error("Duplicate subscribers in live route. Import stopped.");
        }
        const seenIds = new Set();
        const seenUuids = new Set();
        return entries.map(entry => {
            const original = session.snapshot.subscribers.find(item => item.id === entry.subscriber_id);
            const assigned = subscribers.find(item => item.id === entry.subscriber_id);
            const latest = current.get(entry.subscriber_id);
            if (!original || !assigned || !latest ||
                original.meter !== assigned.meter ||
                original.previous !== assigned.previous ||
                latest.meter !== original.meter ||
                Number(latest.previous) !== original.previous ||
                entry.id !== readingKey(entry.subscriber_id) ||
                entry.reader_id !== authenticatedReaderId ||
                entry.period !== period ||
                typeof entry.client_uuid !== "string" ||
                !/^[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}$/i.test(entry.client_uuid) ||
                !Number.isFinite(entry.current_value) ||
                !Number.isInteger(entry.current_value * 10) ||
                entry.current_value < 0 || entry.current_value > 9999999.9 ||
                entry.previous_value !== original.previous ||
                entry.consumption_kwh !== Math.max(entry.current_value - original.previous, 0) ||
                entry.is_flagged !== (entry.current_value < original.previous) ||
                typeof entry.note !== "string" || entry.note.length > 255 ||
                (entry.is_flagged && !entry.note.trim()) ||
                typeof entry.recorded_at !== "string" ||
                !Number.isFinite(Date.parse(entry.recorded_at)) ||
                entry.sync_status !== "pending" || entry.sync_attempted !== false ||
                seenIds.has(entry.id) || seenUuids.has(entry.client_uuid)) {
                throw new Error("An offline reading does not match the live assigned route. Nothing imported.");
            }
            seenIds.add(entry.id);
            seenUuids.add(entry.client_uuid);
            return {
                id: entry.id,
                reader_id: entry.reader_id,
                client_uuid: entry.client_uuid,
                subscriber_id: entry.subscriber_id,
                period: entry.period,
                previous_value: entry.previous_value,
                current_value: entry.current_value,
                consumption_kwh: entry.consumption_kwh,
                is_flagged: entry.is_flagged,
                note: entry.note,
                recorded_at: entry.recorded_at,
                sync_status: "pending",
                sync_attempted: false,
                sync_error: null
            };
        });
    }

    async function addOfflineImportsAtomically(entries) {
        if (!entries.length) return;
        if (!secureLocalSession) throw new Error("Unlock protected local storage first.");
        await ReaderSecureLocal.addBatch(database, secureLocalSession, entries);
    }

    async function importOfflineEntries(event) {
        event.preventDefault();
        const button = element("offline-import-button");
        const phraseField = element("offline-import-phrase");
        const message = element("offline-import-message");
        const passphrase = phraseField.value;
        phraseField.value = "";
        if (!navigator.onLine || !database || !authenticatedReaderId || syncInProgress) {
            message.textContent = "Reconnect and load your assigned route before importing.";
            return;
        }
        button.disabled = true;
        try {
            const record = await ReaderVault.get(authenticatedReaderId);
            if (!record) {
                throw new Error("No protected offline route found for this Reader.");
            }
            const session = await ReaderVault.openSession(passphrase, record);
            const entries = await ReaderVault.readOfflineEntries(session);
            if (!entries.length) {
                message.textContent = "No new offline recordings found. Nothing was changed.";
                return;
            }
            const response = await fetch("/api/reader/route", {
                credentials: "same-origin", cache: "no-store",
                headers: { "Accept": "application/json" }
            });
            if (!response.ok) {
                throw new Error("Your assigned route could not be reverified. Sign in and retry.");
            }
            const verified = verifyOfflineImport(session, entries, await response.json());
            const newEntries = [];
            let alreadyImported = 0;
            for (const reading of verified) {
                const existing = getReading(reading.subscriber_id);
                if (existing) {
                    if (!importedReadingMatches(existing, reading)) {
                        throw new Error("This subscriber already has a different local reading. No changes made.");
                    }
                    alreadyImported++;
                } else {
                    newEntries.push(reading);
                }
            }
            await addOfflineImportsAtomically(newEntries);
            for (const reading of newEntries) savedReadings.set(reading.id, reading);
            updateProgress();
            renderSubscribers();
            renderPending();
            message.textContent = `${newEntries.length} reading(s) imported into Pending sync. ` +
                `${alreadyImported} already imported. Encrypted originals retained. ` +
                "Open Pending sync to review, then choose Sync yourself.";
        } catch (error) {
            console.error("Secure offline import stopped:", error);
            message.textContent = error?.message || "Import stopped. Encrypted copies retained.";
        } finally {
            phraseField.value = "";
            button.disabled = false;
        }
    }

    async function renewSecureOffline(event) {
        event.preventDefault();
        const button = element("offline-renew-button");
        const phrase = element("offline-renew-phrase");
        const message = element("offline-renew-message");
        const passphrase = phrase.value;
        phrase.value = "";
        if (!navigator.onLine || !database || !authenticatedReaderId || syncInProgress) {
            message.textContent = "Reconnect and load your Reader route before renewal.";
            return;
        }
        button.disabled = true;
        try {
            const renewed = await ReaderVault.renew(passphrase, {
                reader_id: authenticatedReaderId,
                route_name: assignedRouteName,
                period,
                subscribers: subscribers.map(item => ({ ...item })),
                readings: Array.from(savedReadings.values()).map(item => ({ ...item }))
            });
            const until = new Date(renewed.created_at + 7 * 24 * 60 * 60 * 1000);
            message.textContent = `Offline access renewed until ${until.toLocaleString()}. ` +
                "Existing encrypted readings were not changed.";
        } catch (error) {
            message.textContent = error?.message || "Offline renewal stopped. Existing readings were not changed.";
        } finally {
            button.disabled = false;
        }
    }

    async function refreshSecureOfflineSetup() {
        const status = element("offline-setup-message");
        const form = element("offline-setup-form");
        const importArea = element("offline-import-area");
        const renewArea = element("offline-renew-area");
        if (!authenticatedReaderId || !window.ReaderVault?.supported()) {
            status.textContent = "Secure offline access is unavailable until the route is loaded.";
            form.classList.add("hidden");
            importArea.classList.add("hidden");
            renewArea.classList.add("hidden");
            return;
        }
        try {
            const exists = !!(await ReaderVault.get(authenticatedReaderId));
            form.classList.toggle("hidden", exists);
            importArea.classList.toggle("hidden", !exists);
            renewArea.classList.toggle("hidden", !exists);
            status.textContent = exists
                ? "Secure offline review is set up. Go offline and reopen /reader to test it."
                : "Not configured on this device. Choose a strong offline passphrase.";
        } catch (error) {
            status.textContent = "Could not verify secure offline storage. No changes were made.";
            form.classList.add("hidden");
            importArea.classList.add("hidden");
            renewArea.classList.add("hidden");
        }
    }

    async function enableSecureOffline(event) {
        event.preventDefault();
        const button = element("offline-enable-button");
        const status = element("offline-setup-message");
        const phrase = element("offline-phrase");
        const confirm = element("offline-phrase-confirm");
        if (!authenticatedReaderId || !assignedRouteName || !period || !database) {
            status.textContent = "Load your assigned route while online before setting up offline review.";
            return;
        }
        if (phrase.value !== confirm.value) {
            status.textContent = "The two passphrases do not match.";
            return;
        }
        button.disabled = true;
        try {
            await ReaderVault.create(phrase.value, {
                reader_id: authenticatedReaderId,
                route_name: assignedRouteName,
                period,
                subscribers: subscribers.map(item => ({ ...item })),
                readings: Array.from(savedReadings.values()).map(item => ({ ...item }))
            });
            await refreshSecureOfflineSetup();
            status.textContent = "Offline route copy encrypted and saved. Reopen /reader offline to unlock it.";
        } catch (error) {
            status.textContent = error.message || "Offline setup failed. Existing readings were not changed.";
        } finally {
            phrase.value = "";
            confirm.value = "";
            button.disabled = false;
        }
    }

    // service worker la teftah l page offline

    async function registerOfflineSupport() {
        const indicator = element("offline-ready-status");

        if (
            !("serviceWorker" in navigator) ||
            !window.isSecureContext
        ) {
            indicator.textContent =
                "Offline reopening unavailable in this browser.";
            return;
        }

        try {
            await navigator.serviceWorker.register(
                "/reader-sw.js",
                {
                    scope: "/reader",
                    updateViaCache: "none"
                }
            );

            await navigator.serviceWorker.ready;

            indicator.textContent =
                "Offline protection is installed. Set up secure offline review below to unlock your route offline.";

        } catch (error) {
            console.error("Offline protection setup failed:", error);

            indicator.textContent =
                "Offline protection setup failed. Contact support before using offline storage.";
        }
    }

    // hon mnballesh l app

    async function initialize() {
        updateConnection();

        try {
            const response = await fetch("/api/reader/route", {
                credentials: "same-origin",
                cache: "no-store",
                headers: {
                    "Accept": "application/json"
                }
            });

            if (!response.ok) {
                throw new Error(`Route unavailable (${response.status}).`);
            }

            const data = await response.json();

            if (
                !Number.isSafeInteger(data.reader_id) ||
                data.reader_id <= 0 ||
                typeof data.period !== "string" ||
                !/^\d{4}-(0[1-9]|1[0-2])$/.test(data.period) ||
                !Array.isArray(data.subscribers) ||
                typeof data.route?.name !== "string" ||
                !data.route.name.trim()
            ) {
                throw new Error("Invalid assigned route response.");
            }

            const prepared = data.subscribers.map(item => {
                if (
                    !Number.isSafeInteger(item.id) ||
                    item.id <= 0 ||
                    typeof item.name !== "string" ||
                    !item.name.trim() ||
                    typeof item.building !== "string" ||
                    !item.building.trim() ||
                    typeof item.meter !== "string" ||
                    !item.meter.trim() ||
                    typeof item.previous !== "string" ||
                    !/^\d{1,7}(?:\.\d)?$/.test(item.previous)
                ) {
                    throw new Error("Invalid subscriber information.");
                }

                return {
                    id: item.id,
                    name: item.name,
                    building: item.building,
                    meter: item.meter,
                    previous: Number(item.previous)
                };
            });

            authenticatedReaderId = data.reader_id;
            assignedRouteName = data.route.name;
            period = data.period;

            database = await openDatabase();
            subscribers.push(...prepared);

            element("reader-eyebrow").textContent =
                `Your workspace · ${data.route.name}`;

            element("route-progress-label").textContent =
                `${data.route.name} · ${period}`;

            element("subscriber-count").textContent =
                `${subscribers.length} subscribers`;

            // bala unlock ma mnefta7 l readings ba3d refresh
            element("start-button").disabled = true;
            element("open-pending-button").disabled = true;
            updateConnection();
            await displayLocalProtectionPrompt();

        } catch (error) {
            console.error("Reader initialization failed:", error);

            subscribers.length = 0;
            authenticatedReaderId = null;
            assignedRouteName = null;
            period = null;
            database = null;
            secureLocalSession = null;
            savedReadings.clear();
            hide("reader-local-protection-screen");

            element("connection-status").className =
                "connection connection-offline";

            element("connection-text").textContent =
                "Unable to load route. Reconnect and reload.";

            element("subscriber-count").textContent =
                "0 subscribers";

            element("start-button").disabled = true;
            element("open-pending-button").disabled = true;
        }

        if (secureLocalSession) {
            updateProgress();
            renderSubscribers();
            await refreshSecureOfflineSetup();
        }
    }

    element("reader-local-protection-form").addEventListener("submit", unlockProtectedReadings);
    element("offline-setup-form").addEventListener("submit", enableSecureOffline);
    element("offline-import-form").addEventListener("submit", importOfflineEntries);
    element("offline-renew-form").addEventListener("submit", renewSecureOffline);

    element("subscriber-search").addEventListener(
        "input",
        renderSubscribers
    );

    element("start-button").addEventListener("click", () => {
        const next = subscribers.find(
            subscriber => !getReading(subscriber.id)
        );

        if (next) {
            openReading(next);
        } else {
            openPending();
        }
    });

    element("open-pending-button").addEventListener("click", openPending);
    element("pending-back-button").addEventListener("click", openDashboard);
    element("preview-sync-button").addEventListener("click", previewSyncBatch);
    element("sync-readings-button").addEventListener("click", syncPendingReadings);

    element("queue-filter-all").addEventListener("click", () => {
        queueFilter = "all";
        renderPending();
    });

    element("queue-filter-flagged").addEventListener("click", () => {
        queueFilter = "flagged";
        renderPending();
    });

    element("back-button").addEventListener("click", () => {
        if (readingReturnScreen === "pending") {
            openPending();
        } else {
            openDashboard();
        }
    });

    element("current-reading").addEventListener(
        "input",
        updateConsumption
    );

    element("reading-form").addEventListener(
        "submit",
        saveReading
    );

    window.addEventListener("online", updateConnection);
    window.addEventListener("offline", updateConnection);

    document.getElementById("reader-logout-form").addEventListener("submit", event => {
        if (!navigator.onLine) {
            event.preventDefault();
            alert("Reconnect to the internet before logging out.");
            return;
        }

        try {
            localStorage.setItem(
                "ishtirak:logout-event",
                `${Date.now()}-${Math.random()}`
            );
        } catch (_) {}
    });

    window.addEventListener("storage", event => {
        if (event.key !== "ishtirak:logout-event" || !event.newValue) {
            return;
        }

        document.documentElement.style.visibility = "hidden";
        window.location.replace("/login");
    });

    initialize();

    window.addEventListener("load", registerOfflineSupport);
</script>
</body>
</html>
